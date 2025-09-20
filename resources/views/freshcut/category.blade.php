@extends('freshcut.include.master')
@section('title', 'FreshCut Category')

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
                                    class="bi bi-trophy icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Top Categories
                                    </div>
                                </span>
                                <h2 class="mb-0">{{ $categorycount}}</h2>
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
                                    class="bi bi-plus-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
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

            <!-- Inactive Users -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center text-center">
                        <div class="mb-2">
                            <div class="icon-container position-relative">
                                <div class="icon-bubble gradient-red"></div>
                                <i
                                    class="bi bi-grid icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Total Category
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$totalCategories}}</h2>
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
                                    class="bi bi-pause-circle icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                            </div>
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center px-2">
                                <span class="text-start">
                                    <div class="stat-label small text-muted">
                                        Inactive Categories
                                    </div>
                                </span>
                                <h2 class="mb-0">{{$inactiveCategories}}</h2>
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
                    placeholder="Category" />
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
            <div class="col-md-2">
                <div class="d-flex gap-3 justify-content-end">
                    <button type="reset" id="resetDateFilter" class="btn btn-primary btn-sm rounded-pill"
                        style="color: var(-lightyellow)">
                        Reset
                    </button>
                    <button type="reset" data-bs-toggle="modal" data-bs-target="#addCategoryModal"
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
                    <table class="table table-hover table-body align-middle mb-0" id = "dataTable">
                        <thead class="gradient-bg text-white">
                            <tr>
                                <th>Sr.No.</th>
                                <th>Date/Time</th>
                                <th>Category</th>
                                <th>Status</th>

                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.8rem">
                            @foreach ($categories as $index => $category)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    {{-- Date --}}
                                    <td>
                                        {{ $category->created_at->format('d M Y') }}<br />
                                        <small class="text-muted">{{ $category->created_at->format('h:i A') }}</small>
                                    </td>

                                    {{-- Image, Name, ID --}}
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('assets/images/default.jpg') }}"
                                                class="user-avatar rounded-circle me-3" alt="Category Image"
                                                width="40" height="40" />
                                            <div>
                                                <h6 class="mb-0">{{ $category->name }}</h6>
                                                <small class="text-muted"><b>ID:</b> CATID{{ $category->id }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span
                                            class="badge rounded-pill {{ $category->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                            <i class="fas fa-signal"></i> {{ ucfirst($category->status) }}
                                        </span>
                                        <span class="d-none vendor-status-text">{{ strtolower($category->status) }}</span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-end pe-4">
                                        <div class="dropdown">
                                            <button class="btn btn-action" type="button" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $category->id }}">
                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
    <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">
        <i class="bi bi-trash3-fill me-2 text-danger"></i> Delete
    </a>
