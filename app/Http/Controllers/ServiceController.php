<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Package;
use App\Models\VideoConference;
use Illuminate\Http\Request;
use App\Http\Controllers\CartController;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
       
        return view('admin.live-session.list', compact('services'));
    }
   

    public function create()
    {
        return view('admin.live-session.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $imagePath = $request->file('image') ? $request->file('image')->store('services', 'public') : null;
    
        // ✅ Slug Generate Karo
        $slug = Str::slug($request->name);
    
        // Ensure karo ke slug unique ho
        $count = \App\Models\Service::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . time(); // Agar duplicate hua toh unique bana do
        }
    
        Service::create([
            'name' => $request->name,
            'slug' => $slug, // ✅ Slug Add Karo
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'image' => $imagePath,
        ]);
    
        return redirect()->route('admin.live-session.create')->with('success', 'Service added successfully!');
    }
    
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.live-session.edit', compact('service'));
    }
    
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        if ($request->hasFile('image')) {
            // Old image delete kardo (optional)
            if ($service->image) {
                \Storage::delete('public/' . $service->image);
            }
    
            // New image upload kardo
            $imagePath = $request->file('image')->store('services', 'public');
            $service->image = $imagePath;
        }
    
        // Slug generate karo
        $slug = Str::slug($request->name);
    
        // Ensure karo ke slug unique ho
        $count = \App\Models\Service::where('slug', $slug)->where('id', '!=', $id)->count();
        if ($count > 0) {
            $slug .= '-' . time(); // Agar duplicate hua toh unique bana do
        }
    
        // Update fields
        $service->update([
            'name' => $request->name,
            'slug' => $slug, // ✅ Slug update ho raha hai
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
        ]);
    
        return redirect()->route('admin.live-session.list')->with('success', 'Service updated successfully!');
    }
    
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
      
 
        // Delete image if exists
        if ($service->image) {
            \Storage::delete('public/' . $service->image);
        }
    
        $service->delete();
    
        return redirect()->route('admin.live-session.list')->with('success', 'Service deleted successfully!');
    }

    // Homepage View 

public function home()
{
    $services = Service::all();
    
    return view('index', compact('services'));
}

public function setService(Request $request){

    $package = Package::findOrFail($request->package_id);
        session([
            'selected_package_price' => $package->price,
            'selected_package_id' => $package->id,
            'selected_package_name' => $package->name
    ]);

    return redirect()->route('pages.select-services', $package->id );
}

public function selectServices($id)
{
    // dd(session('selected_package_id'));
    // // Pehle check karo ke selected_package_id already session me hai
    // if (is_null(session('selected_package_id')) && session('selected_package_id') != $id) {
    //     // Agar naya package selected ho to hi session update kro
    //     $package = Package::findOrFail($id);
    //     session([
    //         'selected_package_price' => $package->price,
    //         'selected_package_id' => $package->id,
    //         'selected_package_name' => $package->name
    //     ]);
    // }

    // Services laao
    $services = Service::all();

    return view('pages.select-services', compact('services'));
}

public function about()
{
    $services = Service::all();
    return view('pages.about', compact('services'));
}

    public function show($slug, Request $request)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
     
        $video_conference = VideoConference::all();

       $userHasBooked = Booking::where('user_id', auth()->id())->exists();

// if ($userHasBooked) {
//     // User already has a booking, exclude $0 package
//     $packages = Package::where('price', '>', 0)->orderBy('price', 'asc')->get();
// } else {
//     // First-time user, only show $0 package
//     $packages = Package::where('price', 0)->get();
// }
 $packages = Package::where('price', '>', 0)->orderBy('price', 'asc')->get();
 $freePackages = Package::where('price', 0)->get();

    
    
        // Sirf woh bookings lo jinka status "approved", "assigned", ya "pending" hai
        $bookedSlots = Booking::whereIn('status', ['approved', 'assigned', 'pending'])
                            ->pluck('time_slot')
                            ->toArray(); // Array me convert karo taake JS me bhejna asaan ho

        // URL se `zodiac_sign` capture karo
        $zodiacSign = $request->query('zodiac_sign');
        $servId= $service->id;
       
        
        return view('pages.service', compact('service', 'bookedSlots', 'zodiacSign', 'video_conference','packages', 'freePackages', 'servId'));

    }
public function terms()
{
    return view('pages.terms');
}

public function privacy()
{
    return view('pages.privacy');
}

public function disclaimer()
{
    return view('pages.disclaimer');
}

public function refund()
{
    return view('pages.refund');
}

public function compliance()
{
    return view('pages.compliance');
}



}


