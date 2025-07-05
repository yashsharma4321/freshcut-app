@extends('freshcut.include.master')
 @section('title','FreshCut Inventory')
  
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
                      class="bi bi-currency-rupee icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Inventory Value
                      </div>
                    </span>
                    <h2 class="mb-0">85,000</h2>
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
                      class="bi bi-box icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        In Stock Items
                      </div>
                    </span>
                    <h2 class="mb-0">185</h2>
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
                      class="bi bi-collection icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Inventory
                      </div>
                    </span>
                    <h2 class="mb-0">220</h2>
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
                      class="bi bi-calendar-x icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Expired Products
                      </div>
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
              placeholder="Product ID"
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
        <!--Inventory table-->
        <div class="container my-4">
          <h3 class="mb-4">Inventory Table</h3>
          <div class="table-responsive">
            <table class="table table-hover align-middle " id = "dataTable">
              <thead class="text-center">
                <tr>
                  <th>Sr. No.</th>
                  <th>Date</th>
                  <th>Product</th>
                  <th>Quantity</th>
                  <th>Unit</th>
                  <th>Price</th>
                  <th>Total Value</th>
                  <th>Expiry Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody class="text-center" style="font-size: 0.85rem">
                <tr>
                  <td>1</td>
                  <td>
                    4 May 2025<br />
                    <small class="text-muted">02:41 AM</small>
                  </td>
                  <td class="text-start">
                    <div class="d-flex align-items-center">
                      <img
                        src="./assets/images/img2.jpg"
                        class="user-avatar rounded-circle me-3"
                        alt="Product Image"
                        width="40"
                        height="40"
                      />
                      <div>
                        <h6 class="mb-0">Chicken Breast</h6>
                        <small class="text-muted"
                          ><b>ID: </b>Chicken7774468212</small
                        ><br />
                        <small class="text-muted"
                          ><b>Category:</b> Poultry</small
                        >
                      </div>
                    </div>
                  </td>
                  <td>50</td>
                  <td>Kg</td>
                  <td>₹200</td>
                  <td>₹10,000</td>
                  <td>15 Jul 2025</td>
                  <td>
                    <span class="badge rounded-pill bg-danger"
                      >Unavailable</span
                    >
                  </td>
                  <td class="text-end pe-4">
                    <div class="dropdown">
                      <button
                        class="btn btn-action"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                      >
                        <svg
                          class="svg-inline--fa fa-ellipsis-vertical"
                          aria-hidden="true"
                          focusable="false"
                          data-prefix="fas"
                          data-icon="ellipsis-vertical"
                          role="img"
                          xmlns="http://www.w3.org/2000/svg"
                          viewBox="0 0 128 512"
                          data-fa-i2svg=""
                        >
                          <path
                            fill="currentColor"
                            d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z"
                          ></path></svg>
                        <!-- <i class="fas fa-ellipsis-v"></i> Font Awesome fontawesome.com -->
                      </button>
                      <ul
                        class="dropdown-menu dropdown-menu-end"
                        style="inset: -57px 42px auto auto !important"
                      >
                        <!--View Details-->
                        <li>
                          <a
                            class="dropdown-item"
                            href="#"
                            data-bs-toggle="modal"
                            data-bs-target="#inventoryModal"
                          >
                            <svg class="svg-inline--fa fa-eye me-2"
                              aria-hidden="true"
                              focusable="false"
                              data-prefix="fas"
                              data-icon="eye"
                              role="img"
                              xmlns="http://www.w3.org/2000/svg"
                              viewBox="0 0 576 512"
                              data-fa-i2svg=""
                            >
                              <path
                                fill="currentColor"
                                d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"
                              ></path></svg>
                            View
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

    <!--view Modal-->
    <div
      class="modal fade"
      id="inventoryModal"
      tabindex="-1"
      aria-labelledby="inventoryModalLabel"
      aria-hidden="true"
    >
      <div
        class="modal-dialog modal-xl modal-dialog-centered"
        style="max-width: 100vw"
      >
        <div class="modal-content ms-5 me-5" style="width: 100vw">
          <div class="modal-header">
            <h5 class="modal-title h4 fw-bold" id="inventoryModalLabel">
              Inventory Status
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="table-responsive" style="overflow-x: unset">
              <table
                class="table table-hover table-body align-middle mb-0 w-100"
              >
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Partner's Name</th>
                    <th>Store</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>MRP</th>
                    <th>Selling Price</th>
                    <th>Stock Status</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.8rem">
                  <tr>
                    <td>
                      <span>Partner Name</span> <br />
                      <small class="text-muted"><b>ID:</b> VND001</small>
                    </td>
                    <td><span>Store Name</span> <br /></td>
                    <td>10</td>
                    <td>Kg</td>
                    <td>₹300</td>
                    <td>₹250</td>
                    <td>In Stock</td>
                    <td><span class="badge bg-success">Active</span></td>
                  </tr>

                  <tr>
                    <td>
                      <span>Partner Name</span> <br />
                      <small class="text-muted"><b>ID:</b> VND002</small>
                    </td>
                    <td><span>Store Name</span> <br /></td>
                    <td>20</td>
                    <td>Kg</td>
                    <td>₹295</td>
                    <td>₹245</td>
                    <td>In Stock</td>
                    <td><span class="badge bg-success">Active</span></td>
                  </tr>

                  <tr>
                    <td>
                      <span>Partner Name</span> <br />
                      <small class="text-muted"><b>ID:</b> VND003</small>
                    </td>
                    <td><span>Store Name</span> <br /></td>
                    <td>15</td>
                    <td>Kg</td>
                    <td>₹310</td>
                    <td>₹260</td>
                    <td>In Stock</td>
                    <td><span class="badge bg-success">Active</span></td>
                  </tr>

                  <tr>
                    <td>
                      <span>Partner Name </span> <br />
                      <small class="text-muted"><b>ID:</b> VND004</small>
                    </td>
                    <td><span>Store Name</span> <br /></td>
                    <td>5</td>
                    <td>Kg</td>
                    <td>₹305</td>
                    <td>₹255</td>
                    <td>In Stock</td>
                    <td><span class="badge bg-success">Active</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  @endsection
    
@section('scripts')

@endsection