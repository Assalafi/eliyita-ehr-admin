<div class="container-fluid pt-3 pb-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1"><i class="fe fe-users me-2 text-primary"></i>Patient Records</h4>
                    <p class="text-muted mb-0">Manage all patient records across facilities</p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
                        {{ number_format($totalPatients) }} Total Patients
                    </span>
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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('patients.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fe fe-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search name, file no, phone, NIN..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <option value="">All Genders</option>
                        <option value="Male" {{ $gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $gender == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="facility" class="form-select">
                        <option value="">All Facilities</option>
                        @foreach($facilities as $f)
                            <option value="{{ $f->id }}" {{ $facility == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fe fe-filter me-1"></i> Filter
                    </button>
                    @if($search || $gender || $facility)
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary"><i class="fe fe-x"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th class="border-0 ps-4">Patient</th>
                            <th class="border-0">File No.</th>
                            <th class="border-0">Gender</th>
                            <th class="border-0">Age</th>
                            <th class="border-0">Phone</th>
                            <th class="border-0">Facility</th>
                            <th class="border-0">Encounters</th>
                            <th class="border-0">Registered</th>
                            <th class="border-0 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $patient)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($patient->enrolleePhoto)
                                        <img src="{{ $patient->enrolleePhoto }}" class="rounded-circle me-2" style="width:36px;height:36px;object-fit:cover" alt="Photo of {{ $patient->fullname }}">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px">
                                            <i class="fe fe-user text-primary"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $patient->fullname }}</strong>
                                        @if($patient->email)
                                            <br><small class="text-muted">{{ $patient->email }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark">{{ $patient->file_number }}</span></td>
                            <td>
                                <span class="badge bg-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}-subtle text-{{ $patient->gender == 'Male' ? 'primary' : 'danger' }}">
                                    {{ $patient->gender }}
                                </span>
                            </td>
                            <td>{{ $patient->age ?? 'N/A' }}</td>
                            <td>{{ $patient->phone ?? '-' }}</td>
                            <td><small class="text-muted">{{ $patient->facility->name ?? 'N/A' }}</small></td>
                            <td><span class="badge bg-info-subtle text-info">{{ $patient->encounters_count }}</span></td>
                            <td><small class="text-muted">{{ $patient->created_at->format('d M Y') }}</small></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-primary" title="View">
                                        <i class="fe fe-eye"></i>
                                    </a>
                                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="fe fe-edit-2"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fe fe-users" style="font-size:48px;opacity:.3"></i>
                                <p class="mt-2 mb-0">
                                    @if($search)
                                        No patients found matching "{{ $search }}".
                                        <a href="{{ route('patients.index') }}">Clear search</a>
                                    @else
                                        No patient records found.
                                    @endif
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($patients->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $patients->links() }}
        </div>
        @endif
    </div>
</div>
