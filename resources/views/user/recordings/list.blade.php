@include('user-layout.header')
@include('user-layout.topbar')

<section class="contact-sec profile">
    <h2 class="grd-title">My Meeting Recordings</h2>

    <div class="overflow-x-auto mt-4">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User Name</th>
                    <th>User Email</th>
                    <th>Professional Name</th>
                    <th>Professional Email</th>
                    <th>Uploaded At</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recordings as $recording)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $recording->user_name }}</td>
                        <td>{{ $recording->user_email }}</td>
                        <td>{{ $recording->professional_name }}</td>
                        <td>{{ $recording->professional_email }}</td>
                        <td>{{ $recording->created_at->format('Y-m-d h:i A') }}</td>
                        <td style="text-align:center">
                            <div class="btn-group-custom dropdown">
                                <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                    <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                </button>
                                <div class="dropdown-menu-custom">
                                    <a href="{{ asset('/' . $recording->video_path) }}" target="_blank"
                                        class="dropdown-item-custom">
                                        <i class="fas fa-eye"></i> View Recording
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No recordings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>







@include('user-layout.footer')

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