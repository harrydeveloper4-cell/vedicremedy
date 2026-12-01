@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
 
      <div class="row">
         <div class="admin-profile">
            <h2 class="grd-title">Edit Service</h2>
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

            <form method="POST" action="{{ route('admin.live-session.update', $service->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Service Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $service->description }}</textarea>
                </div>

                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="{{ $service->price }}" required>
                </div>

                <div class="form-group">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration" class="form-control" value="{{ $service->duration }}" required>
                </div>

                <div class="form-group mb-5">
                    <label>Service Image</label>
                    <input type="file" name="image" class="form-control">
                   @php
                                    $imagePath = public_path('storage/' . $service->image);
                                @endphp

                                @if($service->image && \Illuminate\Support\Facades\File::exists($imagePath))
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="Service Image" width="50">
                                @else
                                     <img src="{{ asset('/' . $service->image) }}" alt="Service Image" width="50">
                                @endif
                </div>

                <button type="submit" class="theme-btn1">Update Service</button>
                <a href="{{ route('admin.live-session.list') }}" class="theme-btn1">Cancel</a>
            </form>
         </div>
      </div>

</section>

@include('layouts.footer')
