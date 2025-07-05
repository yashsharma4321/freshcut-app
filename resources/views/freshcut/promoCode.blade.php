@extends('freshcut.include.master')
 @section('title','FreshCut Promocode')
  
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
                      class="bi bi-people icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Orders
                      </div>
                    </span>
                    <h2 class="mb-0">6</h2>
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
                      class="bi bi-person-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Active Partners
                      </div>
                    </span>
                    <h2 class="mb-0">6</h2>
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
                      class="bi bi-person-x icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Inactive Partners
                      </div>
                    </span>
                    <h2 class="mb-0">0</h2>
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
                      class="bi bi-person-gear icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">Total Admin</div>
                    </span>
                    <h2 class="mb-0">5</h2>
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
              placeholder="Category"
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
          <div class="col-md-2">
            <div class="d-flex gap-3 justify-content-end">
              <button
                type="reset"
                id="resetDateFilter"
                class="btn btn-primary btn-sm rounded-pill"
                style="color: var(-lightyellow)"
              >
                Reset
              </button>
              <button
                class="btn btn-warning btn-sm rounded-pill"
                data-bs-toggle="modal"
                data-bs-target="#addPromoCodeModal"
              >
                +Add
              </button>
            </div>
          </div>
        </div>

        <!-- User Table -->
        <div class="rounded-3 border-0">
          <div class="card-body p-0">
            <div>
              <table class="table table-hover table-body align-middle mb-0">
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Promo Code</th>
                    <th>Title / Description</th>
                    <th>Discount Type</th>
                    <th>Discount Value</th>
                    <th>Valid From</th>
                    <th>Valid To</th>
                    <th>Usage Limit</th>
                    <th>Used Count</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.9rem">
                  <tr class=""></tr>
                  <tr>
                    <td>1</td>
                    <td><strong>SAVE50</strong></td>
                    <td>Flat ₹50 off on orders > ₹299</td>
                    <td>Flat</td>
                    <td>₹50</td>
                    <td>01-Jun-2025</td>
                    <td>30-Jun-2025</td>
                    <td>500</td>
                    <td>312</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td class="text-end pe-4">
                      <div class="dropdown">
                        <button
                          class="btn btn-action"
                          type="button"
                          data-bs-toggle="dropdown"
                          aria-expanded="false"
                        >
                          <i class="fas fa-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <!-- <li>
                            <a
                              class="dropdown-item"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                            >
                              <i class="fas fa-eye me-2"></i> View
                            </a>
                          </li> -->
                          <li>
                            <a
                              class="dropdown-item toggle-status text-success"
                              href="#"
                              data-id="123"
                            >
                              <i class="bi bi-play-circle me-2"></i>Activate
                            </a>
                          </li>
                          <li>
                            <a
                              class="dropdown-item text-danger"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#deleteModal"
                            >
                              <i class="fas fa-trash-alt me-2"></i> Delete
                            </a>
                          </li>
                        </ul>
                      </div>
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
    <!-- Add New Role  -->

    <!-- View Modal -->
    <!-- <div
      class="modal fade"
      id="viewModal"
      tabindex="-1"
      aria-labelledby="promoModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="promoModalLabel">Promo Code: SAVE50</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body text-start">
            <p><strong>Title:</strong> Flat ₹50 off on orders above ₹299</p>
            <p><strong>Discount Type:</strong> Flat</p>
            <p><strong>Discount Value:</strong> ₹50</p>
            <p><strong>Valid From:</strong> 01-Jun-2025</p>
            <p><strong>Valid To:</strong> 30-Jun-2025</p>
            <p><strong>Usage Limit:</strong> 500</p>
            <p><strong>Used Count:</strong> 312</p>
            <p>
              <strong>Status:</strong>
              <span class="badge bg-success">Active</span>
            </p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </div>
      </div>
    </div> -->

    <!-- Delete Modal -->
    <div
      class="modal fade"
      id="deleteModal"
      tabindex="-1"
      aria-labelledby="deleteModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">
              Delete Notification
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete this notification?</p>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Cancel
            </button>
            <button type="button" class="btn btn-danger">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Promo Code Modal -->
    <div
      class="modal fade"
      id="addPromoCodeModal"
      tabindex="-1"
      aria-labelledby="addPromoCodeModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg">
        <div class="modal-content shadow">
          <div class="modal-header text-dark">
            <h5 class="modal-title" id="addPromoCodeModalLabel">
              Add Promo Code
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <form id="promoCodeForm">
            <div class="modal-body">
              <div class="mb-3">
                <label for="promoCode" class="form-label">Promo Code</label>
                <input
                  type="text"
                  class="form-control"
                  id="promoCode"
                  name="promoCode"
                  placeholder="e.g., SAVE20"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="promoTitle" class="form-label"
                  >Title / Description</label
                >
                <textarea
                  class="form-control"
                  id="promoTitle"
                  name="promoTitle"
                  rows="2"
                  placeholder="Short description of the promo"
                  required
                ></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="discountType" class="form-label"
                    >Discount Type</label
                  >
                  <select
                    class="form-select"
                    id="discountType"
                    name="discountType"
                    required
                  >
                    <option value="" selected disabled>Select Type</option>
                    <option value="Flat">Flat</option>
                    <option value="Percentage">Percentage</option>
                  </select>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="discountValue" class="form-label"
                    >Discount Value</label
                  >
                  <input
                    type="text"
                    class="form-control"
                    id="discountValue"
                    name="discountValue"
                    placeholder="e.g., 20% or ₹100"
                    required
                  />
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="validFrom" class="form-label">Valid From</label>
                  <input
                    type="date"
                    class="form-control"
                    id="validFrom"
                    name="validFrom"
                    required
                  />
                </div>

                <div class="col-md-6 mb-3">
                  <label for="validTo" class="form-label">Valid To</label>
                  <input
                    type="date"
                    class="form-control"
                    id="validTo"
                    name="validTo"
                    required
                  />
                </div>
              </div>

              <div class="mb-3">
                <label for="usageLimit" class="form-label">Usage Limit</label>
                <input
                  type="number"
                  class="form-control"
                  id="usageLimit"
                  name="usageLimit"
                  min="1"
                  placeholder="Enter max number of uses"
                  required
                />
              </div>
            </div>

            <div class="modal-footer">
              <button type="reset" class="btn btn-secondary">Reset</button>
              <button type="submit" class="btn btn-warning text-dark">
                <i class="fas fa-save me-1"></i>Save Promo
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection
    
