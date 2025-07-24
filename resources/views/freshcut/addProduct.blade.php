@extends('freshcut.include.master')
@section('title', 'FreshCut AddProduct')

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
                                class="bi bi-box-seam icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Total Products
                                </div>
                            </span>
                            <h2 class="mb-0">{{$totalProducts}}</h2>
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
                                class="bi bi-check-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Active Products
                                </div>
                            </span>
                            <h2 class="mb-0">{{$activeproducts}}</h2>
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
                                class="bi bi-x-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Inactive Products
                                </div>
                            </span>
                            <h2 class="mb-0">{{$inactiveproducts}}</h2>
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
                                class="bi bi-slash-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">
                                    Out Of Stock Products
                                </div>
                            </span>
 <h2 class="mb-0">{{ $stockProducts['out_of_stock'] }}</h2>                        </div>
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
                placeholder="Product ID" />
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
        <div class="col-md-2">
            <div class="d-flex gap-3 justify-content-end">
                <button type="reset" id="resetDateFilter" class="btn btn-primary btn-sm rounded-pill"
                    style="color: var(-lightyellow)">
                    Reset
                </button>

                <button type="reset" data-bs-toggle="modal" data-bs-target="#addProductModal"
                    class="btn btn-warning btn-sm rounded-pill">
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
        @foreach($products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('uploads/products/' . $product->product_image) }}" class="avatar me-3 doctor-img" alt="food" />
                        <div>
                            <span>{{ $product->product_name }}</span><br />
                            <small class="text-muted"><b>ID: </b>{{ $product->product_code }}</small>
                            <span class="d-none product-idval-text">{{ strtolower($product->product_code) }}</span>
                        </div>
                    </div>
                </td>

                <td>{{ $product->category_name }}</td>

                <td>
                    <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                        {{ ucfirst($product->status) }}
                    </span>
                    <span class="d-none product-status-text">{{ strtolower($product->status) }}</span>
                    <span class="d-none product-status-date">{{ \Carbon\Carbon::parse($product->created_at)->format('Y-m-d') }}</span>
                </td>

                <td class="text-end pe-4">
                    <div class="dropdown">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="javascript:void()" data-bs-toggle="modal"
                                    data-bs-target="#viewModal{{ $product->id }}">
                                    <i class="bi bi-eye-fill me-2"></i> View
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#editModal{{$product->id}}">
                                    <i class="bi bi-pencil-square me-2"></i> Edit
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $product->id }}">
                                    <i class="bi bi-trash3-fill me-2 text-danger"></i> Delete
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

    <!-- <div class="model-backdrop fade"></div> -->

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Page <strong>{{ $products->currentPage() }}</strong> of <strong>{{ $products->lastPage() }}</strong> —
        Showing <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong>
        of <strong>{{ $products->total() }}</strong> entries
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0 gap-1">
            {{-- Prev Button --}}
            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                   href="{{ $products->previousPageUrl() ?? '#' }}"
                   aria-label="Previous">
                    <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                </a>
            </li>

            {{-- Page Numbers --}}
            @for ($i = 1; $i <= $products->lastPage(); $i++)
                <li class="page-item {{ $products->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link px-3 rounded-pill"
                       href="{{ $products->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Next Button --}}
            <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                   href="{{ $products->nextPageUrl() ?? '#' }}"
                   aria-label="Next">
                    Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>
</div>
    </main>

    <!-- View Modal -->
    <!-- View Modal for Each Product -->
    @foreach($products as $index => $product)

