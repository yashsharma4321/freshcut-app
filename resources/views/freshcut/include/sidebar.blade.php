@php
    $isSuperAdmin = auth()->user()->role === 'super admin';
    $userPermissions = session('user_permissions', []);
@endphp

<script>
    const userPermissions = @json($userPermissions);
</script>

<div class="sidebar">
    <div class="sidebar-content">
        <div class="sidebar-header">

            
            <div class="small-logo pl-4">
                <img src="{{ asset('assets/images/LOGOfreshcut.svg') }}" alt=""
                    style="height: auto; width: 80px" />
            </div>
            <h6 class="m-0" style="color: #000000; font-size: 25px; font-weight: 700">Fresh Cut</h6>
        </div>

        <div class="sidebar-title">
            <div class="d-flex align-items-center gap-1">
                <p>Platform</p>
                <span style="height: 1px; width: 100%; background-color: gray"></span>
            </div>
        </div>

        <div class="sidebar-link">
            <ul style="height: calc(100% - 60px); overflow-y: auto; scrollbar-width: none;">
                <!-- Dashboard -->
                <li class="navLink {{ Request::is('index') ? 'active' : '' }}">
                    <a href="{{ route('home')}}" class="w-100">
                        <span style="margin-right: 8px"><i class="fas fa-tachometer-alt"></i></span>
                        Dashboard
                    </a>
                </li>

                @if ($isSuperAdmin || in_array('partner', $userPermissions))
                    <li class="navLink {{ Request::is('partner') ? 'active' : '' }}">
                        <a href="{{'partner'}}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-users"></i></span>
                            Partner
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('users', $userPermissions))
                    <li class="navLink {{ Request::is('users*') ? 'active' : '' }}">
                        <a href="{{ route('user') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-user"></i></span>
                            User
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('rider', $userPermissions))
                    <li class="navLink {{ Request::is('rider') ? 'active' : '' }}">
                        <a href="{{ route('rider') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-motorcycle"></i></span>
                            Rider
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('category', $userPermissions) || in_array('addproduct', $userPermissions))
                    <div class="subNavLink">
                        <li class="navLink {{ Request::is('category') || Request::is('addproduct') ? 'active' : '' }}">
                            <span><i class="fa-solid fa-boxes-stacked"></i></span>
                            <a href="javascript:void()">Product</a>
                            <span class="chevron rounded"><i class="fa-solid fa-chevron-right"></i></span>
                        </li>

                        <div class="subNavLinkMenu show">
                            @if ($isSuperAdmin || in_array('category', $userPermissions))
                                <li class="navLink {{ Request::is('category') ? 'active' : '' }}">
                                    <a href="{{ route('categories') }}" class="w-100">
                                        <span style="margin-right: 8px"><i class="fa-solid fa-layer-group"></i></span>
                                        Category
                                    </a>
                                </li>
                            @endif

                            @if ($isSuperAdmin || in_array('addProduct', $userPermissions))
                                <li class="navLink {{ Request::is('addproduct') ? 'active' : '' }}">
                                    <a href="{{ route('addproduct') }}" class="w-100">
                                        <span style="margin-right: 8px"><i class="fa-solid fa-cart-plus"></i></span>
                                        Add Product
                                    </a>
                                </li>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($isSuperAdmin || in_array('inventory', $userPermissions))
                    <li class="navLink {{ Request::is('inventory') ? 'active' : '' }}">
                        <a href="{{ route('inventory') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-warehouse"></i></span>
                            Inventory
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('order', $userPermissions))
                    <li class="navLink {{ Request::is('order') ? 'active' : '' }}">
                        <a href="{{ route('order') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-dolly"></i></span>
                            Order
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('transaction', $userPermissions))
                    <li class="navLink {{ Request::is('transaction') ? 'active' : '' }}">
                        <a href="{{ route('transaction') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-credit-card"></i></span>
                            Transaction History
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('notification', $userPermissions))
                    <li class="navLink {{ Request::is('notification') ? 'active' : '' }}">
                        <a href="{{ route('notification') }}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-bell"></i></span>
                            Notification
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('mangeadmin', $userPermissions) || in_array('role', $userPermissions))
                    <div class="subNavLink">
                        <li class="navLink {{ Request::is('mangeadmin') || Request::is('role') ? 'active' : '' }}">
                            <span><i class="fa-solid fa-user-tie"></i></span>
                            <a href="javascript:void()">Admin</a>
                            <span class="chevron"><i class="fa-solid fa-chevron-right"></i></span>
                        </li>

                        <div class="subNavLinkMenu">
                            @if ($isSuperAdmin || in_array('mangeadmin', $userPermissions))
                                <li class="navLink {{ Request::is('mangeadmin') ? 'active' : '' }}">
                                    <a href="{{ route('manageradmin') }}" class="w-100">
                                        <span style="margin-right: 8px"><i class="fa-solid fa-chart-diagram"></i></span>
                                        Manage Admin
                                    </a>
                                </li>
                            @endif

                            @if ($isSuperAdmin || in_array('role', $userPermissions))
                                <li class="navLink {{ Request::is('role') ? 'active' : '' }}">
                                    <a href="{{route('roles')}}" class="w-100">
                                        <span style="margin-right: 8px"><i class="fa-solid fa-id-card-clip"></i></span>
                                        Role
                                    </a>
                                </li>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($isSuperAdmin || in_array('banner', $userPermissions))
                    <li class="navLink {{ Request::is('banner') ? 'active' : '' }}">
                        <a href="{{route('banners')}}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-tag"></i></span>
                            Banner
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('offer', $userPermissions))
                    <li class="navLink {{ Request::is('offer') ? 'active' : '' }}">
                        <a href="{{route('offer')}}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-gift"></i></span>
                            Offer
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('promoCode', $userPermissions))
                    <li class="navLink {{ Request::is('promoCode') ? 'active' : '' }}">
                        <a href="{{route('promoCode')}}" class="w-100">
                            <span style="margin-right: 8px"><i class="fa-solid fa-gifts"></i></span>
                            Promo Code
                        </a>
                    </li>
                @endif

                @if ($isSuperAdmin || in_array('report', $userPermissions))
                    <li class="navLink {{ Request::is('report') ? 'active' : '' }}">
                        <a href="{{route('report')}}" class="w-100">
                            <span style="margin-right: 8px"><i class="bi bi-clipboard-fill"></i></span>
                            Report
                        </a>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</div>
