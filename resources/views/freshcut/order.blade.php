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
                    <h2 class="mb-0">{{$todayOrdersCount}}</h2>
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
                    <h2 class="mb-0">{{ $pendingCount }}</h2>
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
                    <h2 class="mb-0">{{ $deliveredCount }}</h2>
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
                    <h2 class="mb-0">{{ $cancelledCount }}</h2>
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
              id="searchFilter1"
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
              <option value="pending">pending</option>

              <option value="deliver">delivered</option>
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
                @foreach($orders as $index => $order)
<tbody style="font-size: 0.8rem">
  <tr>
    <td>{{ $index + 1 }}</td>

    <td>
      {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}<br />
      <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('h:i A') }}</small>
    </td>

    <td class="ps-4">
      <div class="d-flex align-items-center">
        <div>
          <span class="mb-0 text-muted">
            <b>{{ $order->user->first_name ?? 'N/A' }}</b>
          </span><br />
          <small class="text-muted">
            <b>ID:</b> USER{{ $order->user->user_code ?? 'N/A' }}
          </small><br />
        </div>
      </div>
    </td>

    <td class="ps-4">
      <div class="d-flex align-items-center">
        <div>
          <span class="mb-0 text-muted"><b>Order Name:</b></span><br />
          <small class="text-muted"><b>ID:</b> ORDER{{ $order->order_code }}</small><br />
          <small class="text-muted"><b>Order-Type:</b> home delivered</small><br />
        </div>
      </div>
    </td>

    <td>
      <small class="text-muted"><b>Store Name:</b> {{ $order->vendor->shop_name ?? 'N/A' }}</small><br />
      <small class="text-muted"><b>ID:</b> VENDOR{{ $order->vendor->vendor_code ?? 'N/A' }}</small>
    </td>

    <td>
      <small class="text-muted"><b>Rider Name:</b> {{ $order->rider->first_name ?? 'N/A' }}</small><br />
      <small class="text-muted"><b>ID:</b> RIDER{{ $order->rider->id ?? 'N/A' }}</small>
    </td>

    <td>
      <small class="text-muted"><b>Amount:</b> ₹{{ number_format($order->total_amount, 2) }}</small><br />
<small class="text-muted">
  <b>Payment-Status:</b>
  {{ $order->payment_status === 'cash_on_delivery' ? 'Cash on Delivery' : 'Online' }}
</small><br />
    </td>

   <td>
  <small class="text-muted">
    <b>Pickup Point:</b>
    <span class="pickup-address" 
          data-lat="{{ $order->vendor?->latitude }}" 
          data-lng="{{ $order->vendor?->longitude }}">
      Loading...
    </span>
  </small><br />

<small class="text-muted">
  <b>Delivery Point:</b>
  <span class="delivery-address"
        data-lat="{{ $order->latitude }}"
        data-lng="{{ $order->longitude }}">
    Loading...
  </span>
</small><br />
 <small class="text-muted"><b>Distance:</b>
    <span class="order-distance"
          data-pickup-lat="{{ $order->vendor?->latitude }}"
          data-pickup-lng="{{ $order->vendor?->longitude }}"
          data-drop-lat="{{ $order->latitude }}"
          data-drop-lng="{{ $order->longitude }}">
      Calculating...
    </span>
  </small>
</td>


    <td>
      <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
    </td>
  </tr>
</tbody>
@endforeach

              </table>
            </div>
          </div>
        </div>
        <!-- <div class="model-backdrop fade"></div> -->

        <!-- Pagination --><div class="d-flex justify-content-between align-items-center mt-4">
  <div class="text-muted">
      Page <strong>{{ $orders->currentPage() }}</strong> of <strong>{{ $orders->lastPage() }}</strong> —
      Showing <strong>{{ $orders->firstItem() }}–{{ $orders->lastItem() }}</strong> of
      <strong>{{ $orders->total() }}</strong> entries
  </div>

  <nav aria-label="Page navigation">
      <ul class="pagination mb-0 gap-1">
          {{-- Previous Page Link --}}
          <li class="page-item {{ $orders->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link px-3 rounded-pill"
                 href="{{ $orders->previousPageUrl() ?? '#' }}"
                 aria-label="Previous">
                  <i class="bi bi-arrow-left-circle-fill me-1"></i> Prev
              </a>
          </li>

          {{-- Smart Pagination Logic --}}
          @php
              $start = max($orders->currentPage() - 1, 1);
              $end = min($orders->currentPage() + 1, $orders->lastPage());
          @endphp

          {{-- Always show first page --}}
          @if ($start > 1)
              <li class="page-item">
                  <a class="page-link px-3 rounded-pill" href="{{ $orders->url(1) }}">1</a>
              </li>
              @if ($start > 2)
                  <li class="page-item disabled"><span class="page-link px-3 rounded-pill">…</span></li>
              @endif
          @endif

          {{-- Page links around current --}}
          @for ($page = $start; $page <= $end; $page++)
              <li class="page-item {{ $page == $orders->currentPage() ? 'active' : '' }}">
                  <a class="page-link px-3 rounded-pill" href="{{ $orders->url($page) }}">{{ $page }}</a>
              </li>
          @endfor

          {{-- Always show last page --}}
          @if ($end < $orders->lastPage())
              @if ($end < $orders->lastPage() - 1)
                  <li class="page-item disabled"><span class="page-link px-3 rounded-pill">…</span></li>
              @endif
              <li class="page-item">
                  <a class="page-link px-3 rounded-pill" href="{{ $orders->url($orders->lastPage()) }}">
                      {{ $orders->lastPage() }}
                  </a>
              </li>
          @endif

          {{-- Next Page Link --}}
          <li class="page-item {{ !$orders->hasMorePages() ? 'disabled' : '' }}">
              <a class="page-link px-3 rounded-pill"
                 href="{{ $orders->nextPageUrl() ?? '#' }}"
                 aria-label="Next">
                  Next <i class="bi bi-arrow-right-circle-fill ms-1"></i>
              </a>
          </li>
      </ul>
  </nav>
