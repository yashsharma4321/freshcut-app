@extends('freshcut.include.master')
 @section('title','FreshCut Order')
  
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
                      class="bi bi-calendar-day icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Today's Order
                      </div>
                    </span>
                    <h2 class="mb-0">28</h2>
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
                      class="bi bi-hourglass-split icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Pending Orders
                      </div>
                    </span>
                    <h2 class="mb-0">9</h2>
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
                      class="bi bi-bag-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Delivered Orders
                      </div>
                    </span>
                    <h2 class="mb-0">398</h2>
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
                        Cancelled Orders
                      </div>
                    </span>
                    <h2 class="mb-0">28</h2>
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
              placeholder="Order id"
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
                    <th>Sr.No.</th>
                    <th>Date & Time</th>
                    <th class="ps-4">User Info.</th>
                    <th class="ps-4">Order Info</th>
                    <th>Store</th>
                    <th>Rider Info</th>
                    <th>Amount</th>
                    <th>Delivery Details</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.8rem">
                  <tr>
                    <td>1</td>

                    <td>
                      10 May 2025<br />
                      <small class="text-muted">05:49 AM</small>
                    </td>
                    <td class="ps-4">
                      <div class="d-flex align-items-center">
                        <div>
                          <span class="mb-0 text-muted"><b>User_7446</b></span
                          ><br />
                          <small class="text-muted"
                            ><b>ID:</b> USER7774468212</small
                          >
                          <br />
                        </div>
                      </div>
                    </td>
                    <td class="ps-4">
                      <div class="d-flex align-items-center">
                        <div>
                          <span class="mb-0 text-muted"><b>Order Name:</b></span
                          ><br />
                          <small class="text-muted"
                            ><b>ID:</b> ORDER7774468212</small
                          ><br />
                          <small class="text-muted"
                            ><b>order-type:</b> home delivered </small
                          ><br />
                        </div>
                      </div>
                    </td>

                    <td>
                      <small class="text-muted"><b>Store Name:</b>abcd </small
                      ><br />
                      <small class="text-muted"><b>ID:</b> ABC7774468212</small>
                    </td>
                    <td>
                      <small class="text-muted"><b>Rider Name:</b>abcd </small
                      ><br />
                      <small class="text-muted"><b>ID:</b> ABC7774468212</small>
                    </td>
                    <td>
                      <small class="text-muted"><b>amount:</b> ₹150.00</small
                      ><br />
                      <small class="text-muted"
                        ><b>payment-status:</b>online </small
                      ><br />
                    </td>
                    <td>
                      <small class="text-muted"
                        ><b>Pickup Point: </b>21 abc road sector 2 noida</small
                      ><br />
                      <small class="text-muted"
                        ><b>Deliovery Point:</b> 22 xyz road sector 52
                        noida</small
                      ><br />
                      <small class="text-muted"><b>Distance:</b> 8km</small>
                    </td>
                    <td><span class="badge bg-success">Completed</span></td>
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

    @endsection
    
@section('scripts')

@endsection
