@extends('freshcut.include.master')
@section('title','FreshCut Partner')

@section('content')
<<<<<<< HEAD

<div class="container-fluid">
=======
        <div class="container-fluid">
>>>>>>> cc22b6e (initial commit)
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
<<<<<<< HEAD
                      class="bi bi-people icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
=======
                      class="bi bi-bag icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
>>>>>>> cc22b6e (initial commit)
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
<<<<<<< HEAD
                      <div class="stat-label small text-muted">Total Users</div>
=======
                      <div class="stat-label small text-muted">
                        Total Orders
                      </div>
>>>>>>> cc22b6e (initial commit)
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
<<<<<<< HEAD
                      class="bi bi-person-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
=======
                      class="bi bi-bag-plus-fill icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
>>>>>>> cc22b6e (initial commit)
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
<<<<<<< HEAD
                        Active Users
=======
                        Today's Orders
>>>>>>> cc22b6e (initial commit)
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
<<<<<<< HEAD
                      class="bi bi-person-x icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
=======
                      class="bi bi-bag-dash icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
>>>>>>> cc22b6e (initial commit)
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
<<<<<<< HEAD
                        Inactive Users
=======
                        Pending Orders
>>>>>>> cc22b6e (initial commit)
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
                      class="bi bi-bag-check-fill icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                    ></i>
                  </div>
                </div>
                <div class="w-100">
                  <div
                    class="d-flex justify-content-between align-items-center px-2"
                  >
                    <span class="text-start">
                      <div class="stat-label small text-muted">
                        Completed Orders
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
              placeholder="Mobile No."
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
              <table class="table table-hover table-body align-middle mb-0">
<<<<<<< HEAD
  <thead class="gradient-bg text-white">
    <tr>
      <th>Sr.No.</th>
      <th>Date & Time</th>
      <th class="ps-4">User ID.</th>
      <th class="ps-4">Contact</th>
      <th>Password</th>
      <th>Location</th>
      <th>Status</th>
      <th class="text-end pe-4">Actions</th>
    </tr>
  </thead>
  <tbody style="font-size: 0.8rem">
=======
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr.No.</th>
                    <th>Reg.Date</th>
                    <th class="ps-4">Partner Info.</th>
                    <th>Contact</th>
                    <!-- <th>password</th> -->
                    <th>Store Name</th>
                    <th>Status</th>

                    <th class="text-end pe-4">Actions</th>
                  </tr>
                </thead>
                 <tbody style="font-size: 0.8rem">
>>>>>>> cc22b6e (initial commit)
    @foreach($vendors as $index => $vendor)
      <tr>
        {{-- 1. Sr.No. --}}
        <td>{{ $index + 1 }}</td>

        {{-- 2. Date & Time --}}
        <td>
          {{ $vendor->created_at->format('d M Y') }}<br>
          <small class="text-muted">{{ $vendor->created_at->format('h:i A') }}</small>
        </td>

        {{-- 3. User ID --}}
        <td class="ps-4">
          <div class="d-flex align-items-center">
            <div>
              <span>{{ $vendor->id }}</span><br>
              <small class="text-muted">ID: PARTNER{{ $vendor->id }}</small>
            </div>
          </div>
        </td>

        {{-- 4. Contact --}}
        <td class="ps-4">
<<<<<<< HEAD
          {{ $vendor->contact }}
        </td>

        {{-- 5. Password (hashed, so usually you won’t display it— consider masking or removing) --}}
        <td>
          <small class="text-muted">••••••••</small>
        </td>

        {{-- 6. Location --}}
        <td>
          {{ $vendor->location ?? '—' }}
        </td>
=======
          {{ $vendor->phone_number }}
        </td>

        {{-- 5. Password (hashed, so usually you won’t display it— consider masking or removing) --}}
        <td class="ps-4">
          {{ $vendor->shop_name }}
        </td>

        {{-- 6. Location --}}
       
>>>>>>> cc22b6e (initial commit)

        {{-- 7. Status --}}
        <td>
          <span class="badge rounded-pill {{ $vendor->status==='active' ? 'bg-success' : 'bg-danger' }}">
            <i class="fas fa-toggle-{{ $vendor->status==='active' ? 'on' : 'off' }}"></i>
            {{ ucfirst($vendor->status) }}
          </span>
        </td>

        {{-- 8. Actions --}}
        <td class="text-end pe-4">
          <div class="dropdown">
            <button class="btn btn-action" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <!-- View -->
              <li>
