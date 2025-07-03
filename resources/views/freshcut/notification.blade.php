@extends('freshcut.include.master')
 @section('title','FreshCut Notification')
  
    @section('content')

        <div class="container-fluid">
          <a class="navbar-brand fw-bold" href="#">Fresh Cut</a>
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
                  <a class="dropdown-item text-danger" href="login.html"
                    ><i class="bi bi-box-arrow-right me-2"></i>Logout</a
                  >
                </li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
      <div class="p-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h1 class="h4 fw-bold text-dark mb-0">Vendors Details</h1>

          <div class="d-flex col-md-3 justify-content-end">
            <button
              class="btn mr-1 rounded-circle btn-icon me-2"
              style="color: var(--excel)"
              id="exportExcel"
              title="Excel"
            >
              <svg
                class="svg-inline--fa fa-file-excel"
                style="font-size: 26px"
                aria-hidden="true"
                focusable="false"
                data-prefix="fas"
                data-icon="file-excel"
                role="img"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 384 512"
                data-fa-i2svg=""
              >
                <path
                  fill="currentColor"
                  d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM155.7 250.2L192 302.1l36.3-51.9c7.6-10.9 22.6-13.5 33.4-5.9s13.5 22.6 5.9 33.4L221.3 344l46.4 66.2c7.6 10.9 5 25.8-5.9 33.4s-25.8 5-33.4-5.9L192 385.8l-36.3 51.9c-7.6 10.9-22.6 13.5-33.4 5.9s-13.5-22.6-5.9-33.4L162.7 344l-46.4-66.2c-7.6-10.9-5-25.8 5.9-33.4s25.8-5 33.4 5.9z"
                ></path>
              </svg>
            </button>

            <button
              class="btn mr-1 btn-icon me-2"
              id="exportPdf"
              style="color: var(--red)"
              title="PDF"
            >
              <svg
                class="svg-inline--fa fa-file-pdf"
                style="font-size: 26px"
                aria-hidden="true"
                focusable="false"
                data-prefix="fas"
                data-icon="file-pdf"
                role="img"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512"
                data-fa-i2svg=""
              >
                <path
                  fill="currentColor"
                  d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 144-208 0c-35.3 0-64 28.7-64 64l0 144-48 0c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128zM176 352l32 0c30.9 0 56 25.1 56 56s-25.1 56-56 56l-16 0 0 32c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-48 0-80c0-8.8 7.2-16 16-16zm32 80c13.3 0 24-10.7 24-24s-10.7-24-24-24l-16 0 0 48 16 0zm96-80l32 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-32 0c-8.8 0-16-7.2-16-16l0-128c0-8.8 7.2-16 16-16zm32 128c8.8 0 16-7.2 16-16l0-64c0-8.8-7.2-16-16-16l-16 0 0 96 16 0zm80-112c0-8.8 7.2-16 16-16l48 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0 0 32 32 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0 0 48c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-64 0-64z"
                ></path>
              </svg>
            </button>
            <button
              class="btn mr-1 rounded-circle btn-icon me-2"
              style="color: var(--green)"
              title="Print"
              id="printButton"
            >
              <svg
                class="svg-inline--fa fa-print"
                style="font-size: 26px"
                aria-hidden="true"
                focusable="false"
                data-prefix="fas"
                data-icon="print"
                role="img"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 512 512"
                data-fa-i2svg=""
              >
                <path
                  fill="currentColor"
                  d="M128 0C92.7 0 64 28.7 64 64l0 96 64 0 0-96 226.7 0L384 93.3l0 66.7 64 0 0-66.7c0-17-6.7-33.3-18.7-45.3L400 18.7C388 6.7 371.7 0 354.7 0L128 0zM384 352l0 32 0 64-256 0 0-64 0-16 0-16 256 0zm64 32l32 0c17.7 0 32-14.3 32-32l0-96c0-35.3-28.7-64-64-64L64 192c-35.3 0-64 28.7-64 64l0 96c0 17.7 14.3 32 32 32l32 0 0 64c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-64zM432 248a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"
                ></path>
              </svg>
            </button>
          </div>
        </div>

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
              placeholder="Recipient ID"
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

              <!-- Trigger Button -->
              <button
                type="button"
                class="btn btn-warning btn-sm rounded-pill"
                data-bs-toggle="modal"
                data-bs-target="#sendNotificationModal"
              >
                <i class="bi bi-bell-fill me-1"></i> Send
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
                    <th>Date & Time</th>
                    <th>Sent To</th>
                    <th>Recipient</th>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.9rem">
                  <tr>
                    <td>1</td>
                    <td>24 Jun 2025, 3:40 PM</td>
                    <td>Rider</td>
                    <td>RDR1201 – Vishal</td>
                    <td>Order Assigned</td>
                    <td>You've been assigned a new order.</td>
                    <td>Order Update</td>
                    <td><span class="badge bg-success">Seen</span></td>
                    <td>
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a
                              href="javascript void()"
                              class="dropdown-item"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                              ><i class="fa-solid fa-eye me-2"></i> View</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item" href="#"
                              ><i
                                class="fa-solid fa-share-from-square me-2"
                              ></i>
                              Resend</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item text-danger" href="#"
                              ><i class="fa-solid fa-trash me-3"></i>Delete</a
                            >
                          </li>
                        </ul>
                      </div>
                    </td>
                  </tr>

                  <tr>
                    <td>2</td>
                    <td>24 Jun 2025, 2:15 PM</td>
                    <td>Partner</td>
                    <td>PRT0982 – FreshCuts</td>
                    <td>Inventory Alert</td>
                    <td>Your Chicken stock is low.</td>
                    <td>System</td>
                    <td><span class="badge bg-secondary">Sent</span></td>
                    <td>
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a
                              href="javascript void()"
                              class="dropdown-item"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                              ><i class="fa-solid fa-eye me-2"></i> View</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item" href="#"
                              ><i
                                class="fa-solid fa-share-from-square me-2"
                              ></i>
                              Resend</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item text-danger" href="#"
                              ><i class="fa-solid fa-trash me-3"></i> Delete</a
                            >
                          </li>
                        </ul>
                      </div>
                    </td>
                  </tr>

                  <tr>
                    <td>3</td>
                    <td>24 Jun 2025, 1:30 PM</td>
                    <td>User</td>
                    <td>USR5593 – Priya</td>
                    <td>Promo Offer</td>
                    <td>Get 20% off on today’s order!</td>
                    <td>Promotion</td>
                    <td><span class="badge bg-secondary">Sent</span></td>
                    <td>
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu">
                          <li>
                            <a
                              href="javascript void()"
                              class="dropdown-item"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal"
                              ><i class="fa-solid fa-eye"></i> View</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item" href="#"
                              ><i class="fa-solid fa-share-from-square"></i>
                              Resend</a
                            >
                          </li>
                          <li>
                            <a class="dropdown-item text-danger" href="#"
                              ><i class="fa-solid fa-trash"></i> Delete</a
                            >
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

    <!--Modal area -->

    <!--View modal-->
    <div
      class="modal fade"
      id="viewModal"
      tabindex="-1"
      aria-labelledby="viewModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="viewModalLabel">
              Notification Details
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body">
            <p><strong>Title:</strong> Order Assigned</p>
            <p><strong>Sent To:</strong> Rider - Vishal (RDR1201)</p>
            <p><strong>Date & Time:</strong> 24 Jun 2025, 3:40 PM</p>
            <p>
              <strong>Message:</strong> You've been assigned a new order for
              delivery. Please check your dashboard.
            </p>
            <p><strong>Status:</strong> Seen</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Send Notification Modal -->
    <div
      class="modal fade"
      id="sendNotificationModal"
      tabindex="-1"
      aria-labelledby="sendNotificationLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <!-- Modal Header -->
          <div class="modal-header text-dark">
            <h5 class="modal-title" id="sendNotificationLabel">Notification</h5>
            <button
              type="button"
              class="btn-close btn-close-white"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body">
            <form id="notificationForm">
              <!-- Person Type (Checkboxes) -->
              <div class="mb-3">
                <label class="form-label">Select Person Type</label>
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    value="partner"
                    id="personTypePartner"
                    name="personType"
                  />
                  <label class="form-check-label" for="personTypePartner"
                    >Partner</label
                  >
                </div>
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    value="user"
                    id="personTypeUser"
                    name="personType"
                  />
                  <label class="form-check-label" for="personTypeUser"
                    >User</label
                  >
                </div>
                <div class="form-check">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    value="rider"
                    id="personTypeRider"
                    name="personType"
                  />
                  <label class="form-check-label" for="personTypeRider"
                    >Rider</label
                  >
                </div>
              </div>

              <!-- Person List -->
              <div class="mb-3">
                <label class="form-label">Select Specific Persons</label>
                <div
                  class="border rounded p-2"
                  style="max-height: 250px; overflow-y: auto"
                >
                  <input
                    type="text"
                    class="form-control mb-2"
                    placeholder="Search..."
                    id="searchInput"
                  />
                  <div class="form-check">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="selectAll"
                    />
                    <label class="form-check-label" for="selectAll"
                      >Select All</label
                    >
                  </div>
                  <div id="personListContainer" class="mt-2">
                    <!-- Dynamic person checkboxes will appear here -->
                  </div>
                </div>
              </div>
              <!-- Title -->
              <div class="mb-3">
                <label class="form-label">Title</label>
                <input
                  type="text"
                  class="form-control"
                  required
                  placeholder="Enter Notification Title"
                />
              </div>

              <!-- Message -->
              <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea
                  class="form-control"
                  rows="4"
                  required
                  placeholder="Enter your message"
                ></textarea>
              </div>
            </form>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Cancel
            </button>
            <button
              type="submit"
              form="notificationForm"
              class="btn btn-warning"
            >
              Send
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- JavaScript -->

    @endsection
    
