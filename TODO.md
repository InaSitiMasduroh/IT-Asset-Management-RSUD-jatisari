# TODO List for Adding Custom Prefixes to Categories

## 1. Update View
- [x] Edit manage_categories.blade.php: Add prefix input field to the form for adding categories.

## 2. Update Controller
- [x] Edit ManageCategoryController.php: Modify store method to accept prefix, validate uniqueness, and use provided prefix or auto-generate if empty.

## 3. Testing
- [ ] Test adding categories with custom prefixes, ensure uniqueness, and verify auto-generation if prefix is empty.