</li>
                                              <li>
    <form action="{{ route('category.toggleStatus', $category->id) }}" method="POST">
        @csrf
        <button type="submit" class="dropdown-item">
            <i class="fas fa-toggle-{{ $category->status === 'active' ? 'off' : 'on' }} me-2"></i>
            {{ $category->status === 'active' ? 'Deactivate' : 'Activate' }}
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
        {{-- <div class="d-flex justify-content-between align-items-center mt-4">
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
    </div> --}}

     <div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Page <strong>{{ $categories->currentPage() }}</strong> of <strong>{{ $categories->lastPage() }}</strong> —
        Showing <strong>{{ $categories->firstItem() }}–{{ $categories->lastItem() }}</strong> of
        <strong>{{ $categories->total() }}</strong> entries
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0 gap-1">
            {{-- Previous Page Link --}}
            <li class="page-item {{ $categories->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                    href="{{ $categories->previousPageUrl() ?? '#' }}"
                    aria-label="Previous">
                    <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
                </a>
            </li>

            {{-- Page Number Links --}}
            @for ($page = 1; $page <= $categories->lastPage(); $page++)
                <li class="page-item {{ $page == $categories->currentPage() ? 'active' : '' }}">
                    <a class="page-link px-3 rounded-pill"
                        href="{{ $categories->url($page) }}">{{ $page }}</a>
                </li>
            @endfor

            {{-- Next Page Link --}}
            <li class="page-item {{ !$categories->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link px-3 rounded-pill"
                    href="{{ $categories->nextPageUrl() ?? '#' }}"
                    aria-label="Next">
                    Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>

    </main>

    <!-- Edit Modal-->
    @foreach ($categories as $index => $category)
    <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1" aria-labelledby="editLabel{{ $category->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLabel{{ $category->id }}">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form
                    action="{{ route('category.update', $category->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ $category->name }}"
                                required
                            />
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Description</label>
                            <textarea
                                name="description"
                                class="form-control"
                                rows="2"
                            >{{ $category->description }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" />
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="Current Image" class="img-thumbnail mt-2" width="100">
                            @endif
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ $category->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $category->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach



    <!-- Delete Modal -->
     @foreach ($categories as $index => $category)
<div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $category->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header text-white bg-danger">
                <h5 class="modal-title" id="deleteModalLabel{{ $category->id }}">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <p>
                    Are you sure you want to <strong>permanently delete</strong>
                    <span class="text-warning">{{ $category->name }}</span> from Category list?
                </p>
                <p class="small text-muted">This action cannot be undone.</p>
            </div>
            <form action="{{ route('category.destroy', $category->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
                            @endforeach

    <!--Category modal-->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <form id="addCategoryForm" action="{{ route('categories.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title text-black fw-bold" id="addCategoryModalLabel">
                            Add New Category
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="categoryName" class="form-label text-black">Category Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="categoryName" name="name"
                                placeholder="e.g., Chicken, Mutton, Fish" required />
                        </div>

                        <!-- Description -->


                        <!-- Image -->
                        <div class="mb-3">
                            <label for="categoryImage" class="form-label text-black">Upload Image</label>
                            <input type="file" class="form-control" id="categoryImage" name="image"
                                accept="image/*" />
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="categoryStatus" class="form-label text-black">Status</label>
                            <select class="form-select" id="categoryStatus" name="status">
                                <option selected disabled>--Select Status--</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Save Category</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('searchFilter'); // Category search
        const categoryInput = document.getElementById('searchFilter1'); // Another input filter
        const statusSelect = document.getElementById('filterService'); // Status dropdown
        const minDateInput = document.getElementById('minDate'); // From date
        const maxDateInput = document.getElementById('maxDate'); // To date
        const resetButton = document.getElementById('resetDateFilter'); // Reset button
        const tableRows = document.querySelectorAll('table tbody tr'); // Table rows

        function filterTable() {
            const nameVal = nameInput.value.toLowerCase().trim();
            const categoryVal = categoryInput.value.toLowerCase().trim();
            const statusVal = statusSelect.value.trim().toLowerCase();
            const minDate = new Date(minDateInput.value);
            const maxDate = new Date(maxDateInput.value);

            tableRows.forEach(row => {
                const regDateText = row.children[1]?.innerText.trim(); // Joined date
                const categoryText = row.children[2]?.innerText.toLowerCase().trim(); // Category name
                const statusText = row.querySelector('.vendor-status-text')?.innerText.toLowerCase().trim() || '';
                const regDate = new Date(regDateText.split('\n')[0]);

                let match = true;

                if (nameVal && !categoryText.includes(nameVal)) match = false;
                if (categoryVal && !categoryText.includes(categoryVal)) match = false;
                if (statusVal && statusText !== statusVal) match = false;
                if (minDateInput.value && regDate < minDate) match = false;
                if (maxDateInput.value && regDate > maxDate) match = false;

                row.style.display = match ? '' : 'none';
            });
        }

        nameInput.addEventListener('input', filterTable);
        categoryInput.addEventListener('input', filterTable);
        statusSelect.addEventListener('change', filterTable);
        minDateInput.addEventListener('change', filterTable);
        maxDateInput.addEventListener('change', filterTable);

        resetButton.addEventListener('click', () => {
            nameInput.value = '';
            categoryInput.value = '';
            statusSelect.value = '';
            minDateInput.value = '';
            maxDateInput.value = '';
            filterTable();
        });
    });
</script>





@endsection
