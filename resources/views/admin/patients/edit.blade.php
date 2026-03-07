<div class="container-fluid pt-3 pb-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1"><i class="fe fe-edit-2 me-2 text-primary"></i>Edit Patient</h4>
                    <p class="text-muted mb-0">
                        <a href="{{ route('patients.index') }}" class="text-decoration-none text-muted">Patients</a> /
                        <a href="{{ route('patients.show', $patient) }}" class="text-decoration-none text-muted">{{ $patient->fullname }}</a> / Edit
                    </p>
                </div>
                <span class="badge bg-light text-dark fs-6">{{ $patient->file_number }}</span>
            </div>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('patients.update', $patient) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <!-- Personal Info -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <h6 class="fw-semibold mb-0"><i class="fe fe-user me-2"></i>Personal Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $patient->fullname) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Blood Group</label>
                                <select name="blood_group" class="form-select">
                                    <option value="">Select</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                        <option value="{{ $bg }}" {{ old('blood_group', $patient->blood_group) == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Marital Status</label>
                                <select name="marital_status" class="form-select">
                                    <option value="">Select</option>
                                    @foreach(['Single','Married','Divorced','Widowed'] as $ms)
                                        <option value="{{ $ms }}" {{ old('marital_status', $patient->marital_status) == $ms ? 'selected' : '' }}>{{ $ms }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIN</label>
                                <input type="text" name="nin" class="form-control" value="{{ old('nin', $patient->nin) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Occupation</label>
                                <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $patient->occupation) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <h6 class="fw-semibold mb-0"><i class="fe fe-phone me-2"></i>Contact Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $patient->address) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $patient->city) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state', $patient->state) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <h6 class="fw-semibold mb-0"><i class="fe fe-alert-circle me-2 text-danger"></i>Emergency Contact</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Contact Name</label>
                                <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Photo -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <h6 class="fw-semibold mb-0"><i class="fe fe-camera me-2"></i>Photo</h6>
                    </div>
                    <div class="card-body p-4 text-center">
                        @if($patient->enrolleePhoto)
                            <img src="{{ $patient->enrolleePhoto }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover" alt="Current photo of {{ $patient->fullname }}">
                        @else
                            <div class="mx-auto mb-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:120px;height:120px">
                                <i class="fe fe-user text-muted" style="font-size:48px"></i>
                            </div>
                        @endif
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted mt-1 d-block">Max 2MB. JPG, PNG</small>
                    </div>
                </div>

                <!-- Facility -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom p-3">
                        <h6 class="fw-semibold mb-0"><i class="fe fe-home me-2"></i>Facility</h6>
                    </div>
                    <div class="card-body p-4">
                        <select name="facility_id" class="form-select">
                            <option value="">No Facility</option>
                            @foreach($facilities as $f)
                                <option value="{{ $f->id }}" {{ old('facility_id', $patient->facility_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fe fe-save me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
