<div class="sidebar">
  <div class="sidebar-content">
    <div class="sidebar-header">
      <div class="small-logo pl-4">
        <img
          src="{{ asset('assets/images/LOGOfreshcut.svg') }}"
          alt=""
          style="height: auto; width: 80px"
        />
      </div>
      <h6 class="m-0" style="color: #000000; font-size: 25px; font-weight: 700">
        Fresh Cut
      </h6>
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
          <a href="/" class="w-100">
            <span style="margin-right: 8px"><i class="fas fa-tachometer-alt"></i></span>
            Dashboard
          </a>
        </li>

        <!-- Partner -->
        <li class="navLink {{ Request::is('partner') ? 'active' : '' }}">
          <a href="/partner" class="w-100">
            <span style="margin-right: 8px"><i class="fa-solid fa-users"></i></span>
            Partner
          </a>
        </li>

        <!-- User -->
        <li class="navLink {{ Request::is('users*') ? 'active' : '' }}">
          <a href="/users" class="w-100">
            <span style="margin-right: 8px"><i class="fa-solid fa-user"></i></span>
            User
          </a>
        </li>

        <!-- Rider -->
        <li class="navLink {{ Request::is('rider') ? 'active' : '' }}">
          <a href="/rider" class="w-100">
            <span style="margin-right: 8px"><i class="fa-solid fa-motorcycle"></i></span>
            Rider
          </a>
        </li>

        <!-- Product -->
        <div class="subNavLink">
          <li class="navLink {{ Request::is('category') || Request::is('addproduct') ? 'active' : '' }}">
            <span><i class="fa-solid fa-boxes-stacked"></i></span>
            <a href="javascript:void()">Product</a>
            <span class="chevron rounded"><i class="fa-solid fa-chevron-right"></i></span>
          </li>

          <!-- Sub Product Menu -->
          <div class="subNavLinkMenu show">
            <!-- Category -->
            <li class="navLink {{ Request::is('category') ? 'active' : '' }}">
              <a href="/category" class="w-100">
                <span style="margin-right: 8px"><i class="fa-solid fa-layer-group"></i></span>
                Category
              </a>
            </li>

            <!-- Add Product -->
            <li class="navLink {{ Request::is('addproduct') ? 'active' : '' }}">
              <a href="/addproduct" class="w-100">
                <span style="margin-right: 8px"><i class="fa-solid fa-cart-plus"></i></span>
                Add Product
              </a>
            </li>
          </div>

          <!-- Inventory -->
          <li class="navLink {{ Request::is('inventory') ? 'active' : '' }}">
            <a href="/inventory" class="w-100">
              <span style="margin-right: 8px"><i class="fa-solid fa-warehouse"></i></span>
              Inventory
            </a>
          </li>

          <!-- Order -->
          <li class="navLink {{ Request::is('order') ? 'active' : '' }}">
            <a href="/order" class="w-100">
              <span style="margin-right: 8px"><i class="fa-solid fa-dolly"></i></span>
              Order
            </a>
          </li>

          <!-- Transaction History -->
          <li class="navLink {{ Request::is('transaction') ? 'active' : '' }}">
            <a href="/transaction" class="w-100">
              <span style="margin-right: 8px"><i class="fa-solid fa-credit-card"></i></span>
              Transaction History
            </a>
          </li>

          <!-- Notification -->
          <li class="navLink {{ Request::is('notification') ? 'active' : '' }}">
            <a href="/notification" class="w-100">
              <span style="margin-right: 8px"><i class="fa-solid fa-bell"></i></span>
              Notification
            </a>
          </li>

          <!-- Admin Section -->
          <div class="subNavLink">
            <li class="navLink {{ Request::is('mangeadmin') || Request::is('role') ? 'active' : '' }}">
              <span><i class="fa-solid fa-user-tie"></i></span>
              <a href="javascript:void()">Admin</a>
              <span class="chevron"><i class="fa-solid fa-chevron-right"></i></span>
            </li>

            <div class="subNavLinkMenu">
              <!-- Manage Admin -->
              <li class="navLink {{ Request::is('mangeadmin') ? 'active' : '' }}">
                <a href="/mangeadmin" class="w-100">
                  <span style="margin-right: 8px"><i class="fa-solid fa-chart-diagram"></i></span>
                  Manage Admin
                </a>
              </li>

              <!-- Role -->
              <li class="navLink {{ Request::is('role') ? 'active' : '' }}">
                <a href="/role" class="w-100">
                  <span style="margin-right: 8px"><i class="fa-solid fa-id-card-clip"></i></span>
                  Role
                </a>
              </li>
            </div>

            <!-- Banner -->
            <li class="navLink {{ Request::is('banner') ? 'active' : '' }}">
              <a href="/banner" class="w-100">
                <span style="margin-right: 8px"><i class="fa-solid fa-tag"></i></span>
                Banner
              </a>
            </li>

            <!-- Offer -->
            <li class="navLink {{ Request::is('offer') ? 'active' : '' }}">
              <a href="/offer" class="w-100">
                <span style="margin-right: 8px"><i class="fa-solid fa-gift"></i></span>
                Offer
              </a>
            </li>

            <!-- Promo Code -->
            <li class="navLink {{ Request::is('promoCode') ? 'active' : '' }}">
              <a href="/promoCode" class="w-100">
                <span style="margin-right: 8px"><i class="fa-solid fa-gifts"></i></span>
                Promo Code
              </a>
            </li>

            <!-- Report -->
            <li class="navLink {{ Request::is('report') ? 'active' : '' }}">
              <a href="/report" class="w-100">
                <span style="margin-right: 8px"><i class="bi bi-clipboard-fill"></i></span>
                Report
              </a>
            </li>
          </div>
        </div>
      </ul>
    </div>
  </div>
</div>
