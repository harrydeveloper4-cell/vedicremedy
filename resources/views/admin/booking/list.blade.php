@include('layouts.header')
@include('layouts.topbar')

<style>
    .highlight-row {
        background: rgba(212, 168, 83, 0.1) !important;
        border-left: 5px solid #d4a853 !important;
    }

    .highlight-row td {
        font-weight: 500;
    }

    .action-btn {
        background: linear-gradient(135deg, #bb831f 0%, #d4a853 100%);
        border: none;
        color: #fff !important;
        padding: 8px 15px;
        border-radius: 5px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #d4a853 0%, #bb831f 100%);
        transform: scale(1.02);
        box-shadow: 0 4px 8px rgba(187, 131, 31, 0.3);
    }

    .dropdown-menu-custom {
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%);
        border: 2px solid #bb831f;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 220px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6);
        margin-top: 5px;
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        z-index: 1000;
    }

    .dropdown-menu-custom.show {
        display: block;
    }

    .dropdown-item-custom {
        color: #fff !important;
        padding: 12px 20px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid rgba(187, 131, 31, 0.1);
        text-decoration: none !important;
        font-size: 13px;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid #ffc107;
    }

    .status-assigned {
        background: rgba(0, 123, 255, 0.2);
        color: #007bff;
        border: 1px solid #007bff;
    }

    .status-confirmed,
    .status-approved {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid #28a745;
    }

    .status-cancelled,
    .status-rejected {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid #dc3545;
    }

    .status-refunded {
        background: rgba(108, 117, 125, 0.2);
        color: #6c757d;
        border: 1px solid #6c757d;
    }

    .dropdown-item-custom:last-child {
        border-bottom: none;
    }

    .dropdown-item-custom:hover {
        background: rgba(187, 131, 31, 0.2);
        color: #d4a853 !important;
        padding-left: 25px;
    }

    .dropdown-item-custom i {
        width: 20px;
        text-align: center;
        font-size: 14px;
    }

    .btn-group-custom {
        position: relative;
        display: inline-block;
    }
</style>

<section class="contact-sec profile">

    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Booking Session Inquiries</h2>
            <div class="mb-2 mt-3">
                <input type="text" id="searchInput" class="form-control" placeholder="Search by Name, Email, or Service"
                    value="{{ request('search') }}" onkeypress="handleSearch(event)">
            </div>
            <div class="overflow-x-auto mt-4">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Palm Remedy Image</th>

                            <th>Time Slot</th>
                            <th>US TimeSlot</th>
                            <th>IN TimeSlot</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Created at</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr class="{{ $booking->status === 'pending' ? 'highlight-row' : '' }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->first_name }} {{ $booking->last_name }}</td>
                                <td>{{ $booking->service->name ?? 'N/A' }}</td>
                                <td>
                                    @if(!empty($booking->image_path))
                                        <img src="{{ asset($booking->image_path) }}" alt="Booking Image" width="100"
                                            style="border-radius:6px; object-fit:cover;">
                                    @else
                                        <span style="color:#999;">No Image</span>
                                    @endif
                                </td>

                                @php
                                    $timeSlot = $booking->time_slot ?? null;
                                    $usTimeSlot = 'N/A';
                                    $inTimeSlot = 'N/A';

                                    if ($timeSlot) {
                                        try {
                                            // Clean up the time_slot string - handle different formats
                                            $cleanTimeSlot = str_replace(',', '', $timeSlot);
                                            $cleanTimeSlot = preg_replace('/\s+/', ' ', trim($cleanTimeSlot));

                                            // Parse the time slot (assuming it's stored in IST/Asia/Kolkata - office timing)
                                            $parsedTime = \Carbon\Carbon::parse($cleanTimeSlot, 'Asia/Kolkata');

                                            // Convert to US Central Time (America/Chicago)
                                            $usTimeSlot = $parsedTime->copy()->setTimezone('America/Chicago')->format('Y-m-d h:i A');

                                            // Convert to India Time (Asia/Kolkata) - should be same as original
                                            $inTimeSlot = $parsedTime->copy()->setTimezone('Asia/Kolkata')->format('Y-m-d h:i A');
                                        } catch (\Exception $e) {
                                            // If parsing fails, show N/A
                                            $usTimeSlot = 'N/A';
                                            $inTimeSlot = 'N/A';
                                        }
                                    }
                                @endphp

                                <td>{{ $booking->time_slot }}</td>
                                <td>{{ $usTimeSlot }}</td>
                                <td>{{ $inTimeSlot }}</td>
                                <td>${{ number_format($booking->price, 2) }}</td>
                                <td>
                                    @php
                                        $statusClass = 'status-' . strtolower($booking->status);
                                        $displayStatus = ucfirst($booking->status);

                                        // Specific logic for refunded
                                        if ($booking->status === 'cancelled' && $booking->refundRequest && $booking->refundRequest->status === 'approved') {
                                            $statusClass = 'status-refunded';
                                            $displayStatus = 'Refunded';
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $displayStatus }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $booking->payment_status == 'paid' ? 'success' : 'danger' }}">
                                        {{ ucfirst($booking->payment_status) }}
                                    </span>
                                </td>
                                <td>{{ $booking->created_at }}</td>
                                <td style="text-align:center">
                                    <div class="btn-group-custom dropdown">
                                        <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                            <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                        </button>
                                        <div class="dropdown-menu-custom">
                                            @if($booking->status === 'cancelled')
                                                <a href="{{ route('admin.booking.assign', $booking->id) }}"
                                                    class="dropdown-item-custom">
                                                    <i class="fas fa-user-check"></i> Assign Professional
                                                </a>
                                            @elseif($booking->status === 'pending')
                                                <a href="{{ route('admin.booking.assign', $booking->id) }}"
                                                    class="dropdown-item-custom">
                                                    <i class="fas fa-user-check"></i> Assign Professional
                                                </a>
                                            @elseif($booking->status === 'assigned')
                                                <a href="{{ route('admin.booking.assign', $booking->id) }}"
                                                    class="dropdown-item-custom">
                                                    <i class="fas fa-exchange-alt"></i> Reassign Professional
                                                </a>
                                            @endif

                                            <form method="POST" action="{{ route('admin.booking.destroy', $booking->id) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item-custom text-red"
                                                    style="width: 100%; border: none; background: transparent; justify-content: flex-start;">
                                                    <i class="fas fa-trash"></i> Delete Booking
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Pagination Links -->
            <div class="pagination d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>

</section>





@include('layouts.footer')


<script>
    function toggleLocalDropdown(button) {
        const dropdown = button.nextElementSibling;
        const isOpen = dropdown.classList.contains('show');

        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
            menu.classList.remove('show');
        });

        if (!isOpen) {
            dropdown.classList.add('show');
        }
    }

    // Hide dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.btn-group-custom')) {
            document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
</script>
<script>
    function handleSearch(event) {
        if (event.key === "Enter") {
            let searchQuery = event.target.value.trim();
            let url = new URL(window.location.href);
            if (searchQuery) {
                url.searchParams.set('search', searchQuery);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        }
    }
</script>