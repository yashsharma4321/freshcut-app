@extends('freshcut.include.master')
@section('title', 'FreshCut Partner')

@section('content')


        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Users -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center text-center">
                        <div class="mb-2">
                            <div class="icon-container position-relative">
                                <div class="icon-bubble gradient-purple"></div>
                                <i
                                    class="bi bi-bag icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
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
                    <div class="card-body d-flex flex-column align-items-center text-center">
                        <div class="mb-2">
                            <div class="icon-container position-relative">
                                <div class="icon-bubble gradient-green"></div>
                                <i class="bi bi-person-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"
                                    class="bi bi-bag-plus-fill icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">



                                        Today's Orders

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
                    <div class="card-body d-flex flex-column align-items-center text-center">
                        <div class="mb-2">
                            <div class="icon-container position-relative">
                                <div class="icon-bubble gradient-red"></div>
                                <i
                                    class="bi bi-bag-dash icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Pending Orders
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
                    <div class="card-body d-flex flex-column align-items-center text-center">
                        <div class="mb-2">
                            <div class="icon-container position-relative">
                                <div class="icon-bubble gradient-purple"></div>
                                <i
                                    class="bi bi-bag-check-fill icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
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
        <div class="d-flex row rounded bg-light justify-content-between mb-3">
            <div class="col-md-2">
                <input type="text" id="searchName" class="form-control form-control-sm rounded-pill"
                    placeholder="Search" />
            </div>
            <div class="col-md-2">
                <input type="text" id="searchPhone" class="form-control form-control-sm rounded-pill"
                    placeholder="Mobile No." />
            </div>
            <div class="col-md-2">
                <select id="filterStatus1" class="form-control form-control-sm rounded-pill">
                    <option value="">Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" id="minDate" class="form-control form-control-sm rounded-pill" />
            </div>
            <div class="col-md-2">
                <input type="date" id="maxDate" class="form-control form-control-sm rounded-pill" />
            </div>
            <div class="col-md-1">
                <button type="button" id="resetFilters" class="btn btn-sm btn-secondary rounded-pill">Reset</button>
            </div>
        </div>

        <!-- User Table -->
        <div class="rounded-3 border-0">
            <div class="card-body p-0">
                <div>
                    <table class="table table-hover table-body align-middle mb-0">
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
                            @foreach ($vendors as $index => $vendor)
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
                                        {{ $vendor->phone_number }}
                                    </td>

                                    {{-- 5. Password (hashed, so usually you won’t display it— consider masking or removing) --}}
                                    <td class="ps-4">
                                        {{ $vendor->shop_name }}
                                    </td>

                                    {{-- 6. Location --}}


                                    {{-- 7. Status --}}
                                    <td>
                                        <button type="button" class="btn toggle-status-btn"
                                            data-id="{{ $vendor->id }}">
                                            <i class="fas {{ strtolower($vendor->status) === 'active' ? 'fa-toggle-on text-success' : 'fa-toggle-off text-danger' }}"
                                                style="font-size: 1.5rem;"></i>
                                        </button>
                                        <span class="d-none vendor-status-text">{{ strtolower($vendor->status) }}</span>
                                        {{-- hidden actual status --}}
                                    </td>






                                    {{-- 8. Actions --}}
                                    <td class="text-end pe-4">
                                        <div class="dropdown">
                                            <button class="btn btn-action" type="button" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <!-- Vertical Ellipsis SVG -->
                                                <svg class="svg-inline--fa fa-ellipsis-vertical" aria-hidden="true"
                                                    focusable="false" data-prefix="fas" data-icon="ellipsis-vertical"
                                                    role="img" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 128 512">
                                                    <path fill="currentColor"
                                                        d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z" />
                                                </svg>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end"
                                                style="inset: -57px 42px auto auto !important">
                                                <!-- View -->
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#viewModal-{{ $vendor->id }}">
                                                        <i class="bi bi-eye-fill me-2"></i> View
                                                    </a>
                                                </li>
                                                <!-- Orders -->
                                                                                            <li>
                                                    <a class="dropdown-item" href="#" 
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#orderModal-{{$vendor->id }}"
                                                    data-id="{{ $vendor->id }}"> <!-- 👈 pass vendor/order ID here -->
                                                        <i class="bi bi-receipt me-2"></i> Orders
                                                    </a>
                                                </li>

                                                <!-- Inventory -->
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#inventoryModal">
                                                        <i class="bi bi-box-seam-fill me-2"></i> Inventory
                                                    </a>
                                                </li>
                                                <!-- Earnings -->
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#earningModal">
                                                        <i class="bi bi-currency-rupee me-2"></i> Earnings
                                                    </a>
                                                </li>

                                                <!-- Deactivate -->
                                                <li>
                                                    <form action="{{ route('vendors.toggleStatus') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id"
                                                            value="{{ $vendor->id }}">
                                                        <button type="submit"
                                                            class="dropdown-item {{ $vendor->status === 'active' ? 'text-danger' : 'text-success' }}">
                                                            <i
                                                                class="fas {{ $vendor->status === 'active' ? 'fa-toggle-off' : 'fa-toggle-on' }} me-2"></i>
                                                            {{ $vendor->status === 'active' ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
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
        </div>

        <!-- Pagination -->
       <div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Page <strong>{{ $vendors->currentPage() }}</strong> of <strong>{{ $vendors->lastPage() }}</strong> —
        Showing <strong>{{ $vendors->firstItem() }}–{{ $vendors->lastItem() }}</strong> of
        <strong>{{ $vendors->total() }}</strong> entries
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0 gap-1">
            {{-- Previous Page Link --}}
            <li class="page-item {{ $vendors->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                   href="{{ $vendors->previousPageUrl() ?? '#' }}"
                   aria-label="Previous">
                    <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                </a>
            </li>

            {{-- Page Number Links --}}
            @for ($page = 1; $page <= $vendors->lastPage(); $page++)
                <li class="page-item {{ $page == $vendors->currentPage() ? 'active' : '' }}">
                    <a class="page-link px-3 rounded-pill"
                       href="{{ $vendors->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            {{-- Next Page Link --}}
            <li class="page-item {{ !$vendors->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                   href="{{ $vendors->nextPageUrl() ?? '#' }}"
                   aria-label="Next">
                    Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>

    </main>

    <!--view details-->



    <!-- View Modal for Vendor -->
    @foreach ($vendors as $vendor)
        <div class="modal fade" id="viewModal-{{ $vendor->id }}" tabindex="-1"
            aria-labelledby="viewModalLabel-{{ $vendor->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title h4" id="viewModalLabel-{{ $vendor->id }}">
                            Partner_{{ $vendor->id }}
                            <i class="fa-solid fa-circle-check fa-sm" style="color: #3aa3f2"></i>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body" style="font-size: 0.8rem">
                        <!-- Partner Details -->
                        <div class="row g-3">
                            <h6><small class="fw-bold">Partners Details</small></h6>
                            <div class="col-md-3">
                                <h6><small>First Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->first_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Last Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->last_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Phone Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->phone_number }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Shop Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->shop_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Owner Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->owner_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Shop Address:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->shop_address }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Pin Code:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->pin_code }}</p>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="row g-3 mt-3">
                            <h6><small class="fw-bold">Bank Details</small></h6>
                            <div class="col-md-3">
                                <h6><small>Branch:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                    {{ optional($vendor->vendorBankDetail)->bank_branch ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>A/C Holder Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                    {{ optional($vendor->vendorBankDetail)->account_holder_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>A/C Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                    {{ optional($vendor->vendorBankDetail)->account_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>IFSC Code:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                    {{ optional($vendor->vendorBankDetail)->ifsc_code ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>UPI ID:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                    {{ optional($vendor->vendorBankDetail)->upi_id ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Document Details -->
                        <div class="row g-3 mt-3">
                            <h6><small class="fw-bold">User Documents</small></h6>
                            <div class="col-md-3">
                                <h6><small>PAN Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->pan_number }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>FSSAI License Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $vendor->food_license_number }}</p>
                            </div>
                        </div>

                        <!-- Photo Section -->
                        <div class="d-flex gap-4">
                            <div>
                                <h5 class="modal-title h4 mt-3">Photo of Shop</h5>
                                <div class="d-flex flex-wrap">
                                    <a href="{{ asset('storage/' . $vendor->shop_photo) }}" target="_blank"
                                        class="d-flex flex-column">
                                        <img src="{{ asset('storage/' . $vendor->shop_photo) }}" alt="Shop Photo"
                                            style="height: 150px" />
                                    </a>
                                </div>
                            </div>
                            <div>
                                <h5 class="modal-title h4 mt-3">Photo of Food License</h5>
                                <div class="d-flex flex-wrap">
                                    <a href="{{ asset('storage/' . $vendor->food_license_photo) }}" target="_blank"
                                        class="d-flex flex-column">
                                        <img src="{{ asset('storage/' . $vendor->food_license_photo) }}"
                                            alt="Food License" style="height: 150px" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end button mt-4">
                            <form action="{{ route('vendors.updateStatus') }}" method="POST"
                                class="d-flex justify-content-end mt-4">
                                @csrf
                                <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">

                                <button type="submit" name="verification_status" value="reject"
                                    class="btn btn-danger me-2">Reject</button>
                                <button type="submit" name="verification_status" value="verify"
                                    class="btn btn-success">Verify</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <!--Orders Modal -->
    <!-- Order Modal -->
@foreach ($vendors as $vendor)
    <div class="modal fade" id="orderModal-{{ $vendor->id }}" tabindex="-1" aria-labelledby="orderModalLabel-{{ $vendor->id }}" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content ms-5 me-5">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderModalLabel-{{ $vendor->id }}">Orders for Partner #{{ $vendor->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-body align-middle w-100">
                            <thead class="gradient-bg text-white">
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Customer</th>
                                    <th>Rider</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.8rem">
                                @php $sr = 1; @endphp
                                @foreach($orders as $order)
                                    @if($order->vendor_id === $vendor->id)
                                        <tr>
                                            <td>{{ $sr++ }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}<br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('h:i A') }}</small>
                                            </td>
                                           <td>
    {{-- Order ID --}}
    <small class="text-muted"><b>ID:</b> ORDER{{ $order->order_code }}</small><br>

    {{-- Total quantity --}}
    <small class="text-muted">
        Qty: {{ $order->items->sum('quantity') }}
    </small><br>

    {{-- Total amount --}}
    <small class="text-muted">
        Total: ₹{{ number_format($order->items->sum(fn($item) => $item->quantity * $item->price), 2) }}
    </small>

    {{-- Optional: List of all products in order --}}
    @foreach ($order->items as $item)
        <br>
        <small class="text-muted">
            • Product ID: {{ $item->product_id }},
            Qty: {{ $item->quantity }},
            ₹{{ $item->quantity * $item->price }}
        </small>
    @endforeach
</td>

                                            <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                {{ $order->user->first_name ?? 'N/A' }}<br>
                                                <small class="text-muted">USER{{ $order->user->user_code ?? '' }}</small>
                                            </td>
                                            <td>
                                                {{ $order->rider->first_name ?? 'N/A' }}<br>
                                                <small class="text-muted">RIDER{{ $order->rider->id ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $order->location ?? 'N/A' }}</td>
                                            <td><span class="badge bg-success">{{ ucfirst($order->status) }}</span></td>
                                            <td>
                                                <span class="badge bg-{{ $order->payment_status === 'cash_on_delivery' ? 'warning' : 'success' }}">
                                                    {{ $order->payment_status === 'cash_on_delivery' ? 'COD' : ucfirst($order->payment_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach

                                @if ($sr === 1)
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No orders found for this vendor.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach


    <!-- Inventory Model  -->
    <div class="modal fade" id="inventoryModal" tabindex="-1" aria-labelledby="inventoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="inventoryModalLabel">Inventory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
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
                                            <img src="./assets/images/img2.jpg" class="user-avatar rounded-circle me-3"
                                                alt="Product Image" width="40" height="40" />
                                            <div>
                                                <h6 class="mb-0">Chicken Breast</h6>
                                                <small class="text-muted"><b>ID:</b> Chicken7774468212</small><br />
                                                <small class="text-muted"><b>Category:</b> Poultry</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>50</td>
                                    <td>Kg</td>
                                    <td>₹200</td>
                                    <td>₹10,000</td>
                                    <!-- <td>15 Jul 2025</td> -->
                                    <td>
                                        <span class="badge rounded-pill bg-success">Available</span>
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
                                            <img src="./assets/images/img2.jpg" class="user-avatar rounded-circle me-3"
                                                alt="Product Image" width="40" height="40" />
                                            <div>
                                                <h6 class="mb-0">Chicken Breast</h6>
                                                <small class="text-muted"><b>ID:</b> Chicken7774468212</small><br />
                                                <small class="text-muted"><b>Category:</b> Poultry</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>50</td>
                                    <td>Kg</td>
                                    <td>₹200</td>
                                    <td>₹10,000</td>
                                    <!-- <td>15 Jul 2025</td> -->
                                    <td>
                                        <span class="badge rounded-pill bg-success">Available</span>
                                    </td>
                                </tr>

                                <!-- Add more rows here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earning Model  -->
    <div class="modal fade" id="earningModal" tabindex="-1" aria-labelledby="earningModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="earningModalLabel">Earning</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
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
                                <tr>
                                    <td>1</td>
                                    <td>
                                        4 May 2025<br />
                                        <small class="text-muted">02:41 AM</small>
                                    </td>
                                    <td>
                                        <small class="text-muted"><b>ProductID: </b>123qwexawe12</small>
                                    </td>
                                    <td>
                                        <small class="text-muted"><b>ProductID: </b>123qwexawe12</small>
                                    </td>
                                    <td>₹50000</td>
                                    <td>₹500</td>
                                    <td>₹2000</td>
                                    <td>100000</td>
                                </tr>

                                <!--2nd item-->

                                <!-- Add more rows here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('searchName');
            const phoneInput = document.getElementById('searchPhone');
            const statusSelect = document.getElementById('filterStatus1');
            const minDateInput = document.getElementById('minDate');
            const maxDateInput = document.getElementById('maxDate');
            const resetButton = document.getElementById('resetFilters');
            const tableRows = document.querySelectorAll('table tbody tr');

            function filterTable() {
                const nameVal = nameInput.value.toLowerCase();
                const phoneVal = phoneInput.value.toLowerCase();
                const statusVal = statusSelect.value.trim().toLowerCase(); // FIXED
                const minDate = new Date(minDateInput.value);
                const maxDate = new Date(maxDateInput.value);

                tableRows.forEach(row => {
                    const regDateText = row.children[1]?.innerText.trim();
                    const nameIDText = row.children[2]?.innerText.toLowerCase();
                    const phoneText = row.children[3]?.innerText.toLowerCase();

                    const statusIcon = row.querySelector('.toggle-status-btn i');
                    const statusSpan = row.querySelector('.vendor-status-text');
                    const status = statusSpan?.innerText.trim().toLowerCase() || '';
                    console.log(status);
                    const regDate = new Date(regDateText.split('\n')[0]);

                    let match = true;

                    if (nameVal && !nameIDText.includes(nameVal)) match = false;
                    if (phoneVal && !phoneText.includes(phoneVal)) match = false;
                    if (statusVal && status !== statusVal) match = false;
                    if (minDateInput.value && regDate < minDate) match = false;
                    if (maxDateInput.value && regDate > maxDate) match = false;

                    row.style.display = match ? '' : 'none';
                });
            }

            nameInput.addEventListener('input', filterTable);
            phoneInput.addEventListener('input', filterTable);
            statusSelect.addEventListener('change', filterTable);
            minDateInput.addEventListener('change', filterTable);
            maxDateInput.addEventListener('change', filterTable);

            resetButton.addEventListener('click', () => {
                nameInput.value = '';
                phoneInput.value = '';
                statusSelect.value = '';
                minDateInput.value = '';
                maxDateInput.value = '';
                filterTable();
            });
        });
    </script>



    @if (session('success'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const toast = document.createElement('div');
                toast.className =
                    'toast align-items-center text-white bg-success border-0 position-fixed top-0 end-0 m-4 show';
                toast.style.zIndex = 9999;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');
                toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
                document.body.appendChild(toast);
            });
        </script>
    @endif

@endsection
