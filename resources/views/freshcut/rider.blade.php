@extends('freshcut.include.master')
@section('title', 'FreshCut Rider')

@section('content')

    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Fresh Cut</a>
        <div class="d-flex ms-auto" id="hoverDropdown">
            <div class="dropdown">
                <div class="d-flex align-items-center gap-2 p-1" type="button" id="userDropdown" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <div class="online">
                        <img src="./assets/images/profile-pic.png" alt="Admin" class="rounded-circle" width="40"
                            height="40" />
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="min-width: 250px">
                    <li class="d-flex align-items-center gap-2 px-3 py-2">
                        <img src="./assets/images/profile-pic.png" alt="Admin" class="rounded-circle" width="35"
                            height="35" />
                        <div>
                            <h6 class="mb-0">Adil Hussain</h6>
                            <small class="text-muted">adil@example.com</small>
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <span class="dropdown-item-text text-muted small">adil@example.com</span>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear me-2"></i>Settings
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="login.html">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    </nav>

    <!--header section-->
    <div class="p-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold text-dark mb-0">Vendors Details</h1>

            <div class="d-flex col-md-3 justify-content-end">
                <button class="btn mr-1 rounded-circle btn-icon me-2" style="color: var(--excel)" id="exportExcel"
                    title="Excel">
                    <svg class="svg-inline--fa fa-file-excel" style="font-size: 26px" aria-hidden="true" focusable="false"
                        data-prefix="fas" data-icon="file-excel" role="img" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 384 512" data-fa-i2svg="">
                        <path fill="currentColor"
                            d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM155.7 250.2L192 302.1l36.3-51.9c7.6-10.9 22.6-13.5 33.4-5.9s13.5 22.6 5.9 33.4L221.3 344l46.4 66.2c7.6 10.9 5 25.8-5.9 33.4s-25.8 5-33.4-5.9L192 385.8l-36.3 51.9c-7.6 10.9-22.6 13.5-33.4 5.9s-13.5-22.6-5.9-33.4L162.7 344l-46.4-66.2c-7.6-10.9-5-25.8 5.9-33.4s25.8-5 33.4 5.9z">
                        </path>
                    </svg>
                </button>

                <button class="btn mr-1 btn-icon me-2" id="exportPdf" style="color: var(--red)" title="PDF">
                    <svg class="svg-inline--fa fa-file-pdf" style="font-size: 26px" aria-hidden="true" focusable="false"
                        data-prefix="fas" data-icon="file-pdf" role="img" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 512 512" data-fa-i2svg="">
                        <path fill="currentColor"
                            d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 144-208 0c-35.3 0-64 28.7-64 64l0 144-48 0c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128zM176 352l32 0c30.9 0 56 25.1 56 56s-25.1 56-56 56l-16 0 0 32c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-48 0-80c0-8.8 7.2-16 16-16zm32 80c13.3 0 24-10.7 24-24s-10.7-24-24-24l-16 0 0 48 16 0zm96-80l32 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-32 0c-8.8 0-16-7.2-16-16l0-128c0-8.8 7.2-16 16-16zm32 128c8.8 0 16-7.2 16-16l0-64c0-8.8-7.2-16-16-16l-16 0 0 96 16 0zm80-112c0-8.8 7.2-16 16-16l48 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0 0 32 32 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0 0 48c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-64 0-64z">
                        </path>
                    </svg>
                </button>

                <button class="btn mr-1 rounded-circle btn-icon me-2" style="color: var(--green)" title="Print"
                    id="printButton">
                    <svg class="svg-inline--fa fa-print" style="font-size: 26px" aria-hidden="true" focusable="false"
                        data-prefix="fas" data-icon="print" role="img" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 512 512" data-fa-i2svg="">
                        <path fill="currentColor"
                            d="M128 0C92.7 0 64 28.7 64 64l0 96 64 0 0-96 226.7 0L384 93.3l0 66.7 64 0 0-66.7c0-17-6.7-33.3-18.7-45.3L400 18.7C388 6.7 371.7 0 354.7 0L128 0zM384 352l0 32 0 64-256 0 0-64 0-16 0-16 256 0zm64 32l32 0c17.7 0 32-14.3 32-32l0-96c0-35.3-28.7-64-64-64L64 192c-35.3 0-64 28.7-64 64l0 96c0 17.7 14.3 32 32 32l32 0 0 64c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-64zM432 248a24 24 0 1 1 0 48 24 24 0 1 1 0-48z">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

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
                <input type="text" id="searchFilter" class="form-control form-control-sm rounded-pill"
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
                    <option value="Deactive">Deactive</option>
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
                    <table class="table table-hover table-body align-middle mb-0">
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
                                        <small class="text-muted"><b>ID:</b> {{ $user->id }}</small>
                                    </td>

                                    <td class="phone">{{ $user->phone_number }}</td>

                                    <td>{{ $user->email ?? 'N/A' }}</td>

                                    <td class="orders">{{ $user->orders_delivered ?? 0 }}</td>

                                    <td class="status">
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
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
                                                        data-bs-target="#orderHistory">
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
                                                        data-bs-target="#walletModal"><svg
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
                                                    <a class="dropdown-item text-danger cursor-pointer"
                                                        onclick="toggleStatus(101, this)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" fill="currentColor"
                                                            class="bi bi-toggle-off me-2" viewBox="0 0 16 16">
                                                            <path
                                                                d="M11 4a4 4 0 0 1 0 8H8a5 5 0 0 0 2-4 5 5 0 0 0-2-4zm-6 8a4 4 0 1 1 0-8 4 4 0 0 1 0 8M0 8a5 5 0 0 0 5 5h6a5 5 0 0 0 0-10H5a5 5 0 0 0-5 5" />
                                                        </svg>
                                                        Deactivate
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
                        <a class="page-link px-3 rounded-pill" href="#" aria-label="Previous">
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
                        <a class="page-link px-3 rounded-pill" href="#" aria-label="Next">
                            Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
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
                                    {{ $rider->riderBank->account_holder_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>A/C Number:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBank->account_number ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>IFSC Code:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBank->ifsc_code ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><small>UPI ID:</small></h6>
                                <p class="border rounded px-3 py-2 m-0">{{ $rider->riderBank->upi_id ?? 'N/A' }}</p>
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
    <div class="modal fade" id="orderHistory" tabindex="-1" aria-labelledby="orderHistory" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 100vw">
            <div class="modal-content ms-5 me-5" style="width: 100vw">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="orderModalLabel">Order Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive" style="overflow-x: unset">
                        <table class="table table-hover table-body align-middle mb-0 w-100">
                            <thead class="gradient-bg text-white">
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>OrderDate/Time</th>
                                    <th>Order ID</th>
                                    <th>User Name</th>
                                    <th>Location</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Order Status</th>
                                    <th>Delivery Status</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.8rem">
                                <tr>
                                    <td>1</td>
                                    <td>
                                        4 may 2025<br />
                                        <small class="text-muted">02:41 AM</small>
                                    </td>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="./assets/images/img1.jpg" class="user-avatar rounded-circle me-3"
                                                alt="User Avatar" />
                                            <div>
                                                <h6 class="mb-0">Order Name:</h6>
                                                <small class="text-muted"><b>ID: </b> BOOKING7774468212</small><br />
                                                <small class="text-muted"><b>order-type: </b>eg chicken, fish
                                                </small><br />
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted"><b>User ID: </b>7548515</small><br />
                                        <small class="text-muted"><b>User Name: </b>goku</small>
                                    </td>
                                    <td>
                                        <small class="text-muted"><b>PickUp Location: </b> b41, bmdu greater noida
                                            202001</small><br />
                                        <small class="text-muted"><b>delivery Location: </b>b41, bmdu greater noida
                                            202001</small><br />
                                        <small class="text-muted"><b>Distance: </b>1km</small>
                                    </td>

                                    <td>₹150.00</td>
                                    <td>
                                        <small>Cash</small>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-success">
                                            Completed
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-warning">ontheway</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Model  -->
    <div class="modal fade" id="walletModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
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
                            <p class="border rounded px-3 py-2 m-0">₹350.00</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Credited Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">₹200.00</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Debited Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">₹50.00</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Last Updated:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                                22 Jun 2025, 11:00 AM
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Action Type:</small></h6>
                            <p class="border rounded px-3 py-2 m-0 text-success">
                                Credit (Incentive)
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Amount:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">₹200.00</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Payment Mode:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">Wallet</p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Status:</small></h6>
                            <p class="border rounded px-3 py-2 m-0 text-success">Success</p>
                        </div>
                        <div class="col-md-6">
                            <h6><small>Description:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                                Weekly performance incentive added by admin
                            </p>
                        </div>
                        <div class="col-md-3">
                            <h6><small>Date & Time:</small></h6>
                            <p class="border rounded px-3 py-2 m-0">
                                22 Jun 2025, 11:00 AM
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

@endsection
