@extends('freshcut.include.master')
@section('title', 'FreshCut Notification')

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
                                <div class="stat-label small text-muted">
                                    Total Orders
                                </div>
                            </span>
                            <h2 class="mb-0">{{$totalOrders}}</h2>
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
                                    Active Partners
                                </div>
                            </span>
                            <h2 class="mb-0">{{$activePartners}}</h2>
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
                                    Inactive Partners
                                </div>
                            </span>
                            <h2 class="mb-0">{{$inactivePartners}}</h2>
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
                                class="bi bi-person-gear icon-main fs-2 text-white position-absolute top-50 start-50 translate-middle"></i>
                        </div>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center px-2">
                            <span class="text-start">
                                <div class="stat-label small text-muted">Total Admin</div>
                            </span>
                            <h2 class="mb-0">{{$totalAdmins}}</h2>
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
                placeholder="Recipient ID" />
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
                <option value="sent">sent</option>

                <option value="seen">seen</option>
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

                <!-- Trigger Button -->
                <button type="button" class="btn btn-warning btn-sm rounded-pill" data-bs-toggle="modal"
                    data-bs-target="#sendNotificationModal">
                    <i class="bi bi-bell-fill me-1"></i> Send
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
                            <th>Sr. No.</th>
                            <th>Date & Time</th>
                            <th>Sent To</th>
                            <th>Recipient</th>
                            <th>Title</th>
                            <th>Message</th>
                            {{-- <th>Type</th> --}}
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="notificationTableBody" style="font-size: 0.9rem">
                        @forelse($notifications as $index => $notification)
                            @php
                                $recipients = json_decode($notification->selected_persons, true) ?? [];

                                $personTypes = json_decode($notification->person_types, true) ?? [];
                            @endphp

                            <script>
                                console.log('Notification ID: {{ $notification->id }}');
                                console.log('Person Types:', @json($personTypes));
                                console.log('Recipients:', @json($recipients));
                            </script>

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                {{-- Date & Time --}}
                                <td>{{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, h:i A') }}</td>

                                {{-- Sent To --}}
                                <td>
                                    @foreach ($personTypes as $type)
                                        @php
                                            $label = ucfirst($type);
                                            $data = $recipients[$type] ?? [];

                                            // Check for 'all' or array count
                                            if ($data === 'all') {
                                                echo "<div>All {$label}s</div>";
                                            } elseif (is_array($data)) {
                                                $count = count($data);
                                                echo "<div>{$count} {$label}" . ($count > 1 ? 's' : '') . '</div>';
                                            } else {
                                                echo "<div>No {$label}s</div>";
                                            }
                                        @endphp
                                    @endforeach
                                </td>

                                {{-- Recipient --}}
                                <td>
                                    @if (empty($recipients))
                                        —
                                    @else
                                        @foreach ($recipients as $type => $ids)
                                            @if ($ids === 'all')
                                                <div>All {{ ucfirst($type) }}s</div>
                                            @elseif(is_array($ids) && count($ids))
                                                @php
                                                    $names = collect($ids)
                                                        ->map(function ($id) use ($type) {
                                                            if ($type === 'user') {
                                                                $user = \App\Models\User_Accounts::find($id);
                                                                return $user
                                                                    ? str_pad($user->user_code, 4, '0', STR_PAD_LEFT) .
                                                                            ' – ' .
                                                                            $user->first_name
                                                                    : null;
                                                            } elseif ($type === 'rider') {
                                                                $rider = \App\Models\RiderRegistration::find($id);
                                                                return $rider
                                                                    ? str_pad(
                                                                            $rider->rider_code,
                                                                            4,
                                                                            '0',
                                                                            STR_PAD_LEFT,
                                                                        ) .
                                                                            ' – ' .
                                                                            $rider->first_name
                                                                    : null;
                                                            } elseif ($type === 'partner') {
                                                                $vendor = \App\Models\VendorRegistration::find($id);
                                                                return $vendor
                                                                    ? str_pad(
                                                                            $vendor->vendor_code,
                                                                            4,
                                                                            '0',
                                                                            STR_PAD_LEFT,
                                                                        ) .
                                                                            ' – ' .
                                                                            $vendor->shop_name
                                                                    : null;
                                                            }
                                                            return null;
                                                        })
                                                        ->filter()
                                                        ->values();
                                                @endphp

                                                @foreach ($names as $name)
                                                    <div>{{ $name }}</div>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif
                                </td>


                                {{-- Title --}}
                                <td>{{ $notification->title }}</td>

                                {{-- Message --}}
                                <td>{{ $notification->message }}</td>

                                {{-- Type --}}
                                {{-- <td>{{ $notification->type ?? 'General' }}</td> --}}

                                {{-- Status --}}
                                <td>
                                    @if ($notification->status === 'seen')
                                        <span class="badge bg-success">Seen</span>
                                    @else
                                        <span class="badge bg-secondary">Sent</span>
                                    @endif
                                </td>


                                {{-- Actions --}}
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="javascript:void(0)" class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#viewModal">
                                                    <i class="fa-solid fa-eye me-2"></i> View
                                                </a>
                                            </li>
                                          <li>
    <a class="dropdown-item" href="{{ route('notification.resend', $notification->id) }}">
        <i class="fa-solid fa-share-from-square me-2"></i>Resend
    </a>
</li>

<li>
    <form method="POST" action="{{ route('notification.delete', $notification->id) }}" onsubmit="return confirm('Are you sure you want to delete this notification?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="dropdown-item text-danger">
            <i class="fa-solid fa-trash me-3"></i>Delete
        </button>
    </form>
</li>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No notifications found.</td>
                            </tr>
                        @endforelse
                    </tbody>


                </table>
            </div>
        </div>
    </div>
    <!-- <div class="model-backdrop fade"></div> -->

    <!-- Pagination -->
   <div class="d-flex justify-content-between align-items-center mt-4">
  <div class="text-muted" id="pageInfoText">
    <!-- Page info will go here -->
  </div>
  <nav aria-label="Page navigation">
    <ul class="pagination mb-0 gap-1" id="paginationControls">
      <!-- Pagination links will go here -->
    </ul>
  </nav>
</div>
</div>
</main>

    <!--Modal area -->

    <!--View modal-->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">
                        Notification Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Title:</strong> Order Assigned</p>
                    <p><strong>Sent To:</strong> Rider - Vishal (RDR1201)</p>
                    <p><strong>Date & Time:</strong> 24 Jun 2025, 3:40 PM</p>
                    <p>
                        <strong>Message:</strong> You've been assigned a new order for
                        delivery. Please check your dashboard.
                    </p>
                    <p><strong>Status:</strong> Seen</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Send Notification Modal -->
    <div class="modal fade" id="sendNotificationModal" tabindex="-1" aria-labelledby="sendNotificationLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header text-dark">
                    <h5 class="modal-title" id="sendNotificationLabel">Notification</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="notificationForm">
                        <!-- Person Type (Checkboxes) -->
                        <div class="mb-3">
                            <label class="form-label">Select Person Type</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="partner" id="personTypePartner"
                                    name="personType" />
                                <label class="form-check-label" for="personTypePartner">Partner</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="user" id="personTypeUser"
                                    name="personType" />
                                <label class="form-check-label" for="personTypeUser">User</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="rider" id="personTypeRider"
                                    name="personType" />
                                <label class="form-check-label" for="personTypeRider">Rider</label>
                            </div>
                        </div>

                        <!-- Person List -->
                        <div class="mb-3">
                            <label class="form-label">Select Specific Persons</label>
                            <div class="border rounded p-2" style="max-height: 250px; overflow-y: auto">
                                <input type="text" class="form-control mb-2" placeholder="Search..."
                                    id="searchInput" />
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll" />
                                    <label class="form-check-label" for="selectAll">Select All</label>
                                </div>
                                <div id="personListContainer" class="mt-2">
                                    <!-- Dynamic person checkboxes will appear here -->
                                </div>
                            </div>
                        </div>
                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name = "title" required
                                placeholder="Enter Notification Title" />
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="4" name = "message" required placeholder="Enter your message"></textarea>
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" form="notificationForm" class="btn btn-warning">
                        Send
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->

@endsection

@section('scripts')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3" 
         role="alert" id="successAlert" style="z-index: 1055;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<script>
    // Hide success alert after 5 seconds
    setTimeout(() => {
        const alert = document.getElementById('successAlert');
        if (alert) {
            alert.classList.remove('show'); // Bootstrap's fade out
            alert.classList.add('fade');    // triggers fade
            setTimeout(() => alert.remove(), 500); // remove from DOM after fade
        }
    }, 5000);
</script>

    <script>
        let personData = {}; // Will hold API response

        // Fetch person data from API
        const fetchUrl = "{{ route('api.persons') }}";

        fetch(fetchUrl)
            .then((response) => response.json())
            .then((data) => {
                personData = data;
                console.log("✅ Fetched personData:", personData);
                populatePersonList();
            })
            .catch((error) => {
                console.error("❌ Error fetching person data:", error);
            });

        const personListContainer = document.getElementById("personListContainer");
        const searchInput = document.getElementById("searchInput");
        const selectAllCheckbox = document.getElementById("selectAll");

        // Get checked person types (user, rider, partner)
        function getSelectedTypes() {
            return Array.from(document.querySelectorAll('input[name="personType"]:checked')).map(cb => cb.value);
        }

        // Populate person checkboxes by type
        function populatePersonList() {
            const selectedTypes = getSelectedTypes();
            personListContainer.innerHTML = "";
            selectAllCheckbox.checked = false;

            selectedTypes.forEach((type) => {
                if (personData[type]) {
                    personData[type].forEach((person) => {
                        const div = document.createElement("div");
                        div.className = "form-check";
                        div.innerHTML = `
            <input class="form-check-input person-checkbox" 
                   type="checkbox" 
                   value="${person.id}" 
                   data-type="${type}" 
                   id="${type}_${person.id}">
            <label class="form-check-label" for="${type}_${person.id}">
              ${person.name}
            </label>
          `;
                        personListContainer.appendChild(div);
                    });
                }
            });
        }

        // Listen for personType (user/rider/partner) change
        document.querySelectorAll('input[name="personType"]').forEach(cb => {
            cb.addEventListener("change", populatePersonList);
        });

        // Search filter inside person list
        searchInput.addEventListener("input", function() {
            const filter = this.value.toLowerCase();
            const checkboxes = personListContainer.querySelectorAll(".form-check");
            checkboxes.forEach((div) => {
                const label = div.textContent.toLowerCase();
                div.style.display = label.includes(filter) ? "" : "none";
            });
        });

        // "Select All" toggle — selects only visible checkboxes
        selectAllCheckbox.addEventListener("change", function() {
            const checkboxes = personListContainer.querySelectorAll("input.person-checkbox");
            checkboxes.forEach(cb => {
                if (cb.closest(".form-check").style.display !== "none") {
                    cb.checked = this.checked;
                }
            });
        });

        // Handle form submission
        document.getElementById('notificationForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;

            const personTypes = getSelectedTypes();

            const selectedPersons = {};
            personTypes.forEach(type => {
                const checkboxes = document.querySelectorAll(
                    `#personListContainer input[data-type="${type}"]`);
                const checked = Array.from(checkboxes).filter(cb => cb.checked);

                // Save "all" if every checkbox for that type is checked
                const allChecked = checked.length === checkboxes.length && checkboxes.length > 0;
                selectedPersons[type] = allChecked ? "all" : checked.map(cb => cb.value);
            });

            const title = form.querySelector('input[name="title"]').value;
            const message = form.querySelector('textarea[name="message"]').value;

            const payload = {
                personTypes,
                selectedPersons,
                title,
                message,
                timestamp: new Date().toISOString()
            };

            // Log to console and store in localStorage
            console.log("🚀 Notification Payload:", payload);
            localStorage.setItem("notificationDraft", JSON.stringify(payload));

            try {

               const fetchUrlnotification = "{{ route('api.notifications') }}";

                const res = await fetch(fetchUrlnotification, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    body: JSON.stringify(payload)
                });

                const result = await res.json();
                alert(result.message || 'Notification saved.');
            } catch (err) {
                console.error("❌ Error sending notification:", err);
                alert("Failed to send notification.");
            }
        });
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('searchFilter');
        const recipientInput = document.getElementById('searchFilter1');
        const statusSelect = document.getElementById('filterService');
        const minDateInput = document.getElementById('minDate');
        const maxDateInput = document.getElementById('maxDate');
        const resetButton = document.getElementById('resetDateFilter');

        const tableRows = document.querySelectorAll('#notificationTableBody tr');

        function filterTable() {
            const titleVal = titleInput.value.toLowerCase();
            const recipientVal = recipientInput.value.toLowerCase();
            const statusVal = statusSelect.value.toLowerCase();
            const minDate = minDateInput.value ? new Date(minDateInput.value) : null;
            const maxDate = maxDateInput.value ? new Date(maxDateInput.value) : null;

            tableRows.forEach(row => {
                const dateText = row.children[1]?.innerText.trim();
                const sentTo = row.children[2]?.innerText.toLowerCase();
                const recipient = row.children[3]?.innerText.toLowerCase();
                const title = row.children[4]?.innerText.toLowerCase();
                const message = row.children[5]?.innerText.toLowerCase();
                const status = row.children[6]?.innerText.trim().toLowerCase();

                const rowDate = new Date(dateText);

                let visible = true;

                if (titleVal && !title.includes(titleVal) && !message.includes(titleVal)) {
                    visible = false;
                }

                if (recipientVal && !recipient.includes(recipientVal)) {
                    visible = false;
                }

                if (statusVal && status !== statusVal) {
                    visible = false;
                }

                if (minDate && rowDate < minDate) {
                    visible = false;
                }

                if (maxDate && rowDate > maxDate) {
                    visible = false;
                }

                row.style.display = visible ? '' : 'none';
            });
        }

        titleInput.addEventListener('input', filterTable);
        recipientInput.addEventListener('input', filterTable);
        statusSelect.addEventListener('change', filterTable);
        minDateInput.addEventListener('change', filterTable);
        maxDateInput.addEventListener('change', filterTable);

        resetButton.addEventListener('click', () => {
            titleInput.value = '';
            recipientInput.value = '';
            statusSelect.value = '';
            minDateInput.value = '';
            maxDateInput.value = '';
            filterTable();
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#dataTable').DataTable({
          dom: 't',
            pageLength: 1,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search..."
            }
        });
    });
