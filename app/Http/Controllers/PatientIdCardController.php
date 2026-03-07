<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Facility;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Dompdf\Dompdf;

class PatientIdCardController extends Controller
{
    /**
     * Show the bulk ID cards generation page for patients
     */
    public function index(Request $request)
    {
        $query = Patient::with('facility');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->facility_id);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(50)->withQueryString();
        $facilities = Facility::orderBy('name')->get();

        $page = 'admin.patients.id-cards';
        return view('page', compact('page', 'patients', 'facilities'));
    }

    /**
     * Generate a single patient ID card (inline PDF)
     */
    public function generate(Patient $patient)
    {
        $patient->load('facility');

        $logoBase64 = $this->getAssetBase64(public_path('assets/img/brand/logo.png'));
        $patientPhotoBase64 = null;

        if ($patient->photo) {
            $photoPath = storage_path('app/public/' . $patient->photo);
            if (file_exists($photoPath)) {
                $ext = pathinfo($photoPath, PATHINFO_EXTENSION);
                $patientPhotoBase64 = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($photoPath));
            }
        }

        $qrData = "PATIENT ID CARD\n"
            . "Name: " . $patient->fullname . "\n"
            . "File No: " . $patient->file_number . "\n"
            . "Gender: " . $patient->gender . "\n"
            . "DOB: " . ($patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'N/A') . "\n"
            . "Phone: " . ($patient->phone ?? 'N/A') . "\n"
            . "NIN: " . ($patient->nin ?? 'N/A') . "\n"
            . "Facility: " . ($patient->facility->name ?? 'N/A') . "\n"
            . "Registered: " . $patient->created_at->format('d/m/Y');

        $qrCodeBase64 = QrCodeService::generateBeneficiaryQrCode([
            'fullname' => $patient->fullname,
            'boschma_no' => $patient->file_number,
            'facility' => $patient->facility->name ?? 'N/A',
        ]);

        $html = view('admin.patients.id-card-pdf', compact(
            'patient', 'logoBase64', 'patientPhotoBase64', 'qrCodeBase64'
        ))->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'id-card-' . str_replace(['/', '\\'], '-', $patient->file_number) . '.pdf';

        return $dompdf->stream($filename, ['Attachment' => false]);
    }

    /**
     * Generate bulk patient ID cards
     */
    public function generateBulk(Request $request)
    {
        $patientIds = $request->input('patient_ids', []);

        if (empty($patientIds)) {
            return back()->with('error', 'No patients selected.');
        }

        if (count($patientIds) > 100) {
            return back()->with('error', 'Cannot generate more than 100 ID cards at once.');
        }

        $patients = Patient::with('facility')->whereIn('id', $patientIds)->get();

        if ($patients->isEmpty()) {
            return back()->with('error', 'No valid patients found.');
        }

        $logoBase64 = $this->getAssetBase64(public_path('assets/img/brand/logo.png'));
        $allHtml = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>@page{size:A4 portrait;margin:10mm}body{margin:0;padding:0;font-family:Arial,sans-serif}.page-break{page-break-after:always}</style></head><body>';

        foreach ($patients as $index => $patient) {
            $patientPhotoBase64 = null;
            if ($patient->photo) {
                $photoPath = storage_path('app/public/' . $patient->photo);
                if (file_exists($photoPath)) {
                    $ext = pathinfo($photoPath, PATHINFO_EXTENSION);
                    $patientPhotoBase64 = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($photoPath));
                }
            }

            $qrCodeBase64 = QrCodeService::generateBeneficiaryQrCode([
                'fullname' => $patient->fullname,
                'boschma_no' => $patient->file_number,
                'facility' => $patient->facility->name ?? 'N/A',
            ]);

            $cardHtml = view('admin.patients.id-card-single', compact(
                'patient', 'logoBase64', 'patientPhotoBase64', 'qrCodeBase64'
            ))->render();

            $allHtml .= $cardHtml;
            if ($index < $patients->count() - 1) {
                $allHtml .= '<div class="page-break"></div>';
            }
        }

        $allHtml .= '</body></html>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($allHtml);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'patient-id-cards-' . date('Y-m-d-His') . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => true]);
    }

    /**
     * Convert a file to base64
     */
    private function getAssetBase64($path)
    {
        if (!file_exists($path)) return null;
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        return 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($path));
    }
}