@section('scripts')

    <script>
      const personData = {
        partner: [
          { id: "p1", name: "Fresh Meat Partner" },
          { id: "p2", name: "Chicken Delight" },
        ],
        user: [
          { id: "u1", name: "John Doe" },
          { id: "u2", name: "Jane Smith" },
        ],
        rider: [
          { id: "r1", name: "Rider One" },
          { id: "r2", name: "Rider Two" },
        ],
      };

      const personListContainer = document.getElementById(
        "personListContainer"
      );
      const searchInput = document.getElementById("searchInput");
      const selectAllCheckbox = document.getElementById("selectAll");

      function getSelectedTypes() {
        return Array.from(
          document.querySelectorAll('input[name="personType"]:checked')
        ).map((cb) => cb.value);
      }

      function populatePersonList() {
        const selectedTypes = getSelectedTypes();
        personListContainer.innerHTML = "";
        selectAllCheckbox.checked = false;

        selectedTypes.forEach((type) => {
          if (personData[type]) {
            personData[type].forEach((person) => {
              const div = document.createElement("div");
              div.classList.add("form-check");
              div.innerHTML = `
            <input class="form-check-input person-checkbox" type="checkbox" id="${person.id}" value="${person.id}">
            <label class="form-check-label" for="${person.id}">${person.name} (${type})</label>
          `;
              personListContainer.appendChild(div);
            });
          }
        });
      }

      document.querySelectorAll('input[name="personType"]').forEach((cb) => {
        cb.addEventListener("change", populatePersonList);
      });

      searchInput.addEventListener("keyup", function () {
        const filter = this.value.toLowerCase();
        const checkboxes = personListContainer.querySelectorAll(".form-check");
        checkboxes.forEach((div) => {
          const label = div.querySelector("label").innerText.toLowerCase();
          div.style.display = label.includes(filter) ? "" : "none";
        });
      });

      selectAllCheckbox.addEventListener("change", function () {
        const checkboxes =
          personListContainer.querySelectorAll(".person-checkbox");
        checkboxes.forEach((cb) => {
          if (cb.closest(".form-check").style.display !== "none") {
            cb.checked = this.checked;
          }
        });
      });
    </script>

    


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

@endsection
