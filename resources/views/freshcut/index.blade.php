@extends('freshcut.include.master')
 @section('title','FreshCut Dashboard')
  
    @section('content')

        <div class="container-fluid">
          <a class="navbar-brand fw-bold" href="#"
            >Welcome <span class="text-warning">!</span></a
          >
          <div class="d-flex ms-auto" id="hoverDropdown">
            <div class="dropdown">
              <div
                class="d-flex align-items-center gap-2 p-1"
                type="button"
                id="userDropdown"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <div class="online">
                  <img
                    src="./assets/images/profile-pic.png"
                    alt="Admin"
                    class="rounded-circle"
                    width="40"
                    height="40"
                  />
                </div>
              </div>
              <ul
                class="dropdown-menu dropdown-menu-end"
                aria-labelledby="userDropdown"
                style="min-width: 250px"
              >
                <li class="d-flex align-items-center gap-2 px-3 py-2">
                  <img
                    src="./assets/images/profile-pic.png"
                    alt="Admin"
                    class="rounded-circle"
                    width="35"
                    height="35"
                  />
                  <div>
                    <h6 class="mb-0">Adil Hussain</h6>
                    <small class="text-muted">adil@example.com</small>
                  </div>
                </li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                  <span class="dropdown-item-text text-muted small"
                    >adil@example.com</span
                  >
                </li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                  <a class="dropdown-item" href="#"
                    ><i class="bi bi-gear me-2"></i>Settings</a
                  >
                </li>
                <li>
  <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="bi bi-box-arrow-right me-2"></i>Logout
  </a>

  <form id="logout-form" action="/logout" method="POST" style="display: none;">
    @csrf
  </form>
