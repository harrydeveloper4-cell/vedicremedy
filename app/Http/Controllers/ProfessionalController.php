<?php

namespace App\Http\Controllers;
use App\Models\ProfessionalAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class ProfessionalController extends Controller
{
    
    public function index() {
        return view('admin.professional-account.create');
    }

    public function store(Request $request) {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:professional_accounts',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'expertise' => 'required|string|max:255',
        ]);

        ProfessionalAccount::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'expertise' => $request->expertise,
        ]);

        return redirect()->back()->with('success-create-professional', 'Professional account created successfully!');
    }

    public function list() {
        $professionals = ProfessionalAccount::all();
        return view('admin.professional-account.list', compact('professionals'));
    }

    
    public function delete($id) {
        $professional = ProfessionalAccount::findOrFail($id);
        $professional->delete();
        return redirect()->route('admin.professional-account.list')->with('success', 'Professional account deleted successfully!');
    }

    public function bulkDelete(Request $request) {
        $request->validate([
            'professional_ids' => 'required|array|min:1',
            'professional_ids.*' => 'exists:professional_accounts,id',
        ], [
            'professional_ids.required' => 'Please select at least one professional account to delete.',
            'professional_ids.min' => 'Please select at least one professional account to delete.',
            'professional_ids.*.exists' => 'One or more selected professional accounts could not be found.',
        ]);

        $professionalIds = $request->input('professional_ids', []);

        try {
            $deletedCount = 0;
            DB::transaction(function () use ($professionalIds, &$deletedCount) {
                $professionals = ProfessionalAccount::whereIn('id', $professionalIds)->get();
                foreach ($professionals as $professional) {
                    $professional->delete();
                    $deletedCount++;
                }
            });

            $message = $deletedCount === 1
                ? '1 professional account was successfully deleted.'
                : "{$deletedCount} professional accounts were successfully deleted.";

            return redirect()->route('admin.professional-account.list')->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.professional-account.list')->with('error', 'Failed to delete selected professional accounts: ' . $e->getMessage());
        }
    }

    public function edit($id) {
        $professional = ProfessionalAccount::findOrFail($id);
        return view('admin.professional-account.edit', compact('professional'));
    }
    
    public function update(Request $request, $id) {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:professional_accounts,email,' . $id,
            'phone_number' => 'required|string|max:20',
            'expertise' => 'required|string|max:255',
        ]);
    
        $professional = ProfessionalAccount::findOrFail($id);
        $professional->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'expertise' => $request->expertise,
        ]);
    
        return redirect()->route('admin.professional-account.list')->with('success', 'Professional account updated successfully!');
    }
    
    
    
}
