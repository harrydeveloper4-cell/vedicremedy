@include('layouts.header')
@include('layouts.topbar')

<style>
    .application-card {
        background: linear-gradient(135deg, rgba(187, 131, 31, 0.1) 0%, rgba(30, 8, 0, 0.3) 100%);
        border: 1px solid #bb831f;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .application-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(187, 131, 31, 0.3);
    }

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
        padding: 8px 20px;
        border-radius: 5px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #d4a853 0%, #bb831f 100%);
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(187, 131, 31, 0.4);
    }

    .dropdown-menu-custom {
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%);
        border: 2px solid #bb831f;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 200px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        margin-top: 5px;
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
    }

    .dropdown-menu-custom.show {
        display: block;
    }

    .dropdown-menu-custom .dropdown-item {
        color: #fff;
        padding: 12px 20px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid rgba(187, 131, 31, 0.2);
    }

    .dropdown-menu-custom .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-menu-custom .dropdown-item:hover {
        background: rgba(187, 131, 31, 0.3);
        color: #d4a853;
        padding-left: 25px;
    }

    .dropdown-menu-custom .dropdown-item i {
        width: 20px;
        text-align: center;
    }

    .dropdown-menu-custom .dropdown-item.view-details {
        color: #bb831f;
    }

    .dropdown-menu-custom .dropdown-item.approve-action {
        color: #28a745;
    }

    .dropdown-menu-custom .dropdown-item.reject-action {
        color: #dc3545;
    }

    .dropdown-toggle::after {
        margin-left: 10px;
        vertical-align: middle;
        border-top-color: #fff;
    }

    .btn-group-custom {
        position: relative;
        display: inline-block;
    }

    .btn-group-custom.dropdown {
        position: relative;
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

    .document-btn {
        background: rgba(187, 131, 31, 0.2);
        border: 1px solid #bb831f;
        color: #bb831f;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        margin-right: 10px;
        margin-bottom: 10px;
    }

    .document-btn:hover {
        background: #bb831f;
        color: #fff;
        transform: translateY(-2px);
    }

    .close-btn {
        color: #fff !important;
        font-size: 28px;
        opacity: 0.8;
        transition: all 0.3s ease;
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

    .form-control-custom::placeholder {
        color: rgba(255, 255, 255, 0.5);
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

    .table-responsive {
        border-radius: 8px;
        overflow: visible;
    }

    /* Modal styles - ensure hidden by default */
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

    .modal-backdrop {
        display: none;
    }
</style>

<section id="dashboard" class="contact-sec profile">
    <div class="row">
        <div class="col-md-12">
            <h2 class="grd-title" style="margin-top: 10px; margin-bottom: 25px;">
                Pending Professional Applications
                @if($applications->count() > 0)
                    <span class="badge-new">{{ $applications->count() }} New</span>
                @endif
            </h2>

            @if(session('success'))
                <div class="alert alert-success"
                    style="background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745; color: #28a745; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($applications->count() > 0)
                <div class="table-responsive overflow-x-auto mt-4">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Profession</th>
                                <th>Experience</th>
                                <th>Applied On</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $index => $application)
                                <tr class="highlight-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $application->professionalAccount->first_name }}
                                            {{ $application->professionalAccount->last_name }}</strong></td>
                                    <td>{{ $application->professionalAccount->email }}</td>
                                    <td>{{ $application->professionalAccount->phone_number }}</td>
                                    <td><span style="color: #bb831f; font-weight: 600;">{{ $application->profession }}</span>
                                    </td>
                                    <td>{{ $application->experience }} years</td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group-custom dropdown" id="dropdownWrapper{{ $application->id }}">
                                            <button type="button" class="action-btn dropdown-toggle"
                                                id="dropdownMenuButton{{ $application->id }}" aria-haspopup="true"
                                                aria-expanded="false"
                                                onclick="event.stopPropagation(); toggleDropdown({{ $application->id }}); return false;">
                                                <i class="fa fa-tasks"></i> Manage <i class="fa fa-caret-down"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-custom"
                                                id="dropdownMenu{{ $application->id }}"
                                                aria-labelledby="dropdownMenuButton{{ $application->id }}">
                                                <a class="dropdown-item view-details" href="#"
                                                    onclick="closeDropdown({{ $application->id }}); openDetailsModal({{ $application->id }}); return false;">
                                                    <i class="fa fa-eye"></i> View Details
                                                </a>
                                                <a class="dropdown-item approve-action" href="#"
                                                    onclick="closeDropdown({{ $application->id }}); approveApplication({{ $application->id }}); return false;">
                                                    <i class="fa fa-check-circle"></i> Approve
                                                </a>
                                                <a class="dropdown-item reject-action" href="#"
                                                    onclick="closeDropdown({{ $application->id }}); openRejectModal({{ $application->id }}); return false;">
                                                    <i class="fa fa-times-circle"></i> Reject
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="alert alert-info"
                    style="background: rgba(187, 131, 31, 0.1); border: 1px solid #bb831f; color: #bb831f; padding: 20px; border-radius: 5px; margin-top: 20px; text-align: center;">
                    <i class="fa fa-info-circle" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                    <p style="margin: 0; font-size: 16px;">No pending professional applications at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@if(isset($applications) && $applications->count() > 0)
    @foreach($applications as $application)
        <!-- Application Management Modal -->
        <div class="modal" id="detailsModal{{ $application->id }}" tabindex="-1" role="dialog"
            aria-labelledby="detailsModalLabel{{ $application->id }}" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailsModalLabel{{ $application->id }}">
                            <i class="fa fa-user-circle"></i> Application Review -
                            {{ $application->professionalAccount->first_name }}
                            {{ $application->professionalAccount->last_name }}
                        </h5>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"
                            onclick="closeModal('detailsModal{{ $application->id }}')">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Applicant Information -->
                        <div class="info-section">
                            <h6><i class="fa fa-user"></i> Applicant Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Full Name:</strong> {{ $application->professionalAccount->first_name }}
                                        {{ $application->professionalAccount->last_name }}</p>
                                    <p><strong>Email:</strong> <a href="mailto:{{ $application->professionalAccount->email }}"
                                            style="color: #bb831f;">{{ $application->professionalAccount->email }}</a></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Phone:</strong> <a
                                            href="tel:{{ $application->professionalAccount->phone_number }}"
                                            style="color: #bb831f;">{{ $application->professionalAccount->phone_number }}</a>
                                    </p>
                                    <p><strong>Applied On:</strong> {{ $application->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Details -->
                        <div class="info-section">
                            <h6><i class="fa fa-briefcase"></i> Professional Details</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Profession:</strong> <span
                                            style="color: #d4a853; font-weight: 600;">{{ $application->profession }}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Experience:</strong> {{ $application->experience }} years</p>
                                </div>
                            </div>
                        </div>

                        <!-- Documents Section -->
                        <div class="info-section">
                            <h6><i class="fa fa-file"></i> Documents</h6>
                            @if($application->documents && count($application->documents) > 0)
                                <div>
                                    @foreach($application->documents as $doc)
                                        <a href="{{ asset('storage/' . $doc) }}" target="_blank" class="document-btn">
                                            <i class="fa fa-download"></i> Document {{ $loop->iteration }}
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p style="color: rgba(255, 255, 255, 0.6); font-style: italic;">
                                    <i class="fa fa-info-circle"></i> No documents submitted.
                                </p>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button type="button" class="btn-approve"
                                onclick="if(confirm('Are you sure you want to approve this application? This action cannot be undone.')) { document.getElementById('approve-form-{{ $application->id }}').submit(); }">
                                <i class="fa fa-check-circle"></i> Approve Application
                            </button>
                            <button type="button" class="btn-reject"
                                onclick="closeModal('detailsModal{{ $application->id }}'); openRejectModal({{ $application->id }});">
                                <i class="fa fa-times-circle"></i> Reject Application
                            </button>
                        </div>

                        <form id="approve-form-{{ $application->id }}"
                            action="{{ route('admin.professional-applications.approve', $application->id) }}" method="POST"
                            style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Confirmation Modal -->
        <div class="modal" id="rejectModal{{ $application->id }}" tabindex="-1" role="dialog"
            aria-labelledby="rejectModalLabel{{ $application->id }}" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('admin.professional-applications.reject', $application->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="rejectModalLabel{{ $application->id }}">
                                <i class="fa fa-exclamation-triangle" style="color: #dc3545;"></i> Reject Application
                            </h5>
                            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"
                                onclick="closeModal('rejectModal{{ $application->id }}')">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="info-section" style="background: rgba(220, 53, 69, 0.1); border-left-color: #dc3545;">
                                <p style="font-size: 16px; margin-bottom: 15px;">
                                    <strong>Applicant:</strong> {{ $application->professionalAccount->first_name }}
                                    {{ $application->professionalAccount->last_name }}
                                </p>
                                <p style="font-size: 15px; color: rgba(255, 255, 255, 0.9);">
                                    Are you sure you want to reject this application? This action cannot be undone.
                                </p>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label for="admin_notes{{ $application->id }}"
                                    style="color: #d4a853; font-weight: 600; margin-bottom: 10px; display: block;">
                                    <i class="fa fa-comment"></i> Reason for Rejection (Optional)
                                </label>
                                <textarea name="admin_notes" id="admin_notes{{ $application->id }}" class="form-control-custom"
                                    rows="4"
                                    placeholder="Provide a reason for rejection (this will be helpful for the applicant)..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: 2px solid #bb831f; padding: 20px;">
                            <button type="button" class="btn btn-secondary"
                                onclick="closeModal('rejectModal{{ $application->id }}')"
                                style="background: rgba(255, 255, 255, 0.1); border: 1px solid #bb831f; color: #fff; padding: 10px 25px; border-radius: 5px;">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn-reject">
                                <i class="fa fa-ban"></i> Confirm Rejection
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
    (function () {
        // Close all dropdowns
        function closeAllDropdowns() {
            var menus = document.querySelectorAll('.dropdown-menu-custom');
            var buttons = document.querySelectorAll('.dropdown-toggle');

            if (menus && menus.length > 0) {
                for (var i = 0; i < menus.length; i++) {
                    menus[i].classList.remove('show');
                }
            }
            if (buttons && buttons.length > 0) {
                for (var j = 0; j < buttons.length; j++) {
                    buttons[j].classList.remove('show');
                    buttons[j].setAttribute('aria-expanded', 'false');
                }
            }
        }

        // Dropdown toggle function
        window.toggleDropdown = function (appId) {
            var dropdown = document.getElementById('dropdownMenu' + appId);
            var button = document.getElementById('dropdownMenuButton' + appId);

            if (!dropdown || !button) return;

            var isOpen = dropdown.classList.contains('show');

            // Close all other dropdowns
            closeAllDropdowns();

            // Toggle current dropdown
            if (!isOpen) {
                dropdown.classList.add('show');
                button.classList.add('show');
                button.setAttribute('aria-expanded', 'true');
            }
        };

        // Close dropdown function
        window.closeDropdown = function (appId) {
            var dropdown = document.getElementById('dropdownMenu' + appId);
            var button = document.getElementById('dropdownMenuButton' + appId);
            if (dropdown) {
                dropdown.classList.remove('show');
            }
            if (button) {
                button.classList.remove('show');
                button.setAttribute('aria-expanded', 'false');
            }
        };

        // Close modal function
        window.closeModal = function (modalId) {
            var modal = document.getElementById(modalId);
            if (!modal) return;

            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
        };

        // Open details modal
        window.openDetailsModal = function (appId) {
            var modal = document.getElementById('detailsModal' + appId);
            if (!modal) return;

            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
        };

        // Open reject modal
        window.openRejectModal = function (appId) {
            var modal = document.getElementById('rejectModal' + appId);
            if (!modal) return;

            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
        };

        // Approve application
        window.approveApplication = function (appId) {
            if (confirm('Are you sure you want to approve this application? This action cannot be undone.')) {
                var form = document.getElementById('approve-form-' + appId);
                if (form) {
                    form.submit();
                }
            }
        };

        // Initialize when DOM is ready
        function init() {
            // Close dropdowns when clicking outside
            document.addEventListener('click', function (e) {
                var target = e.target;
                if (!target) return;

                // Check if click is inside a dropdown
                var isDropdownClick = false;
                var node = target;
                while (node && node !== document) {
                    if (node.classList && node.classList.contains('btn-group-custom')) {
                        isDropdownClick = true;
                        break;
                    }
                    node = node.parentNode;
                }

                if (!isDropdownClick) {
                    closeAllDropdowns();
                }
            });

            // Close modal when clicking on backdrop (outside content)
            document.addEventListener('click', function (e) {
                var target = e.target;
                if (!target) return;

                // Click on modal backdrop (the modal element itself, not its content)
                if (target.classList && target.classList.contains('modal') && target.classList.contains('show')) {
                    target.style.display = 'none';
                    target.classList.remove('show');
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                }
            });
        }

        // Run init when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
</script>