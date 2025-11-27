<aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Admin</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{route('dashboard')}}" aria-expanded="false">
                                <i class="mdi mdi-gauge"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="mdi mdi-tune"></i>
                                <span class="hide-menu">Kelola Data </span>
                            </a>
                            <ul aria-expanded="false" class="collapse  first-level">

                                <li class="sidebar-item">
                                    <a href="{{route('barang.index')}}" class="sidebar-link">
                                        <i class="fa-solid fa-house-laptop"></i>
                                        <span class="hide-menu"> Barang </span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a href="{{route('kamin.index')}}" class="sidebar-link">
                                        <i class="fa-solid fa-cash-register"></i>
                                        <span class="hide-menu"> Kasir </span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a href="{{route('pelanggan.index')}}" class="sidebar-link">
                                        <i class="fa-solid fa-users-line"></i>
                                        <span class="hide-menu"> Pelanggan </span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a href="{{route('diskon.index')}}" class="sidebar-link">
                                        <i class="fa-solid fa-tags"></i>
                                        <span class="hide-menu"> Voucher </span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a href="{{route('transaksi.index')}}" class="sidebar-link">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span class="hide-menu"> Transaksi </span>
                                    </a>
                                </li>

                            </ul>
                        </li>
                        <li class="nav-small-cap">
                            <i class="mdi mdi-dots-horizontal"></i>
                            <span class="hide-menu">Setting</span>
                        </li>
                        <li class="sidebar-item">
                            <a id="logout-btn" href="{{ route('actionLogout') }}" class="sidebar-link waves-effect waves-dark sidebar-link">
                                <i class="fas fa-power-off"></i>
                                <span class="hide-menu">Logout</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
