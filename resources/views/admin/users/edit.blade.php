@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
 
        <div class="row">
            <div class="admin-profile">
                <h2 class="grd-title">Edit User</h2>

                @if(session('success'))
                <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove();" class="text-green-700 hover:text-green-900">
                        &times;
                    </button>
                </div>
                @endif

                <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ $user->phone }}">
                    </div>

                    <div class="form-group">
                        <label for="place_of_birth">Place of Birth</label>
                        <input type="text" name="place_of_birth" id="place_of_birth" class="form-control" value="{{ $user->place_of_birth }}">
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ $user->date_of_birth }}">
                    </div>

                    <div class="form-group">
                        <label for="time_of_birth">Time of Birth</label>
                        <input type="time" name="time_of_birth" id="time_of_birth" class="form-control" value="{{ $user->time_of_birth }}">
                    </div>

                    <button type="submit" class="theme-btn1">Update</button>
                </form>
            </div>
        </div>
   
</section>

@include('layouts.footer')