</li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <!--main-section-->
      <div class="p-4">
        <!-- Header Section -->

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
          <!-- Total Users -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-purple"></div>
                    <i
                      class="bi bi-people icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">Sub Admin</div>
                    </span>
                    <h2 class="mb-0">6</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Total Users -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-green"></div>
                    <i
                      class="fa-solid fa-users icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">Total Users</div>
                    </span>
                    <h2 class="mb-0">6</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Total Partners -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-red"></div>
                    <i
                      class="fa-solid fa-users icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Partners
                      </div>
                    </span>
                    <h2 class="mb-0">0</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Total Riders -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-orange"></div>
                    <i
                      class="fa-solid fa-motorcycle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Riders
                      </div>
                    </span>
                    <h2 class="mb-0">5</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!--Revenue Card-->
        <div class="my-4">
          <div class="row g-4">
            <!-- Revenue Card -->
            <div class="col-lg-8">
              <div class="card p-4">
                <h5 class="mb-3">Revenue</h5>
                <h6 class="mb-3">
                  Total Profit <span class="text-primary">$10,840</span>
                </h6>
                <canvas id="revenueChart" height="135"></canvas>
                <div class="mt-3 d-flex gap-4">
                  <div><span class="legend-dot bg-primary"></span> Income</div>
                  <div><span class="legend-dot bg-danger"></span> Expenses</div>
                </div>
              </div>
            </div>

            <!-- Sales By Category -->
            <div class="col-lg-4">
              <div class="card p-4 text-center">
                <h5 class="mb-3">Sales By Category</h5>
                <div class="col-6 mx-auto">
                  <canvas id="categoryChart" height="150"></canvas>
                </div>
                <h6
                  class="mt-3"
                  style="position: absolute; top: 36%; left: 41%"
                >
                  Total<br /><span class="fw-bold fs-3">1992</span>
                </h6>
                <div class="d-flex justify-content-around mt-3">
                  <div><span class="legend-dot bg-warning"></span> Apparel</div>
                  <div>
                    <span
                      class="legend-dot bg-purple"
                      style="background-color: purple"
                    ></span>
                    Sports
                  </div>
                  <div><span class="legend-dot bg-danger"></span> Others</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- User Table -->
        <div class="mt-4">
          <div class="row">
            <!-- Transaction List -->
            <div class="col-md-4">
              <div class="card p-4 shadow-sm">
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <h5 class="mb-0">Transactions</h5>
                  <i class="fas fa-ellipsis-v"></i>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar bg-success bg-opacity-10 text-success">
                      SP
                    </div>
                    <div>
                      <div>Shaun Park</div>
                      <div class="text-small">10 Jan 1:00PM</div>
                    </div>
                  </div>
                  <div class="text-success fw-semibold">+ $36.11</div>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar bg-warning bg-opacity-10 text-warning">
                      <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                      <div>Cash withdrawal</div>
                      <div class="text-small">04 Jan 1:00PM</div>
                    </div>
                  </div>
                  <div class="text-danger fw-semibold">- $16.44</div>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar bg-danger bg-opacity-10 text-danger">
                      <i class="fas fa-user"></i>
                    </div>
                    <div>
                      <div>Amy Diaz</div>
                      <div class="text-small">10 Jan 1:00PM</div>
                    </div>
                  </div>
                  <div class="text-success fw-semibold">+ $66.44</div>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div
                      class="avatar bg-purple bg-opacity-10 text-purple"
                      style="background-color: #e8d9ff; color: #7e3ff2"
                    >
                      N
                    </div>
                    <div>
                      <div>Netflix</div>
                      <div class="text-small">04 Jan 1:00PM</div>
                    </div>
                  </div>
                  <div class="text-danger fw-semibold">- $32.00</div>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar bg-info bg-opacity-10 text-info">DA</div>
                    <div>
                      <div>Daisy Anderson</div>
                      <div class="text-small">10 Jan 1:00PM</div>
                    </div>
                  </div>
                  <div class="text-success fw-semibold">+ $10.08</div>
                </div>
              </div>
            </div>

            <!--Inventory section-->
            <div class="col-md-4">
              <div class="card p-4 shadow-sm">
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <h5 class="mb-0">Feast Inventory</h5>
                  <i class="fas fa-ellipsis-v"></i>
                </div>

                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="">
                      <img
                        src="./assets/images/img5.jpg"
                        class="avatar me-3 doctor-img"
                        alt="food"
                      />
                    </div>
                    <div>
                      <div>Boneless Chicken</div>
                      <div class="text-small">ingredients</div>
                    </div>
                  </div>
                  <div class="text-end">
                    <div class="status-available">Available</div>
                    <br />
                  </div>
                </div>
                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="">
                      <img
                        src="./assets/images/img1.jpg"
                        class="avatar me-3 doctor-img"
                        alt="Doctor"
                      />
                    </div>
                    <div>
                      <div>Boneless Chicken</div>
                      <div class="text-small">ingredients</div>
                    </div>
                  </div>
                  <div class="text-end">
                    <div class="status-unavailable">Unavailable</div>
                  </div>
                </div>
                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="">
                      <img
                        src="./assets/images/img1.jpg"
                        class="avatar me-3 doctor-img"
                        alt="Doctor"
                      />
                    </div>
                    <div>
                      <div>Boneless Chicken</div>
                      <div class="text-small">ingredients</div>
                    </div>
                  </div>
                  <div class="text-end">
                    <div class="status-available">Available</div>
                    <br />
                  </div>
                </div>
                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="">
                      <img
                        src="./assets/images/img1.jpg"
                        class="avatar me-3 doctor-img"
                        alt="Doctor"
                      />
                    </div>
                    <div>
                      <div>Boneless Chicken</div>
                      <div class="text-small">ingredients</div>
                    </div>
                  </div>
                  <div class="text-end">
                    <div class="status-unavailable">Unavailable</div>
                  </div>
                </div>
                <div class="transaction-item">
                  <div class="d-flex align-items-center gap-3">
                    <div class="">
                      <img
                        src="./assets/images/img1.jpg"
                        class="avatar me-3 doctor-img"
                        alt="Doctor"
                      />
                    </div>
                    <div>
                      <div>Boneless Chicken</div>
                      <div class="text-small">ingredients</div>
                    </div>
                  </div>
                  <div class="text-end">
                    <div class="status-available">Available</div>
                    <br />
                  </div>
                </div>
              </div>
            </div>

            <!-- Report Section -->
            <div class="col-md-4">
              <div class="card p-4 shadow-sm">
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <h5 class="mb-0">Feast Inventory</h5>
                  <i class="fas fa-ellipsis-v"></i>
                </div>

                <!-- Income -->
                <div class="d-flex align-items-center mb-4">
                  <div class="icon-circle bg-primary me-3">
                    <i class="bi bi-wallet2"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                      <span class="summary-label">Income</span>
                      <span class="summary-value">$92,600</span>
                    </div>
                    <div class="progress mt-2">
                      <div
                        class="progress-bar progress-income"
                        data-width="100%"
                      ></div>
                    </div>
                  </div>
                </div>

                <!-- Profit -->
                <div class="d-flex align-items-center mb-4">
                  <div class="icon-circle bg-success me-3">
                    <i class="bi bi-tag"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                      <span class="summary-label">Profit</span>
                      <span class="summary-value">$37,515</span>
                    </div>
                    <div class="progress mt-2">
                      <div
                        class="progress-bar progress-profit"
                        data-width="40%"
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- Profit -->
                <div class="d-flex align-items-center mb-4">
                  <div class="icon-circle bg-success me-3">
                    <i class="bi bi-tag"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                      <span class="summary-label">Profit</span>
                      <span class="summary-value">$37,515</span>
                    </div>
                    <div class="progress mt-2">
                      <div
                        class="progress-bar progress-profit"
                        data-width="40%"
                      ></div>
                    </div>
                  </div>
                </div>

                <!-- Expenses -->
                <div class="d-flex align-items-center mb-2">
                  <div class="icon-circle bg-warning me-3">
                    <i class="bi bi-credit-card-2-front"></i>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                      <span class="summary-label">Expenses</span>
                      <span class="summary-value">$55,085</span>
                    </div>
                    <div class="progress mt-2">
                      <div
                        class="progress-bar progress-expense"
                        data-width="60%"
                      ></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-4">
          <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-md-6">
              <div class="card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title mb-3">Recent Orders</h5>
                  <div class="table-responsive">
                    <table class="table align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>Customer</th>
                          <th>Product</th>
                          <th>Invoice</th>
                          <th>Price</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <img
                              src="https://randomuser.me/api/portraits/women/1.jpg"
                              class="table-avatar me-2"
                            />
                            Luke Ivory
                          </td>
                          <td class="text-primary">Boneless Chicken</td>
                          <td>#46894</td>
                          <td>$56.07</td>
                          <td><span class="badge bg-success">Paid</span></td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="https://randomuser.me/api/portraits/men/2.jpg"
                              class="table-avatar me-2"
                            />
                            Andy King
                          </td>
                          <td class="text-info">Boneless Chicken</td>
                          <td>#76894</td>
                          <td>$126.04</td>
                          <td>
                            <span class="badge bg-purple text-white"
                              >Shipped</span
                            >
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="https://randomuser.me/api/portraits/women/3.jpg"
                              class="table-avatar me-2"
                            />
                            Laurie Fox
                          </td>
                          <td class="text-warning">Boneless Chicken</td>
                          <td>#66894</td>
                          <td>$56.07</td>
                          <td><span class="badge bg-success">Paid</span></td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="https://randomuser.me/api/portraits/men/4.jpg"
                              class="table-avatar me-2"
                            />
                            Ryan Collins
                          </td>
                          <td class="text-danger">Boneless Chicken</td>
                          <td>#75844</td>
                          <td>$110.00</td>
                          <td>
                            <span class="badge bg-purple text-white"
                              >Shipped</span
                            >
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="https://randomuser.me/api/portraits/women/5.jpg"
                              class="table-avatar me-2"
                            />
                            Irene Collins
                          </td>
                          <td class="text-primary">Boneless Chicken</td>
                          <td>#46894</td>
                          <td>$56.07</td>
                          <td><span class="badge bg-success">Paid</span></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-md-6">
              <div class="card shadow-sm">
                <div class="card-body">
                  <h5 class="card-title mb-3">Top Selling Product</h5>
                  <div class="table-responsive">
                    <table class="table align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>Product</th>
                          <th>Price</th>
                          <th>Discount</th>
                          <th>Sold</th>
                          <th>Source</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <img
                              src="./assets/images/img1.jpg"
                              class="table-avatar me-2"
                            />
                            Chicken<br /><small class="text-primary"
                              >Food</small
                            >
                          </td>
                          <td>$168.09</td>
                          <td>$60.09</td>
                          <td>170</td>
                          <td class="text-danger">
                            <i class="bi bi-box-arrow-up-right"></i> Direct
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="./assets/images/img2.jpg"
                              class="table-avatar me-2"
                            />
                            Bonal Chicken <br /><small class="text-success"
                              >Food</small
                            >
                          </td>
                          <td>$126.04</td>
                          <td>$47.09</td>
                          <td>130</td>
                          <td class="text-success">
                            <i class="bi bi-box-arrow-up-right"></i> Google
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="./assets/images/img3.jpg"
                              class="table-avatar me-2"
                            />
                            Fried Chicken <br /><small class="text-danger"
                              >Food</small
                            >
                          </td>
                          <td>$56.07</td>
                          <td>$20.00</td>
                          <td>66</td>
                          <td class="text-warning">
                            <i class="bi bi-box-arrow-up-right"></i> Fresh Cut
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="./assets/images/img4.jpg"
                              class="table-avatar me-2"
                            />
                            Boneless Chicken <br /><small class="text-primary"
                              >Food</small
                            >
                          </td>
                          <td>$110.00</td>
                          <td>$33.00</td>
                          <td>35</td>
                          <td class="text-primary">
                            <i class="bi bi-box-arrow-up-right"></i> Fresh Cut
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <img
                              src="./assets/images/img5.jpg"
                              class="table-avatar me-2"
                            />
                            Chicken leg peice <br /><small class="text-primary"
                              >Food</small
                            >
                          </td>
                          <td>$56.07</td>
                          <td>$26.04</td>
                          <td>30</td>
                          <td class="text-info">
                            <i class="bi bi-box-arrow-up-right"></i> Fresh Cut
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <footer></footer>

    <!-- Chart.js Scripts -->
    @endsection
    
