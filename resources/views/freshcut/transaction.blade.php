@extends('freshcut.include.master')
 @section('title','FreshCut Transaction')
  
    @section('content')
        
      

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
                      class="bi bi-receipt icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Transaction
                      </div>
                    </span>
                    <h2 class="mb-0">320</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Active Users -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-green"></div>
                    <i
                      class="bi bi-cash-stack icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Vendors Payout
                      </div>
                    </span>
                    <h2 class="mb-0">1,20,000</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Inactive Users -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-red"></div>
                    <i
                      class="bi bi-cash-stack icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Riders Payout
                      </div>
                    </span>
                    <h2 class="mb-0">80,000</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Total Admin -->
          <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm">
              <div
                class="card-body d-flex flex-column align-items-center text-center"
              >
                <div class="mb-2">
                  <div class="icon-container position-relative">
                    <div class="icon-bubble gradient-purple"></div>
                    <i
                      class="bi bi-check-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Successful Paymetns
                      </div>
                    </span>
                    <h2 class="mb-0">298</h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!--Search details-->
        <div
          class="d-flex row rounded bg-light justify-content-between"
          style="margin-bottom: 20px"
        >
          <div class="col-md-2">
            <input
              type="text"
              id="searchFilter"
              class="form-control form-control-sm rounded-pill"
              style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
              placeholder="Search"
            />
          </div>
          <div class="col-md-2">
            <input
              type="text"
              id="searchFilter"
              class="form-control form-control-sm rounded-pill"
              style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
              placeholder="Transaction ID"
            />
          </div>
          <div class="col-md-2">
            <select
              id="filterService"
              class="form-control form-control-sm rounded-pill"
              style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
            >
              <option value="">Status</option>
              <option value="active">Active</option>

              <option value="Deactive">Deactive</option>
            </select>
          </div>

          <div class="col-md-2">
            <input
              type="date"
              id="minDate"
              class="form-control form-control-sm rounded-pill"
              title="From Date"
              style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
            />
          </div>
          <div class="col-md-2">
            <input
              type="date"
              id="maxDate"
              class="form-control form-control-sm rounded-pill"
              title="To Date"
              style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
            />
          </div>
          <div class="col-md-1">
            <button
              type="reset"
              id="resetDateFilter"
              class="btn btn-primary btn-sm rounded-pill"
              style="color: var(-lightyellow)"
            >
              Reset
            </button>
          </div>
        </div>

        <!-- User Table -->
        <div class="rounded-3 border-0">
          <div class="card-body p-0">
            <div>
              <table class="table table-hover table-body align-middle mb-0" id = "dataTable">
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Date & Time</th>
                    <th>Accounts</th>
                    <th>Name</th>
                    <th>Transaction Type</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.9rem">
                  <tr>
                    <td>1</td>
                    <td>21-Jun-2025<br /><small>02:30 PM</small></td>
                    <td>
                      User Name <br />
                      <small class="text-muted"><b>ID:</b> 34852783</small>
                    </td>
                    <td>Ravi Kumar</td>
                    <td>Debit</td>
                    <td>Food Order Payment</td>
                    <td>₹250.00</td>
                    <td>UPI</td>
                    <td><span class="badge bg-success">Success</span></td>
                  </tr>

                  <tr>
                    <td>2</td>
                    <td>21-Jun-2025<br /><small>03:10 PM</small></td>
                    <td>
                      Rider <br />
                      <small class="text-muted"><b>ID:</b>589570398</small>
                    </td>
                    <td>Deepak Singh</td>
                    <td>Credit</td>
                    <td>Delivery Earnings</td>
                    <td>₹120.00</td>
                    <td>Wallet</td>
                    <td><span class="badge bg-success">Success</span></td>
                  </tr>

                  <tr>
                    <td>3</td>
                    <td>21-Jun-2025<br /><small>04:20 PM</small></td>
                    <td>
                      Partner <br />
                      <small class="text-muted"><b>ID:</b>11525558545</small>
                    </td>
                    <td>A2B Restaurant</td>
                    <td>Credit</td>
                    <td>Payout for Order #1234</td>
                    <td>₹1,450.00</td>
                    <td>Bank Transfer</td>
                    <td>
                      <span class="badge bg-warning text-dark">Pending</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
          <div class="text-muted">
            Page <strong>1</strong> of <strong>3</strong> — Showing
            <strong>1–6</strong> of <strong>6</strong> entries
          </div>
          <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1">
              <li class="page-item disabled">
                <a
                  class="page-link px-3 rounded-pill"
                  href="#"
                  aria-label="Previous"
                >
                  <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                </a>
              </li>
              <li class="page-item active">
                <a class="page-link px-3 rounded-pill" href="#">1</a>
              </li>
              <li class="page-item">
                <a class="page-link px-3 rounded-pill" href="#">2</a>
              </li>
              <li class="page-item">
                <a class="page-link px-3 rounded-pill" href="#">3</a>
              </li>
              <li class="page-item">
                <a
                  class="page-link px-3 rounded-pill"
                  href="#"
                  aria-label="Next"
                >
                  Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </main>

 @endsection
    
@section('scripts')

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Delete row functionality
        document.addEventListener("click", function (e) {
          if (e.target.closest(".delete-row")) {
            e.preventDefault();
            e.target.closest("tr").remove();
          }
        });

        // Print button functionality
        document
          .getElementById("printButton")
          .addEventListener("click", function () {
            window.print();
          });

        // Export buttons (placeholder functionality)
        document
          .getElementById("exportExcel")
          .addEventListener("click", function () {
            alert("Export to Excel functionality would go here");
          });

        document
          .getElementById("exportPdf")
          .addEventListener("click", function () {
            alert("Export to PDF functionality would go here");
          });

        // Reset button functionality
        document
          .getElementById("resetDateFilter")
          .addEventListener("click", function () {
            document.getElementById("minDate").value = "";
            document.getElementById("maxDate").value = "";
            document.getElementById("filterService").value = "";
            document.getElementById("searchFilter1").value = "";
            document.getElementById("searchFilter2").value = "";
          });
      });
    </script>
 @endsection