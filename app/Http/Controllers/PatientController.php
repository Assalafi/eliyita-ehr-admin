<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Facility;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $gender = $request->get('gender');
        $facility = $request->get('facility');
        $sortBy = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');

        $query = Patient::with('facility');

        if ($search) {
            $query->search($search);
        }

        if ($gender) {
            $query->where('gender', $gender);
        }

        if ($facility) {
            $query->where('facility_id', $facility);
        }

        $allowedSorts = ['fullname', 'file_number', 'created_at', 'date_of_birth', 'gender'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $patients = $query->withCount('encounters')
            ->orderBy($sortBy, $sortDir)
            ->paginate(25)
            ->appends($request->query());

        $totalPatients = Patient::count();
        $facilities = Facility::orderBy('name')->get();

        $page = 'admin.patients.index';
        return view('page', compact('page', 'patients', 'search', 'gender', 'facility', 'sortBy', 'sortDir', 'totalPatients', 'facilities'));
    }

    public function show(Patient $patient)
    {
        $patient->load(['facility', 'encounters' => function ($q) {
            $q->with('facility')->latest()->take(20);
        }]);

        $page = 'admin.patients.show';
        return view('page', compact('page', 'patient'));
    }

    public function edit(Patient $patient)
    {
        $patient->load('facility');
        $facilities = Facility::orderBy('name')->get();

        $page = 'admin.patients.edit';
        return view('page', compact('page', 'patient', 'facilities'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'fullname'       => 'required|string|max:255',
            'date_of_birth'  => 'required|date|before:today',
            'gender'         => 'required|in:Male,Female',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string|max:500',
            'city'           => 'nullable|string|max:100',
            'state'          => 'nullable|string|max:100',
            'nin'            => 'nullable|string|max:20',
            'photo'          => 'nullable|image|max:2048',
            'blood_group'    => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'occupation'     => 'nullable|string|max:255',
            'facility_id'   => 'nullable|exists:facilities,id',
        ]);

        $data = $request->only([
            'fullname', 'date_of_birth', 'gender', 'phone', 'email',
            'address', 'city', 'state', 'nin', 'blood_group',
            'marital_status', 'emergency_contact_name', 'emergency_contact_phone',
            'occupation', 'facility_id',
        ]);

        if ($request->hasFile('photo')) {
            // Store photo to EHR storage directory
            $photo = $request->file('photo');
            $filename = 'patient_' . $patient->id . '_' . time() . '.' . $photo->getClientOriginalExtension();
            
            // Path to EHR storage
            $ehrStoragePath = '/var/www/BornoStateGovernment/eliyita-ehr/storage/app/public/patients/photos';
            
            // Create directory if it doesn't exist
            if (!is_dir($ehrStoragePath)) {
                mkdir($ehrStoragePath, 0755, true);
            }
            
            // Move file to EHR storage
            $photo->move($ehrStoragePath, $filename);
            
            // Set proper permissions for web access
            chmod($ehrStoragePath . '/' . $filename, 0644);
            
            // Update database with relative path
            $data['photo'] = 'patients/photos/' . $filename;
            
            // Ensure EHR storage has proper ownership
            exec('chown -R www-data:www-data /var/www/BornoStateGovernment/eliyita-ehr/storage/app/public/patients/photos 2>/dev/null');
        }

        $patient->update($data);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient record updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        if ($patient->encounters()->count() > 0) {
            return back()->with('error', 'Cannot delete patient with existing encounters.');
        }

        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully.');
    }
}
