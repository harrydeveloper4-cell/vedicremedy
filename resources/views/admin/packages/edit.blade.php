@include('layouts.header')
@include('layouts.topbar')

<section class="contact-sec profile">
    <div class="row">
        <div class="admin-profile">
            <h2 class="grd-title">Edit Package</h2>

            @if(session('success'))
            <div class="border-l-4 flex items-center justify-between p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg" role="alert">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove();" class="text-green-700 hover:text-green-900">&times;</button>
            </div>
            @endif

            @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 border border-red-400 rounded-lg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.packages.update', $package->id) }}">
                @csrf

                <div class="col-md-12">
                    <input type="text" name="name" placeholder="Service Name" value="{{ old('name', $package->name) }}" required>
                </div>

                <div class="col-md-12">
                    <textarea name="description" placeholder="Service Description" rows="3" required>{{ old('description', $package->description) }}</textarea>
                </div>

                <div class="col-md-12">
                    <input type="number" name="price" step="0.01" placeholder="Price" value="{{ old('price', $package->price) }}" required>
                </div>

                <div class="col-md-12">
                    <input type="number" name="duration" placeholder="Duration (in minutes)" value="{{ old('duration', $package->duration) }}" required>
                </div>

                <div class="col-md-12">
                    <button class="theme-btn1" type="submit">Update Package</button>
                </div>
            </form>
        </div>
    </div>
</section>

@include('layouts.footer')
