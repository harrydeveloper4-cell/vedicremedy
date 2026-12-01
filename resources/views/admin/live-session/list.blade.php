@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">

    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Service List</h2>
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
            <div class="overflow-x-auto mt-4">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Duration (mins)</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $service->name }}</td>
                                <td>{{ Str::limit($service->description, 50) }}</td>
                                <td>${{ number_format($service->price, 2) }}</td>
                                <td>{{ $service->duration }} mins</td>
                                <td>
                                    @php
                                        $imagePath = public_path('storage/' . $service->image);
                                    @endphp

                                    @if($service->image && \Illuminate\Support\Facades\File::exists($imagePath))
                                        <img src="{{ asset('storage/' . $service->image) }}" alt="Service Image" width="50">
                                    @else
                                        <img src="{{ asset('/' . $service->image) }}" alt="Service Image" width="50">
                                    @endif

                                </td>
                                <td style="text-align:center">
                                    <div class="btn-group-custom dropdown">
                                        <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                            <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                        </button>
                                        <div class="dropdown-menu-custom">
                                            <a href="{{ route('admin.live-session.edit', $service->id) }}"
                                                class="dropdown-item-custom">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST"
                                                action="{{ route('admin.live-session.destroy', $service->id) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this service?')">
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
                        @endforeach
                    </tbody>
                </table>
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