@section('scripts')
    <script>
      // Revenue Chart
      const ctx1 = document.getElementById("revenueChart").getContext("2d");
      new Chart(ctx1, {
        type: "line",
        data: {
          labels: [
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec",
          ],
          datasets: [
            {
              label: "Income",
              data: [
                16700, 16700, 15500, 17600, 15800, 17000, 19000, 16000, 15000,
                16900, 13900, 16800,
              ],
              borderColor: "blue",
              fill: true,
              tension: 0.4,
              backgroundColor: "rgba(0, 123, 255, 0.05)",
              pointBackgroundColor: "blue",
            },
            {
              label: "Expenses",
              data: [
                16500, 17400, 16300, 17100, 15900, 19500, 16000, 16800, 16000,
                18900, 18500, 19000,
              ],
              borderColor: "red",
              fill: true,
              tension: 0.4,
              backgroundColor: "rgba(255, 0, 0, 0.05)",
              pointBackgroundColor: "red",
            },
          ],
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
          },
          scales: {
            y: {
              beginAtZero: false,
              min: 13000,
              max: 20000,
              ticks: {
                callback: (value) => value / 1000 + "K",
              },
            },
          },
        },
      });

      // Category Chart
      const ctx2 = document.getElementById("categoryChart").getContext("2d");
      new Chart(ctx2, {
        type: "doughnut",
        data: {
          labels: ["Apparel", "Sports", "Others"],
          datasets: [
            {
              data: [1100, 700, 192],
              backgroundColor: ["#f0ad4e", "purple", "#dc3545"],
              borderWidth: 2,
              cutout: "75%",
            },
          ],
        },
        options: {
          plugins: {
            legend: { display: false },
          },
        },
      });
    </script>
    

    <script>
      // Placeholder Dynamic data generators
      function getPatientData(date) {
        return {
          labels: [
            "4 jul",
            "5 jul",
            "6 jul",
            "7 jul",
            "8 jul",
            "9 jul",
            "10 jul",
            "11 jul",
          ],
          child: Array.from({ length: 8 }, () =>
            Math.floor(Math.random() * 100 + 50)
          ),
          adult: Array.from({ length: 8 }, () =>
            Math.floor(Math.random() * 100 + 60)
          ),
          elderly: Array.from({ length: 8 }, () =>
            Math.floor(Math.random() * 40 + 10)
          ),
        };
      }

      // Revenue Chart (Line)
      new Chart(document.getElementById("revenueChart"), {
        type: "line",
        data: {
          labels: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
          datasets: [
            {
              label: "Income",
              data: [900, 1000, 950, 1495, 850, 1300, 1200],
              borderColor: "#0d1b2a",
              backgroundColor: "transparent",
              tension: 0.4,
            },
            {
              label: "Expense",
              data: [500, 450, 600, 550, 480, 400, 550],
              borderColor: "#D95252",
              backfroundColor: "transparent",
              tension: 0.4,
            },
          ],
        },

        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
          },
          scales: {
            y: { beginAtZero: true },
          },
        },
      });

      // Initialize Patient Chart
      const patientCtx = document
        .getElementById("patientChart")
        .getContext("2d");
      let patientChart;

      function updatePatientChart(date) {
        const data = getPatientData(date);
        const chartData = {
          labels: data.labels,
          datasets: [
            { label: "Child", data: data.child, backgroundColor: "#0d1b2a" },
            { label: "Adult", data: data.adult, backgroundColor: "#D95252" },
            {
              label: "Elderly",
              data: data.elderly,
              backgroundColor: "#FFB9B9",
            },
          ],
        };

        if (patientChart) {
          patientChart.data = chartData;
          patientChart.update();
        } else {
          patientChart = new Chart(patientCtx, {
            type: "bar",
            data: chartData,
            options: {
              responsive: true,
              plugins: { legend: { display: false } },
              scales: { y: { beginAtZero: true } },
            },
          });
        }
      }
      // Initial load
      updatePatientChart(new Date());
      // updateRevenueChart('week');

      // Events
      document.getElementById("patientDate").addEventListener("change", (e) => {
        updatePatientChart(e.target.value);
      });
    </script>

    <!-- Hover Script -->
    <script>
      const dropdown = document.getElementById("hoverDropdown");
      const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
      const bsDropdown = new bootstrap.Dropdown(toggle);

      dropdown.addEventListener("mouseenter", () => {
        bsDropdown.show();
      });

      dropdown.addEventListener("mouseleave", () => {
        bsDropdown.hide();
      });
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const bars = document.querySelectorAll(".progress-bar");

        bars.forEach((bar) => {
          const target = bar.getAttribute("data-width"); // Read target width from attribute
          bar.style.width = "0%";
          bar.style.transition = "width 1s ease-in-out";

          // Animate after rendering
          requestAnimationFrame(() => {
            bar.style.width = target;
          }, 2000);
        });
      });
  </script>
@endsection
