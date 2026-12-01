@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Create Video Conference</h2>

            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg hidden" id="successMessage">
                <span>Video Conference Created Successfully!</span>
                <button onclick="document.getElementById('successMessage').classList.add('hidden');" class="text-green-700 hover:text-green-900">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('admin.video-conference.store') }}">
                @csrf      
            
                <div class="col-md-12">
                    <label for="service_id">Select Service</label>
                    <select name="service_id" id="service_id" class="form-control" required>
                        <option value="">Select a Service</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                
            
                <div class="col-md-12">
                    <textarea name="description" placeholder="Conference Description" required>{{ old('description') }}</textarea>
                </div>
            
                <div class="col-md-12">
                    <input type="date" name="date" value="{{ old('date') }}" required>
                </div>
            
                <div class="col-md-12">
                    <input type="time" name="time" value="{{ old('time') }}" required>
                </div>
            
                <div class="col-md-12">
                    <input type="number" name="duration" placeholder="Duration (in minutes)" value="{{ old('duration') }}" required>
                </div>
            
                <div class="col-md-12">
                    <input type="number" name="price" placeholder="Price ($)" value="{{ old('price') }}" required>
                </div>
            
                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Create Video Conference</button>
                </div>  
            </form>
            
        </div>
    </div>
</section>

@include('layouts.footer')
