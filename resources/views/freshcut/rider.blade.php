@extends('freshcut.include.master')
@section('title', 'FreshCut Rider')

@section('content')

    <!--header section-->
   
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
                                    class="bi bi-truck icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Total Deliveries
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$deliveredOrders}}</h2>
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
                                    class="bi bi-calendar-check icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Today's Deliveries
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$todayDeliveries}}</h2>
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
                                    class="bi bi-hourglass-split icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Pending Deliveries
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$pendingDeliveries}}</h2>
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
                                    class="fa-solid fa-motorcycle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Total Riders
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$totalRiders}}</h2>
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
                                <th>SR.NO.</th>
                                <th>Name</th>
                                <th>Phone Number</th>
                                <th>E-mail</th>
                                <th>Orders Delivered</th>
                                <th>Current Status</th>
                                <th>Availability</th>
                                <th>Joined Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.8rem">
                            @foreach ($rider as $index => $user)
                                <tr id="row-{{ $user->id }}">
                                    <td>{{ $index + 1 }}</td>

                                    <td class="name">
                                        <span>{{ $user->first_name }} {{ $user->last_name }}</span><br />
                                        <small class="text-muted"><b>ID:</b> {{ $user->rider_code }}</small>
                                    </td>

                                    <td class="phone">{{ $user->phone_number }}</td>

                                    <td>{{ $user->email ?? 'N/A' }}</td>

                                    <td class="orders">{{ $user->orders_delivered ?? 0 }}</td>

                                    <td class="status">
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>

                                    <span class="d-none user-status-text">{{ strtolower($user->status) }}</span>

                                    </td>

                                    <td class="availability">
                                        <span
                                            class="badge bg-{{ $user->availability === 'available' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($user->availability) }}
                                        </span>
                                    </td>

                                    <td class="joined">{{ \Carbon\Carbon::parse($user->created_at)->format('Y-m-d') }}
                                    </td>
                                   <td class="text-end pe-4">
    <div class="dropdown">
        <button class="btn btn-action" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <!-- Icon -->
            <svg class="svg-inline--fa fa-ellipsis-vertical" aria-hidden="true" focusable="false"
                data-prefix="fas" data-icon="ellipsis-vertical" role="img" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 128 512">
                <path fill="currentColor"
                    d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z">
                </path>
            </svg>
        </button>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                    data-bs-target="#viewModal{{ $user->id }}">
                    <!-- Eye icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-eye-fill me-2" viewBox="0 0 16 16">
                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                        <path
                            d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                    </svg>
                    View
                </a>
            </li>
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#orderHistory{{ $user->id }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" fill="currentColor"
                                                            class="bi bi-bag-fill me-2" viewBox="0 0 16 16">
                                                            <path
                                                                d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                                        </svg>
                                                        Order
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#walletModal{{ $user->id }}"><svg
                                                            xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" fill="currentColor"
                                                            class="bi bi-wallet-fill me-2" viewBox="0 0 16 16">
                                                            <path
                                                                d="M1.5 2A1.5 1.5 0 0 0 0 3.5v2h6a.5.5 0 0 1 .5.5c0 .253.08.644.306.958.207.288.557.542 1.194.542s.987-.254 1.194-.542C9.42 6.644 9.5 6.253 9.5 6a.5.5 0 0 1 .5-.5h6v-2A1.5 1.5 0 0 0 14.5 2z" />
                                                            <path
                                                                d="M16 6.5h-5.551a2.7 2.7 0 0 1-.443 1.042C9.613 8.088 8.963 8.5 8 8.5s-1.613-.412-2.006-.958A2.7 2.7 0 0 1 5.551 6.5H0v6A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5z" />
                                                        </svg>
                                                        Wallet
                                                    </a>
                                                </li>
                                               <li>
                                                <form action="{{ route('rider.toggleStatus', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to toggle the status?');">
    @csrf
    <button type="submit" class="dropdown-item text-danger">
        @if ($user->status === 'active')
            <i class="bi bi-toggle-on me-2 text-success"></i> Deactivate
        @else
            <i class="bi bi-toggle-off me-2 text-danger"></i> Activate
        @endif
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
        Page <strong>{{ $rider->currentPage() }}</strong> of <strong>{{ $rider->lastPage() }}</strong> —
        Showing <strong>{{ $rider->firstItem() }}–{{ $rider->lastItem() }}</strong> of
        <strong>{{ $rider->total() }}</strong> entries
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0 gap-1">
            {{-- Previous Page Link --}}
            <li class="page-item {{ $rider->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                    href="{{ $rider->previousPageUrl() ?? '#' }}"
                    aria-label="Previous">
                    <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                </a>
            </li>

            {{-- Page Number Links --}}
            @for ($page = 1; $page <= $rider->lastPage(); $page++)
                <li class="page-item {{ $page == $rider->currentPage() ? 'active' : '' }}">
                    <a class="page-link px-3 rounded-pill"
                        href="{{ $rider->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            {{-- Next Page Link --}}
            <li class="page-item {{ !$rider->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                    href="{{ $rider->nextPageUrl() ?? '#' }}"
                    aria-label="Next">
                    Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>

    </main>

    <!--view details-->
    @foreach ($rider as $index => $rider)
    <div class="modal fade" id="viewModal{{ $rider->id }}" tabindex="-1" aria-labelledby="detailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="detailsModalLabel">
                        {{ $rider->first_name }} {{ $rider->last_name }}
                        <i class="fa-solid fa-circle-check fa-sm" style="color: #3aa3f2"></i>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                    <div class="modal-body" style="font-size: 0.8rem">
                        <!-- Rider Details -->
                        <div class="row g-3">
                            <h6><small class="fw-bold">Rider Details</small></h6>
                            <div class="col-md-3">
                                <h6><small>First Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->first_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Last Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->last_name }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Phone Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->phone_number }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Date Of Birth:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->date_of_birth ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>E-mail:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->email ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Address:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->address ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Pin Code:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->pincode ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="row g-3 pt-2">
                            <h6><small class="fw-bold">Bank Details</small></h6>
                            <div class="col-md-3">
                                <h6><small>A/C Holder Name:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">
                                   {{ optional($rider->riderBankDetail)->account_holder_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>A/C Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBankDetail->account_number ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>IFSC Code:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBankDetail->ifsc_code ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>UPI ID:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBankDetail->upi_id ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Document Info -->
                        <div class="row g-3 mt-2">
                            <h6><small class="fw-bold">Rider Documents</small></h6>
                            <div class="col-md-3">
                                <h6><small>PAN Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->pan_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>Driving License Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->driving_licence_number ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Photo Uploads -->
                        <div class="d-flex gap-4">
                            <div>
                                <h5 class="modal-title h4 mt-3">Photo of DL</h5>
                                <div class="d-flex flex-wrap">
                                    <a href="{{ $rider->driving_licence_photo ? asset('storage/' . $rider->driving_licence_photo) : '#' }}"
                                        target="_blank" class="d-flex flex-column">
                                        <img src="{{ $rider->driving_licence_photo ? asset('storage/' . $rider->driving_licence_photo) : asset('default.png') }}"
                                            alt="DL" style="height: 150px" />
                                    </a>
                                </div>
                            </div>
                            <div>
                                <h5 class="modal-title h4 mt-3">Profile Photo</h5>
                                <div class="d-flex flex-wrap">
                                    <a href="{{ $rider->profile_photo ? asset('storage/' . $rider->profile_photo) : '#' }}"
                                        target="_blank" class="d-flex flex-column">
                                        <img src="{{ $rider->profile_photo ? asset('storage/' . $rider->profile_photo) : asset('default.png') }}"
                                            alt="Profile" style="height: 150px" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end button mt-3">
                            <button class="reject">Reject</button>
                            <button class="verify">Verify</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Order Model  -->
{{-- @foreach ($rider as $user) --}}
    @foreach ($rider as $index => $rider)

    <div class="modal fade" id="orderHistory{{ $user->id }}" tabindex="-1" aria-labelledby="orderHistoryLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 100vw">
            <div class="modal-content ms-5 me-5" style="width: 100vw">
                <div class="modal-header">
                    <h5 class="modal-title h4">Order History -</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 w-100">
                            <thead class="gradient-bg text-white">
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Date/Time</th>
                                    <th>Order Code</th>
                                    <th>Product(s)</th>
                                    <th>User</th>
                                    <th>Location</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Order Status</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.85rem">
                                @forelse ($user->order ?? [] as $orderIndex => $order)
                                    <tr>
                                        <td>{{ $orderIndex + 1 }}</td>
                                        <td>
                                            {{ $order->created_at}}<br />
                                            <small class="text-muted">{{ $order->created_at }}</small>
                                        </td>
                                        <td>
                                            <b>{{ $order->order_code }}</b>
                                        </td>
                                        <td>
                                            @foreach ($order->order_items ?? [] as $item)
                                                <small class="text-muted">• {{ $item->product->product_name ?? 'N/A' }} (x{{ $item->quantity }})</small><br />
                                            @endforeach
                                        </td>
                                        <td>
                                            <small class="text-muted">ID: {{ $user->user_code }}</small>
                                    <small class="text-muted">Name: {{ $user->first_name }}</small>

                                        </td>
                                        <td>
                                            <small>{{ $order->location }}</small><br />
                                            <small class="text-muted">Lat: {{ $order->latitude }} | Lng: {{ $order->longitude }}</small>
                                        </td>
                                        <td>
                                            ₹{{ $order->total_amount }}
                                        </td>
                                        <td>
                                            <small>{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-{{ $order->status == 'delivered' ? 'success' : 'warning' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No orders found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Wallet Model  -->
    <div class="modal fade" id="walletModal{{ $user->id }}" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">

    {{-- <div class="modal fade" id="walletModal{{}}" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true"> --}}
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="detailsModalLabel">
                        Rider Wallet Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="font-size: 0.8rem">
                    <!-- Rider Wallet Info -->
                    <div class="row g-3">
                        <h6>
                            <small class="fw-bold">
                                Wallet Info
                                <i class="fa-solid fa-wallet fa-sm" style="color: #3aa3f2"></i>
                            </small>
                        </h6>
                        <div class="col-md-3">
                            <h6><small>Wallet Balance:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->wallet->balance}}</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Credited Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->wallet->last_credited_amount}}</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Debited Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->wallet->last_debited_amount}}</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Updated:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                                {{$user->wallet->updated_at}}
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Action Type:</small></h6>
                            <p class="border rounded px-3 py-2 m-0 text-success">
                                {{$user->wallet->transaction->action_type}}
                                </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->wallet->transaction->amount}}