<div class="modal fade" id="viewModal{{ $product->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-black">
                <h5 class="modal-title" id="viewModalLabel{{ $product->id }}">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Basic Info -->
                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('uploads/products/' . $product->product_image) }}" class="img-fluid rounded" alt="Product Image" />
                    </div>
                    <div class="col-md-8">
                        <p><strong>Category:</strong> {{ $product->category_name }}</p>
                        <p><strong>Product Name:</strong> {{ $product->product_name }}</p>
                        <p>
                            <strong>Status:</strong>
                            <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($product->status ?? 'Active') }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Variants List (if you support multiple variants, otherwise skip this) -->
                <div>
                    <h6>Product Variant</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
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
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->unit }}</td>
                                    <td>{{ $product->piece }}</td>
                                    <td>₹{{ $product->mrp }}</td>
                                    <td>₹{{ $product->selling_price }}</td>
                                    <td>{{ $product->save_offer ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>




    <!-- Edit Modal-->
   <!-- Edit Modal -->
<div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1" aria-labelledby="editLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editLabel{{ $product->id }}">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="product_name" value="{{ $product->product_name }}" required />
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Image (optional)</label>
                        <input type="file" class="form-control" name="product_image" />
                        <input type="hidden" name="old_image" value="{{ $product->product_image }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save Changes</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Delete Modal -->
   <!-- Delete Modal -->
<div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel{{ $product->id }}">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <p>
                        Are you sure you want to <strong>permanently delete</strong>
                        <span class="text-warning">{{ $product->product_name }}</span> from the product list?
                    </p>
                    <p class="small text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

    @endforeach

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow">
                <div class="modal-header text-black">
                    <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
{{-- action="{{ route('users.createUser') }}" --}}
                <div class="modal-body">
                  <form id="addProductForm" method="POST" enctype="multipart/form-data" action="{{ route('addproduct.store') }}">
    @csrf
                        <!-- Select Category -->
                        <div class="mb-3">
                            <label class="form-label">Select Category</label>
                            <select class="form-select" name="category_id" required>
                                <option selected disabled>Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Upload Image -->
                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control" name="product_image" />
                        </div>

                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="product_name"
                                placeholder="Enter product name" required />
                        </div>
                        
                         <div class="mb-3">
    <label class="form-label">Product Description</label>
    <textarea class="form-control" name="product_description" rows="4" placeholder="Enter Product Description" required></textarea>
</div>

                        <!-- Product Variant Section -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Product Variants</h6>
                            <button type="button" class="btn btn-sm btn-outline-warning">Add Variant</button>
                        </div>

                        <!-- Variant Block -->
                        <div class="border rounded p-3 position-relative mb-3">
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-2"
                                aria-label="Remove"></button>

                            <div class="row g-3">
                                <div class="col-md-2">
                                    <label class="form-label">Quantity</label>
                                    <input type="text" class="form-control" name="quantity" placeholder="e.g. 500" />
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Unit</label>
                                    <select class="form-select" name="unit">
                                        <option>Gram</option>
                                        <option>Kg</option>
                                        <option>Litre</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Piece</label>
                                    <input type="text" class="form-control" name="piece"
                                        placeholder="e.g. 6-8 pieces" />
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">MRP</label>
                                    <input type="number" class="form-control" name="mrp" placeholder="₹" />
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Selling Price</label>
                                    <input type="number" class="form-control" name="selling_price" placeholder="₹" />
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Save Offer</label>
                                    <input type="number" class="form-control" name="saveoffer" placeholder="₹" />
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-warning" id="submitProductBtn">Add Product</button>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>


@endsection

@section('scripts')
@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif


   <script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('searchFilter');        // Product name filter
        const productInput = document.getElementById('searchFilter1');    // Product code filter
        const statusSelect = document.getElementById('filterService');    // Status dropdown
        const minDateInput = document.getElementById('minDate');          // From date
        const maxDateInput = document.getElementById('maxDate');          // To date
        const resetButton = document.getElementById('resetDateFilter');   // Reset button
        const tableRows = document.querySelectorAll('table tbody tr');    // All table rows

        function filterTable() {
            const nameVal = nameInput.value.toLowerCase().trim();
            const productval = productInput.value.toLowerCase().trim();
            const statusVal = statusSelect.value.trim().toLowerCase();
            const minDate = new Date(minDateInput.value);
            const maxDate = new Date(maxDateInput.value);

            tableRows.forEach(row => {
                const productName = row.children[1]?.innerText.toLowerCase().trim();
                const categoryText = row.querySelector('.product-idval-text')?.innerText.trim();
                const statusText = row.querySelector('.product-status-text')?.innerText.toLowerCase().trim() || '';
                const dateText = row.querySelector('.product-status-date')?.innerText.trim();
                const regDate = new Date(dateText);

                let match = true;

                if (nameVal && !productName.includes(nameVal)) match = false;
                if (productval && !categoryText.includes(productval)) match = false;
                if (statusVal && statusText !== statusVal) match = false;

                if (!isNaN(regDate)) {
                    if (minDateInput.value && regDate < minDate) match = false;
                    if (maxDateInput.value && regDate > maxDate) match = false;
                }

                row.style.display = match ? '' : 'none';
            });
        }

        nameInput.addEventListener('input', filterTable);
        productInput.addEventListener('input', filterTable);
        statusSelect.addEventListener('change', filterTable);
        minDateInput.addEventListener('change', filterTable);
        maxDateInput.addEventListener('change', filterTable);

        resetButton.addEventListener('click', () => {
            nameInput.value = '';
            productInput.value = '';
            statusSelect.value = '';
            minDateInput.value = '';
            maxDateInput.value = '';
            filterTable();
        });
    });
</script>




@endsection
