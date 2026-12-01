@include('layouts.header')
@include('layouts.topbar')

<style>
    /* Same styles as professional applications */
    .application-card {
        background: linear-gradient(135deg, rgba(187, 131, 31, 0.1) 0%, rgba(30, 8, 0, 0.3) 100%);
        border: 1px solid #bb831f;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .modal-backdrop {
        display: none;
    }

    .highlight-row {
        background: rgba(212, 168, 83, 0.1) !important;
        border-left: 5px solid #d4a853 !important;
    }

    .highlight-row td {
        font-weight: 500;
    }

    /* Standardized Action Dropdown Styles */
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
        box-shadow: 0 4px 8px rgba(187, 131, 31, 0.4);
    }

    .dropdown-menu-custom {
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%);
        border: 2px solid #bb831f;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 180px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6);
        margin-top: 5px;
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        z-index: 1000;
        text-align: left;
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
        cursor: pointer;
        background: transparent;
        width: 100%;
    }

    .dropdown-item-custom:last-child {
        border-bottom: none;
    }

    .dropdown-item-custom:hover {
        background: rgba(187, 131, 31, 0.2);
        color: #d4a853 !important;
    }

    .dropdown-item-custom i {
        width: 18px;
        text-align: center;
    }

    .btn-group-custom {
        position: relative;
        display: inline-block;
    }
    .modal-header {
        border-bottom: 2px solid #bb831f;
        padding: 20px;
    }
    .modal-header h5 {
        color: #bb831f !important;
        font-weight: 700;
        font-size: 22px;
    }
    .modal-body {
        padding: 25px;
        color: #fff;
    }
    .info-section {
        background: rgba(187, 131, 31, 0.1);
        border-left: 4px solid #bb831f;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .info-section h6 {
        color: #bb831f;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .info-section p {
        margin-bottom: 10px;
        color: #fff;
        font-size: 14px;
    }
    .info-section strong {
        color: #d4a853;
        font-weight: 600;
        min-width: 120px;
        display: inline-block;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 2px solid #bb831f;
    }
    .btn-approve {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-approve:hover {
        background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
        color: #fff;
    }
    .btn-reject {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-reject:hover {
        background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        color: #fff;
    }
    .close-btn {
        color: #fff !important;
        font-size: 28px;
        opacity: 0.8;
        transition: all 0.3s ease;
        background: transparent;
        border: none;
    }
    .close-btn:hover {
        opacity: 1;
        transform: rotate(90deg);
    }
    .form-control-custom {
        background-color: rgba(30, 8, 0, 0.8) !important;
        border: 1px solid #bb831f;
        color: #fff;
        padding: 10px;
        border-radius: 5px;
        width: 100%;
    }
    .form-control-custom:focus {
        background-color: rgba(30, 8, 0, 0.9) !important;
        border-color: #d4a853;
        outline: none;
        box-shadow: 0 0 0 3px rgba(187, 131, 31, 0.2);
        color: #fff;
    }
    .badge-new {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: #fff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 10px;
    }
    .status-badge {
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid #ffc107;
    }
    .status-approved {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid #28a745;
    }
    .status-rejected {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid #dc3545;
    }
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        width: 100%;
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        outline: 0;
        background-color: rgba(0, 0, 0, 0.5);
    }
    .modal.show {
        display: block;
    }
    .modal-dialog {
        position: relative;
        width: auto;
        margin: 1.75rem auto;
        max-width: 800px;
        pointer-events: none;
    }
    .modal-dialog.modal-lg {
        max-width: 900px;
    }
    .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto;
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%) !important;
        border: 2px solid #bb831f;
        border-radius: 10px;
        outline: 0;
    }
</style>

