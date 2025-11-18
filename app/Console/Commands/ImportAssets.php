<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ImportAssets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:assets {file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import assets from CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }

        $this->info('Starting asset import...');

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            $this->error('Could not open file');
            return;
        }

        // Skip header row
        $header = fgetcsv($handle, 0, ';');
        if ($header === false) {
            $this->error('Could not read header row');
            return;
        }
        $this->info('Header: ' . implode('; ', $header));
        $this->info('Header column count: ' . count($header));

        // Detect CSV type based on filename and header content
        $isMonitor = strpos($filePath, 'Monitor') !== false || (count($header) <= 10 && in_array('Size', $header));
        $isPrinter = strpos($filePath, 'Printer') !== false;
        $isAccessPoint = strpos($filePath, 'Acces Point') !== false || strpos($filePath, 'Access Point') !== false;
        $isSwitch = strpos($filePath, 'Switch') !== false;

        $csvType = $isMonitor ? 'Monitor CSV' : ($isPrinter ? 'Printer CSV' : ($isAccessPoint ? 'Access Point CSV' : ($isSwitch ? 'Switch CSV' : 'Computer CSV')));
        $this->info('Detected as: ' . $csvType);

        // Skip empty rows and find actual data rows
        $dataStarted = false;

        $imported = 0;
        $skipped = 0;
        $errors = 0;

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            // Debug: show row info
            $this->info('Processing row with ' . count($row) . ' columns: ' . implode(', ', array_slice($row, 0, 5)) . '...');

            // Skip rows with incorrect column count
            if (count($row) != count($header)) {
                $this->warn('Skipped row due to column count mismatch. Expected ' . count($header) . ', got ' . count($row));
                continue;
            }

            // Skip empty rows or rows that don't contain actual data
            if (empty(array_filter($row))) {
                continue;
            }

            // Check if this row contains actual asset data
            if ($isMonitor) {
                // For monitor CSV, check if second column has numeric data (asset number)
                $assetNumber = isset($row[1]) ? trim($row[1]) : '';
                if (!$dataStarted && !is_numeric($assetNumber)) {
                    continue; // Skip header rows or non-data rows
                }
            } elseif ($isPrinter) {
                // For printer CSV, check if first column has asset code pattern
                $assetCode = isset($row[0]) ? trim($row[0]) : '';
                if (!$dataStarted && !preg_match('/^[A-Z]+-\d+$/', $assetCode)) {
                    continue; // Skip header rows or non-data rows
                }
            } elseif ($isAccessPoint) {
                // For access point CSV, check if first column has numeric data (asset number)
                $assetNumber = isset($row[0]) ? trim($row[0]) : '';
                if (!$dataStarted && !is_numeric($assetNumber)) {
                    continue; // Skip header rows or non-data rows
                }
            } elseif ($isSwitch) {
                // For switch CSV, check if second column has serial number or manufacturer data
                $serialOrManufacturer = isset($row[1]) ? trim($row[1]) : '';
                if (!$dataStarted && empty($serialOrManufacturer)) {
                    continue; // Skip header rows or non-data rows
                }
            } else {
                // For computer CSV, check if second column has asset code pattern or first column has asset code
                $assetCode = isset($row[1]) ? trim($row[1]) : '';
                $firstColumn = isset($row[0]) ? trim($row[0]) : '';
                if (!$dataStarted && !preg_match('/^[A-Z]+-\d+$/', $assetCode) && !preg_match('/^[A-Z]+-\d+$/', $firstColumn)) {
                    continue; // Skip header rows or non-data rows
                }
            }
            $dataStarted = true;

            try {
                $data = array();

                if ($isMonitor) {
                    // Monitor CSV mapping: ,AssetNumber,SerialNumber,Manufacturer,Model,Size,Condition,Location
                    // Generate asset code for monitor
                    $assetNumber = isset($row[1]) ? trim($row[1]) : '';
                    if (is_numeric($assetNumber)) {
                        $data['asset_code'] = 'MON-' . str_pad($assetNumber, 3, '0', STR_PAD_LEFT);
                        $data['category_id'] = $this->getCategoryId('Monitor');
                    }

                    if (isset($row[2]) && !empty($row[2])) $data['serial_number'] = trim($row[2]);
                    if (isset($row[3]) && !empty($row[3])) $data['manufacturer'] = trim($row[3]);
                    if (isset($row[4]) && !empty($row[4])) $data['model'] = trim($row[4]);
                    // Size might be in column 5
                    if (isset($row[5]) && !empty($row[5])) $data['notes'] = 'Size: ' . trim($row[5]);
                    // Condition might be in column 6
                    if (isset($row[6]) && !empty($row[6])) {
                        $condition = trim(strtolower($row[6]));
                        $conditionMap = [
                            'baik' => 'baik',
                            'normal' => 'baik',
                            'rusak' => 'rusak',
                            'dalam perbaikan' => 'dalam perbaikan',
                        ];
                        $data['condition'] = isset($conditionMap[$condition]) ? $conditionMap[$condition] : 'baik';
                    }
                    // Location might be in column 7
                    if (isset($row[7]) && !empty($row[7])) $data['location'] = trim($row[7]);

                } elseif ($isPrinter) {
                    // Printer CSV mapping: AssetCode,SerialNumber,Manufacturer,Model,Location,...
                    $data['category_id'] = $this->getCategoryId('Printer');

                    if (isset($row[0]) && !empty($row[0])) $data['asset_code'] = trim($row[0]);
                    if (isset($row[1]) && !empty($row[1])) $data['serial_number'] = trim($row[1]);
                    if (isset($row[2]) && !empty($row[2])) $data['manufacturer'] = trim($row[2]);
                    if (isset($row[3]) && !empty($row[3])) $data['model'] = trim($row[3]);
                    if (isset($row[4]) && !empty($row[4])) $data['location'] = trim($row[4]);
                    // Set default condition for printers
                    $data['condition'] = 'baik';

                } elseif ($isAccessPoint) {
                    // Access Point CSV mapping: No,SSID,Password,Type,Location,IP,Channel,Username,Password
                    // Generate asset code for access point
                    $assetNumber = isset($row[0]) ? trim($row[0]) : '';
                    if (is_numeric($assetNumber)) {
                        $data['asset_code'] = 'AP-' . str_pad($assetNumber, 3, '0', STR_PAD_LEFT);
                        $data['category_id'] = $this->getCategoryId('Access Point');
                    }

                    if (isset($row[1]) && !empty($row[1])) $data['ssid_access'] = trim($row[1]);
                    if (isset($row[2]) && !empty($row[2])) $data['password_ssid'] = trim($row[2]);
                    if (isset($row[3]) && !empty($row[3])) $data['type_access_point'] = trim($row[3]);
                    if (isset($row[4]) && !empty($row[4])) $data['location'] = trim($row[4]);
                    if (isset($row[5]) && !empty($row[5])) $data['ip_access'] = trim($row[5]);
                    if (isset($row[6]) && !empty($row[6])) $data['channel'] = trim($row[6]);
                    if (isset($row[7]) && !empty($row[7])) $data['user'] = trim($row[7]);
                    if (isset($row[8]) && !empty($row[8])) $data['password'] = trim($row[8]);
                    // Set default condition for access points
                    $data['condition'] = 'baik';

                } elseif ($isSwitch) {
                    // Switch CSV mapping: AssetCode/SerialNumber,SerialNumber,Manufacturer,Model,Location,...
                    $data['category_id'] = $this->getCategoryId('Switch');

                    // Check if first column is asset code or serial number
                    $firstColumn = isset($row[0]) ? trim($row[0]) : '';
                    if (preg_match('/^[A-Z]+-\d+$/', $firstColumn)) {
                        // It's an asset code
                        $data['asset_code'] = $firstColumn;
                        if (isset($row[1]) && !empty($row[1])) $data['serial_number'] = trim($row[1]);
                    } else {
                        // It's a serial number, generate asset code
                        $data['serial_number'] = $firstColumn;
                        $data['asset_code'] = 'SW-' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
                    }

                    if (isset($row[2]) && !empty($row[2])) $data['manufacturer'] = trim($row[2]);
                    if (isset($row[3]) && !empty($row[3])) $data['model'] = trim($row[3]);
                    if (isset($row[4]) && !empty($row[4])) $data['location'] = trim($row[4]);
                    // Set default condition for switches
                    $data['condition'] = 'baik';

                } else {
                    // Computer CSV mapping (existing logic)
                    // Category - try to extract from asset_code prefix or use default
                    $assetCode = isset($row[1]) ? trim($row[1]) : '';
                    $firstColumn = isset($row[0]) ? trim($row[0]) : '';
                    $categoryName = '';

                    // Check if asset code is in column 1 or column 0
                    if (preg_match('/^([A-Z]+)-/', $assetCode, $matches)) {
                        $prefix = $matches[1];
                        $categoryName = $this->getCategoryNameByPrefix($prefix);
                    } elseif (preg_match('/^([A-Z]+)-/', $firstColumn, $matches)) {
                        $assetCode = $firstColumn;
                        $prefix = $matches[1];
                        $categoryName = $this->getCategoryNameByPrefix($prefix);
                    }

                    if ($categoryName) {
                        $data['category_id'] = $this->getCategoryId($categoryName);
                    }

                    if (!empty($assetCode)) $data['asset_code'] = $assetCode;
                    if (isset($row[2]) && !empty($row[2])) $data['serial_number'] = trim($row[2]);
                    if (isset($row[3]) && !empty($row[3])) $data['manufacturer'] = trim($row[3]);
                    if (isset($row[4]) && !empty($row[4])) $data['model'] = trim($row[4]);
                    if (isset($row[5]) && !empty($row[5])) $data['processor'] = trim($row[5]);
                    if (isset($row[6]) && !empty($row[6])) $data['ram'] = trim($row[6]);
                    if (isset($row[7]) && !empty($row[7])) $data['vga'] = trim($row[7]);
                    if (isset($row[8]) && !empty($row[8])) $data['storage'] = trim($row[8]);
                    // Handle purchase_year - convert "Default" to null or current year
                    if (isset($row[9]) && !empty($row[9])) {
                        $year = trim($row[9]);
                        if (is_numeric($year)) {
                            $data['purchase_year'] = (int)$year;
                        } elseif (strtolower($year) === 'default') {
                            $data['purchase_year'] = date('Y'); // Use current year for "Default"
                        } else {
                            $data['purchase_year'] = null; // Skip invalid years
                        }
                    }

                    if (isset($row[10]) && !empty($row[10])) $data['os'] = trim($row[10]);
                    if (isset($row[14]) && !empty($row[14])) $data['location'] = trim($row[14]);
                    if (isset($row[15]) && !empty($row[15])) $data['user'] = trim($row[15]);

                    // Handle condition - map to valid enum values
                    if (isset($row[16]) && !empty($row[16])) {
                        $condition = trim(strtolower($row[16]));
                        // Map various condition values to valid enum values
                        $conditionMap = [
                            'normal' => 'baik',
                            'baik' => 'baik',
                            'rusak' => 'rusak',
                            'dalam perbaikan' => 'dalam perbaikan',
                            'perlu perbaikan' => 'dalam perbaikan',
                            'perlu perbaikan (upgrade)' => 'dalam perbaikan',
                            'dalam perbaikan' => 'dalam perbaikan',
                            'rusak' => 'rusak',
                            '0' => 'rusak',
                            '1' => 'baik',
                        ];

                        $data['condition'] = isset($conditionMap[$condition]) ? $conditionMap[$condition] : 'baik'; // Default to 'baik'
                    }

                    if (isset($row[17]) && !empty($row[17])) $data['notes'] = trim($row[17]);
                }

                // Remove null values
                $data = array_filter($data, function($value) {
                    return $value !== null && $value !== '';
                });

                if (!empty($data['category_id']) && !empty($data['asset_code'])) {
                    Asset::create($data);
                    $imported++;
                    $this->info("Imported: " . $data['asset_code']);
                } else {
                    $skipped++;
                    $this->warn("Skipped row - missing category or asset_code: " . implode(', ', $row));
                }

            } catch (\Exception $e) {
                $errors++;
                $this->error("Error importing row: " . $e->getMessage());
                $this->error("Row data: " . implode(', ', $row));
            }
        }

        fclose($handle);

        $this->info("Import completed!");
        $this->info("Imported: {$imported} assets");
        $this->info("Skipped: {$skipped} rows");
        $this->info("Errors: {$errors} rows");
    }

    private function getCategoryId($categoryName)
    {
        if (empty($categoryName)) {
            return null;
        }

        $category = Category::where('category_name', $categoryName)->first();
        return $category ? $category->id : null;
    }

    private function getCategoryNameByPrefix($prefix)
    {
        $prefixMap = [
            'PC' => 'Komputer',
            'MON' => 'Monitor',
            'PRN' => 'Printer',
            'NET' => 'Perangkat Jaringan',
            'AP' => 'Access Point',
            'SW' => 'Switch',
            'PS' => 'Komputer', // POS SATPAM
            'MDR' => 'Komputer', // MDR
            'IPS' => 'Komputer', // IPSRS
            'BSM' => 'Komputer', // Basement
            'LT2' => 'Komputer', // Lantai 2
            'LT3' => 'Komputer', // Lantai 3
            'BGN' => 'Komputer', // Lantai 4
            'MTH' => 'Komputer', // Lantai 5
            'SRV' => 'Komputer', // Server
        ];

        return isset($prefixMap[$prefix]) ? $prefixMap[$prefix] : 'Komputer'; // Default to Komputer
    }
}