<<<<<<< HEAD
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewModal">
                  <i class="bi bi-eye-fill me-2"></i>View
                </a>
=======
               
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewModal-{{ $vendor->id }}">
  <i class="bi bi-eye-fill me-2"></i>View
</a>
>>>>>>> cc22b6e (initial commit)
              </li>
              <!-- Orders -->
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#orderModal">
                  <i class="bi bi-bag-fill me-2"></i>Orders
                </a>
              </li>
              <!-- Cart -->
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#bookingModal">
                  <i class="bi bi-cart-fill me-2"></i>Cart
                </a>
              </li>
              <!-- Payment -->
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#walletModal">
                  <i class="bi bi-cash-stack me-2"></i>Payment
                </a>
              </li>
              <!-- Edit -->
              <li>
                <a class="dropdown-item" href="{{ route('vendors.edit', $vendor->id) }}">
                  <i class="fas fa-edit me-2"></i>Edit
                </a>
              </li>
              <!-- Deactivate/Delete -->
              <li>
                <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                  @csrf
                  @method('DELETE')
                  <button class="dropdown-item text-danger" type="submit">
                    <i class="fas fa-trash-alt me-2"></i>Delete
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </td>
      </tr>
    @endforeach
  </tbody>
<<<<<<< HEAD
</table>

=======
              </table>
>>>>>>> cc22b6e (initial commit)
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

<<<<<<< HEAD
    <!-- View Modal -->
    <div
      class="modal fade"
      id="viewModal"
      tabindex="-1"
      aria-labelledby="detailsModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title h4" id="detailsModalLabel">User Details</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body" style="font-size: 0.8rem">
            <!--User details-->
            <div class="row g-3">
              <div class="col-md-3">
                <h6><small>First Name:</small></h6>
                <p class="border rounded px-3 py-2 m-0">Neeraj</p>
              </div>
              <div class="col-md-3">
                <h6><small>Last Name:</small></h6>
                <p class="border rounded px-3 py-2 m-0">Singh</p>
              </div>
            </div>
            <br />
            <div class="mt-2">
              <h6>Address Details</h6>
              <div class="table-responsive">
                <table class="table mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>SR.NO.</th>
                      <th>House NO./Area</th>
                      <th>Floor</th>
                      <th>Landmark</th>
                      <th>Save As</th>
                      <th>Address</th>
                      <th>Reciver's Phone Number</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>B41</td>
                      <td>2</td>
                      <td>B,BLOCK</td>
                      <td>Work</td>
                      <td>Noida Sector 63</td>
                      <td>7584785767</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Order Modal -->
=======
    <!--view details-->



    <!-- View Modal for Vendor -->
<div class="modal fade" id="viewModal-{{ $vendor->id }}" tabindex="-1" aria-labelledby="viewModalLabel-{{ $vendor->id }}" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewModalLabel-{{ $vendor->id }}">Partner Details - ID: {{ $vendor->id }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="font-size: 0.8rem">
        <!-- User details -->
        <div class="row g-3">
          <h6><small class="fw-bold">Partners Details</small></h6>
          <div class="col-md-3"><h6><small>First Name:</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->first_name }}</p></div>
          <div class="col-md-3"><h6><small>Last Name:</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->last_name }}</p></div>
          <div class="col-md-3"><h6><small>Phone Number</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->phone_number }}</p></div>
          <div class="col-md-3"><h6><small>Shop Name</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->shop_name }}</p></div>
          <div class="col-md-3"><h6><small>Owner Name</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->owner_name }}</p></div>
          <div class="col-md-3"><h6><small>Shop Address</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->shop_address }}</p></div>
          <div class="col-md-3"><h6><small>Pin Code</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->pin_code }}</p></div>
        </div>

        <!-- Bank Details -->
      <div class="row g-3 mt-3">
  <h6><small class="fw-bold">Bank Details</small></h6>

  {{-- <div class="col-md-3">
    <h6><small>Branch:</small></h6>
    <p class="border rounded px-3 py-2 m-0">{{$vendor->vendorBankDetail->bank_branch ?? 'N/A' }}</p>
  </div> --}}

  <div class="col-md-3">
    <h6><small>A/C Holder Name:</small></h6>
    <p class="border rounded px-3 py-2 m-0">{{ $vendor->vendorBankDetails->account_holder_name ?? 'N/A' }}</p>
  </div>

  <div class="col-md-3">
    <h6><small>A/C Number:</small></h6>
    <p class="border rounded px-3 py-2 m-0">{{ optional($vendor->vendorBankDetail)->account_number ?? 'N/A' }}</p>
  </div>

  <div class="col-md-3">
    <h6><small>IFSC Code:</small></h6>
    <p class="border rounded px-3 py-2 m-0">{{ optional($vendor->vendorBankDetail)->ifsc_code ?? 'N/A' }}</p>
  </div>

  <div class="col-md-3">
    <h6><small>UPI ID:</small></h6>
    <p class="border rounded px-3 py-2 m-0">{{ optional($vendor->vendorBankDetail)->upi_id ?? 'N/A' }}</p>
  </div>
