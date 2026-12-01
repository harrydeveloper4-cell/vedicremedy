<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Rules\ReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string',
            'g-recaptcha-response' => ['required', new ReCaptcha],
        ], [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $contact = Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'] ?? null,
        ]);

        // Send notification to admin (vedicremedy4u@gmail.com)
        \App\Services\AdminNotificationService::notifyContactInquiry($contact);

        return back()->with('success', 'Your message has been submitted.');
    }
    public function list()
{
    $contacts = Contact::latest()->paginate(10); // Add pagination
    return view('admin.contact.list', compact('contacts'));
}
public function destroy($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()->route('admin.contact.list')->with('success', 'Inquiry deleted successfully.');
}

public function bulkDestroy(Request $request)
{
    $request->validate([
        'contact_ids' => 'required|array|min:1',
        'contact_ids.*' => 'exists:contacts,id',
    ], [
        'contact_ids.required' => 'Please select at least one inquiry to delete.',
        'contact_ids.min' => 'Please select at least one inquiry to delete.',
        'contact_ids.*.exists' => 'One or more selected inquiries could not be found.',
    ]);

    $contactIds = $request->input('contact_ids', []);

    try {
        $deletedCount = 0;
        DB::transaction(function () use ($contactIds, &$deletedCount) {
            $contacts = Contact::whereIn('id', $contactIds)->get();
            foreach ($contacts as $contact) {
                $contact->delete();
                $deletedCount++;
            }
        });

        $message = $deletedCount === 1
            ? '1 inquiry was successfully deleted.'
            : "{$deletedCount} inquiries were successfully deleted.";

        return redirect()->route('admin.contact.list')->with('success', $message);
    } catch (\Exception $e) {
        return redirect()->route('admin.contact.list')->with('error', 'Failed to delete selected inquiries: ' . $e->getMessage());
    }
}

}

