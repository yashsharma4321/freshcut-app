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
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
             <tbody class="text-center" style="font-size: 0.85rem">
@foreach ($groupedInventory as $index => $item)
<tr>
    <td>{{ $index + 1 }}</td>

    <td>
        {{ $item->created_at }}<br />
        <small class="text-muted">{{ $item->time }}</small>
    </td>

    <td class="text-start">
        <div class="d-flex align-items-center">
            <img
                src="{{ asset('uploads/products/' . $item->product_image) }}"
                class="user-avatar rounded-circle me-3"
                alt="Product Image"
                width="40"
                height="40"
            />
            <div>
                <h6 class="mb-0">{{ $item->product_name }}</h6>
                <small class="text-muted"><b>ID:</b> {{ $item->product_code }}</small><br />
                <small class="text-muted"><b>Category:</b> {{ $item->category_name }}</small>
            </div>
        </div>
    </td>

    <td>{{ $item->stock_quantity }}</td>
    <td>{{ $item->unit }}</td>
    <td>₹{{ number_format($item->price, 2) }}</td>
    <td>₹{{ number_format($item->total_value, 2) }}</td>

    <td>
        <span class="badge rounded-pill {{ $item->stock_quantity > 0 ? 'bg-success' : 'bg-danger' }}">
            {{ $item->stock_quantity > 0 ? 'Available' : 'Unavailable' }}
        </span>
    </td>

    <td class="text-end pe-4">
        <div class="dropdown">
            <button class="btn btn-action" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#inventoryModal{{$item->product_id}}">
                        <i class="fas fa-eye me-2"></i> View
                    </a>
                </li>
            </ul>
        </div>
    </td>
</tr>
@endforeach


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

    <!--view Modal--><!-- View Modal -->
@foreach ($groupedInventory as $item)
<div
  class="modal fade"
  id="inventoryModal{{ $item->product_id }}"
  tabindex="-1"
  aria-labelledby="inventoryModalLabel{{ $item->product_id }}"
  aria-hidden="true"
>
  <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 70vw">
    <div class="modal-content ms-5 me-5" style="width: 100vw">
      <div class="modal-header">
        <h5 class="modal-title h4 fw-bold" id="inventoryModalLabel{{ $item->product_id }}">
          Inventory Status - {{ $item->product_name }}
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
          <table class="table table-hover table-body align-middle mb-0 w-100">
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
              @foreach ($item->vendors as $vendor)
                <tr>
                  <td>
                    <span>{{ $vendor['owner_name'] }}</span><br />
                    <small class="text-muted"><b>ID:</b> VND{{ str_pad($vendor['id'], 3, '0', STR_PAD_LEFT) }}</small>
                  </td>
                  <td>{{ $vendor['shop_name'] }}</td>
                  <td>{{ $item->stock_quantity ?? '--' }}</td>
                  <td>{{ $item->unit }}</td>
                  <td>₹{{ number_format($item->price, 2) }}</td>
                  <td>₹{{ number_format($item->price, 2) }}</td>
                  <td>{{ $item->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}</td>
                  <td>
                    <span class="badge {{ $vendor['status'] === 'active' ? 'bg-success' : 'bg-danger' }}">
                      {{ ucfirst($vendor['status']) }}
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endforeach

  @endsection
    
@section('scripts')

@endsection