@include('layouts.header')
@include('layouts.topbar')
<section class="contact-sec profile">

    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Professional Accounts List</h2>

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
                    <button onclick="this.parentElement.remove();" class="text-green-700 hover:text-green-900 font-bold text-lg">
                        &times;
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-400 rounded-lg"
                    role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove();" class="text-red-700 hover:text-red-900 font-bold text-lg">
                        &times;
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-400 rounded-lg"
                    role="alert">
                    <div>
                        @foreach($errors->all() as $error)
                            <div class="flex items-center mb-1 last:mb-0">
                                <svg class="w-5 h-5 mr-2 text-red-700 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                    <button onclick="this.parentElement.remove();" class="text-red-700 hover:text-red-900 font-bold text-lg">
                        &times;
                    </button>
                </div>
            @endif

            <!-- Bulk Actions & Summary Toolbar -->
            <div class="users-toolbar">
                <div class="toolbar-left">
                    <span class="user-count-badge">
                        <i class="fas fa-user-tie"></i> Total Accounts: <strong>{{ count($professionals) }}</strong>
                    </span>
                    <span id="selectionBadge" class="selection-badge" style="display: none;">
                        <i class="fas fa-check-circle"></i> <span id="selectedCount">0</span> selected
                    </span>
                </div>
                <div class="toolbar-right">
                    <button type="button" id="bulkDeleteBtn" class="bulk-delete-btn" disabled onclick="openBulkDeleteModal()">
                        <i class="fas fa-trash-alt"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                    </button>
                </div>
            </div>

            <!-- Hidden Bulk Delete Form -->
            <form id="bulkDeleteForm" action="{{ route('admin.professional-account.bulk-delete') }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
                <div id="bulkDeleteInputs"></div>
            </form>

            <div class="overflow-x-auto mt-2">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">
                                <input type="checkbox" id="selectAllCheckbox" class="custom-checkbox" title="Select All Accounts">
                            </th>
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Expertise</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($professionals as $key => $professional)
                            <tr id="professional-row-{{ $professional->id }}">
                                <td style="text-align: center;">
                                    <input type="checkbox" name="professional_ids[]" value="{{ $professional->id }}" class="professional-checkbox custom-checkbox" data-name="{{ $professional->first_name }} {{ $professional->last_name }}">
                                </td>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $professional->first_name }}</td>
                                <td>{{ $professional->last_name }}</td>
                                <td>{{ $professional->email }}</td>
                                <td>{{ $professional->phone_number }}</td>
                                <td>{{ $professional->expertise }}</td>
                                <td style="text-align:center">
                                    <div class="btn-group-custom dropdown">
                                        <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                            <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                        </button>
                                        <div class="dropdown-menu-custom">
                                            <a href="{{ route('admin.professional-account.edit', $professional->id) }}"
                                                class="dropdown-item-custom">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form
                                                action="{{ route('admin.professional-account.delete', $professional->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this account?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item-custom text-red"
                                                    style="width: 100%; border: none; background: transparent; justify-content: flex-start;">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 32px 15px; color: #ddd;">
                                    <i class="fas fa-user-slash" style="font-size: 28px; margin-bottom: 10px; display: block; opacity: 0.6; color: #bb831f;"></i>
                                    <span>No professional accounts found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</section>

<!-- Bulk Delete Confirmation Modal -->
<div id="bulkDeleteModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header">
                <div class="modal-icon-wrapper">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="custom-modal-title">Delete Multiple Professional Accounts</h3>
                <button type="button" class="modal-close-btn" onclick="closeBulkDeleteModal()">&times;</button>
            </div>
            <div class="custom-modal-body">
                <p>Are you sure you want to permanently delete <strong id="modalSelectedCount" class="text-amber-400 font-bold">0</strong> selected professional account(s)?</p>
                <div class="modal-warning-box">
                    <i class="fas fa-info-circle"></i>
                    <span>This action is permanent and cannot be undone. All selected professional accounts and their associated records will be permanently removed.</span>
                </div>
            </div>
            <div class="custom-modal-footer">
                <button type="button" class="modal-cancel-btn" onclick="closeBulkDeleteModal()">
                    Cancel
                </button>
                <button type="button" id="confirmBulkDeleteBtn" class="modal-confirm-btn" onclick="submitBulkDelete()">
                    <i class="fas fa-trash-alt"></i> Yes, Delete Accounts
                </button>
            </div>
        </div>
    </div>