<section id="dashboard" class="contact-sec profile">
    <div class="row">
        <div class="">
            <h2 class="grd-title" style="margin-top: 10px; margin-bottom: 25px;">
                Refund Requests
                @if($pendingCount > 0)
                    <span class="badge-new">{{ $pendingCount }} Pending</span>
                @endif
            </h2>
            
            @if(session('success'))
                <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745; color: #28a745; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Filter and Search -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <form method="GET" action="{{ route('admin.refund-requests.list') }}">
                        <select name="status" class="form-control-custom" onchange="this.form.submit()" style="display: inline-block; width: auto;">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </form>
                </div>
                <div class="col-md-3">
                    <form method="GET" action="{{ route('admin.refund-requests.list') }}">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email..." class="form-control-custom" style="display: inline-block; width: auto;">
                        <button type="submit" class="action-btn" style="display: inline-block; margin-left: 10px;">Search</button>
                    </form>
                </div>
            </div>

            @if($refundRequests->count() > 0)
                <div class="table-responsive overflow-x-auto mt-4">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Booking</th>
                                <th>Amount</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Requested On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($refundRequests as $index => $request)
                                <tr class="{{ $request->status === 'pending' ? 'highlight-row' : '' }}">
                                    <td>{{ $index + 1 + ($refundRequests->currentPage() - 1) * $refundRequests->perPage() }}</td>
                                    <td>
                                        <strong>{{ $request->user->name }}</strong><br>
                                        <small style="color: #bb831f;">{{ $request->user->email }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $request->booking->service->name ?? 'N/A' }}</strong><br>
                                        <small style="color: #bb831f;">{{ $request->booking->first_name }} {{ $request->booking->last_name }}</small>
                                    </td>
                                    <td><strong style="color: #d4a853;">${{ number_format($request->amount, 2) }}</strong></td>
                                    <td>
                                        <span style="display: block; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $request->reason }}">
                                            {{ Str::limit($request->reason, 50) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($request->status == 'pending')
                                            <span class="status-badge status-pending">Pending</span>
                                        @elseif($request->status == 'approved')
                                            <span class="status-badge status-approved">Approved</span>
                                        @else
                                            <span class="status-badge status-rejected">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        @if($request->status == 'pending')
                                            <div class="btn-group-custom dropdown" id="dropdownWrapper{{ $request->id }}">
                                                <button type="button" class="action-btn" id="dropdownMenuButton{{ $request->id }}" onclick="event.stopPropagation(); toggleLocalDropdown({{ $request->id }}); return false;">
                                                    <i class="fa fa-tasks"></i> Manage <i class="fa fa-caret-down"></i>
                                                </button>
                                                <div class="dropdown-menu-custom" id="dropdownMenu{{ $request->id }}">
                                                    <a class="dropdown-item-custom" href="#" onclick="closeDropdownLocal({{ $request->id }}); openDetailsModal({{ $request->id }}); return false;">
                                                        <i class="fa fa-eye"></i> View Details
                                                    </a>
                                                    <a class="dropdown-item-custom" href="#" onclick="closeDropdownLocal({{ $request->id }}); approveRefund({{ $request->id }}); return false;">
                                                        <i class="fa fa-check-circle"></i> Approve
                                                    </a>
                                                    <a class="dropdown-item-custom" href="#" onclick="closeDropdownLocal({{ $request->id }}); openRejectModal({{ $request->id }}); return false;">
                                                        <i class="fa fa-times-circle"></i> Reject
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <button type="button" class="action-btn" onclick="openDetailsModal({{ $request->id }}); return false;">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 pagination">
                    {{ $refundRequests->links() }}
                </div>
            @else
                <div class="alert alert-info" style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; color: #bb831f; padding: 20px; border-radius: 5px; margin-top: 20px; text-align: center;">
                    <i class="fa fa-info-circle" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                    <p style="margin: 0; font-size: 16px;">No refund requests found.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@if(isset($refundRequests) && $refundRequests->count() > 0)
    @foreach($refundRequests as $request)
        <!-- Refund Request Details Modal -->
        <div class="modal" id="detailsModal{{ $request->id }}" tabindex="-1" role="dialog" style="display: none;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fa fa-money-bill-wave"></i> Refund Request Details
                        </h5>
                        <button type="button" class="close close-btn" onclick="closeModal('detailsModal{{ $request->id }}')">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- User Information -->
                        <div class="info-section">
                            <h6><i class="fa fa-user"></i> User Information</h6>
                            <p><strong>Name:</strong> {{ $request->user->name }}</p>
                            <p><strong>Email:</strong> <a href="mailto:{{ $request->user->email }}" style="color: #bb831f;">{{ $request->user->email }}</a></p>
                        </div>

                        <!-- Booking Information -->
                        <div class="info-section">
                            <h6><i class="fa fa-calendar"></i> Booking Information</h6>
                            <p><strong>Service:</strong> <span style="color: #d4a853;">{{ $request->booking->service->name ?? 'N/A' }}</span></p>
                            <p><strong>Booking Date:</strong> {{ \Carbon\Carbon::parse($request->booking->time_slot)->format('M d, Y h:i A') }}</p>
                            <p><strong>Customer:</strong> {{ $request->booking->first_name }} {{ $request->booking->last_name }}</p>
                            <p><strong>Customer Email:</strong> <a href="mailto:{{ $request->booking->email }}" style="color: #bb831f;">{{ $request->booking->email }}</a></p>
                        </div>

                        <!-- Refund Details -->
                        <div class="info-section">
                            <h6><i class="fa fa-dollar-sign"></i> Refund Details</h6>
                            <p><strong>Amount:</strong> <span style="color: #d4a853; font-size: 18px; font-weight: 700;">${{ number_format($request->amount, 2) }}</span></p>
                            <p><strong>Status:</strong> 
                                @if($request->status == 'pending')
                                    <span class="status-badge status-pending">Pending</span>
                                @elseif($request->status == 'approved')
                                    <span class="status-badge status-approved">Approved</span>
                                @else
                                    <span class="status-badge status-rejected">Rejected</span>
                                @endif
                            </p>
                            <p><strong>Requested On:</strong> {{ $request->created_at->format('M d, Y h:i A') }}</p>
                            @if($request->reviewed_at)
                                <p><strong>Reviewed On:</strong> {{ $request->reviewed_at->format('M d, Y h:i A') }}</p>
                                <p><strong>Reviewed By:</strong> {{ $request->reviewedBy->name ?? 'N/A' }}</p>
                            @endif
                        </div>

                        <!-- Reason -->
                        <div class="info-section">
                            <h6><i class="fa fa-comment"></i> Reason for Refund</h6>
                            <p style="white-space: pre-wrap;">{{ $request->reason }}</p>
                        </div>

                        @if($request->admin_notes)
                            <div class="info-section" style="background: rgba(187, 131, 31, 0.15);">
                                <h6><i class="fa fa-sticky-note"></i> Admin Notes</h6>
                                <p style="white-space: pre-wrap;">{{ $request->admin_notes }}</p>
                            </div>
                        @endif

                        @if($request->status == 'pending')
                            <div class="action-buttons">
                                <button type="button" class="btn-approve" onclick="if(confirm('Are you sure you want to approve this refund request?')) { document.getElementById('approve-form-{{ $request->id }}').submit(); }">
                                    <i class="fa fa-check-circle"></i> Approve Refund
                                </button>
                                <button type="button" class="btn-reject" onclick="closeModal('detailsModal{{ $request->id }}'); openRejectModal({{ $request->id }});">
                                    <i class="fa fa-times-circle"></i> Reject Refund
                                </button>
                            </div>

                            <form id="approve-form-{{ $request->id }}" action="{{ route('admin.refund-requests.approve', $request->id) }}" method="POST" style="display: none;">
                                @csrf
                                <input type="hidden" name="cancel_booking" value="1">
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal" id="rejectModal{{ $request->id }}" tabindex="-1" role="dialog" style="display: none;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('admin.refund-requests.reject', $request->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fa fa-exclamation-triangle" style="color: #dc3545;"></i> Reject Refund Request
                            </h5>
                            <button type="button" class="close close-btn" onclick="closeModal('rejectModal{{ $request->id }}')">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="info-section" style="background: rgba(220, 53, 69, 0.1); border-left-color: #dc3545;">
                                <p style="font-size: 16px; margin-bottom: 15px;">
                                    <strong>User:</strong> {{ $request->user->name }}
                                </p>
                                <p style="font-size: 15px; color: rgba(255, 255, 255, 0.9);">
                                    Are you sure you want to reject this refund request? This action cannot be undone.
                                </p>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label for="admin_notes{{ $request->id }}" style="color: #d4a853; font-weight: 600; margin-bottom: 10px; display: block;">
                                    <i class="fa fa-comment"></i> Reason for Rejection (Required)
                                </label>
                                <textarea 
                                    name="admin_notes" 
                                    id="admin_notes{{ $request->id }}"
                                    class="form-control-custom" 
                                    rows="4" 
                                    placeholder="Provide a reason for rejection (this will be helpful for the user)..."
                                    required
                                ></textarea>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: 2px solid #bb831f; padding: 20px;">
                            <button type="button" class="btn btn-secondary" onclick="closeModal('rejectModal{{ $request->id }}')" style="background: rgba(255, 255, 255, 0.1); border: 1px solid #bb831f; color: #fff; padding: 10px 25px; border-radius: 5px;">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn-reject">
                                <i class="fa fa-times-circle"></i> Reject Refund
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif

@include('layouts.footer')

<script>
    function toggleLocalDropdown(id) {
        var dropdown = document.getElementById('dropdownMenu' + id);
        if (!dropdown) return;
        
        var isOpen = dropdown.classList.contains('show');
        
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu-custom').forEach(function(menu) {
            menu.classList.remove('show');
        });
        
        // Toggle current dropdown
        if (!isOpen) {
            dropdown.classList.add('show');
        }
    }

    function closeDropdownLocal(id) {
        var dropdown = document.getElementById('dropdownMenu' + id);
        if (dropdown) {
            dropdown.classList.remove('show');
        }
    }

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.btn-group-custom')) {
            document.querySelectorAll('.dropdown-menu-custom').forEach(function(menu) {
                menu.classList.remove('show');
            });
        }
    });

    function closeModal(modalId) {
        var modal = document.getElementById(modalId);
        if (!modal) return;
        modal.style.display = 'none';
        modal.classList.remove('show');
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
    }

    function openDetailsModal(id) {
        var modal = document.getElementById('detailsModal' + id);
        if (!modal) return;
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }

    function openRejectModal(id) {
        var modal = document.getElementById('rejectModal' + id);
        if (!modal) return;
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }

    function approveRefund(id) {
        if (confirm('Are you sure you want to approve this refund request? This action cannot be undone.')) {
            var form = document.getElementById('approve-form-' + id);
            if (form) {
                form.submit();
            }
        }
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
            event.target.classList.remove('show');
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
        }
    }
</script>