</div>


    </main>

    @endsection
    
@section('scripts')

<script>
  document.addEventListener('DOMContentLoaded', async function () {
  async function fetchAddress(lat, lng) {
    try {
      const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=16&addressdetails=1`);
      const data = await response.json();
      return data.display_name || 'Address not found';
    } catch (err) {
      return 'Unable to load address';
    }
  }

  document.querySelectorAll('.pickup-address').forEach(async (el) => {
    const lat = el.dataset.lat;
    const lng = el.dataset.lng;
    if (lat && lng) el.innerText = await fetchAddress(lat, lng);
    else el.innerText = 'N/A';
  });

  document.querySelectorAll('.delivery-address').forEach(async (el) => {
    const lat = el.dataset.lat;
    const lng = el.dataset.lng;
    if (lat && lng) el.innerText = await fetchAddress(lat, lng);
    else el.innerText = 'N/A';
  });

  // Distance Calculation
  document.querySelectorAll('.order-distance').forEach(el => {
    const pickupLat = parseFloat(el.dataset.pickupLat);
    const pickupLng = parseFloat(el.dataset.pickupLng);
    const dropLat = parseFloat(el.dataset.dropLat);
    const dropLng = parseFloat(el.dataset.dropLng);

    if (pickupLat && pickupLng && dropLat && dropLng) {
      const distance = getDistanceFromLatLonInKm(pickupLat, pickupLng, dropLat, dropLng);
      el.innerText = `${distance} km`;
    } else {
      el.innerText = 'N/A';
    }
  });
});

function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
  const R = 6371;
  const dLat = deg2rad(lat2 - lat1);
  const dLon = deg2rad(lon2 - lon1);
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
    Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return (R * c).toFixed(2);
}

function deg2rad(deg) {
  return deg * (Math.PI / 180);
}

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userInput = document.getElementById('searchFilter');
        const orderInput = document.getElementById('searchFilter1');
        const statusSelect = document.getElementById('filterService');
        const minDateInput = document.getElementById('minDate');
        const maxDateInput = document.getElementById('maxDate');
        const resetButton = document.getElementById('resetDateFilter');
        const tableRows = document.querySelectorAll('#dataTable tbody tr');

        function filterTable() {
            const userVal = userInput.value.toLowerCase().trim();
            const orderVal = orderInput.value.toLowerCase().trim();
            const statusVal = statusSelect.value.toLowerCase().trim();
            const minDate = minDateInput.value ? new Date(minDateInput.value) : null;
            const maxDate = maxDateInput.value ? new Date(maxDateInput.value) : null;

            tableRows.forEach(row => {
                const dateCell = row.children[1]?.innerText.trim().split('\n')[0]; // e.g., "08 Jul 2025"
                const orderInfo = row.children[3]?.innerText.toLowerCase();
                const userInfo = row.children[2]?.innerText.toLowerCase();
                const statusText = row.querySelector('.badge')?.innerText.toLowerCase();

                let match = true;

                if (userVal && !userInfo.includes(userVal)) match = false;
                if (orderVal && !orderInfo.includes(orderVal)) match = false;
                if (statusVal && !statusText.includes(statusVal)) match = false;

                // Date filter
                if (minDate || maxDate) {
                    const rowDate = new Date(dateCell);
                    if (minDate && rowDate < minDate) match = false;
                    if (maxDate && rowDate > maxDate) match = false;
                }

                row.style.display = match ? '' : 'none';
            });
        }

        // Add listeners
        userInput.addEventListener('input', filterTable);
        orderInput.addEventListener('input', filterTable);
        statusSelect.addEventListener('change', filterTable);
        minDateInput.addEventListener('change', filterTable);
        maxDateInput.addEventListener('change', filterTable);

        resetButton.addEventListener('click', () => {
            userInput.value = '';
            orderInput.value = '';
            statusSelect.value = '';
            minDateInput.value = '';
            maxDateInput.value = '';
            filterTable();
        });
    });
</script>


@endsection
