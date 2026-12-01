<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\ProfessionalApplication;
use App\Models\ProfessionalAccount;

class ProfessionalRegistrationController extends Controller
{
    /**
     * Show the professional registration form.
     */
    public function showRegistrationForm()
    {
        return view('professional.register');
    }

    /**
     * Handle professional registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
            'profession' => 'required|string|max:255',
            'experience' => 'required|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        // Check if email exists and is rejected
        $existingAccount = ProfessionalAccount::where('email', $request->email)->first();
        if ($existingAccount) {
            if ($existingAccount->status === 'rejected') {
                return back()->withErrors(['email' => 'Your application with this email was previously rejected.'])->withInput();
            }
            // If it exists but not rejected (e.g. pending or active), the unique validation rule would have caught it if we kept it.
            // However, since we removed 'unique:professional_accounts' from the validation above to handle this custom check,
            // we need to manually check for uniqueness if it's NOT rejected.
            return back()->withErrors(['email' => 'The email has already been taken.'])->withInput();
        }

        // Split name into first and last name
        $nameParts = explode(' ', $request->name, 2);
        $firstName = $nameParts[0];
        $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

        // Create Professional Account
        $professional = ProfessionalAccount::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $request->email,
            'phone_number' => $request->phone,
            'expertise' => $request->profession,
            'experience' => $request->experience,
            'password' => Hash::make($request->password),
            'status' => 'pending',
        ]);

        // Handle File Uploads
        $documentPaths = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('professional_documents', $filename, 'public');
                $documentPaths[] = $path;
            }
        }

        // Create Professional Application
        $application = ProfessionalApplication::create([
            'professional_account_id' => $professional->id,
            'profession' => $request->profession,
            'experience' => $request->experience,
            'documents' => $documentPaths,
            'status' => 'pending',
        ]);

        // Send notification to admin (vedicremedy4u@gmail.com)
        \App\Services\AdminNotificationService::notifyProfessionalRegistration($professional, $application);

        return redirect()->route('home')->with('success', 'Your professional application has been submitted successfully! You will receive an email once your application is reviewed.');
    }
}
