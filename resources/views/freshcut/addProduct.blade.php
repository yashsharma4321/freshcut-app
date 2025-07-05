@extends('freshcut.include.master')
 @section('title','FreshCut AddProduct')
  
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
                      class="bi bi-box-seam icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Total Products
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
                        Active Products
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
                      class="bi bi-x-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Inactive Products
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
                      class="bi bi-slash-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Out Of Stock Products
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
                type="reset"
                data-bs-toggle="modal"
                data-bs-target="#addProductModal"
                class="btn btn-warning btn-sm rounded-pill"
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
                    <th>SR.NO.</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                  </tr>
                </thead>

                <tbody style="font-size: 0.8rem">
                  <tr>
                    <td>1</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <img
                          src="./assets/images/img5.jpg"
                          class="avatar me-3 doctor-img"
                          alt="food"
                        />
                        <div>
                          <span>Chicken Biryani</span><br />
                          <small class="text-muted"
                            ><b>ID: </b>2784678233</small
                          >
                        </div>
                      </div>
                    </td>

                    <td>Non-Vegetarian</td>
                    <td>
                      <span class="badge bg-success">Active</span>
                    </td>
                    <td class="text-end pe-4">
                      <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                          <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                            <a
                              class="dropdown-item"
                              href="javascript:void()"
                              data-bs-toggle="modal"
                              data-bs-target="#viewModal1"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                fill="currentColor"
                                class="bi bi-eye-fill me-2"
                                viewBox="0 0 16 16"
                              >
                                <path
                                  d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"
                                />
                                <path
                                  d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"
                                />
                              </svg>
                              View
                            </a>
                          </li>
                          <!--Edit-->
                          <li>
                            <a
                              class="dropdown-item"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#edit"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                fill="currentColor"
                                class="bi bi-pencil-square me-2"
                                viewBox="0 0 16 16"
                              >
                                <path
                                  d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"
                                />
                                <path
                                  fill-rule="evenodd"
                                  d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"
                                />
                              </svg>
                              Edit
                            </a>
                          </li>

                          <!--Delete-->
                          <li>
                            <a
                              class="dropdown-item text-danger"
                              href="#"
                              data-bs-toggle="modal"
                              data-bs-target="#delete"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                fill="currentColor"
                                class="bi bi-trash3-fill me-2 text-danger"
                                viewBox="0 0 16 16"
                              >
                                <path
                                  d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"
                                />
                              </svg>
                              Delete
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

    <!-- View Modal -->
    <div
      class="modal fade"
      id="viewModal1"
      tabindex="-1"
      aria-labelledby="viewModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <div class="modal-header text-black">
            <h5 class="modal-title" id="viewModalLabel">Product Details</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <div class="modal-body">
            <!-- Basic Info -->
            <div class="row mb-3">
              <div class="col-md-4 text-center">
                <img
                  src="./assets/images/img1.jpg"
                  class="img-fluid rounded"
                  alt="Product Image"
                />
              </div>
              <div class="col-md-8">
                <p><strong>Category:</strong> Non-Vegetarian</p>
                <p><strong>Product Name:</strong> Chicken Biryani</p>
                <p>
                  <strong>Status:</strong>
                  <span class="badge bg-success">Active</span>
                </p>
              </div>
            </div>

            <!-- Variants List -->
            <div>
              <h6>Product Variants</h6>
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>SR.NO.</th>
                      <th>Quantity</th>
                      <th>Unit</th>
                      <th>Pieces</th>
                      <th>MRP</th>
                      <th>Selling Price</th>
                      <th>Offer</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>500</td>
                      <td>Gram</td>
                      <td>6-8 pices</td>
                      <td>₹200</td>
                      <td>₹180</td>
                      <td>₹20</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>1</td>
                      <td>Kg</td>
                      <td>8-10 pices</td>
                      <td>₹380</td>
                      <td>₹340</td>
                      <td>₹40</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Modal-->
    <div
      class="modal fade"
      id="edit"
      tabindex="-1"
      aria-labelledby="editLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editLabel">Edit Admin</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form class="d-flex gap-4">
              <div class="mb-2">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="Product Name" />
              </div>
              <div class="mb-2">
                <label class="form-label">Image</label>
                <input type="file" class="form-control" value="image" />
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary">Save Changes</button>
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Modal -->
    <div
      class="modal fade"
      id="delete"
      tabindex="-1"
      aria-labelledby="deleteLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
          <div class="modal-header text-white">
            <h5 class="modal-title" id="deleteLabel">Confirm Delete</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body text-start">
            <p>
              Are you sure you want to <strong>permanently delete</strong>
              <span class="text-warning">Chciken Breast</span> from Category
              list?
            </p>
            <p class="small text-muted">This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger">Yes, Delete</button>
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Product Modal -->
    <div
      class="modal fade"
      id="addProductModal"
      tabindex="-1"
      aria-labelledby="addProductModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow">
          <div class="modal-header text-black">
            <h5 class="modal-title" id="addProductModalLabel">
              Add New Product
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form>
              <!-- Select Category -->
              <div class="mb-3">
                <label class="form-label">Select Category</label>
                <select class="form-select">
                  <option selected disabled>Select category</option>
                  <option value="veg">Vegetarian</option>
                  <option value="nonveg">Non-Vegetarian</option>
                  <option value="drinks">Drinks</option>
                </select>
              </div>

              <!-- Upload Image -->
              <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" class="form-control" />
              </div>

              <!-- Product Name -->
              <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="Enter product name"
                />
              </div>

              <!-- Variant Section Header -->
              <div
                class="d-flex justify-content-between align-items-center mb-2"
              >
                <h6 class="mb-0">Product Variants</h6>
                <button type="button" class="btn btn-sm btn-outline-warning">
                  Add Variant
                </button>
              </div>

              <!-- Variant Block -->
              <div class="border rounded p-3 position-relative mb-3">
                <!-- Delete Icon -->
                <button
                  type="button"
                  class="btn-close position-absolute top-0 end-0 m-2"
                  aria-label="Remove"
                ></button>

                <div class="row g-3">
                  <div class="col-md-2">
                    <label class="form-label">Quantity</label>
                    <input
                      type="text"
                      class="form-control"
                      placeholder="e.g. 500"
                    />
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Unit</label>
                    <select class="form-select">
                      <option>Gram</option>
                      <option>Kg</option>
                      <option>Litre</option>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Piece</label>
                    <input
                      type="text"
                      class="form-control"
                      placeholder="e.g. 6-8 pieces"
                    />
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">MRP</label>
                    <input type="text" class="form-control" placeholder="₹" />
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Selling Price</label>
                    <input type="text" class="form-control" placeholder="₹" />
                  </div>
                  <div class="col-md-2">
                    <label class="form-label">Save Offer</label>
                    <input type="text" class="form-control" placeholder="₹" />
                  </div>
                </div>
              </div>

              <!-- You can duplicate the above block for multiple variants -->
            </form>
          </div>
          <div class="modal-footer">
            <button class="btn btn-warning">Add Product</button>
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

@endsection
    
@section('scripts')

@endsection
