<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      @if (Auth::user()->role == 'admin')
        {{-- MENU UNTUK ADMIN --}}
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? '' : 'collapsed' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
          </a>
        </li>

        <li class="nav-heading">Manajemen</li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? '' : 'collapsed' }}" href="{{ route('admin.pelanggan.index') }}">
            <i class="bi bi-people"></i>
            <span>Data Pelanggan</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.tagihan.*') ? '' : 'collapsed' }}" href="{{ route('admin.tagihan.index') }}">
            <i class="bi bi-receipt"></i>
            <span>Data Tagihan</span>
          </a>
        </li>
        
        {{-- MENU BARU UNTUK MANAJEMEN DAYA --}}
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.daya.*') ? '' : 'collapsed' }}" href="{{ route('admin.daya.index') }}">
            <i class="bi bi-lightning-charge"></i>
            <span>Daya & Tarif</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? '' : 'collapsed' }}" href="{{ route('admin.laporan.index') }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Laporan</span>
          </a>
        </li>

      @else
        {{-- MENU UNTUK PELANGGAN --}}
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? '' : 'collapsed' }}" href="{{ route('pelanggan.dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard Saya</span>
          </a>
        </li>
      @endif
    </ul>
</aside>
