@extends('layouts.app')

@section('title', 'Facility Claim Details')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        <a href="{{ route('claims.index') }}" class="text-muted">Claims</a> /
                        <a href="{{ route('claims.facility.show', $claim->facility_id) }}"
                            class="text-muted">{{ $claim->facility_name }}</a>
                    </div>
                    <h2 class="page-title">
                        Claim #{{ $claim->claim_number ?? 'CLM-' . $claim->id }}
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('claims.facility.show', $claim->facility_id) }}" class="btn">
                            <i class="ti-arrow-left me-1"></i> Back to Facility Claims
                        </a>
                        <a href="#" onclick="window.print()" class="btn btn-outline-primary">
                            <i class="ti-printer me-1"></i> Print
                        </a>
                        <a href="{{ route('claims.facility.download', $claim->id) }}" class="btn btn-primary">
                            <i class="ti-download me-1"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <!-- Tabs Navigation -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-tabs" id="claimTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
                                        data-bs-target="#overview" type="button" role="tab">
                                        📋 Overview & Status
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="patient-tab" data-bs-toggle="tab" data-bs-target="#patient"
                                        type="button" role="tab">
                                        👤 Patient Info
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="costs-tab" data-bs-toggle="tab" data-bs-target="#costs"
                                        type="button" role="tab">
                                        💰 Cost Breakdown
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="clinical-tab" data-bs-toggle="tab"
                                        data-bs-target="#clinical" type="button" role="tab">
                                        🩺 Clinical Details
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="approval-tab" data-bs-toggle="tab"
                                        data-bs-target="#approval" type="button" role="tab">
                                        ✅ Approval Workflow
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content mt-3" id="claimTabsContent">
                                <!-- TAB 1: Overview & Status -->
                                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                                    <div class="row">
                                        <!-- Claim Information -->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header bg-primary text-white">
                                                    <h3 class="card-title mb-0">Claim Information</h3>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <th width="40%">Claim Number:</th>
                                                            <td><strong>{{ $claim->claim_number ?? 'CLM-' . $claim->id }}</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Claim Type:</th>
                                                            <td><span
                                                                    class="badge bg-info">{{ ucfirst($claim->claim_type ?? 'Outpatient') }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Service Date:</th>
                                                            <td>{{ \Carbon\Carbon::parse($claim->service_date)->format('d M Y') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Submission Date:</th>
                                                            <td>{{ \Carbon\Carbon::parse($claim->created_at)->format('d M Y g:i A') }}
                                                            </td>
                                                        </tr>
                                                        @if ($claim->admission_date)
                                                            <tr>
                                                                <th>Admission Date:</th>
                                                                <td>{{ \Carbon\Carbon::parse($claim->admission_date)->format('d M Y') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Discharge Date:</th>
                                                                <td>{{ $claim->discharge_date ? \Carbon\Carbon::parse($claim->discharge_date)->format('d M Y') : 'N/A' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Length of Stay:</th>
                                                                <td>{{ $claim->length_of_stay ?? 'N/A' }} days</td>
                                                            </tr>
                                                        @endif
                                                        <tr>
                                                            <th>Healthcare Provider:</th>
                                                            <td>{{ $claim->facility_name }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Status Information -->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header bg-success text-white">
                                                    <h3 class="card-title mb-0">Claim Status</h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Current Status</label>
                                                        <div>
                                                            @if ($claim->status === 'draft')
                                                                <span class="badge bg-secondary fs-4">Draft</span>
                                                            @elseif ($claim->status === 'submitted')
                                                                <span class="badge bg-info fs-4">Submitted</span>
                                                            @elseif ($claim->status === 'verified')
                                                                <span class="badge bg-primary fs-4">Verified</span>
                                                            @elseif ($claim->status === 'approved')
                                                                <span class="badge bg-success fs-4">Approved</span>
                                                            @elseif ($claim->status === 'es_approved')
                                                                <span class="badge bg-success fs-4">ES Approved</span>
                                                            @elseif ($claim->status === 'paid')
                                                                <span class="badge bg-success fs-4">Paid</span>
                                                            @elseif ($claim->status === 'rejected')
                                                                <span class="badge bg-danger fs-4">Rejected</span>
                                                            @else
                                                                <span
                                                                    class="badge bg-secondary fs-4">{{ ucfirst($claim->status) }}</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    @if ($claim->status === 'rejected' && $claim->rejection_reason)
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Rejection Reason</label>
                                                            <div class="alert alert-danger">{{ $claim->rejection_reason }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($claim->admin_notes)
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Admin Notes</label>
                                                            <div class="alert alert-info">{{ $claim->admin_notes }}</div>
                                                        </div>
                                                    @endif

                                                    <div class="alert alert-info mt-3">
                                                        <strong>ℹ️ Workflow Status:</strong><br>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                Verifier: <span
                                                                    class="badge bg-{{ ($claim->verifier_status ?? 'pending') === 'approved' ? 'success' : (($claim->verifier_status ?? 'pending') === 'rejected' ? 'danger' : 'secondary') }}">
                                                                    {{ ucfirst($claim->verifier_status ?? 'Pending') }}
                                                                </span>
                                                            </div>
                                                            <div class="col-6">
                                                                Approver: <span
                                                                    class="badge bg-{{ ($claim->approver_status ?? 'pending') === 'approved' ? 'success' : (($claim->approver_status ?? 'pending') === 'rejected' ? 'danger' : 'secondary') }}">
                                                                    {{ ucfirst($claim->approver_status ?? 'Pending') }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-6">
                                                                ES: <span
                                                                    class="badge bg-{{ ($claim->es_status ?? 'pending') === 'approved' ? 'success' : (($claim->es_status ?? 'pending') === 'rejected' ? 'danger' : 'secondary') }}">
                                                                    {{ ucfirst($claim->es_status ?? 'Pending') }}
                                                                </span>
                                                            </div>
                                                            <div class="col-6">
                                                                Finance: <span
                                                                    class="badge bg-{{ ($claim->finance_status ?? 'pending') === 'paid' ? 'success' : (($claim->finance_status ?? 'pending') === 'rejected' ? 'danger' : 'secondary') }}">
                                                                    {{ ucfirst($claim->finance_status ?? 'Pending') }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 2: Patient Info -->
                                <div class="tab-pane fade" id="patient" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-8 offset-md-2">
                                            <div class="card">
                                                <div class="card-header bg-primary text-white">
                                                    <h3 class="card-title mb-0">Patient/Beneficiary Information</h3>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <th width="40%">Patient Name:</th>
                                                            <td><strong>{{ $claim->patient_name }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>File No.:</th>
                                                            <td>{{ $claim->boschma_no ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Enrollee Number:</th>
                                                            <td>{{ $claim->enrollee_number ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Enrollee Type:</th>
                                                            <td>{{ $claim->enrollee_type ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>File Number:</th>
                                                            <td>{{ $claim->file_number ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Gender:</th>
                                                            <td>{{ $claim->gender ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Date of Birth:</th>
                                                            <td>{{ $claim->date_of_birth ? \Carbon\Carbon::parse($claim->date_of_birth)->format('d M Y') : 'N/A' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Phone Number:</th>
                                                            <td>{{ $claim->phone_number ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>NIN:</th>
                                                            <td>{{ $claim->nin ?? 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 3: Cost Breakdown -->
                                <div class="tab-pane fade" id="costs" role="tabpanel">
                                    <div class="row">
                                        <div class="col-12">
                                            <!-- Consultation Fee -->
                                            @if ($claim->consultation_amount > 0)
                                                <div class="card mb-3">
                                                    <div class="card-header bg-primary text-white">
                                                        <h5 class="card-title mb-0">💊 Consultation Fee</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <strong>General Consultation</strong><br>
                                                                <small class="text-muted">Outpatient consultation
                                                                    service</small>
                                                            </div>
                                                            <div class="text-end">
                                                                <strong
                                                                    class="fs-5">₦{{ number_format($claim->consultation_amount, 2) }}</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Pharmacy/Medications -->
                                            @if ($claim->pharmacy_amount > 0)
                                                <div class="card mb-3">
                                                    <div class="card-header bg-success text-white">
                                                        <h5 class="card-title mb-0">� Pharmacy (Medications)</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>Medication Name</th>
                                                                        <th>Dosage</th>
                                                                        <th>Quantity</th>
                                                                        <th>Duration</th>
                                                                        <th class="text-end">Cost</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (count($medications) > 0)
                                                                        @foreach ($medications as $medication)
                                                                            <tr>
                                                                                <td>{{ $medication['name'] ?? 'N/A' }}</td>
                                                                                <td>{{ $medication['dosage'] ?? 'N/A' }}
                                                                                </td>
                                                                                <td>{{ $medication['quantity'] ?? 'N/A' }}
                                                                                </td>
                                                                                <td>{{ $medication['duration'] ?? 'N/A' }}
                                                                                    days</td>
                                                                                <td class="text-end">
                                                                                    ₦{{ number_format($medication['cost'] ?? 0, 2) }}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td colspan="5"
                                                                                class="text-center text-muted">
                                                                                <em>Medication details not available</em>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                                <tfoot>
                                                                    <tr class="bg-light">
                                                                        <th colspan="4" class="text-end">Pharmacy
                                                                            Total:</th>
                                                                        <th class="text-end">
                                                                            <strong>₦{{ number_format($claim->pharmacy_amount, 2) }}</strong>
                                                                        </th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Laboratory Tests -->
                                            @if ($claim->laboratory_amount > 0)
                                                <div class="card mb-3">
                                                    <div class="card-header bg-info text-white">
                                                        <h5 class="card-title mb-0">🔬 Laboratory Tests</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>Test Name</th>
                                                                        <th>Category</th>
                                                                        <th>Description</th>
                                                                        <th class="text-end">Cost</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (count($laboratoryTests) > 0)
                                                                        @foreach ($laboratoryTests as $test)
                                                                            <tr>
                                                                                <td>{{ $test['name'] ?? 'N/A' }}</td>
                                                                                <td><span
                                                                                        class="badge bg-primary">{{ $test['category'] ?? 'Lab' }}</span>
                                                                                </td>
                                                                                <td>{{ $test['description'] ?? 'N/A' }}
                                                                                </td>
                                                                                <td class="text-end">
                                                                                    ₦{{ number_format($test['cost'] ?? 0, 2) }}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td colspan="4"
                                                                                class="text-center text-muted">
                                                                                <em>Laboratory test details not
                                                                                    available</em>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                                <tfoot>
                                                                    <tr class="bg-light">
                                                                        <th colspan="3" class="text-end">Laboratory
                                                                            Total:</th>
                                                                        <th class="text-end">
                                                                            <strong>₦{{ number_format($claim->laboratory_amount, 2) }}</strong>
                                                                        </th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Other Services -->
                                            @if ($claim->services_amount > 0)
                                                <div class="card mb-3">
                                                    <div class="card-header bg-warning text-dark">
                                                        <h5 class="card-title mb-0">🏥 Other Services</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>Service Name</th>
                                                                        <th>Type</th>
                                                                        <th>Description</th>
                                                                        <th class="text-end">Cost</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (count($services) > 0)
                                                                        @foreach ($services as $service)
                                                                            <tr>
                                                                                <td>{{ $service['name'] ?? 'N/A' }}</td>
                                                                                <td><span
                                                                                        class="badge bg-warning text-dark">{{ $service['type'] ?? 'Service' }}</span>
                                                                                </td>
                                                                                <td>{{ $service['description'] ?? 'N/A' }}
                                                                                </td>
                                                                                <td class="text-end">
                                                                                    ₦{{ number_format($service['cost'] ?? 0, 2) }}
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td colspan="4"
                                                                                class="text-center text-muted">
                                                                                <em>Service details not available</em>
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                                <tfoot>
                                                                    <tr class="bg-light">
                                                                        <th colspan="3" class="text-end">Services
                                                                            Total:</th>
                                                                        <th class="text-end">
                                                                            <strong>₦{{ number_format($claim->services_amount, 2) }}</strong>
                                                                        </th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Total Summary -->
                                            <div class="card">
                                                <div class="card-header bg-dark text-white">
                                                    <h5 class="card-title mb-0">💰 Total Claim Summary</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <tr>
                                                                <td class="fw-bold" width="60%">💊 Consultation Fee
                                                                </td>
                                                                <td class="text-end">
                                                                    ₦{{ number_format($claim->consultation_amount ?? 0, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">💊 Pharmacy (Medications)</td>
                                                                <td class="text-end">
                                                                    ₦{{ number_format($claim->pharmacy_amount ?? 0, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">🔬 Laboratory Tests</td>
                                                                <td class="text-end">
                                                                    ₦{{ number_format($claim->laboratory_amount ?? 0, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">🏥 Other Services</td>
                                                                <td class="text-end">
                                                                    ₦{{ number_format($claim->services_amount ?? 0, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr class="table-primary fw-bold fs-4">
                                                                <td>Total Claim Amount</td>
                                                                <td class="text-end text-primary">
                                                                    ₦{{ number_format($claim->total_amount ?? 0, 2) }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>

                                                    <div class="alert alert-info mt-3">
                                                        <strong>ℹ️ Payment Information:</strong><br>
                                                        @if ($claim->payment_reference)
                                                            Payment Reference:
                                                            <strong>{{ $claim->payment_reference }}</strong><br>
                                                            Payment Date:
                                                            {{ $claim->payment_date ? \Carbon\Carbon::parse($claim->payment_date)->format('d M Y') : 'N/A' }}
                                                        @else
                                                            No payment information available yet.
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 4: Clinical Details -->
                                <div class="tab-pane fade" id="clinical" role="tabpanel">
                                    <div class="row">
                                        <div class="col-12">
                                            <!-- Vital Signs -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-info text-white">
                                                    <h5 class="card-title mb-0">❤️ Vital Signs</h5>
                                                </div>
                                                <div class="card-body">
                                                    @if (isset($vitalSigns) && $vitalSigns->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>Date/Time</th>
                                                                        <th>Blood Pressure</th>
                                                                        <th>Heart Rate</th>
                                                                        <th>Temperature</th>
                                                                        <th>Weight</th>
                                                                        <th>Height</th>
                                                                        <th>BMI</th>
                                                                        <th>Notes</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($vitalSigns as $vital)
                                                                        <tr>
                                                                            <td>{{ $vital->recorded_at ? \Carbon\Carbon::parse($vital->recorded_at)->format('d M Y H:i') : 'N/A' }}
                                                                            </td>
                                                                            <td>{{ $vital->blood_pressure ?? 'N/A' }}</td>
                                                                            <td>{{ $vital->heart_rate ?? 'N/A' }} bpm</td>
                                                                            <td>{{ $vital->temperature ?? 'N/A' }}°C</td>
                                                                            <td>{{ $vital->weight ?? 'N/A' }} kg</td>
                                                                            <td>{{ $vital->height ?? 'N/A' }} cm</td>
                                                                            <td>{{ $vital->bmi ?? 'N/A' }}</td>
                                                                            <td>{{ $vital->notes ?? '-' }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="alert alert-info">
                                                            <em>📋 No vital signs recorded for this encounter.</em>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Clinical Consultations -->
                                            <div class="card mb-3">
                                                <div class="card-header bg-primary text-white">
                                                    <h5 class="card-title mb-0">🩺 Clinical Consultations</h5>
                                                </div>
                                                <div class="card-body">
                                                    @if (isset($consultations) && $consultations->count() > 0)
                                                        @foreach ($consultations as $index => $consultation)
                                                            <div class="border rounded p-3 mb-3">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h6 class="mb-0">
                                                                        <span class="badge bg-primary">Consultation
                                                                            {{ $index + 1 }}</span>
                                                                    </h6>
                                                                    <small class="text-muted">
                                                                        {{ $consultation->consultation_date ? \Carbon\Carbon::parse($consultation->consultation_date)->format('d M Y H:i') : 'N/A' }}
                                                                    </small>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <strong>Consultation Type:</strong>
                                                                        {{ $consultation->consultation_type ?? 'General' }}<br>
                                                                        <strong>Department:</strong>
                                                                        {{ $consultation->department ?? 'N/A' }}<br>
                                                                        <strong>Consulting Clinician:</strong>
                                                                        {{ $consultation->clinician_name ?? 'N/A' }}
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <strong>Chief Complaint:</strong><br>
                                                                        <p class="mb-2">
                                                                            {{ $consultation->chief_complaint ?? 'Not specified' }}
                                                                        </p>

                                                                        <strong>Clinical Notes:</strong><br>
                                                                        <p class="mb-0">
                                                                            {{ $consultation->clinical_notes ?? 'No clinical notes recorded.' }}
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <!-- Diagnoses for this consultation -->
                                                                @if ($consultation->diagnoses && $consultation->diagnoses->count() > 0)
                                                                    <div class="mt-3">
                                                                        <strong>Diagnoses:</strong>
                                                                        <div class="mt-2">
                                                                            @foreach ($consultation->diagnoses as $diagnosis)
                                                                                <div
                                                                                    class="d-flex justify-content-between align-items-center p-2 bg-light rounded mb-1">
                                                                                    <div>
                                                                                        <strong>{{ $diagnosis->icdCode->code ?? 'N/A' }}</strong>
                                                                                        -
                                                                                        {{ $diagnosis->icdCode->description ?? 'N/A' }}
                                                                                    </div>
                                                                                    <div>
                                                                                        <span
                                                                                            class="badge bg-{{ $diagnosis->diagnosis_type === 'primary' ? 'danger' : 'warning' }}">
                                                                                            {{ ucfirst($diagnosis->diagnosis_type ?? 'secondary') }}
                                                                                        </span>
                                                                                        @if ($diagnosis->status)
                                                                                            <span
                                                                                                class="badge bg-info ms-1">{{ ucfirst($diagnosis->status) }}</span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="mt-3">
                                                                        <p class="text-muted mb-0"><em>📋 No diagnoses
                                                                                recorded for this consultation.</em></p>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="alert alert-warning">
                                                            <em>📋 No clinical consultations recorded for this
                                                                encounter.</em>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Encounter Actions -->
                                            @if (isset($actions) && $actions->count() > 0)
                                                <div class="card mb-3">
                                                    <div class="card-header bg-success text-white">
                                                        <h5 class="card-title mb-0">⚡ Encounter Actions</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Action Type</th>
                                                                        <th>Description</th>
                                                                        <th>Time</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($actions as $index => $action)
                                                                        <tr>
                                                                            <td>{{ $index + 1 }}</td>
                                                                            <td>
                                                                                <span
                                                                                    class="badge bg-primary">{{ $action->action_type ?? 'N/A' }}</span>
                                                                            </td>
                                                                            <td>{{ $action->description ?? 'N/A' }}</td>
                                                                            <td>{{ $action->created_at ? \Carbon\Carbon::parse($action->created_at)->format('d M Y H:i') : 'N/A' }}
                                                                            </td>
                                                                            <td>
                                                                                <span
                                                                                    class="badge bg-{{ $action->status === 'completed' ? 'success' : 'warning' }}">
                                                                                    {{ ucfirst($action->status ?? 'pending') }}
                                                                                </span>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 5: Approval Workflow -->
                                <div class="tab-pane fade" id="approval" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-10 offset-md-1">
                                            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                                                <div class="card-header"
                                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px 12px 0 0;">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm bg-white bg-opacity-25 me-2">
                                                            <i class="ti-clipboard-check fs-3 text-white"></i>
                                                        </div>
                                                        <div>
                                                            <h3 class="card-title text-white mb-0">Approval Workflow
                                                                Timeline</h3>
                                                            <p class="text-white-50 mb-0 small">Track claim progress
                                                                through approval stages</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body p-4">
                                                    <div class="timeline">
                                                        <!-- Submission -->
                                                        <div class="timeline-item completed"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 30px;">
                                                            <div class="timeline-marker bg-success"
                                                                style="position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);">
                                                                <i class="ti-file-check fs-4 text-white"></i>
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 3px solid #28a745;">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h5 class="mb-0"
                                                                        style="color: #28a745; font-weight: 600;">
                                                                        <i class="ti-check-box me-1"></i>Claim Submitted
                                                                    </h5>
                                                                    <span class="badge bg-success-lt">Completed</span>
                                                                </div>
                                                                <p class="mb-1 text-muted small">Claim submitted by
                                                                    facility admin for processing</p>
                                                                <div class="d-flex align-items-center text-muted small">
                                                                    <i class="ti-calendar me-1"></i>
                                                                    {{ $claim->created_at ? \Carbon\Carbon::parse($claim->created_at)->format('d M Y H:i') : 'N/A' }}
                                                                </div>
                                                                @if (!empty($submittedByName))
                                                                    <div
                                                                        class="d-flex align-items-center text-muted small mt-1">
                                                                        <i class="ti-user me-1"></i>
                                                                        <strong>By:</strong>&nbsp;{{ $submittedByName }}
                                                                        (Facility Admin)
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- Verifier Review -->
                                                        <div class="timeline-item {{ ($claim->verifier_status ?? 'pending') === 'approved' ? 'completed' : (($claim->verifier_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 30px;">
                                                            <div class="timeline-marker {{ ($claim->verifier_status ?? 'pending') === 'approved' ? 'bg-success' : (($claim->verifier_status ?? 'pending') === 'rejected' ? 'bg-danger' : 'bg-secondary') }}"
                                                                style="position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px {{ ($claim->verifier_status ?? 'pending') === 'approved' ? 'rgba(40, 167, 69, 0.3)' : (($claim->verifier_status ?? 'pending') === 'rejected' ? 'rgba(220, 53, 69, 0.3)' : 'rgba(108, 117, 125, 0.3)') }};">
                                                                @if (($claim->verifier_status ?? 'pending') === 'approved')
                                                                    <i class="ti-check fs-4 text-white"></i>
                                                                @elseif(($claim->verifier_status ?? 'pending') === 'rejected')
                                                                    <i class="ti-x fs-4 text-white"></i>
                                                                @else
                                                                    <i class="ti-clock fs-4 text-white"></i>
                                                                @endif
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: {{ ($claim->verifier_status ?? 'pending') === 'approved' ? '#f8f9fa' : (($claim->verifier_status ?? 'pending') === 'rejected' ? '#fff5f5' : '#fffbf0') }}; padding: 15px; border-radius: 8px; border-left: 3px solid {{ ($claim->verifier_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->verifier_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h5 class="mb-0"
                                                                        style="color: {{ ($claim->verifier_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->verifier_status ?? 'pending') === 'rejected' ? '#dc3545' : '#856404') }}; font-weight: 600;">
                                                                        <i class="ti-clipboard-check me-1"></i>Verifier
                                                                        Review
                                                                    </h5>
                                                                    @if (($claim->verifier_status ?? 'pending') === 'approved')
                                                                        <span class="badge bg-success">✓ Verified</span>
                                                                    @elseif(($claim->verifier_status ?? 'pending') === 'rejected')
                                                                        <span class="badge bg-danger">✗ Rejected</span>
                                                                    @else
                                                                        <span class="badge bg-warning">⏳ Pending</span>
                                                                    @endif
                                                                </div>
                                                                <p class="mb-1 text-muted small">Initial verification and
                                                                    document review</p>
                                                                @if (($claim->verifier_status ?? 'pending') === 'rejected' && !empty($claim->verifier_notes))
                                                                    <div class="alert alert-danger mt-2 mb-2"
                                                                        style="padding: 8px 12px;">
                                                                        <small><strong><i
                                                                                    class="ti-alert-circle me-1"></i>Rejection
                                                                                Reason:</strong>
                                                                            {{ $claim->verifier_notes }}</small>
                                                                    </div>
                                                                @endif
                                                                <div class="d-flex align-items-center text-muted small">
                                                                    <i class="ti-calendar me-1"></i>
                                                                    @if ($claim->verifier_updated_at ?? null)
                                                                        {{ \Carbon\Carbon::parse($claim->verifier_updated_at)->format('d M Y H:i') }}
                                                                    @else
                                                                        Not yet verified
                                                                    @endif
                                                                </div>
                                                                @if (!empty($verifierName))
                                                                    <div
                                                                        class="d-flex align-items-center text-muted small mt-1">
                                                                        <i class="ti-user me-1"></i>
                                                                        <strong>By:</strong>&nbsp;{{ $verifierName }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- Approver Review -->
                                                        <div class="timeline-item {{ ($claim->approver_status ?? 'pending') === 'approved' ? 'completed' : (($claim->approver_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 30px;">
                                                            <div class="timeline-marker {{ ($claim->approver_status ?? 'pending') === 'approved' ? 'bg-success' : (($claim->approver_status ?? 'pending') === 'rejected' ? 'bg-danger' : 'bg-secondary') }}"
                                                                style="position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px {{ ($claim->approver_status ?? 'pending') === 'approved' ? 'rgba(40, 167, 69, 0.3)' : (($claim->approver_status ?? 'pending') === 'rejected' ? 'rgba(220, 53, 69, 0.3)' : 'rgba(108, 117, 125, 0.3)') }};">
                                                                @if (($claim->approver_status ?? 'pending') === 'approved')
                                                                    <i class="ti-check fs-4 text-white"></i>
                                                                @elseif(($claim->approver_status ?? 'pending') === 'rejected')
                                                                    <i class="ti-x fs-4 text-white"></i>
                                                                @else
                                                                    <i class="ti-clock fs-4 text-white"></i>
                                                                @endif
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: {{ ($claim->approver_status ?? 'pending') === 'approved' ? '#f8f9fa' : (($claim->approver_status ?? 'pending') === 'rejected' ? '#fff5f5' : '#fffbf0') }}; padding: 15px; border-radius: 8px; border-left: 3px solid {{ ($claim->approver_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->approver_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h5 class="mb-0"
                                                                        style="color: {{ ($claim->approver_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->approver_status ?? 'pending') === 'rejected' ? '#dc3545' : '#856404') }}; font-weight: 600;">
                                                                        <i class="ti-shield-check me-1"></i>Approver Review
                                                                    </h5>
                                                                    @if (($claim->approver_status ?? 'pending') === 'approved')
                                                                        <span class="badge bg-success">✓ Approved</span>
                                                                    @elseif(($claim->approver_status ?? 'pending') === 'rejected')
                                                                        <span class="badge bg-danger">✗ Rejected</span>
                                                                    @else
                                                                        <span class="badge bg-warning">⏳ Pending</span>
                                                                    @endif
                                                                </div>
                                                                <p class="mb-1 text-muted small">Management approval and
                                                                    authorization</p>
                                                                @if (($claim->approver_status ?? 'pending') === 'rejected' && !empty($claim->approver_notes))
                                                                    <div class="alert alert-danger mt-2 mb-2"
                                                                        style="padding: 8px 12px;">
                                                                        <small><strong><i
                                                                                    class="ti-alert-circle me-1"></i>Rejection
                                                                                Reason:</strong>
                                                                            {{ $claim->approver_notes }}</small>
                                                                    </div>
                                                                @endif
                                                                <div class="d-flex align-items-center text-muted small">
                                                                    <i class="ti-calendar me-1"></i>
                                                                    @if ($claim->approver_updated_at ?? null)
                                                                        {{ \Carbon\Carbon::parse($claim->approver_updated_at)->format('d M Y H:i') }}
                                                                    @else
                                                                        Not yet reviewed
                                                                    @endif
                                                                </div>
                                                                @if (!empty($approverName))
                                                                    <div
                                                                        class="d-flex align-items-center text-muted small mt-1">
                                                                        <i class="ti-user me-1"></i>
                                                                        <strong>By:</strong>&nbsp;{{ $approverName }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- ES Approval -->
                                                        <div class="timeline-item {{ ($claim->es_status ?? 'pending') === 'approved' ? 'completed' : (($claim->es_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 30px;">
                                                            <div class="timeline-marker {{ ($claim->es_status ?? 'pending') === 'approved' ? 'bg-success' : (($claim->es_status ?? 'pending') === 'rejected' ? 'bg-danger' : 'bg-secondary') }}"
                                                                style="position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px {{ ($claim->es_status ?? 'pending') === 'approved' ? 'rgba(40, 167, 69, 0.3)' : (($claim->es_status ?? 'pending') === 'rejected' ? 'rgba(220, 53, 69, 0.3)' : 'rgba(108, 117, 125, 0.3)') }};">
                                                                @if (($claim->es_status ?? 'pending') === 'approved')
                                                                    <i class="ti-star fs-4 text-white"></i>
                                                                @elseif(($claim->es_status ?? 'pending') === 'rejected')
                                                                    <i class="ti-x fs-4 text-white"></i>
                                                                @else
                                                                    <i class="ti-clock fs-4 text-white"></i>
                                                                @endif
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: {{ ($claim->es_status ?? 'pending') === 'approved' ? '#f8f9fa' : (($claim->es_status ?? 'pending') === 'rejected' ? '#fff5f5' : '#fffbf0') }}; padding: 15px; border-radius: 8px; border-left: 3px solid {{ ($claim->es_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->es_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h5 class="mb-0"
                                                                        style="color: {{ ($claim->es_status ?? 'pending') === 'approved' ? '#28a745' : (($claim->es_status ?? 'pending') === 'rejected' ? '#dc3545' : '#856404') }}; font-weight: 600;">
                                                                        <i class="ti-crown me-1"></i>Executive Secretary
                                                                        Approval
                                                                    </h5>
                                                                    @if (($claim->es_status ?? 'pending') === 'approved')
                                                                        <span class="badge bg-success">✓ ES Approved</span>
                                                                    @elseif(($claim->es_status ?? 'pending') === 'rejected')
                                                                        <span class="badge bg-danger">✗ Rejected</span>
                                                                    @else
                                                                        <span class="badge bg-warning">⏳ Pending</span>
                                                                    @endif
                                                                </div>
                                                                <p class="mb-1 text-muted small">Executive leadership final
                                                                    authorization</p>
                                                                @if (($claim->es_status ?? 'pending') === 'rejected' && !empty($claim->es_notes))
                                                                    <div class="alert alert-danger mt-2 mb-2"
                                                                        style="padding: 8px 12px;">
                                                                        <small><strong><i
                                                                                    class="ti-alert-circle me-1"></i>Rejection
                                                                                Reason:</strong>
                                                                            {{ $claim->es_notes }}</small>
                                                                    </div>
                                                                @endif
                                                                <div class="d-flex align-items-center text-muted small">
                                                                    <i class="ti-calendar me-1"></i>
                                                                    @if ($claim->es_updated_at ?? null)
                                                                        {{ \Carbon\Carbon::parse($claim->es_updated_at)->format('d M Y H:i') }}
                                                                    @else
                                                                        Not yet reviewed
                                                                    @endif
                                                                </div>
                                                                @if (!empty($esName))
                                                                    <div
                                                                        class="d-flex align-items-center text-muted small mt-1">
                                                                        <i class="ti-user me-1"></i>
                                                                        <strong>By:</strong>&nbsp;{{ $esName }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- Finance Payment -->
                                                        <div class="timeline-item {{ ($claim->finance_status ?? 'pending') === 'paid' ? 'completed' : (($claim->finance_status ?? 'pending') === 'rejected' ? 'rejected' : 'pending') }}"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 30px;">
                                                            <div class="timeline-marker {{ ($claim->finance_status ?? 'pending') === 'paid' ? 'bg-success' : (($claim->finance_status ?? 'pending') === 'rejected' ? 'bg-danger' : 'bg-secondary') }}"
                                                                style="position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px {{ ($claim->finance_status ?? 'pending') === 'paid' ? 'rgba(40, 167, 69, 0.3)' : (($claim->finance_status ?? 'pending') === 'rejected' ? 'rgba(220, 53, 69, 0.3)' : 'rgba(108, 117, 125, 0.3)') }};">
                                                                @if (($claim->finance_status ?? 'pending') === 'paid')
                                                                    <i class="ti-currency-naira fs-4 text-white"></i>
                                                                @elseif(($claim->finance_status ?? 'pending') === 'rejected')
                                                                    <i class="ti-x fs-4 text-white"></i>
                                                                @else
                                                                    <i class="ti-clock fs-4 text-white"></i>
                                                                @endif
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: {{ ($claim->finance_status ?? 'pending') === 'paid' ? '#f8f9fa' : (($claim->finance_status ?? 'pending') === 'rejected' ? '#fff5f5' : '#fffbf0') }}; padding: 15px; border-radius: 8px; border-left: 3px solid {{ ($claim->finance_status ?? 'pending') === 'paid' ? '#28a745' : (($claim->finance_status ?? 'pending') === 'rejected' ? '#dc3545' : '#ffc107') }};">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h5 class="mb-0"
                                                                        style="color: {{ ($claim->finance_status ?? 'pending') === 'paid' ? '#28a745' : (($claim->finance_status ?? 'pending') === 'rejected' ? '#dc3545' : '#856404') }}; font-weight: 600;">
                                                                        <i class="ti-wallet me-1"></i>Finance Payment
                                                                    </h5>
                                                                    @if (($claim->finance_status ?? 'pending') === 'paid')
                                                                        <span class="badge bg-success">✓ Paid</span>
                                                                    @elseif(($claim->finance_status ?? 'pending') === 'rejected')
                                                                        <span class="badge bg-danger">✗ Rejected</span>
                                                                    @else
                                                                        <span class="badge bg-warning">⏳ Pending</span>
                                                                    @endif
                                                                </div>
                                                                <p class="mb-1 text-muted small">Payment processing and
                                                                    disbursement</p>
                                                                @if (($claim->finance_status ?? 'pending') === 'rejected' && !empty($claim->finance_notes))
                                                                    <div class="alert alert-danger mt-2 mb-2"
                                                                        style="padding: 8px 12px;">
                                                                        <small><strong><i
                                                                                    class="ti-alert-circle me-1"></i>Rejection
                                                                                Reason:</strong>
                                                                            {{ $claim->finance_notes }}</small>
                                                                    </div>
                                                                @endif
                                                                <div class="d-flex align-items-center text-muted small">
                                                                    <i class="ti-calendar me-1"></i>
                                                                    @if ($claim->finance_updated_at ?? null)
                                                                        {{ \Carbon\Carbon::parse($claim->finance_updated_at)->format('d M Y H:i') }}
                                                                    @else
                                                                        Not yet processed
                                                                    @endif
                                                                </div>
                                                                @if (!empty($financeName))
                                                                    <div
                                                                        class="d-flex align-items-center text-muted small mt-1">
                                                                        <i class="ti-user me-1"></i>
                                                                        <strong>By:</strong>&nbsp;{{ $financeName }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <!-- Final Status -->
                                                        <div class="timeline-item {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? 'completed' : ($claim->status === 'rejected' ? 'rejected' : 'pending') }}"
                                                            style="position: relative; padding-left: 50px; padding-bottom: 10px;">
                                                            <div class="timeline-marker {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? 'bg-success' : ($claim->status === 'rejected' ? 'bg-danger' : 'bg-secondary') }}"
                                                                style="position: absolute; left: 0; top: 0; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? 'rgba(40, 167, 69, 0.4)' : ($claim->status === 'rejected' ? 'rgba(220, 53, 69, 0.4)' : 'rgba(108, 117, 125, 0.3)') }};">
                                                                @if (in_array($claim->status, ['approved', 'es_approved', 'paid']))
                                                                    <i class="ti-flag fs-3 text-white"></i>
                                                                @elseif($claim->status === 'rejected')
                                                                    <i class="ti-x fs-3 text-white"></i>
                                                                @else
                                                                    <i class="ti-clock fs-3 text-white"></i>
                                                                @endif
                                                            </div>
                                                            <div class="timeline-content"
                                                                style="background: {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? 'linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)' : ($claim->status === 'rejected' ? 'linear-gradient(135deg, #fff5f5 0%, #ffe0e0 100%)' : '#fffbf0') }}; padding: 20px; border-radius: 10px; border: 2px solid {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? '#28a745' : ($claim->status === 'rejected' ? '#dc3545' : '#ffc107') }}; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-3">
                                                                    <h4 class="mb-0"
                                                                        style="color: {{ in_array($claim->status, ['approved', 'es_approved', 'paid']) ? '#28a745' : ($claim->status === 'rejected' ? '#dc3545' : '#856404') }}; font-weight: 700;">
                                                                        <i class="ti-badge me-2"></i>Final Status
                                                                    </h4>
                                                                    @if ($claim->status === 'paid')
                                                                        <span class="badge bg-success fs-5 px-3 py-2">✓
                                                                            Claim Paid - Completed</span>
                                                                    @elseif ($claim->status === 'es_approved')
                                                                        <span class="badge bg-success fs-5 px-3 py-2">✓ ES
                                                                            Approved - Pending Payment</span>
                                                                    @elseif ($claim->status === 'approved')
                                                                        <span class="badge bg-success fs-5 px-3 py-2">✓
                                                                            Approved - Pending ES</span>
                                                                    @elseif ($claim->status === 'verified')
                                                                        <span class="badge bg-info fs-5 px-3 py-2">◉
                                                                            Verified - Pending Approval</span>
                                                                    @elseif($claim->status === 'rejected')
                                                                        <span class="badge bg-danger fs-5 px-3 py-2">✗
                                                                            Rejected</span>
                                                                    @else
                                                                        <span class="badge bg-warning fs-5 px-3 py-2">⏳
                                                                            Pending Verification</span>
                                                                    @endif
                                                                </div>
                                                                <p class="mb-2"
                                                                    style="font-size: 14px; color: #6c757d;">
                                                                    @if ($claim->status === 'paid')
                                                                        🎉 Claim has been successfully processed and payment
                                                                        completed
                                                                    @elseif ($claim->status === 'es_approved')
                                                                        Awaiting finance department to process payment
                                                                    @elseif ($claim->status === 'approved')
                                                                        Awaiting Executive Secretary final approval
                                                                    @elseif ($claim->status === 'verified')
                                                                        Awaiting management approval
                                                                    @elseif($claim->status === 'rejected')
                                                                        Claim has been rejected and requires review
                                                                    @else
                                                                        Claim is awaiting verification
                                                                    @endif
                                                                </p>
                                                                @if ($claim->status === 'rejected' && !empty($claim->rejection_reason))
                                                                    <div class="alert alert-danger mt-3 mb-2"
                                                                        style="padding: 12px; border-left: 4px solid #dc3545;">
                                                                        <strong><i
                                                                                class="ti-alert-triangle me-1"></i>Rejection
                                                                            Reason:</strong>
                                                                        <p class="mb-0 mt-1">
                                                                            {{ $claim->rejection_reason }}</p>
                                                                    </div>
                                                                @endif
                                                                <div class="d-flex align-items-center mt-3"
                                                                    style="padding-top: 12px; border-top: 1px solid rgba(0,0,0,0.1);">
                                                                    <i class="ti-calendar me-2 text-primary"></i>
                                                                    <strong class="me-2">Last Updated:</strong>
                                                                    <span class="text-muted">
                                                                        @if ($claim->status === 'paid' && ($claim->finance_updated_at ?? null))
                                                                            {{ \Carbon\Carbon::parse($claim->finance_updated_at)->format('d M Y H:i') }}
                                                                        @elseif ($claim->status === 'es_approved' && ($claim->es_updated_at ?? null))
                                                                            {{ \Carbon\Carbon::parse($claim->es_updated_at)->format('d M Y H:i') }}
                                                                        @elseif ($claim->status === 'approved' && ($claim->approver_updated_at ?? null))
                                                                            {{ \Carbon\Carbon::parse($claim->approver_updated_at)->format('d M Y H:i') }}
                                                                        @elseif ($claim->status === 'verified' && ($claim->verifier_updated_at ?? null))
                                                                            {{ \Carbon\Carbon::parse($claim->verifier_updated_at)->format('d M Y H:i') }}
                                                                        @else
                                                                            Processing...
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Super Admin Actions -->
                                                    @if (auth()->user()->hasRole('Super Admin'))
                                                        <div class="alert alert-warning mt-4">
                                                            <h5><i class="ti-shield me-2"></i>Super Admin Actions</h5>
                                                            <p class="mb-3">As Super Admin, you can approve claims at any
                                                                stage to represent other users.</p>
                                                            <div class="d-flex gap-2 flex-wrap">
                                                                <!-- Verifier Approval -->
                                                                @if (($claim->verifier_status ?? 'pending') === 'pending' || ($claim->verifier_status ?? 'pending') === 'rejected')
                                                                    <button type="button" class="btn btn-info"
                                                                        onclick="showApprovalModal('verifier')">
                                                                        <i class="ti-clipboard-check me-1"></i>
                                                                        @if (($claim->verifier_status ?? 'pending') === 'rejected')
                                                                            Re-approve as Verifier
                                                                        @else
                                                                            Approve as Verifier
                                                                        @endif
                                                                    </button>
                                                                @endif

                                                                <!-- Approver Approval -->
                                                                @if (
                                                                    ($claim->verifier_status ?? 'pending') === 'approved' &&
                                                                        (($claim->approver_status ?? 'pending') === 'pending' || ($claim->approver_status ?? 'pending') === 'rejected'))
                                                                    <button type="button" class="btn btn-primary"
                                                                        onclick="showApprovalModal('approver')">
                                                                        <i class="ti-shield-check me-1"></i>
                                                                        @if (($claim->approver_status ?? 'pending') === 'rejected')
                                                                            Re-approve as Approver
                                                                        @else
                                                                            Approve as Approver
                                                                        @endif
                                                                    </button>
                                                                @endif

                                                                <!-- ES Approval -->
                                                                @if (
                                                                    ($claim->approver_status ?? 'pending') === 'approved' &&
                                                                        (($claim->es_status ?? 'pending') === 'pending' || ($claim->es_status ?? 'pending') === 'rejected'))
                                                                    <button type="button" class="btn btn-success"
                                                                        onclick="showApprovalModal('es')">
                                                                        <i class="ti-star me-1"></i>
                                                                        @if (($claim->es_status ?? 'pending') === 'rejected')
                                                                            Re-approve as ES
                                                                        @else
                                                                            Approve as ES
                                                                        @endif
                                                                    </button>
                                                                @endif

                                                                <!-- Finance Payment -->
                                                                @if (
                                                                    ($claim->es_status ?? 'pending') === 'approved' &&
                                                                        (($claim->finance_status ?? 'pending') === 'pending' || ($claim->finance_status ?? 'pending') === 'rejected'))
                                                                    <button type="button" class="btn btn-warning"
                                                                        onclick="showApprovalModal('finance')">
                                                                        <i class="ti-money me-1"></i>
                                                                        @if (($claim->finance_status ?? 'pending') === 'rejected')
                                                                            Re-mark as Paid
                                                                        @else
                                                                            Mark as Paid
                                                                        @endif
                                                                    </button>
                                                                @endif

                                                                <!-- Reject Button - Always show unless already rejected -->
                                                                @if ($claim->status !== 'rejected')
                                                                    <button type="button" class="btn btn-outline-danger"
                                                                        onclick="showRejectionModal()">
                                                                        <i class="ti-close me-1"></i> Reject Claim
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div class="modal fade" id="approvalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approvalModalTitle">Approve Claim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="approvalForm" method="POST" action="{{ route('claims.approve', $claim->id) }}">
                    @csrf
                    <input type="hidden" name="approval_type" id="approvalType">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Approval Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                        <div class="alert alert-info">
                            <strong>Confirm Action:</strong> You are about to approve this claim as <span
                                id="approvalRoleText"></span>. This action cannot be undone.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="approveButton">Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Claim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectionForm" method="POST" action="{{ route('claims.reject', $claim->id) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="3" required
                                placeholder="Please provide a reason for rejecting this claim..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Claim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 40px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 30px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 0;
            bottom: -30px;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-point {
            position: absolute;
            left: -32px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
        }

        .timeline-time {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .timeline-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .timeline-body {
            font-size: 14px;
            color: #495057;
        }
    </style>

    <script>
        function showApprovalModal(type) {
            console.log('showApprovalModal called with type:', type);

            const modalElement = document.getElementById('approvalModal');
            const title = document.getElementById('approvalModalTitle');
            const roleText = document.getElementById('approvalRoleText');
            const approveButton = document.getElementById('approveButton');
            const approvalTypeInput = document.getElementById('approvalType');

            if (!modalElement) {
                console.error('Approval modal not found!');
                alert('Error: Approval modal not found');
                return;
            }

            if (!approvalTypeInput) {
                console.error('Approval type input not found!');
                alert('Error: Approval type input not found');
                return;
            }

            approvalTypeInput.value = type;
            console.log('Set approval type to:', type);

            // Handle different approval types
            switch (type) {
                case 'verifier':
                    title.textContent = 'Approve as Verifier';
                    roleText.textContent = 'Verifier';
                    approveButton.className = 'btn btn-info';
                    approveButton.innerHTML = '<i class="ti-clipboard-check me-1"></i> Approve as Verifier';
                    break;
                case 'approver':
                    title.textContent = 'Approve as Approver';
                    roleText.textContent = 'Approver';
                    approveButton.className = 'btn btn-primary';
                    approveButton.innerHTML = '<i class="ti-shield-check me-1"></i> Approve as Approver';
                    break;
                case 'es':
                    title.textContent = 'Approve as Executive Secretary';
                    roleText.textContent = 'Executive Secretary';
                    approveButton.className = 'btn btn-success';
                    approveButton.innerHTML = '<i class="ti-star me-1"></i> Approve as ES';
                    break;
                case 'finance':
                    title.textContent = 'Mark as Paid';
                    roleText.textContent = 'Finance Officer';
                    approveButton.className = 'btn btn-warning';
                    approveButton.innerHTML = '<i class="ti-money me-1"></i> Mark as Paid';
                    break;
                default:
                    title.textContent = 'Approve Claim';
                    roleText.textContent = 'Authority';
                    approveButton.className = 'btn btn-primary';
                    approveButton.innerHTML = '<i class="ti-check me-1"></i> Approve';
            }

            try {
                const modal = new bootstrap.Modal(modalElement);
                console.log('Modal created, showing...');
                modal.show();
                console.log('Modal should be visible now');
            } catch (error) {
                console.error('Error showing modal:', error);
                alert('Error showing approval modal: ' + error.message);
            }
        }

        function showRejectionModal() {
            console.log('showRejectionModal called');
            try {
                const modal = new bootstrap.Modal(document.getElementById('rejectionModal'));
                modal.show();
                console.log('Rejection modal shown');
            } catch (error) {
                console.error('Error showing rejection modal:', error);
                alert('Error showing rejection modal: ' + error.message);
            }
        }

        // Test function for debugging
        function testApprovalButtons() {
            const debugDiv = document.getElementById('debugInfo');
            let testResults = '<strong>🔍 Testing Approval Functions:</strong><br>';

            // Test if Bootstrap is loaded
            if (typeof bootstrap === 'undefined') {
                testResults += '❌ Bootstrap not loaded<br>';
            } else {
                testResults += '✅ Bootstrap loaded<br>';
            }

            // Test if modal elements exist
            const approvalModal = document.getElementById('approvalModal');
            const rejectionModal = document.getElementById('rejectionModal');

            testResults += approvalModal ? '✅ Approval modal found<br>' : '❌ Approval modal missing<br>';
            testResults += rejectionModal ? '✅ Rejection modal found<br>' : '❌ Rejection modal missing<br>';

            // Test if approval function exists
            if (typeof showApprovalModal === 'function') {
                testResults += '✅ showApprovalModal function exists<br>';
                try {
                    showApprovalModal('verifier');
                    testResults += '✅ showApprovalModal("verifier") executed<br>';
                } catch (error) {
                    testResults += '❌ showApprovalModal error: ' + error.message + '<br>';
                }
            } else {
                testResults += '❌ showApprovalModal function missing<br>';
            }

            debugDiv.innerHTML = testResults +
                '<button type="button" class="btn btn-sm btn-primary ms-2" onclick="testApprovalButtons()">Test Again</button>';
        }

        // Handle form submissions
        document.getElementById('approvalForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message before reload
                        alert('✅ ' + data.message);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while processing your request.');
                });
        });

        document.getElementById('rejectionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while processing your request.');
                });
        });
    </script>
@endsection
