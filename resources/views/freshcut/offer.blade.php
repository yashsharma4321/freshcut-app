@extends('freshcut.include.master')
 @section('title','FreshCut Offer')
  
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
                data-bs-target="#addOfferModal"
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
              <table class="table table-hover table-body align-middle mb-0" id = "dataTable">
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Offer Title</th>
                    <th>Type</th>
                    <th>Product/Category</th>
                    <th>Discount</th>
                    <th>Validity</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.9rem">
                  <!-- Active Offer -->
                  <tr data-id="1">
                    <td>1</td>
                    <td class="offer-title">Weekend Meat Sale</td>
                    <td>% Off</td>
                    <td>Chicken</td>
                    <td>20%</td>
                    <td>22–24 Jun 2025</td>
                    <td class="status">
                      <span class="badge bg-success">Active</span>
                    </td>
                    <td>
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <!-- <li>
                            <a
                              class="dropdown-item view-offer"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                            >
                              <i class="bi bi-eye me-2"></i>View Details
                            </a>
                          </li> -->
                          <li>
                            <a
                              class="dropdown-item toggle-status text-warning"
                              href="#"
                            >
                              <i class="bi bi-pause-circle me-2"></i>Deactivate
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item text-danger" href="#">
                              <i class="bi bi-trash me-2"></i>Delete
                            </a>
                          </li>
                        </ul>
                      </div>
                    </td>
                  </tr>

                  <!-- Inactive Offer -->
                  <tr data-id="2">
                    <td>2</td>
                    <td class="offer-title">Flat ₹100 Off</td>
                    <td>Flat</td>
                    <td>Mutton</td>
                    <td>₹100</td>
                    <td>25–30 Jun 2025</td>
                    <td class="status">
                      <span class="badge bg-secondary">Inactive</span>
                    </td>
                    <td>
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <!-- <li>
                            <a
                              class="dropdown-item view-offer"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                            >
                              <i class="bi bi-eye me-2"></i>View Details
                            </a>
                          </li> -->
                          <li>
                            <a
                              class="dropdown-item toggle-status text-success"
                              href="#"
                            >
                              <i class="bi bi-play-circle me-2"></i>Activate
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item text-danger" href="#">
                              <i class="bi bi-trash me-2"></i>Delete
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
        <!-- <div class="model-backdrop fade"></div> -->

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

    <!-- Modal -->
    <!-- View Modal -->
    <!-- <div
      class="modal fade"
      id="viewModal"
      tabindex="-1"
      aria-labelledby="viewModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="viewModalLabel">Offer Details</h5>
            <button
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <p>
              <strong>Title:</strong>
              <span id="modalOfferTitle">Loading...</span>
            </p>
            <p>
              <strong>Status:</strong>
              <span id="modalOfferStatus">Loading...</span>
            </p>
            <p><strong>More details can go here...</strong></p>
          </div>
        </div>
      </div>
    </div> -->

    <!-- Add Offer Modal -->
    <div
      class="modal fade"
      id="addOfferModal"
      tabindex="-1"
      aria-labelledby="addOfferModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg">
          <div class="modal-header text-white">
            <h5 class="modal-title" id="addOfferModalLabel">
              Add Offer Details
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <form id="offerForm">
            <div class="modal-body">
              <div class="mb-3">
                <label for="offerTitle" class="form-label">Offer Title</label>
                <input
                  type="text"
                  class="form-control"
                  id="offerTitle"
                  name="offerTitle"
                  placeholder="Enter offer title"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="offerType" class="form-label">Type</label>
                <select
                  class="form-select"
                  id="offerType"
                  name="offerType"
                  required
                >
                  <option value="" selected disabled>Select Type</option>
                  <option value="Flat">Flat</option>
                  <option value="Percentage">Percentage</option>
                  <option value="Buy 1 Get 1">Buy 1 Get 1</option>
                  <option value="Free Shipping">Free Shipping</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="productOrCategory" class="form-label"
                  >Product/Category</label
                >
                <input
                  type="text"
                  class="form-control"
                  id="productOrCategory"
                  name="productOrCategory"
                  placeholder="Enter product or category name"
                  required
                />
              </div>

              <div class="mb-3">
                <label for="discountValue" class="form-label">Discount</label>
                <input
                  type="text"
                  class="form-control"
                  id="discountValue"
                  name="discountValue"
                  placeholder="e.g., 20% or ₹500"
                  required
                />
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="offerStartDate" class="form-label"
                    >Start Date</label
                  >
                  <input
                    type="date"
                    class="form-control"
                    id="offerStartDate"
                    name="offerStartDate"
                    required
                  />
                </div>
                <div class="col-md-6 mb-3">
                  <label for="offerEndDate" class="form-label">End Date</label>
                  <input
                    type="date"
                    class="form-control"
                    id="offerEndDate"
                    name="offerEndDate"
                    required
                  />
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="reset" class="btn btn-secondary">Reset</button>
              <button type="submit" class="btn btn-warning">
                <i class="fas fa-save me-1"></i>Save Offer
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- End  -->

    <footer></footer>
    <!--Manvendra script-->
    <script>
      // View Modal Data Load
      document.querySelectorAll(".view-offer").forEach((btn) => {
        btn.addEventListener("click", function () {
          const row = this.closest("tr");
          const title = row.querySelector(".offer-title").textContent;
          const status = row.querySelector(".status").textContent.trim();

          document.getElementById("modalOfferTitle").textContent = title;
          document.getElementById("modalOfferStatus").textContent = status;
        });
      });

      // Toggle Active/Inactive
      document.querySelectorAll(".toggle-status").forEach((btn) => {
        btn.addEventListener("click", function (e) {
          e.preventDefault();
          const row = this.closest("tr");
          const statusCell = row.querySelector(".status");
          const toggleBtn = this;

          const isActive = statusCell.textContent.trim() === "Active";

          // Update badge
          if (isActive) {
            statusCell.innerHTML =
              '<span class="badge bg-secondary">Inactive</span>';
            toggleBtn.innerHTML =
              '<i class="bi bi-play-circle me-2"></i>Activate';
            toggleBtn.classList.remove("text-warning");
            toggleBtn.classList.add("text-success");
          } else {
            statusCell.innerHTML =
              '<span class="badge bg-success">Active</span>';
            toggleBtn.innerHTML =
              '<i class="bi bi-pause-circle me-2"></i>Deactivate';
            toggleBtn.classList.remove("text-success");
            toggleBtn.classList.add("text-warning");
          }
        });
      });
    </script>

    @endsection
    
@section('scripts') 
    <script>
      // Select All Functionality
      document
        .getElementById("selectAllUsers")
        .addEventListener("change", function () {
          const checkboxes = document.querySelectorAll(".user-checkbox");
          checkboxes.forEach((cb) => (cb.checked = this.checked));
        });

      // Search Filter
      document
        .getElementById("userSearch")
        .addEventListener("input", function () {
          const filter = this.value.toLowerCase();
          document
            .querySelectorAll("#userContainer .form-check")
            .forEach((item) => {
              const label = item.textContent.toLowerCase();
              item.style.display = label.includes(filter) ? "" : "none";
            });
        });
    </script>
</script>
@endsection
