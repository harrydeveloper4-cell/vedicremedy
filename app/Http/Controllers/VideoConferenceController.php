<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VideoConference;
use App\Models\Service;
use Illuminate\Support\Str;

class VideoConferenceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Search by title or description
        $conferences = VideoConference::when($search, function ($query, $search) {
            return $query->where('title', 'LIKE', "%{$search}%")
                         ->orWhere('description', 'LIKE', "%{$search}%");
        })->paginate(10);

        return view('admin.video-conference.list', compact('conferences'));
    }
    public function  showCreate(){
        $services = Service::all();
      
        return view('admin.video-conference.create', compact('services'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);
        

        // Generate Jitsi Meet link
        $service = Service::find($request->service_id);

        $meeting_link = 'https://meet.jit.si/' . Str::slug($service->name) . '-' . rand(1000, 9999);
        

        $service_id = $request->service_id ?? Service::first()->id;

        VideoConference::create([
            'service_id' => $service_id,
            'description' => $request->description,
            'date' => $request->date,
            'time' => $request->time,
            'duration' => $request->duration,
            'price' => $request->price,
            'meeting_link' => $meeting_link,
            'status' => 'Active',
        ]);

        return redirect()->route('admin.video-conference.list')->with('success', 'Video Conference Created Successfully!');
    }

    public function edit($id)
    {
        $conference = VideoConference::findOrFail($id);
        $services = Service::all(); // Sare services fetch karna
        return view('admin.video-conference.edit', compact('conference', 'services'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'duration' => 'required|integer',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive',
        ]);

        $conference = VideoConference::findOrFail($id);
        $conference->update($request->all());

        return redirect()->route('admin.video-conference.list')->with('success', 'Video Conference Updated Successfully');
    }

    public function destroy($id)
    {
        $conference = VideoConference::findOrFail($id);
        $conference->delete();

        return redirect()->route('admin.video-conference.list')->with('success', 'Video Conference Deleted Successfully');
    }

}
