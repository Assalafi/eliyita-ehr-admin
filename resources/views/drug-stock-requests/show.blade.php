@extends('layouts.app')

@section('title', 'Stock Request Details')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <i class="ti-package me-2 text-primary"></i>Stock Request
                        #{{ str_pad($request->id, 6, '0', STR_PAD_LEFT) }}
                    </h2>
                    <div class="text-muted mt-1">Request details and status tracking</div>
                </div>
                <div class="col-auto">
                    <div class="btn-list">
                        <a href="{{ route('drug-stock-requests.index') }}" class="btn btn-secondary">
                            <i class="ti-arrow-left me-1"></i> Back to Requests
                        </a>
                        @if ($request->canBeApproved() && $isBoschmaAdmin)
                            <button type="button" class="btn btn-success" onclick="approveRequest({{ $request->id }})">
                                <i class="ti-check me-1"></i> Approve
                            </button>
                        @endif
                        @if ($request->canBeRejected() && $isBoschmaAdmin)
                            <button type="button" class="btn btn-danger" onclick="rejectRequest({{ $request->id }})">
                                <i class="ti-x me-1"></i> Reject
                            </button>
                        @endif
                        @if ($request->canBeDispensed() && $isBoschmaAdmin)
                            <a href="{{ route('drug-stock-requests.dispense-form', $request->id) }}"
                                class="btn btn-primary">
                                <i class="ti-package me-1"></i> Dispense Stock
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Request Details -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Request Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Request ID</label>
                                        <div class="fw-bold">#{{ str_pad($request->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Status</label>
                                        <div>{!! $request->status_badge !!}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Priority</label>
                                        <div>{!! $request->priority_badge !!}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Requested By</label>
                                        <div>{{ $request->requestedBy->name }}</div>
                                        <div class="text-muted">{{ $request->requestedBy->staffPosition->name }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Requested At</label>
                                        <div>{{ $request->requested_at->format('M j, Y g:i A') }}</div>
                                    </div>
                                    @if ($request->approved_at)
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Approved At</label>
                                            <div>{{ $request->approved_at->format('M j, Y g:i A') }}</div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Drug Information -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Drug Details</h3>
                        </div>
                        <div class="card-body">
                            @if ($request->drug_id)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Drug Name</label>
                                            <div class="fw-bold">{{ $request->drug->name }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Strength & Unit</label>
                                            <div>{{ $request->drug->strength }} {{ $request->drug->unit }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Dosage Form</label>
                                            <div>{{ $request->drug->dosage_form }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Quantity Requested</label>
                                            <div class="fw-bold fs-3">{{ $request->formatted_quantity }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Estimated Cost</label>
                                            <div class="fw-bold fs-3 text-primary">{{ $request->formatted_estimated_cost }}
                                            </div>
                                        </div>
                                        @php
                                            $storeAvailable = \App\Models\DrugStoreStock::getAvailableQuantity(
                                                $request->drug_id,
                                            );
                                        @endphp
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Store Availability</label>
                                            <div class="fw-bold fs-3">
                                                @if ($storeAvailable == 0)
                                                    <span class="text-danger">0 <small class="badge bg-danger">Out of
                                                            Stock</small></span>
                                                @elseif ($storeAvailable < $request->quantity_requested)
                                                    <span class="text-warning">{{ number_format($storeAvailable) }} <small
                                                            class="badge bg-warning">Insufficient</small></span>
                                                @else
                                                    <span class="text-success">{{ number_format($storeAvailable) }} <small
                                                            class="badge bg-success">Available</small></span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label class="form-label text-muted">Request Type</label>
                                    <div class="fw-bold text-primary fs-4">Bulk Request ({{ $request->items->count() }}
                                        items)</div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Drug</th>
                                                <th>Strength</th>
                                                <th>Quantity</th>
                                                <th>Store Available</th>
                                                <th>Cost</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($request->items as $item)
                                                @php
                                                    $itemAvailable = \App\Models\DrugStoreStock::getAvailableQuantity(
                                                        $item->drug_id,
                                                    );
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold">{{ $item->drug->name }}</div>
                                                        <div class="text-muted">{{ $item->drug->dosage_form }}</div>
                                                    </td>
                                                    <td>{{ $item->drug->strength }} {{ $item->drug->unit }}</td>
                                                    <td>{{ $item->quantity_requested }}</td>
                                                    <td>
                                                        @if ($itemAvailable == 0)
                                                            <span class="badge bg-danger">Out of Stock</span>
                                                        @elseif ($itemAvailable < $item->quantity_requested)
                                                            <span
                                                                class="text-warning fw-bold">{{ number_format($itemAvailable) }}</span>
                                                            <span class="badge bg-warning">Low</span>
                                                        @else
                                                            <span
                                                                class="text-success fw-bold">{{ number_format($itemAvailable) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->formatted_estimated_cost }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Reason and Notes -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Request Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label text-muted">Reason for Request</label>
                                <div class="border rounded p-3 bg-light">
                                    {{ $request->reason }}
                                </div>
                            </div>
                            @if ($request->notes)
                                <div class="mb-4">
                                    <label class="form-label text-muted">Additional Notes</label>
                                    <div class="border rounded p-3 bg-light">
                                        {{ $request->notes }}
                                    </div>
                                </div>
                            @endif
                            @if ($request->rejection_reason)
                                <div class="mb-4">
                                    <label class="form-label text-muted text-danger">Rejection Reason</label>
                                    <div class="border rounded p-3 bg-danger bg-opacity-10 text-danger">
                                        {{ $request->rejection_reason }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Stock Batches (if dispensed) -->
                    @if ($request->drugStocks->count() > 0)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Dispensed Stock Batches</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Batch Number</th>
                                                <th>Quantity</th>
                                                <th>Unit Cost</th>
                                                <th>Total Value</th>
                                                <th>Expiry Date</th>
                                                <th>Supplier</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($request->drugStocks as $stock)
                                                <tr>
                                                    <td>{{ $stock->batch_number }}</td>
                                                    <td>{{ $stock->formatted_quantity_received }}</td>
                                                    <td>{{ $stock->formatted_unit_cost }}</td>
                                                    <td>{{ $stock->formatted_total_value }}</td>
                                                    <td>
                                                        <span
                                                            class="{{ $stock->expiry_status['status'] == 'expired' ? 'text-danger' : ($stock->expiry_status['status'] == 'near-expiry' ? 'text-warning' : 'text-success') }}">
                                                            {{ $stock->expiry_date->format('M j, Y') }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $stock->supplier }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <!-- Facility Information -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Facility Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3" style="background-image: url(/images/facility-placeholder.png)">
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $request->facility->name }}</div>
                                    <div class="text-muted">{{ $request->facility->type }}</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-muted">LGA</div>
                                    <div>{{ $request->facility->lga }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Ward</div>
                                    <div>{{ $request->facility->ward }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Request Timeline</h3>
                        </div>
                        <div class="card-body">
                            <div class="timeline timeline-simple">
                                <div class="timeline-item">
                                    <div class="timeline-point timeline-point-primary"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-time">{{ $request->requested_at->diffForHumans() }}</div>
                                        <div class="timeline-title">Request Submitted</div>
                                        <div class="timeline-body text-muted">
                                            by {{ $request->requestedBy->name }}
                                        </div>
                                    </div>
                                </div>
                                @if ($request->approved_at)
                                    <div class="timeline-item">
                                        <div class="timeline-point timeline-point-success"></div>
                                        <div class="timeline-content">
                                            <div class="timeline-time">{{ $request->approved_at->diffForHumans() }}</div>
                                            <div class="timeline-title">Request Approved</div>
                                            <div class="timeline-body text-muted">
                                                @if ($request->approvedBy)
                                                    by {{ $request->approvedBy->name }}
                                                @else
                                                    by System Administrator
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($request->dispensed_at)
                                    <div class="timeline-item">
                                        <div class="timeline-point timeline-point-info"></div>
                                        <div class="timeline-content">
                                            <div class="timeline-time">{{ $request->dispensed_at->diffForHumans() }}</div>
                                            <div class="timeline-title">Stock Dispensed</div>
                                            <div class="timeline-body text-muted">
                                                @if ($request->dispensedBy)
                                                    by {{ $request->dispensedBy->name }}
                                                @else
                                                    by System Administrator
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    @if ($isBoschmaAdmin)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Actions</h3>
                            </div>
                            <div class="card-body">
                                @if ($request->canBeApproved())
                                    <button type="button" class="btn btn-success btn-block mb-2"
                                        onclick="approveRequest({{ $request->id }})">
                                        <i class="ti-check me-1"></i> Approve Request
                                    </button>
                                @endif
                                @if ($request->canBeRejected())
                                    <button type="button" class="btn btn-danger btn-block mb-2"
                                        onclick="rejectRequest({{ $request->id }})">
                                        <i class="ti-x me-1"></i> Reject Request
                                    </button>
                                @endif
                                @if ($request->canBeDispensed())
                                    <a href="{{ route('drug-stock-requests.dispense-form', $request->id) }}"
                                        class="btn btn-primary btn-block">
                                        <i class="ti-package me-1"></i> Dispense Stock
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('drug-stock-requests.approve', $request->id) }}" id="approveForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Stock Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to approve this stock request?</p>
                        <div class="mb-3">
                            <label class="form-label">Approval Notes (Optional)</label>
                            <textarea name="approval_notes" class="form-control" rows="3"
                                placeholder="Add any notes for this approval..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('drug-stock-requests.reject', $request->id) }}" id="rejectForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Stock Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to reject this stock request?</p>
                        <div class="mb-3">
                            <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="3" required
                                placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function approveRequest(id) {
            new bootstrap.Modal(document.getElementById('approveModal')).show();
        }

        function rejectRequest(id) {
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }
    </script>
@endpush
