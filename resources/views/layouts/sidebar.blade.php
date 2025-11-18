<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/dashboard" class="brand-link text-center">
    <span class="brand-text font-weight-light">Inventaris IT</span>
  </a>
  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

        @if(auth()->user()->role === 'admin')
        <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link bg-primary"><i class="nav-icon fas fa-home"></i><p>Dashboard</p></a></li>
        @endif
        @if(auth()->user()->role === 'admin')
        <li class="nav-item menu-open">
          <a href="#" class="nav-link bg-info">
            <i class="nav-icon fas fa-users"></i>
            <p>Users <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Data Users</p></a></li>
            <li class="nav-item"><a href="{{ route('users.create') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Tambah User</p></a></li>
          </ul>
        </li>
        @endif

        @if(auth()->user()->role === 'admin')
        <li class="nav-item menu-open">
          <a href="#" class="nav-link bg-warning">
            <i class="nav-icon fas fa-boxes"></i>
            <p>Data Inventory <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ route('inventory.category', 'Komputer') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Komputer</p></a></li>
            <li class="nav-item"><a href="{{ route('inventory.category', 'Monitor') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Monitor</p></a></li>
            <li class="nav-item"><a href="{{ route('inventory.category', 'Printer') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Printer</p></a></li>
            <li class="nav-item"><a href="{{ route('inventory.category', 'Perangkat Jaringan') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Perangkat Jaringan</p></a></li>
            <li class="nav-item"><a href="{{ route('inventory.category', 'Access Point') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Access Point</p></a></li>
            <li class="nav-item"><a href="{{ route('inventory.category', 'Switch') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Switch</p></a></li>
          </ul>
        </li>
        @endif

        @if(auth()->user()->role === 'admin')
        <!-- ================= Manage Categories ================= -->
        <li class="nav-item">
          <a href="{{ route('admin.manage-categories') }}" class="nav-link bg-success">
            <i class="nav-icon fas fa-list"></i>
            <p>Manage Categories</p>
          </a>
        </li>
        @endif

        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="nav-link bg-danger" style="background: none; border: none; color: inherit; cursor: pointer; width: 100%; text-align: left;">
              <i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p>
            </button>
          </form>
        </li>
      </ul>
    </nav>
  </div>
</aside>
