<?php

namespace App\Http\Controllers\Facility;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\FacilityClaim;
use App\Models\ClinicalConsultation;
use App\Models\ClinicalDiagnosis;
use App\Models\EncounterAction;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class FacilityClaimController extends Controller
{
    /**
     * Display encounter details
     */
    public function showEncounter($id)
    {
        $facilityId = Auth::user()->facility_id;
        
        $encounter = Encounter::with([
            'patient',
            'consultations.diagnoses.icdCode',
            'consultations.prescriptions.prescriptionItems.drug.dispensations',
            'actions',
            'serviceOrders.serviceOrderItems.serviceItem',
            'vitalSigns'
        ])
        ->where('facility_id', $facilityId)
        ->findOrFail($id);

        // Get patient details
        $patient = $encounter->patient;
        $enrolleeDetails = $patient->enrolleeDetails;

        // Prepare encounter data
        $consultations = $encounter->consultations;
        $actions = $encounter->actions;
        $vitalSigns = $encounter->vitalSigns;
        
        // Get prescriptions and calculate pharmacy costs
        $prescriptions = $consultations->flatMap->prescriptions;
        $medications = [];
        $pharmacyTotal = 0;
        
        foreach ($prescriptions as $prescription) {
            foreach ($prescription->prescriptionItems as $item) {
                $dispensation = $item->dispensations->first();
                $drug = $item->drug;
                
                $status = 'pending';
                //dd($dispensation);
                if ($dispensation) {
                    $status = $dispensation->status ?? 'pending';
                } elseif ($item->dispensing_status) {
                    $status = $item->dispensing_status;
                }
                
                $cost = 0;
                if ($status === 'dispensed') {
                    if ($dispensation && $dispensation->cost_of_medication > 0) {
                        $cost = $dispensation->cost_of_medication;
                    } elseif ($drug && $drug->unit_price > 0) {
                        $quantity = $item->quantity ?? 1;
                        $cost = $drug->unit_price * $quantity;
                    }
                }
                
                $medications[] = [
                    'item' => $item,
                    'drug' => $drug,
                    'cost' => $cost,
                    'dispensing_status' => $status
                ];
                
                if ($status === 'dispensed') {
                    $pharmacyTotal += $cost;
                }
            }
        }
        
        // Get service orders and calculate service costs
        $services = [];
        $laboratoryTests = [];
        $servicesTotal = 0;
        $labTotal = 0;
        
        foreach ($encounter->serviceOrders as $order) {
            foreach ($order->serviceOrderItems as $orderItem) {
                $serviceItem = $orderItem->serviceItem;
                $status = $orderItem->status ?? 'pending';
                
                $price = 0;
                if ($status === 'completed') {
                    $price = $serviceItem->price ?? 0;
                }
                
                $serviceData = [
                    'item' => $orderItem,
                    'service' => $serviceItem,
                    'price' => $price,
                    'status' => $status
                ];
                
                if (strtolower($serviceItem->category ?? '') === 'laboratory') {
                    $laboratoryTests[] = $serviceData;
                    if ($status === 'completed') {
                        $labTotal += $price;
                    }
                } else {
                    $services[] = $serviceData;
                    if ($status === 'completed') {
                        $servicesTotal += $price;
                    }
                }
            }
        }
        
        $totalAmount = $pharmacyTotal + $labTotal + $servicesTotal;

        return view('facility.encounters.show', compact(
            'encounter',
            'patient',
            'enrolleeDetails',
            'consultations',
            'actions',
            'vitalSigns',
            'medications',
            'laboratoryTests',
            'services',
            'pharmacyTotal',
            'labTotal',
            'servicesTotal',
            'totalAmount'
        ));
    }

    /**
     * Display list of completed encounters ready for claims
     */
    public function index()
    {
        $facilityId = Auth::user()->facility_id;
        
        if (request()->ajax()) {
            $encounters = Encounter::with(['patient', 'consultations', 'serviceOrders'])
                ->where('facility_id', $facilityId)
                ->orderBy('visit_date', 'desc');

            return DataTables::of($encounters)
                ->addColumn('patient_info', function($encounter) {
                    $patient = $encounter->patient;
                    if (!$patient) return 'N/A';
                    
                    $enrolleeDetails = $patient->enrolleeDetails;
                    $fullname = $enrolleeDetails ? $enrolleeDetails->fullname : 'N/A';
                    
                    return "<strong>{$patient->enrollee_number}</strong><br>
                            <small>{$fullname}</small>";
                })
                ->addColumn('visit_info', function($encounter) {
                    return $encounter->visit_date->format('d M Y') . '<br>' .
                           '<small>' . $encounter->nature_of_visit . '</small>';
                })
                ->addColumn('status_badge', function($encounter) {
                    $statusColors = [
                        Encounter::STATUS_REGISTERED => 'bg-info',
                        Encounter::STATUS_IN_PROGRESS => 'bg-warning text-dark',
                        Encounter::STATUS_COMPLETED => 'bg-success',
                        Encounter::STATUS_CANCELLED => 'bg-danger',
                    ];
                    
                    $statusIcons = [
                        Encounter::STATUS_REGISTERED => '📋',
                        Encounter::STATUS_IN_PROGRESS => '⏳',
                        Encounter::STATUS_COMPLETED => '✓',
                        Encounter::STATUS_CANCELLED => '✗',
                    ];
                    
                    $color = $statusColors[$encounter->status] ?? 'bg-secondary';
                    $icon = $statusIcons[$encounter->status] ?? '';
                    
                    return '<span class="badge ' . $color . ' text-white">' . $icon . ' ' . $encounter->status . '</span>';
                })
                ->addColumn('consultation_status', function($encounter) {
                    $consultations = $encounter->consultations->count();
                    return $consultations > 0 ? 
                        '<span class="badge bg-success">' . $consultations . ' Consultation(s)</span>' :
                        '<span class="badge bg-warning">No Consultations</span>';
                })
                ->addColumn('action', function($encounter) {
                    $actions = '<div class="d-flex gap-1">';
                    
                    // View button for all encounters
                    $actions .= '<a href="' . route('facility.encounters.show', $encounter->id) . '" 
                                   class="btn btn-sm btn-info" title="View Details">
                                    👁️ View
                                </a>';
                    
                    // Create Referral button for specific statuses
                    $referralEligibleStatuses = ['Registered', 'Triaged', 'Consultation', 'Investigation', 'Admitted', 'Surgery'];
                    if (in_array($encounter->status, $referralEligibleStatuses)) {
                        $actions .= '<a href="' . route('facility.referrals.create', $encounter->id) . '" 
                                       class="btn btn-sm btn-warning" title="Create Referral">
                                        🔄 Refer
                                    </a>';
                    }
                    
                    // Create Claim button only for completed encounters
                    if ($encounter->status === Encounter::STATUS_COMPLETED) {
                        $actions .= '<a href="' . route('facility.claims.create', $encounter->id) . '" 
                                       class="btn btn-sm btn-success" title="Create Claim">
                                        📋 Claim
                                    </a>';
                    }
                    
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['patient_info', 'visit_info', 'status_badge', 'consultation_status', 'action'])
                ->make(true);
        }

        return view('facility.claims.index');
    }

    /**
     * Display all claims for facility
     */
    public function claims()
    {
        $facilityId = Auth::user()->facility_id;
        
        if (request()->ajax()) {
            $claims = FacilityClaim::with(['patient', 'encounter'])
                ->where('facility_id', $facilityId)
                ->orderBy('created_at', 'desc');

            return DataTables::of($claims)
                ->addColumn('claim_info', function($claim) {
                    return "<strong>{$claim->claim_number}</strong><br>
                            <small>{$claim->patient_name}</small>";
                })
                ->addColumn('encounter_info', function($claim) {
                    return $claim->service_date->format('d M Y') . '<br>' .
                           '<small>' . ucfirst($claim->claim_type) . '</small>';
                })
                ->addColumn('amounts', function($claim) {
                    return '<strong>Total: ' . $claim->formatted_total_amount . '</strong><br>' .
                           '<small>Pharm: ₦' . number_format($claim->pharmacy_amount, 2) . 
                           ' | Lab: ₦' . number_format($claim->laboratory_amount, 2) . '</small>';
                })
                ->addColumn('status_badge', function($claim) {
                    return $claim->status_badge;
                })
                ->addColumn('action', function($claim) {
                    $actions = '<div class="d-flex gap-1">';
                    $actions .= '<a href="' . route('facility.claims.show', $claim->id) . '" 
                                    class="btn btn-sm btn-info" title="View">👁️</a>';
                    
                    if ($claim->status === FacilityClaim::STATUS_DRAFT) {
                        $actions .= '<a href="' . route('facility.claims.edit', $claim->id) . '" 
                                        class="btn btn-sm btn-warning" title="Edit">✏️</a>';
                        $actions .= '<button type="button" class="btn btn-sm btn-danger" 
                                        onclick="deleteClaim(' . $claim->id . ')" title="Delete">🗑️</button>';
                    }
                    
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['claim_info', 'encounter_info', 'amounts', 'status_badge', 'action'])
                ->make(true);
        }

        return view('facility.claims.list');
    }

    /**
     * Show form to create claim from encounter
     */
    public function create($encounterId)
    {
        $encounter = Encounter::with([
            'patient',
            'consultations.diagnoses.icdCode',
            'consultations.prescriptions.prescriptionItems.drug.dispensations',
            'actions',
            'serviceOrders.serviceOrderItems.serviceItem'
        ])->findOrFail($encounterId);

        // Get patient details
        $patient = $encounter->patient;
        $enrolleeDetails = $patient->enrolleeDetails;

        // Prepare encounter data
        $consultations = $encounter->consultations;
        $diagnoses = $consultations->flatMap->diagnoses;
        $actions = $encounter->actions;
        $vitalSigns = $encounter->vitalSigns;
        
        // Get prescriptions and calculate pharmacy costs
        $prescriptions = $consultations->flatMap->prescriptions;
        $medications = [];
        $pharmacyTotal = 0;
        
        foreach ($prescriptions as $prescription) {
            foreach ($prescription->prescriptionItems as $item) {
                $dispensation = $item->dispensations->first();
                $drug = $item->drug;
                
                // Get dispensing status safely
                $status = 'pending';
                if ($dispensation) {
                    $status = $dispensation->status ?? 'pending';
                } elseif ($item->dispensing_status) {
                    $status = $item->dispensing_status;
                }
                
                // Only calculate cost for dispensed items
                $cost = 0;
                if ($status === 'dispensed') {
                    if ($dispensation && $dispensation->cost_of_medication > 0) {
                        $cost = $dispensation->cost_of_medication;
                    } elseif ($drug && $drug->unit_price > 0) {
                        $quantity = $item->quantity ?? 1;
                        $cost = $drug->unit_price * $quantity;
                    }
                }
                
                $medications[] = [
                    'item' => $item,
                    'drug' => $drug,
                    'cost' => $cost,
                    'dispensing_status' => $status
                ];
                
                // Only add to total if dispensed
                if ($status === 'dispensed') {
                    $pharmacyTotal += $cost;
                }
            }
        }
        
        // Get service orders and calculate service costs
        $services = [];
        $servicesTotal = 0;
        
        foreach ($encounter->serviceOrders as $order) {
            foreach ($order->serviceOrderItems as $orderItem) {
                $serviceItem = $orderItem->serviceItem;
                
                // Get service order status safely
                $status = $orderItem->status ?? 'pending';
                
                // Always show the service, but only calculate cost for completed/approved services
                $price = 0;
                if (in_array($status, ['completed', 'approved', 'delivered'])) {
                    $price = $serviceItem->price ?? 0;
                }
                
                $services[] = [
                    'item' => $orderItem,
                    'service' => $serviceItem,
                    'price' => $price,
                    'status' => $status
                ];
                
                // Only add to total if completed/approved
                if (in_array($status, ['completed', 'approved', 'delivered'])) {
                    $servicesTotal += $price;
                }
            }
        }

        return view('facility.claims.create', compact(
            'encounter',
            'patient',
            'enrolleeDetails',
            'consultations',
            'diagnoses',
            'actions',
            'vitalSigns',
            'medications',
            'services',
            'pharmacyTotal',
            'servicesTotal'
        ));
    }

    /**
     * Store new claim
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'encounter_id' => 'required|exists:encounters,id',
            'claim_type' => 'required|in:outpatient,inpatient,emergency,referral',
            'medications' => 'nullable|array',
            'services' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $encounter = Encounter::with('patient')->findOrFail($request->encounter_id);
            $patient = $encounter->patient;
            $enrolleeDetails = $patient->enrolleeDetails; // This is an accessor, not a relationship

            // Calculate totals
            $pharmacyAmount = collect($request->medications ?? [])->sum('amount');
            $servicesAmount = collect($request->services ?? [])->sum('amount');
            $totalAmount = $pharmacyAmount + $servicesAmount;

            // Create claim
            $claim = FacilityClaim::create([
                'encounter_id' => $encounter->id,
                'facility_id' => Auth::user()->facility_id,
                'patient_id' => $patient->id,
                'enrollee_number' => $patient->enrollee_number,
                'enrollee_type' => $patient->enrollee_type,
                'file_number' => $patient->file_number,
                'patient_name' => $enrolleeDetails->fullname ?? 'N/A',
                'boschma_no' => $patient->enrollee_number,
                'nin' => $enrolleeDetails->nin ?? null,
                'phone_number' => $enrolleeDetails->phone_no ?? $enrolleeDetails->phone ?? null,
                'gender' => $enrolleeDetails->gender ?? null,
                'date_of_birth' => $enrolleeDetails->date_of_birth ?? null,
                'claim_type' => $request->claim_type,
                'service_date' => $encounter->visit_date,
                'pharmacy_amount' => $pharmacyAmount,
                'services_amount' => $servicesAmount,
                'total_amount' => $totalAmount,
                'status' => FacilityClaim::STATUS_DRAFT,
                'submitted_by' => Auth::id(),
            ]);

            // Save consultations
            foreach ($encounter->consultations as $consultation) {
                $claim->consultations()->create([
                    'consultation_id' => $consultation->id,
                    'consultation_notes' => $consultation->clinical_note,
                    'amount' => 0, // Non-priced
                ]);
            }

            // Save diagnoses
            foreach ($encounter->consultations as $consultation) {
                foreach ($consultation->diagnoses as $diagnosis) {
                    $claim->diagnoses()->create([
                        'diagnosis_id' => $diagnosis->id,
                        'icd_code' => $diagnosis->icdCode->code ?? null,
                        'diagnosis_type' => $diagnosis->diagnosis_type ?? 'primary',
                        'diagnosis_description' => $diagnosis->icdCode->description ?? 'N/A',
                    ]);
                }
            }

            // Save medications (only dispensed ones with amounts)
            if ($request->medications) {
                foreach ($request->medications as $medication) {
                    if (isset($medication['amount']) && $medication['amount'] > 0) {
                        $claim->medications()->create([
                            'prescription_item_id' => $medication['drug_id'] ?? null,
                            'drug_name' => $medication['drug_name'] ?? 'N/A',
                            'quantity' => 1,
                            'unit_price' => $medication['amount'],
                            'total_price' => $medication['amount'],
                        ]);
                    }
                }
            }

            // Save services (only completed ones with amounts)
            if ($request->services) {
                foreach ($request->services as $service) {
                    if (isset($service['amount']) && $service['amount'] > 0) {
                        $claim->services()->create([
                            'service_order_item_id' => null, // Don't store UUID in bigint field
                            'service_name' => $service['service_name'] ?? 'N/A',
                            'frequency' => 1,
                            'unit_price' => $service['amount'],
                            'total_price' => $service['amount'],
                        ]);
                    }
                }
            }

            // Save encounter actions
            foreach ($encounter->actions as $action) {
                $claim->activities()->create([
                    'encounter_action_id' => is_string($action->id) ? $action->id : null,
                    'activity_type' => $action->action_type,
                    'activity_description' => $action->description,
                    'performed_at' => $action->action_time,
                ]);
            }

            DB::commit();

            return redirect()->route('facility.claims.list')
                ->with('success', 'Claim created successfully. Claim Number: ' . $claim->claim_number);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Claim creation error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return back()->withInput()->with('error', 'Error creating claim: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')');
        }
    }

    /**
     * Display claim details
     */
    public function show($id)
    {
        $claim = FacilityClaim::with([
            'encounter',
            'patient',
            'consultations.consultation.diagnoses.icdCode',
            'diagnoses',
            'medications',
            'services',
            'activities',
            'documents'
        ])->findOrFail($id);

        return view('facility.claims.show', compact('claim'));
    }

    /**
     * Edit claim (only drafts)
     */
    public function edit($id)
    {
        $claim = FacilityClaim::with([
            'encounter.consultations.diagnoses.icdCode',
            'encounter.consultations.prescriptions.prescriptionItems.drug',
            'encounter.consultations.prescriptions.prescriptionItems.dispensations',
            'encounter.serviceOrders.serviceOrderItems.serviceItem',
            'encounter.actions',
            'encounter.vitalSigns.takenBy',
            'encounter.patient',
            'medications',
            'services',
            'consultations',
            'diagnoses',
            'activities'
        ])->findOrFail($id);

        if ($claim->status !== FacilityClaim::STATUS_DRAFT) {
            return redirect()->route('facility.claims.show', $id)
                ->with('error', 'Only draft claims can be edited');
        }

        $encounter = $claim->encounter;
        $patient = $encounter->patient;
        $enrolleeDetails = $patient->enrolleeDetails;
        
        // Prepare data similar to create method
        $consultations = $encounter->consultations;
        $diagnoses = $consultations->flatMap->diagnoses;
        $actions = $encounter->actions;
        $vitalSigns = $encounter->vitalSigns;
        
        // Get medications from claim (already filtered)
        $medications = $claim->medications->map(function($med) {
            return [
                'item' => null,
                'drug' => (object)['name' => $med->drug_name],
                'cost' => $med->total_price,
                'dispensing_status' => 'dispensed'
            ];
        })->toArray();
        
        // Get services from claim (already filtered)
        $services = $claim->services->map(function($srv) {
            return [
                'item' => null,
                'service' => (object)[
                    'name' => $srv->service_name,
                    'type' => $srv->service_type ?? 'N/A',
                    'description' => $srv->service_description ?? 'N/A'
                ],
                'price' => $srv->total_price,
                'status' => 'completed'
            ];
        })->toArray();
        
        $pharmacyTotal = $claim->pharmacy_amount;
        $servicesTotal = $claim->services_amount;

        return view('facility.claims.edit', compact(
            'claim',
            'encounter',
            'patient',
            'enrolleeDetails',
            'consultations',
            'diagnoses',
            'actions',
            'vitalSigns',
            'medications',
            'services',
            'pharmacyTotal',
            'servicesTotal'
        ));
    }

    /**
     * Update claim (only drafts)
     */
    public function update(Request $request, $id)
    {
        $claim = FacilityClaim::findOrFail($id);

        if ($claim->status !== FacilityClaim::STATUS_DRAFT) {
            return back()->with('error', 'Only draft claims can be updated');
        }

        $validated = $request->validate([
            'claim_type' => 'required|in:outpatient,inpatient,emergency,referral',
            'medications' => 'nullable|array',
            'services' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            // Calculate new totals
            $pharmacyAmount = collect($request->medications ?? [])->sum('amount');
            $servicesAmount = collect($request->services ?? [])->sum('amount');
            $totalAmount = $pharmacyAmount + $servicesAmount;

            // Update main claim
            $claim->update([
                'claim_type' => $request->claim_type,
                'pharmacy_amount' => $pharmacyAmount,
                'services_amount' => $servicesAmount,
                'total_amount' => $totalAmount,
            ]);

            // Delete old items and recreate
            $claim->medications()->delete();
            $claim->services()->delete();

            // Save medications (only with amounts)
            if ($request->medications) {
                foreach ($request->medications as $medication) {
                    if (isset($medication['amount']) && $medication['amount'] > 0) {
                        $claim->medications()->create([
                            'prescription_item_id' => $medication['drug_id'] ?? null,
                            'drug_name' => $medication['drug_name'] ?? 'N/A',
                            'quantity' => 1,
                            'unit_price' => $medication['amount'],
                            'total_price' => $medication['amount'],
                        ]);
                    }
                }
            }

            // Save services (only with amounts)
            if ($request->services) {
                foreach ($request->services as $service) {
                    if (isset($service['amount']) && $service['amount'] > 0) {
                        $claim->services()->create([
                            'service_order_item_id' => null,
                            'service_name' => $service['service_name'] ?? 'N/A',
                            'frequency' => 1,
                            'unit_price' => $service['amount'],
                            'total_price' => $service['amount'],
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('facility.claims.show', $claim->id)
                ->with('success', 'Claim updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Claim update error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error updating claim: ' . $e->getMessage());
        }
    }

    /**
     * Delete claim (only drafts)
     */
    public function destroy($id)
    {
        $claim = FacilityClaim::findOrFail($id);

        if ($claim->status !== FacilityClaim::STATUS_DRAFT) {
            return response()->json(['error' => 'Only draft claims can be deleted'], 400);
        }

        $claim->delete();

        return response()->json(['success' => 'Claim deleted successfully']);
    }
}