</div>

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

    // Multiple Professional Accounts Selection & Bulk Delete Logic
    function updateBulkDeleteState() {
        const checkboxes = document.querySelectorAll('.professional-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.professional-checkbox:checked');
        const selectAll = document.getElementById('selectAllCheckbox');
        const bulkBtn = document.getElementById('bulkDeleteBtn');
        const countSpan = document.getElementById('selectedCount');
        const bulkCountSpan = document.getElementById('bulkDeleteCount');
        const selectionBadge = document.getElementById('selectionBadge');

        const total = checkboxes.length;
        const count = checkedCheckboxes.length;

        if (countSpan) countSpan.textContent = count;
        if (bulkCountSpan) bulkCountSpan.textContent = count;

        if (count > 0) {
            if (bulkBtn) bulkBtn.disabled = false;
            if (selectionBadge) selectionBadge.style.display = 'inline-flex';
        } else {
            if (bulkBtn) bulkBtn.disabled = true;
            if (selectionBadge) selectionBadge.style.display = 'none';
        }

        if (selectAll) {
            if (total === 0) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
                selectAll.disabled = true;
            } else if (count === 0) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
                selectAll.disabled = false;
            } else if (count === total) {
                selectAll.checked = true;
                selectAll.indeterminate = false;
                selectAll.disabled = false;
            } else {
                selectAll.checked = false;
                selectAll.indeterminate = true;
                selectAll.disabled = false;
            }
        }

        // Highlight selected rows
        checkboxes.forEach(chk => {
            const tr = chk.closest('tr');
            if (tr) {
                if (chk.checked) {
                    tr.classList.add('row-selected');
                } else {
                    tr.classList.remove('row-selected');
                }
            }
        });
    }

    function handleSelectAll(e) {
        const isChecked = e.target.checked;
        document.querySelectorAll('.professional-checkbox').forEach(chk => {
            chk.checked = isChecked;
        });
        updateBulkDeleteState();
    }

    function openBulkDeleteModal() {
        const checked = document.querySelectorAll('.professional-checkbox:checked');
        if (checked.length === 0) {
            alert('Please select at least one professional account to delete.');
            return;
        }
        document.getElementById('modalSelectedCount').textContent = checked.length;
        document.getElementById('bulkDeleteModal').style.display = 'flex';
    }

    function closeBulkDeleteModal() {
        document.getElementById('bulkDeleteModal').style.display = 'none';
    }

    function submitBulkDelete() {
        const checked = document.querySelectorAll('.professional-checkbox:checked');
        if (checked.length === 0) {
            closeBulkDeleteModal();
            return;
        }

        const container = document.getElementById('bulkDeleteInputs');
        container.innerHTML = '';

        checked.forEach(chk => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'professional_ids[]';
            hiddenInput.value = chk.value;
            container.appendChild(hiddenInput);
        });

        const confirmBtn = document.getElementById('confirmBulkDeleteBtn');
        if (confirmBtn) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
        }

        document.getElementById('bulkDeleteForm').submit();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAllCheckbox');
        if (selectAll) {
            selectAll.addEventListener('change', handleSelectAll);
        }

        document.querySelectorAll('.professional-checkbox').forEach(chk => {
            chk.addEventListener('change', updateBulkDeleteState);
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeBulkDeleteModal();
            }
        });

        // Close modal when clicking on backdrop
        const modal = document.getElementById('bulkDeleteModal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeBulkDeleteModal();
                }
            });
        }

        updateBulkDeleteState();
    });
</script>

<style>
    /* Toolbar styles */
    .users-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .toolbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-count-badge {
        background: rgba(187, 131, 31, 0.15);
        border: 1px solid rgba(187, 131, 31, 0.4);
        color: #e5e7eb;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .user-count-badge i {
        color: #d4a853;
    }

    .selection-badge {
        background: rgba(220, 38, 38, 0.18);
        border: 1px solid rgba(220, 38, 38, 0.5);
        color: #fca5a5;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        animation: fadeInBadge 0.2s ease-in;
    }

    @keyframes fadeInBadge {
        from { opacity: 0; transform: translateY(-2px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bulk-delete-btn {
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        color: #fff !important;
        border: 1px solid #ef4444;
        padding: 7px 18px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    .bulk-delete-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.4);
    }

    .bulk-delete-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
        filter: grayscale(40%);
        pointer-events: none;
    }

    /* Checkbox Styles */
    .custom-checkbox {
        width: 17px;
        height: 17px;
        cursor: pointer;
        accent-color: #bb831f;
        border-radius: 4px;
        vertical-align: middle;
        transition: transform 0.15s ease;
    }

    .custom-checkbox:hover:not(:disabled) {
        transform: scale(1.15);
    }

    .custom-table tbody tr.row-selected {
        background-color: rgba(187, 131, 31, 0.25) !important;
    }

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

    /* Modal Styles */
    .custom-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(4px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeInModal 0.2s ease-out;
    }

    @keyframes fadeInModal {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .custom-modal-dialog {
        max-width: 480px;
        width: 100%;
    }

    .custom-modal-content {
        background: linear-gradient(135deg, #1E0800 0%, #2e1001 100%);
        border: 2px solid #bb831f;
        border-radius: 12px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.8), 0 0 20px rgba(187, 131, 31, 0.25);
        overflow: hidden;
        color: #fff;
        font-family: "Montserrat", sans-serif;
    }

    .custom-modal-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
        border-bottom: 1px solid rgba(187, 131, 31, 0.25);
        position: relative;
    }

    .modal-icon-wrapper {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(220, 38, 38, 0.2);
        border: 1px solid rgba(220, 38, 38, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        font-size: 16px;
    }

    .custom-modal-title {
        font-size: 18px !important;
        font-weight: 700;
        margin: 0;
        color: #fff;
        flex-grow: 1;
    }

    .modal-close-btn {
        background: transparent;
        border: none;
        color: #9ca3af;
        font-size: 24px;
        cursor: pointer;
        line-height: 1;
        padding: 0;
    }

    .modal-close-btn:hover {
        color: #fff;
    }

    .custom-modal-body {
        padding: 22px 24px;
        font-size: 14px;
        line-height: 1.6;
        color: #e5e7eb;
    }

    .modal-warning-box {
        margin-top: 14px;
        background: rgba(220, 38, 38, 0.12);
        border: 1px solid rgba(220, 38, 38, 0.3);
        border-radius: 8px;
        padding: 12px 14px;
        display: flex;
        gap: 10px;
        font-size: 12.5px;
        color: #fca5a5;
        align-items: flex-start;
    }

    .modal-warning-box i {
        margin-top: 3px;
        flex-shrink: 0;
    }

    .custom-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 16px 24px;
        background: rgba(0, 0, 0, 0.25);
        border-top: 1px solid rgba(187, 131, 31, 0.2);
    }

    .modal-cancel-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #e5e7eb;
        padding: 8px 18px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .modal-cancel-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .modal-confirm-btn {
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
        border: 1px solid #ef4444;
        color: #fff !important;
        padding: 8px 20px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .modal-confirm-btn:hover {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.4);
    }
</style>