</div>


        <!-- Document Details -->
        <div class="row g-3 mt-3">
          <h6><small class="fw-bold">User Documents</small></h6>
          <div class="col-md-3"><h6><small>PAN Number:</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->pan_number }}</p></div>
          <div class="col-md-3"><h6><small>FSSAI License Number:</small></h6><p class="border rounded px-3 py-2 m-0">{{ $vendor->food_license_number }}</p></div>
        </div>

        <!-- Photo Section -->
        <div class="d-flex gap-4">
          <div>
            <h5 class="modal-title h4 mt-3">Photo of Shop</h5>
            <div class="d-flex flex-wrap">
              <a href="{{ asset('storage/' . $vendor->shop_photo) }}" target="_blank" class="d-flex flex-column">
                <img src="{{ asset('storage/' . $vendor->shop_photo) }}" alt="Shop Photo" style="height: 150px" />
              </a>
            </div>
          </div>
          <div>
            <h5 class="modal-title h4 mt-3">Photo of Food License</h5>
            <div class="d-flex flex-wrap">
              <a href="{{ asset('storage/' . $vendor->food_license_photo) }}" target="_blank" class="d-flex flex-column">
                <img src="{{ asset('storage/' . $vendor->food_license_photo) }}" alt="Food License" style="height: 150px" />
              </a>
            </div>
          </div>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-end button mt-4">
          <button class="btn btn-danger me-2 reject">Reject</button>
          <button class="btn btn-success verify">Verify</button>
        </div>
      </div>
    </div>
  </div>
</div>

    <!--Orders Modal -->
>>>>>>> cc22b6e (initial commit)
    <div
      class="modal fade"
      id="orderModal"
      tabindex="-1"
      aria-labelledby="orderModalLabel"
      aria-hidden="true"
    >
<<<<<<< HEAD
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
=======
      <div
        class="modal-dialog modal-xl modal-dialog-centered"
        style="max-width: 100vw"
      >
        <div class="modal-content ms-5 me-5" style="width: 100vw">
>>>>>>> cc22b6e (initial commit)
          <div class="modal-header">
            <h5 class="modal-title h4" id="orderModalLabel">Order Service</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
<<<<<<< HEAD
            <!-- Order Table -->
            <div class="table-responsive">
              <table class="table table-hover table-body align-middle mb-0">
=======
            <div class="table-responsive" style="overflow-x: unset">
              <table
                class="table table-hover table-body align-middle mb-0 w-100"
              >
>>>>>>> cc22b6e (initial commit)
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Date</th>
                    <th>Order ID</th>
<<<<<<< HEAD
                    <th>Store</th>
                    <th>Amount</th>
                    <th>Delivery Boy</th>
                    <th>Status</th>
=======
                    <th>Amount</th>
                    <th>Customer Name</th>
                    <th>Delivery Boy</th>
                    <th>Delivery Location</th>
                    <th>Delivery Status</th>
                    <th>Payment Status</th>
>>>>>>> cc22b6e (initial commit)
                  </tr>
                </thead>
                <tbody style="font-size: 0.8rem">
                  <tr>
<<<<<<< HEAD
                    <td>1</td>
=======
                    <!--sr.no-->
                    <td>1</td>

                    <!--Date time-->
>>>>>>> cc22b6e (initial commit)
                    <td>
                      30 Apr 2025<br />
                      <small class="text-muted">02:41 AM</small>
                    </td>
<<<<<<< HEAD
                    <td>
                      <div class="d-flex align-items-center">
                        <img
                          src="./assets/images/img5.jpg"
                          class="avatar me-3 doctor-img"
                          alt="food"
                        />
                        <div>
                          <small class="text-muted"
                            ><b>ID:</b> ORDER7774468212</small
                          ><br />
                          <small class="text-muted"
                            ><b>quantity: </b>3kg | 4 pieces</small
                          >
                          <br />
