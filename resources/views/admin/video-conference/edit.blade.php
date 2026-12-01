@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Edit Video Conference</h2>

            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.video-conference.update', $conference->id) }}">
                @csrf      
                @method('PUT')
            
                <div class="col-md-12">
                    <label for="service_id">Select Service</label>
                    <select name="service_id" id="service_id" class="form-control" required>
                        <option value="">Select a Service</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $conference->service_id == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                

                <div class="col-md-12">
                    <textarea name="description" required>{{ $conference->description }}</textarea>
                </div>

                <div class="col-md-12">
                    <input type="date" name="date" value="{{ $conference->date }}" required>
                </div>

                <div class="col-md-12">
                    <input type="time" name="time" value="{{ $conference->time }}" required>
                </div>

                <div class="col-md-12">
                    <input type="number" name="duration" value="{{ $conference->duration }}" required>
                </div>

                <div class="col-md-12">
                    <input type="number" name="price" value="{{ $conference->price }}" required>
                </div>

                <div class="col-md-12">
                    <select name="status">
                        <option value="active" {{ $conference->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $conference->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Update Conference</button>
                </div>  
            </form>
        </div>
    </div>
</section>

@include('layouts.footer')
