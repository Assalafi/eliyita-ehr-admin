<div class="container-fluid pt-3 pb-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-primary bg-gradient rounded-circle p-3 me-3">
                            <i class="fe fe-credit-card text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h4 class="page-title mb-1 fw-bold">Generate Patient ID Cards</h4>
                            <p class="text-muted mb-0">Select patients to generate identification cards</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                    <i class="fe fe-arrow-left me-1"></i> Back to Patients
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('patient-id-cards.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fe fe-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search name, file no, phone..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="facility_id" class="form-select">
                        <option value="">All Facilities</option>
                        @foreach($facilities as $f)
                            <option value="{{ $f->id }}" {{ request('facility_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <option value="">All Genders</option>
                        <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="fe fe-filter me-1"></i> Filter</button>
                    @if(request()->hasAny(['search', 'facility_id', 'gender']))
                        <a href="{{ route('patient-id-cards.index') }}" class="btn btn-outline-secondary"><i class="fe fe-x"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Patient Selection & Bulk Actions -->
    <form action="{{ route('patient-id-cards.bulk') }}" method="POST" id="bulkForm">
        @csrf
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label fw-semibold" for="selectAll">Select All</label>
                    </div>
                    <span class="text-muted" id="selectedCount">0 selected</span>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" id="bulkBtn" disabled>
                    <i class="fe fe-download me-1"></i> Generate Selected ID Cards
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background:#f8f9fa">
                            <tr>
                                <th class="border-0 ps-4" style="width:40px"></th>
                                <th class="border-0">Patient</th>
                                <th class="border-0">File No.</th>
                                <th class="border-0">Gender</th>
                                <th class="border-0">Facility</th>
                                <th class="border-0 text-center">Single Card</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($patients as $patient)
                            <tr>
                                <td class="ps-4">
                                    <input class="form-check-input patient-checkbox" type="checkbox" name="patient_ids[]" value="{{ $patient->id }}">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($patient->photo)
                                            <img src="{{ asset('storage/' . $patient->photo) }}" class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover" alt="">
                                        @else
                                            <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px">
                                                <i class="fe fe-user text-primary" style="font-size:14px"></i>
                                            </div>
                                        @endif
                                        <strong>{{ $patient->fullname }}</strong>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark">{{ $patient->file_number }}</span></td>
                                <td>{{ $patient->gender }}</td>
                                <td><small class="text-muted">{{ $patient->facility->name ?? 'N/A' }}</small></td>
                                <td class="text-center">
                                    <a href="{{ route('patient-id-cards.generate', $patient) }}" class="btn btn-sm btn-outline-primary" target="_blank" title="Generate ID Card">
                                        <i class="fe fe-credit-card"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fe fe-users" style="font-size:48px;opacity:.3"></i>
                                    <p class="mt-2 mb-0">No patients found.</p>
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
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.patient-checkbox');
    const countEl = document.getElementById('selectedCount');
    const bulkBtn = document.getElementById('bulkBtn');

    function updateCount() {
        const checked = document.querySelectorAll('.patient-checkbox:checked').length;
        countEl.textContent = checked + ' selected';
        bulkBtn.disabled = checked === 0;
    }

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateCount();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateCount));
});
</script>