=======

                    <!--order info-->
                    <td>
                      <div class="d-flex align-items-center">
                        <div>
                          <small class="text-muted"
                            ><b>ID: </b>ORDER7774468212</small
                          >
                          <br />
                          <small class="text-muted">Quantity: </small>
                          <br />
>>>>>>> cc22b6e (initial commit)
                        </div>
                      </div>
                    </td>

<<<<<<< HEAD
                    <td>
                      <small class="text-muted"><b>Vendor's: </b>abcd </small
                      ><br />
                      <small class="text-muted"><b>ID:</b> ABC7774468212</small>
                    </td>
                    <td>
                      <small class="text-muted"><b>amount: </b> ₹150.00</small
                      ><br />
                      <small class="text-muted"
                        ><b>payment-status: </b>online </small
                      ><br />
                    </td>

                    <td>
                      <small class="text-muted"><b>Name: </b>abcd </small><br />
                      <small class="text-muted"><b>ID:</b> ABC7774468212</small>
                    </td>
                    <td>
                      <span class="badge rounded-pill bg-success">
                        <i class="fas fa-check-circle me-1"></i>Complete
                      </span>
                    </td>
                  </tr>

                  <!-- You can add more rows as needed -->
=======
                    <!--amount-->
                    <td>₹150.00</td>

                    <td>
                      <div class="d-flex align-items-center">
                        <div>
                          <span class="mb-0">User Name</span><br />
                          <small class="text-muted"
                            ><b>User ID:</b> ORDER7774468212</small
                          >
                          <br />
                        </div>
                      </div>
                    </td>
                    <!--Rider details-->
                    <td>
                      <div class="d-flex align-items-center">
                        <div>
                          <span class="mb-0">Rider Name</span><br />
                          <small class="text-muted"
                            ><b>Rider ID:</b> ORDER7774468212</small
                          >
                          <br />
                        </div>
                      </div>
                    </td>
                    <td>
                      <div class="d-flex align-items-center">
                        <div>
                          <span> s-21, xy colony near pqr delhi, 203445 </span>
                        </div>
                      </div>
                    </td>

                    <td><span class="badge bg-success">Completed</span></td>
                    <td><span class="badge bg-success">Paid</span></td>
                  </tr>
>>>>>>> cc22b6e (initial commit)
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
<<<<<<< HEAD
    <!-- Cart Model  -->
    <div
      class="modal fade"
      id="bookingModal"
      tabindex="-1"
      aria-labelledby="bookingModalLabel"
=======

    <!-- Inventory Model  -->
    <div
      class="modal fade"
      id="inventoryModal"
      tabindex="-1"
      aria-labelledby="inventoryModalLabel"
>>>>>>> cc22b6e (initial commit)
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
<<<<<<< HEAD
            <h5 class="modal-title h4" id="bookingModalLabel">User Cart</h5>
=======
            <h5 class="modal-title h4" id="inventoryModalLabel">Inventory</h5>
>>>>>>> cc22b6e (initial commit)
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
<<<<<<< HEAD
            <!-- Table -->
            <table class="table table-hover table-body align-middle mb-0">
              <thead class="gradient-bg text-white">
                <tr>
                  <th>Sr. No.</th>
                  <th>Date/Time</th>
                  <th>Product</th>
                  <th>Quantity</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody style="font-size: 0.8rem">
                <!--row 1-->
                <tr>
                  <td>1</td>
                  <td>
                    4 may 2025<br />
                    <small class="text-muted">02:41 AM</small>
                  </td>
                  <td class="ps-4">
                    <div class="d-flex align-items-center">
                      <img
                        src="./assets/images/img5.jpg"
                        class="avatar me-3 doctor-img"
                        alt="food"
                      />
                      <div>
                        <h6 class="mb-0">Product Name:</h6>
                        <small class="text-muted"
                          ><b>ID:</b> BOOKING7774468212</small
                        ><br />
                        <small class="text-muted"><b>Unit:</b> 4Kg</small><br />
                      </div>
                    </div>
                  </td>
                  <td class="text-center">
                    <p>1</p>
                  </td>

                  <td>₹150.00</td>
                  <td>
                    <span class="badge rounded-pill bg-danger">
                      <i class="fas fa-hourglass-half me-1"></i>Pending
                    </span>
                  </td>
                </tr>
                <!--add more cart rows here-->
              </tbody>
            </table>
