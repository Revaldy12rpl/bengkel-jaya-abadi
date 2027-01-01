<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}" class="waves-effect">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if(Auth::user()->role === \App\Models\User::ROLE_KASIR)
                    <li>
                        <a href="{{ route('customer.all') }}" class="waves-effect">
                            <i class="ri-user-3-line"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('vehicle.all') }}" class="waves-effect">
                            <i class="ri-motorbike-line"></i>
                            <span>Kendaraan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('work-order.all') }}" class="waves-effect">
                            <i class="ri-file-list-3-line"></i>
                            <span>Work Order</span>
                        </a>
                    </li>

                    <li class="nav-item">
    <a class="nav-link" href="{{ route('stock-movements.index') }}">
        <i class="ri-swap-line"></i>
        <span>Mutasi Stok</span>
    </a>
</li>


                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-money-dollar-circle-line"></i>
                            <span>Pembayaran</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-history-line"></i>
                            <span>Riwayat Servis</span>
                        </a>
                    </li>
                @elseif(Auth::user()->role === \App\Models\User::ROLE_MEKANIK)
                    <li>
                        <a href="{{ route('work-order.all') }}" class="waves-effect">
                            <i class="ri-file-list-3-line"></i>
                            <span>Work Order Saya</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-history-line"></i>
                            <span>Riwayat Servis</span>
                        </a>
                    </li>
                @elseif(Auth::user()->role === \App\Models\User::ROLE_KEPALA_BENGKEL)
                    <li>
                        <a href="{{ route('customer.all') }}" class="waves-effect">
                            <i class="ri-user-3-line"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('vehicle.all') }}" class="waves-effect">
                            <i class="ri-motorbike-line"></i>
                            <span>Kendaraan</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-tools-line"></i>
                            <span>Master Jasa</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-user-settings-line"></i>
                            <span>Mekanik</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('work-order.all') }}" class="waves-effect">
                            <i class="ri-file-list-3-line"></i>
                            <span>Work Order</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-bar-chart-line"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="waves-effect disabled" aria-disabled="true">
                            <i class="ri-history-line"></i>
                            <span>Riwayat Servis</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
