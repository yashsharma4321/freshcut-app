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
                                class="bi bi-people icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">Total Users</div>
                            </span>
                            <h2 class="mb-0">{{ $totalUsers }}</h2>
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
                            <i
                                class="bi bi-person-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Active Users
                                </div>
                            </span>
                            <h2 class="mb-0">{{ $activeUsers }}</h2>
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
                                class="bi bi-person-x icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Inactive Users
                                </div>
                            </span>
                            <h2 class="mb-0">{{ $inactiveUsers }}</h2>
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
    <div class="d-flex row rounded bg-light justify-content-between" style="margin-bottom: 20px">
        <div class="col-md-2">
            <input type="text" id="searchFilter" class="form-control form-control-sm rounded-pill"
                style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
                placeholder="Search" />
        </div>
        <div class="col-md-2">
            <input type="text" id="searchFilter1" class="form-control form-control-sm rounded-pill"
                style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              "
                placeholder="Mobile No." />
        </div>
        <div class="col-md-2">
            <select id="filterService" class="form-control form-control-sm rounded-pill"
                style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              ">
                <option value="">Status</option>
                <option value="active">Active</option>

                <option value="inactive">Deactive</option>
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" id="minDate" class="form-control form-control-sm rounded-pill" title="From Date"
                style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              " />
        </div>
        <div class="col-md-2">
            <input type="date" id="maxDate" class="form-control form-control-sm rounded-pill" title="To Date"
                style="
                width: 100%;

                border-radius: 12px;
                background: rgba(241, 245, 249, 0.6);
                font-size: 1rem;
                transition: all 0.3s ease;
              " />
        </div>
        <div class="col-md-1">
            <button type="reset" id="resetDateFilter" class="btn btn-primary btn-sm rounded-pill"
                style="color: var(-lightyellow)">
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
                            <th class="ps-4">User ID.</th>
                            <th class="ps-4">Contact</th>
                            <th>Password</th>
                            <th>Location</th>
                            <th>Status</th>

                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.8rem">
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}<br />
                                    <small
                                        class="text-muted">{{ \Carbon\Carbon::parse($user->created_at)->format('h:i A') }}</small>
                                </td>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <span class="mb-0">{{ $user->user_code }}</span><br />
                                            <small class="text-muted"><b>ID:</b> {{ $user->user_code }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span>{{ $user->phone_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span>••••••••</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        @foreach ($user->address as $address)
                                        
                                       
                                        <span>{{$address->address_line}}</span></br>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge rounded-pill {{ $user->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                        <i class="fas fa-signal"></i> {{ ucfirst($user->status) }}
                                    </span>
                                    <span class="d-none vendor-status-text">{{ strtolower($user->status) }}</span>

                                </td>
                                <td class="text-end pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-action" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <!-- View Details -->
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#viewModal-{{$user->id}}">
                                                    <i class="bi bi-eye-fill me-2"></i> View
                                                </a>
                                            </li>

                                            <!-- Orders -->
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#orderModal-{{$user->id}}">
                                                    <i class="bi bi-bag-fill me-2"></i> Orders
                                                </a>
                                            </li>

                                            <!-- Cart -->
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#bookingModal-{{$user->id}}">
                                                    <i class="bi bi-cart-fill me-2"></i> Cart
                                                </a>
                                            </li>

                                            <!-- Payment -->
                                            <li>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                    data-bs-target="#walletModal-{{$user->id}}">
                                                    <i class="bi bi-cash-stack me-2"></i> Payment
                                                </a>
                                            </li>

                                            <!-- Activate / Deactivate -->
                                            <li>

                                                
                                                <form action="{{ route('users.toggleStatus') }}" method="POST">
    @csrf
    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <button type="submit"
        class="dropdown-item {{ $user->status === 'active' ? 'text-danger' : 'text-success' }}">
        <i class="fas fa-toggle-{{ $user->status === 'active' ? 'off' : 'on' }} me-2"></i>
        {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
    </button>
</form>

                                            </li>
                                        </ul>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

   <!-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Page <strong>{{ $users->currentPage() }}</strong> of <strong>{{ $users->lastPage() }}</strong> —
        Showing <strong>{{ $users->firstItem() }}–{{ $users->lastItem() }}</strong> of
        <strong>{{ $users->total() }}</strong> entries
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0 gap-1">

            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link px-3 rounded-pill">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link px-3 rounded-pill" href="{{ $users->previousPageUrl() }}" rel="prev">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                    </a>
                </li>
            @endif

            {{-- Page Number Links --}}
            @for ($i = 1; $i <= $users->lastPage(); $i++)
                <li class="page-item {{ $i == $users->currentPage() ? 'active' : '' }}">
                    <a class="page-link px-3 rounded-pill" href="{{ $users->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Next Page Link --}}
            @if ($users->hasMorePages())
                <li class="page-item">
                    <a class="page-link px-3 rounded-pill" href="{{ $users->nextPageUrl() }}" rel="next">
                        Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link px-3 rounded-pill">
                        Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                    </span>
                </li>
            @endif

        </ul>
    </nav>
</div>

    </main>

    <!-- View Modal -->
                            @foreach ($users as $index => $user)

    <div class="modal fade" id="viewModal-{{$user->id}}" tabindex="-1" aria-labelledby="detailsModalLabel-{{$user->id}}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="detailsModalLabel-{{$user->id}}">User Details {{$user->first_name}}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="font-size: 0.8rem">
                    <!--User details-->
                    <div class="row g-3">
                        <div class="col-md-3">
                            <h6><small>First Name:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->first_name}}</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Name:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->last_name}}</p>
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
@foreach ($user->address as $address)
        <tr>
            <td>1</td>
            <td>{{$address->house_no ?? 'N/A' }}</td>
            <td>{{ $address->floor ?? 'N/A' }}</td>
            <td>{{ $address->landmark ?? 'N/A' }}</td>
            <td>{{ ucfirst($address->label ?? 'N/A') }}</td>
            <td>{{ $address->address_line ?? 'N/A' }}</td>
            <td>{{ $address->receiver_phone_number ?? 'N/A' }}</td>
        </tr>
   
@endforeach
</tbody>


                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    <!-- Order Modal -->
    @foreach ($users as $index => $user)
    <div class="modal fade" id="orderModal-{{$user->id}}" tabindex="-1" aria-labelledby="orderModalLabel-{{$user->id}}" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="orderModalLabel-{{$user->id}}">Order Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Order Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-body align-middle mb-0">
                            <thead class="gradient-bg text-white">
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Store</th>
                                    <th>Amount</th>
                                    <th>Delivery Boy</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                           <tbody style="font-size: 0.8rem">
    @forelse ($user->myorder as $index => $myorder)
        @foreach ($myorder->order_items as $itemIndex => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    {{ $myorder->created_at }}<br />
                    <small class="text-muted">{{ $myorder->created_at }}</small>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('uploads/products/' . ($item->product->product_image ?? 'default.jpg')) }}"
                             class="avatar me-3 doctor-img" alt="food" />
                        <div>
                            <small class="text-muted"><b>ID:</b> {{ $myorder->order_code ?? 'N/A' }}</small><br />
                            <small class="text-muted">
                                <b>Quantity:</b> {{ $item->quantity ?? 'N/A' }}
                            </small>
                        </div>
                    </div>
                </td>
                <td>
                    <small class="text-muted"><b>Vendor: </b>{{ $myorder->vendor->shop_name ?? 'N/A' }}</small><br />
                    <small class="text-muted"><b>ID:</b> {{ $myorder->vendor->vendor_code ?? 'N/A' }}</small>
                </td>
                <td>
                    <small class="text-muted"><b>Amount: </b> ₹{{ number_format($item->price, 2) }}</small><br />
                    <small class="text-muted"><b>Payment: </b>{{ ucfirst($myorder->payment_status ?? 'N/A') }}</small>
                </td>
                <td>
                    <small class="text-muted"><b>User: </b>{{ $myorder->user->first_name ?? 'N/A' }}</small><br />
                    <small class="text-muted"><b>ID:</b> {{ $myorder->user->user_code ?? 'N/A' }}</small>
                </td>
                <td>
                    <span class="badge rounded-pill {{ $myorder->status == 'complete' ? 'bg-success' : 'bg-warning' }}">
                        <i class="fas {{ $myorder->status == 'complete' ? 'fa-check-circle' : 'fa-clock' }} me-1"></i>
                        {{ ucfirst($myorder->status) }}
                    </span>
                </td>
            </tr>
        @endforeach
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted">No orders found.</td>
        </tr>
    @endforelse
</tbody>


                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
        @endforeach

    <!-- Cart Model  -->
@foreach ($users as $userIndex => $user)
    <div class="modal fade" id="bookingModal-{{$user->id}}" tabindex="-1" aria-labelledby="bookingModalLabel-{{$user->id}}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="bookingModalLabel-{{$user->id}}">User Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Table -->
                    <table class="table table-hover table-body align-middle mb-0">
                        <thead class="gradient-bg text-white">
                            <tr>
                                <th>Sr. No.</th>
                                <th>Date/Time</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                                {{-- <th>Status</th> --}}
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.8rem">
                            @forelse ($user->mycart ?? [] as $cartIndex => $cart)
                                <tr>
                                    <td>{{ $cartIndex + 1 }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($cart->created_at)->format('d M Y') }}<br />
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($cart->created_at)->format('h:i A') }}</small>
                                    </td>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('uploads/products/' . ($cart->product->product_image ?? 'default.jpg')) }}" class="avatar me-3 doctor-img" alt="food" />
                                            <div>
                                                <h6 class="mb-0">{{ $cart->product->product_name ?? 'N/A' }}</h6>
                                                <small class="text-muted"><b>ID:</b> {{ $cart->product->product_code ?? 'N/A' }}</small><br />
                                                <small class="text-muted"><b>Unit:</b> {{ $cart->product->quantity ?? '' }}{{ $cart->product->unit ?? '' }}
                                                    @if (!empty($cart->product->piece))
                                                        | {{ $cart->product->piece }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{ $cart->quantity ?? 0 }}
                                    </td>
                                    <td>₹{{ number_format($cart->price ?? 0, 2) }}</td>
                                    {{-- <td>
                                        <span class="badge rounded-pill bg-danger">
                                            <i class="fas fa-hourglass-half me-1"></i>Pending
                                        </span>
                                    </td> --}}
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No cart items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach

    <!-- Payment Model  -->
    @foreach ($users as $userIndex => $user)
    <div class="modal fade" id="walletModal-{{ $user->id }}" tabindex="-1" aria-labelledby="walletModalLabel-{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="walletModalLabel-{{ $user->id }}">User Payments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Transaction Table -->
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
                                {{-- @if (!empty($user->transactions)) --}}
                                  @forelse ($user->transaction ?? [] as $index => $transaction)
                                    {{-- @forelse ($user->transactions as $index => $transaction) --}}
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y') }}<br />
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($transaction->created_at)->format('h:i A') }}
                                                </small>
                                            </td>
                                            <td>
                                                <small class="text-muted"><b>ID: </b>{{ $transaction->order->order_code ?? 'N/A' }}</small><br />