=======
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="gradient-bg text-white text-center">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Total Value</th>
                    <!-- <th>Expiry Date</th> -->
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.85rem" class="text-center">
                  <!--1 data row-->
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
                            ><b>ID:</b> Chicken7774468212</small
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
                    <!-- <td>15 Jul 2025</td> -->
                    <td>
                      <span class="badge rounded-pill bg-success"
                        >Available</span
                      >
                    </td>
                  </tr>

                  <!--2 data row-->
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
                            ><b>ID:</b> Chicken7774468212</small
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
                    <!-- <td>15 Jul 2025</td> -->
                    <td>
                      <span class="badge rounded-pill bg-success"
                        >Available</span
                      >
                    </td>
                  </tr>

                  <!-- Add more rows here -->
                </tbody>
              </table>
            </div>
>>>>>>> cc22b6e (initial commit)
          </div>
        </div>
      </div>
    </div>
<<<<<<< HEAD
    <!-- Payment Model  -->
    <div
      class="modal fade"
      id="walletModal"
      tabindex="-1"
      aria-labelledby="walletModalLabel"
=======

    <!-- Earning Model  -->
    <div
      class="modal fade"
      id="earningModal"
      tabindex="-1"
      aria-labelledby="earningModalLabel"
>>>>>>> cc22b6e (initial commit)
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
<<<<<<< HEAD
            <h5 class="modal-title h4" id="bookingModalLabel">User Payments</h5>
=======
            <h5 class="modal-title h4" id="earningModalLabel">Earning</h5>
>>>>>>> cc22b6e (initial commit)
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
<<<<<<< HEAD
            <div class="row">
              <!-- Table -->
              <table class="table table-hover table-body align-middle mb-0">
                <thead class="gradient-bg text-white">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Date</th>
                    <th>Service Details</th>
                    <th>Transactions</th>
                    <th>Amount</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.8rem">
                  <!--table row 1-->
=======
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="gradient-bg text-white text-center">
                  <tr>
                    <th>Sr. No.</th>
                    <th>Date</th>
                    <th>Product Details</th>
                    <th>User</th>
                    <th>Paid Price</th>
                    <th>Commision</th>
                    <th>Deposite</th>
                    <th>Earning</th>
                  </tr>
                </thead>
                <tbody style="font-size: 0.85rem" class="text-center">
                  <!--1 data row-->
>>>>>>> cc22b6e (initial commit)
                  <tr>
                    <td>1</td>
                    <td>
                      4 May 2025<br />
                      <small class="text-muted">02:41 AM</small>
                    </td>
                    <td>
<<<<<<< HEAD
                      <small class="text-muted"><b>ID: </b>CAP2345654</small
                      ><br />
                      <small class="text-muted">
                        <b>Name: </b>Chicken Beast</small
                      ><br />
                    </td>
                    <td class="ps-4">
                      <small class="text-muted"><b>ID: </b>TRAN2345654</small
                      ><br />
                      <small class="text-muted"><b>Method: </b>UPI</small>
                    </td>
                    <td>
                      <span class="badge rounded-pill text-success"
                        >+₹1000</span
                      >
                    </td>
                    <td>
                      <span class="badge rounded-pill bg-success">
                        <i class="fas fa-check-circle me-1"></i>Success
                      </span>
                    </td>
                  </tr>
                  <!--table row 2-->
                  <tr>
                    <td>1</td>
                    <td>
                      4 May 2025<br />
                      <small class="text-muted">02:41 AM</small>
                    </td>
                    <td>
                      <small class="text-muted"><b>ID: </b>CAP2345654</small
                      ><br />
                      <small class="text-muted">
                        <b>Name: </b>Chicken Beast</small
                      ><br />
                    </td>
                    <td class="ps-4">
                      <small class="text-muted"><b>ID: </b>TRAN2345655</small
                      ><br />
                      <small class="text-muted"><b>Method: </b>UPI</small>
                    </td>
                    <td>
                      <span class="badge rounded-pill text-danger">₹1000</span>
                    </td>
                    <td>
                      <span class="badge rounded-pill bg-danger">
                        <i class="fas fa-check-circle me-1"></i>Failed
                      </span>
                    </td>
                  </tr>
                  <!--Add more tables here-->
=======
                      <small class="text-muted"
                        ><b>ProductID: </b>123qwexawe12</small
                      >
                    </td>
                    <td>
                      <small class="text-muted"
                        ><b>ProductID: </b>123qwexawe12</small
                      >
                    </td>
                    <td>₹50000</td>
                    <td>₹500</td>
                    <td>₹2000</td>
                    <td>100000</td>
                  </tr>

                  <!--2nd item-->

                  <!-- Add more rows here -->
>>>>>>> cc22b6e (initial commit)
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