</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Payment Mode:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">{{$user->wallet->transaction->payment_mode}}</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Status:</small></h6>
                            <p class="border rounded px-3 py-2 m-0 text-success">{{$user->wallet->transaction->status}}</p>
                        </div>
                        <div class="col-md-6">
                            <h6><small>Description:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                              {{$user->wallet->transaction->description}}
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Date & Time:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                              {{$user->wallet->transaction->created_at}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
@if(session('success'))
    <div class="alert alert-success position-fixed top-0 end-0 m-3 z-1050 shadow" style="min-width: 250px;">
        {{ session('success') }}
    </div>
@endif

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

                tableRows.forEach(row => {
                    const regDateText = row.children[7]?.innerText.trim(); // Date is in second column
                    const nameIDText = row.children[1]?.innerText.toLowerCase().trim(); // Third column
                    const phoneText = row.children[2]?.innerText.toLowerCase().trim(); // Fourth column
                    const statusText = row.querySelector('.user-status-text')?.innerText.toLowerCase()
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




// function toggleStatus(riderId, currentStatus, element) {
//     let tokenMeta = document.querySelector('meta[name="csrf-token"]');
// let csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
//     let newStatus = currentStatus === 'active' ? 'inactive' : 'active';
//     console.log(newStatus);
//     console.log(riderId);

//     fetch(`/api/rider/toggle-status/${riderId}`, {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//         },
//         body: JSON.stringify({ status: newStatus })
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             // Update text/icon without reload
//             element.innerHTML = newStatus === 'active'
//                 ? '<i class="bi bi-toggle-on me-2 text-success"></i> Deactivate'
//                 : '<i class="bi bi-toggle-off me-2 text-danger"></i> Activate';
//         } else {
//             alert('Failed to update status');
//         }
//     })
//     .catch(error => {
//         console.error(error);
//         alert('Something went wrong!');
//     });
// }



</script>
  


@endsection
