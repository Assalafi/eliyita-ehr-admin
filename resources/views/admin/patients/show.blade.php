<div class="container-fluid pt-3 pb-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1"><i class="fe fe-user me-2 text-primary"></i>{{ $patient->fullname }}</h4>
                    <p class="text-muted mb-0">
                        <a href="{{ route('patients.index') }}" class="text-decoration-none text-muted">Patients</a> / Patient Details
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning btn-sm">
                        <i class="fe fe-edit-2 me-1"></i> Edit
                    </a>
                    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fe fe-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Patient Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body text-center p-4">
                    @if($patient->enrolleePhoto)
                        <img src="{{ $patient->enrolleePhoto }}" class="rounded-circle mb-3" style="width:100px;height:100px;object-fit:cover" alt="Photo of {{ $patient->fullname }}">
                    @else
                        <div class="mx-auto mb-3 rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:100px;height:100px">
                            <i class="fe fe-user text-primary" style="font-size:40px"></i>
                        </div>
                    @endif
                    <h5 class="fw-bold mb-1">{{ $patient->fullname }}</h5>
                    <span class="badge bg-light text-dark mb-2">{{ $patient->file_number }}</span>
                    <div class="d-flex justify-content-center gap-3 mt-2">
                        <span class="badge bg-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}-subtle text-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}">{{ $patient->gender }}</span>
                        @if($patient->age)
                            <span class="badge bg-info-subtle text-info">{{ $patient->age }} yrs</span>
                        @endif
                        @if($patient->blood_group)
                            <span class="badge bg-danger-subtle text-danger">{{ $patient->blood_group }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-3">
                    <h6 class="fw-semibold mb-0"><i class="fe fe-info me-2"></i>Details</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-borderless mb-0">
                        <tr><td class="text-muted ps-3" style="width:40%">DOB</td><td>{{ $patient->date_of_birth ? $patient->date_of_birth->format('d M Y') : 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Phone</td><td>{{ $patient->phone ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Email</td><td>{{ $patient->email ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">NIN</td><td>{{ $patient->nin ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Address</td><td>{{ $patient->address ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">City</td><td>{{ $patient->city ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">State</td><td>{{ $patient->state ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Marital</td><td>{{ $patient->marital_status ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Occupation</td><td>{{ $patient->occupation ?? 'N/A' }}</td></tr>
                        <tr><td class="text-muted ps-3">Facility</td><td>{{ $patient->facility->name ?? 'N/A' }}</td></tr>
                    </table>
                </div>
            </div>

            @if($patient->emergency_contact_name || $patient->emergency_contact_phone)
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom p-3">
                    <h6 class="fw-semibold mb-0"><i class="fe fe-alert-circle me-2 text-danger"></i>Emergency Contact</h6>
                </div>
                <div class="card-body p-3">
                    <p class="mb-1 fw-medium">{{ $patient->emergency_contact_name ?? 'N/A' }}</p>
                    <p class="mb-0 text-muted">{{ $patient->emergency_contact_phone ?? 'N/A' }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Encounters -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-semibold mb-0"><i class="fe fe-activity me-2"></i>Encounter History</h6>
                    <span class="badge bg-primary">{{ $patient->encounters->count() }} encounters</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:#f8f9fa">
                                <tr>
                                    <th class="border-0 ps-3">Date</th>
                                    <th class="border-0">Nature</th>
                                    <th class="border-0">Facility</th>
                                    <th class="border-0">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($patient->encounters as $encounter)
                                @php
                                    $colors = [
                                        'Registered' => 'info',
                                        'Triaged' => 'warning',
                                        'In Consultation' => 'primary',
                                        'Completed' => 'success',
                                        'Cancelled' => 'danger',
                                    ];
                                    $c = $colors[$encounter->status] ?? 'secondary';
                                @endphp
                                <tr>
                                    <td class="ps-3">{{ $encounter->created_at->format('d M Y H:i') }}</td>
                                    <td>{{ $encounter->nature_of_visit ?? '-' }}</td>
                                    <td><small class="text-muted">{{ $encounter->facility->name ?? 'N/A' }}</small></td>
                                    <td><span class="badge bg-{{ $c }}">{{ $encounter->status }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No encounters recorded</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