@section('scripts')
<script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Get all toggle status elements
        const toggleStatusButtons = document.querySelectorAll(".toggle-status");

        // Add click event listener to each toggle button
        toggleStatusButtons.forEach((button) => {
          button.addEventListener("click", function (e) {
            e.preventDefault();

            // Toggle between active/inactive states
            if (this.classList.contains("text-success")) {
              // Currently showing "Activate" - switch to "Deactivate"
              this.innerHTML =
                '<i class="bi bi-pause-circle me-2"></i>Deactivate';
              this.classList.remove("text-success");
              this.classList.add("text-danger");

              // Here you would typically make an AJAX call to update the status in your database
              // updateStatus(this.dataset.id, 'inactive');
            } else {
              // Currently showing "Deactivate" - switch to "Activate"
              this.innerHTML = '<i class="bi bi-play-circle me-2"></i>Activate';
              this.classList.remove("text-danger");
              this.classList.add("text-success");

              // Here you would typically make an AJAX call to update the status in your database
              // updateStatus(this.dataset.id, 'active');
            }

            // Optional: Close the dropdown after selection
            const dropdown = this.closest(".dropdown-menu");
            if (dropdown) {
              const dropdownInstance = bootstrap.Dropdown.getInstance(
                this.closest(".dropdown-toggle")
              );
              dropdownInstance.hide();
            }
          });
        });
      });
    </script>

   

    <script>
      // Document ready function
      document.addEventListener("DOMContentLoaded", function () {
        // Select All Functionality
        document
          .getElementById("selectAllUsers")
          .addEventListener("change", function () {
            const checkboxes = document.querySelectorAll(".user-checkbox");
            checkboxes.forEach((cb) => (cb.checked = this.checked));
          });

        // Search Filter for users
        document
          .getElementById("userSearch")
          .addEventListener("input", function () {
            const filter = this.value.toLowerCase();
            const users = document.querySelectorAll(
              "#userContainer .form-check"
            );

            users.forEach((item) => {
              const label = item.textContent.toLowerCase();
              item.style.display = label.includes(filter) ? "" : "none";
            });
          });

        // Delete row functionality
       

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
  <script>
    @endsection