</script>

<script>
  $(document).ready(function () {
    let table = $('#dataTable').DataTable({
      
      searching: true,
      ordering: true,
       
      info: false,
      paging: true,
      // dom: 't', // hide default pagination UI
      drawCallback: function () {
        renderCustomPagination(table);
      }
    });

    function renderCustomPagination(table) {
      const info = table.page.info();
      const currentPage = info.page + 1;
      const totalPages = info.pages;

      // Update page info text
      $('#pageInfoText').html(
        `Page <strong>${currentPage}</strong> of <strong>${totalPages}</strong> — Showing <strong>${info.start + 1}–${info.end}</strong> of <strong>${info.recordsDisplay}</strong> entries`
      );

      let paginationHtml = '';

      // Prev button
      paginationHtml += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
          <a class="page-link px-3 rounded-pill" href="#" data-page="${currentPage - 2}">
            <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
          </a>
        </li>`;

      // Page numbers
      for (let i = 1; i <= totalPages; i++) {
        paginationHtml += `
          <li class="page-item ${i === currentPage ? 'active' : ''}">
            <a class="page-link px-3 rounded-pill" href="#" data-page="${i - 1}">${i}</a>
          </li>`;
      }

      // Next button
      paginationHtml += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
          <a class="page-link px-3 rounded-pill" href="#" data-page="${currentPage}">
            Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
          </a>
        </li>`;

      $('#paginationControls').html(paginationHtml);
    }

    // Handle pagination click
    $('#paginationControls').on('click', 'a', function (e) {
      e.preventDefault();
      const page = $(this).data('page');
      if (!isNaN(page)) {
        table.page(page).draw('page');
      }
    });

    // Initial render
    renderCustomPagination(table);
  });
</script>


@endsection
