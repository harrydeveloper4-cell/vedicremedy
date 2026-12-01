@include('professional-layout.header')
@include('professional-layout.topbar')

<section class="contact-sec profile">
    <div class="container">
        <div class="row">
            <div class="admin-profile">
                <h2 class="grd-title">Booking List</h2>
                @if(session('success'))
                    <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg"
                        role="alert">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove();" class="text-green-700 hover:text-green-900">
                            &times;
                        </button>
                    </div>
                @endif


                <div class="overflow-x-auto mt-4 text-nowrap">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Service Type</th>
                                <th>Time Slot</th>
                                <th>Date</th>
                                <th>User Name</th>
                                <th>User Email</th>
                                <th>Action</th>
                                <th>Meeting Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $assign)
                                <tr>
                                    <td>{{ $assign->booking->service->name ?? 'N/A' }}</td>
                                    <td>{{ $assign->booking->service_type ?? 'N/A' }}</td>
                                    <td>{{ $assign->booking->time_slot ?? 'N/A' }}</td>
                                    <td>{{ $assign->booking->date ?? 'N/A' }}</td>
                                    <td>{{ $assign->booking->user->name ?? 'N/A' }}</td>
                                    <td>{{ $assign->booking->user->email ?? 'N/A' }}</td>
                                    <td>
                                        @if($assign->status === 'accepted')
                                            <span class="text-success fw-bold accepted">✔ Accepted</span>
                                        @elseif($assign->status === 'rejected')
                                            <span class="text-danger fw-bold rejected">✖ Rejected</span>
                                        @else
                                            <div class="btn-group-custom dropdown">
                                                <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                                    <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                                </button>
                                                <div class="dropdown-menu-custom">
                                                    <a href="{{ route('booking.accept', $assign->id) }}"
                                                        class="dropdown-item-custom" style="color: #28a745 !important;">
                                                        <i class="fas fa-check-circle"></i> Accept Booking
                                                    </a>
                                                    <a href="{{ route('booking.reject', $assign->id) }}"
                                                        class="dropdown-item-custom text-red"
                                                        onclick="return confirm('Are you sure you want to reject this booking?')">
                                                        <i class="fas fa-times-circle"></i> Reject Booking
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assign->status === 'rejected')
                                            <span class="text-danger fw-bold reject">Rejected</span>
                                        @elseif($assign->status === 'accepted' && $assign->meeting_link)
                                            <a href="{{ route('professional.booking.meet', $assign->id) }}" class="accept">Join
                                                Meeting</a>

                                        @else
                                            <span class="text-muted">Not Available</span>
                                        @endif
                                    </td>


                                </tr>
                            @endforeach

                            @if($bookings->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center">No assigned bookings found.</td>
                                </tr>
                            @endif
                        </tbody>



                    </table>

                </div>
            </div>
            <div class="pagination">
                <!-- Pagination Links -->
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</section>



@include('professional-layout.footer')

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

<style>
    .action-btn {
        background: linear-gradient(135deg, #bb831f 0%, #d4a853 100%);
        border: none;
        color: #fff !important;
        padding: 5px 12px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #d4a853 0%, #bb831f 100%);
        transform: scale(1.02);
    }

    .dropdown-menu-custom {
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%);
        border: 2px solid #bb831f;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 150px;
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
        padding: 10px 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid rgba(187, 131, 31, 0.1);
        text-decoration: none !important;
        font-size: 13px;
    }

    .dropdown-item-custom:last-child {
        border-bottom: none;
    }

    .dropdown-item-custom:hover {
        background: rgba(187, 131, 31, 0.2);
        color: #d4a853 !important;
    }

    .btn-group-custom {
        position: relative;
        display: inline-block;
    }
</style>