@foreach ($transaction->order->order_items as $item)
    <small class="text-muted">
        <b>Product:</b> {{ $item->product->product_name ?? 'N/A' }}
    </small><br />
@endforeach

                                                {{-- <small class="text-muted"><b>Name: </b>
                                                    @php
                                                        $firstItem = $transaction->order->orderItems->first() ?? null;
                                                    @endphp
                                                    {{ $firstItem->product->product_name ?? 'N/A' }}
                                                </small> --}}
                                            </td>
                                            <td>
                                                <small class="text-muted"><b>ID: </b>{{ $transaction->transaction_id ?? 'N/A' }}</small><br />
                                                <small class="text-muted"><b>Method: </b>{{ strtoupper($transaction->payment_method ?? 'N/A') }}</small>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill text-{{ $transaction->status == 'success' ? 'success' : 'danger' }}">
                                                    ₹{{ number_format($transaction->amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-{{ $transaction->status == 'success' ? 'success' : 'danger' }}">
                                                    <i class="fas fa-{{ $transaction->status == 'success' ? 'check-circle' : 'times-circle' }} me-1"></i>
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No transactions found.</td>
                                        </tr>
                                    @endforelse
                                {{-- @else
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No transactions available.</td>
                                    </tr> --}}
                                {{-- @endif --}}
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('searchFilter'); // Name/ID Search
            const phoneInput = document.getElementById('searchFilter1'); // Mobile No.
            const statusSelect = document.getElementById('filterService'); // Status dropdown
            const minDateInput = document.getElementById('minDate'); // From Date
            const maxDateInput = document.getElementById('maxDate'); // To Date
            const resetButton = document.getElementById('resetDateFilter'); // Reset button

            const tableRows = document.querySelectorAll('table tbody tr'); // All table rows

            function filterTable() {
                const nameVal = nameInput.value.toLowerCase().trim();
                const phoneVal = phoneInput.value.toLowerCase().trim();
                const statusVal = statusSelect.value.toLowerCase().trim();
                console.log(statusVal);
                const minDate = new Date(minDateInput.value);
                const maxDate = new Date(maxDateInput.value);
                console.log(minDate);
                tableRows.forEach(row => {
                    const regDateText = row.children[1]?.innerText.trim(); // Date is in second column
                    console.log(regDateText);
                    const nameIDText = row.children[2]?.innerText.toLowerCase().trim(); // Third column
                    const phoneText = row.children[3]?.innerText.toLowerCase().trim(); // Fourth column
                    const statusText = row.querySelector('.vendor-status-text')?.innerText.toLowerCase()
                        .trim() || '';

                    let regDate = new Date(regDateText?.split('\n')[0]); // Extract date only

                    let match = true;

                    // Filters
                    if (nameVal && !nameIDText.includes(nameVal)) match = false;
                    if (phoneVal && !phoneText.includes(phoneVal)) match = false;
                    if (statusVal && statusText !== statusVal) match = false;
                    if (minDateInput.value && regDate < minDate) match = false;
                    if (maxDateInput.value && regDate > maxDate) match = false;

                    row.style.display = match ? '' : 'none';
                });
            }

            // Event listeners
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


@endsection
