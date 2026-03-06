@extends('layouts.app')

@section('title', 'Dispense Stock Request')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <i class="ti-package me-2 text-primary"></i>Dispense Stock Request
                    </h2>
                    <div class="text-muted mt-1">Create batch records and dispense approved stock</div>
                </div>
                <div class="col-auto">
                    <a href="{{ route('drug-stock-requests.show', $stockRequest->id) }}" class="btn btn-secondary">
                        <i class="ti-arrow-left me-1"></i> Back to Request
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Stock Dispensing Form</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('drug-stock-requests.dispense', $stockRequest->id) }}">
                                @csrf

                                <!-- Request Summary -->
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="ti-info-circle fs-2"></i>
                                        </div>
                                        <div>
                                            <strong>Request Summary:</strong><br>
                                            Request #{{ str_pad($stockRequest->id, 6, '0', STR_PAD_LEFT) }} -
                                            @if ($stockRequest->drug_id && $stockRequest->drug)
                                                {{ $stockRequest->drug->name }} ({{ $stockRequest->drug->strength }}
                                                {{ $stockRequest->drug->unit }})
                                            @else
                                                <span class="fw-bold text-primary">Bulk Request</span>
                                                ({{ $stockRequest->items->count() }} items)
                                            @endif
                                            <br>
                                            Quantity: {{ $stockRequest->formatted_quantity }} -
                                            Estimated Cost: {{ $stockRequest->formatted_estimated_cost }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Drug Items for Bulk Requests -->
                                @if (!$stockRequest->drug_id)
                                    <div class="mb-4">
                                        <h5 class="mb-3">Drug Items to Dispense</h5>
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>Drug</th>
                                                        <th>Strength</th>
                                                        <th>Quantity Requested</th>
                                                        <th>Store Availability</th>
                                                        <th>Priority</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($stockRequest->items as $index => $item)
                                                        @php
                                                            $itemAvailable = \App\Models\DrugStoreStock::getAvailableQuantity(
                                                                $item->drug_id,
                                                            );
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $item->drug->name }}</td>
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
                                                                    <span
                                                                        class="badge bg-success-lt text-success">Available</span>
                                                                @endif
                                                            </td>
                                                            <td>{!! $item->priority_badge !!}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-sm btn-primary"
                                                                    data-item-index="{{ $index }}"
                                                                    onclick="showBatchForm({{ $index }}, '{{ addslashes($item->drug->name) }}', {{ $item->quantity_requested }}, '{{ $item->id }}', {{ $item->estimated_cost ? $item->estimated_cost / $item->quantity_requested : 0 }})">
                                                                    <i class="ti-plus me-1"></i>Add Batches
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Single Drug Dispensing Form -->
                                @if ($stockRequest->drug_id)
                                    <div class="mb-4">
                                        <h5 class="mb-3">Batch Information for {{ $stockRequest->drug->name }}</h5>
                                        <div id="batches-container">
                                            <div class="batch-item mb-3 p-3 border rounded" data-batch-index="0">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0">Batch 1</h6>
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="removeBatch(0)" style="display:none;">
                                                        <i class="ti-x"></i> Remove
                                                    </button>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Batch Number <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" name="batches[0][batch_number]"
                                                                class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Expiry Date <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="date" name="batches[0][expiry_date]"
                                                                class="form-control"
                                                                value="{{ date('Y-m-d', strtotime('+2 years')) }}"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Quantity <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="number" name="batches[0][quantity_received]"
                                                                class="form-control batch-quantity" required min="1"
                                                                onchange="updateTotalQuantity()">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Unit Cost (₦) <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="number" name="batches[0][unit_cost]"
                                                                class="form-control" required min="0" step="0.01"
                                                                value="{{ $stockRequest->estimated_cost ? $stockRequest->estimated_cost / $stockRequest->quantity_requested : 0 }}">
                                                            <small class="text-muted">Requested:
                                                                ₦{{ number_format($stockRequest->estimated_cost ? $stockRequest->estimated_cost / $stockRequest->quantity_requested : 0, 2) }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Supplier <span
                                                                    class="text-danger">*</span></label>
                                                            <input type="text" name="batches[0][supplier]"
                                                                class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Notes</label>
                                                            <textarea name="batches[0][notes]" class="form-control" rows="2" placeholder="Batch notes..."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <button type="button" class="btn btn-outline-primary" onclick="addBatch()">
                                                <i class="ti-plus me-1"></i>Add Another Batch
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                <!-- Quantity Summary -->
                                <div class="alert alert-secondary mb-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Total Requested Quantity:</strong>
                                            {{ $stockRequest->quantity_requested }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Total Dispensed Quantity:</strong> <span id="total-dispensed">0</span>
                                        </div>
                                    </div>
                                    @if ($stockRequest->quantity_requested != 0)
                                        <div class="progress mt-2" style="height: 8px;">
                                            <div id="quantity-progress" class="progress-bar bg-success"
                                                style="width: 0%"></div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Submit Buttons -->
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('drug-stock-requests.show', $stockRequest->id) }}"
                                        class="btn btn-secondary">
                                        <i class="ti-arrow-left me-1"></i> Cancel
                                    </a>
                                    <button type="button" class="btn btn-primary" onclick="submitDispenseForm()">
                                        <i class="ti-package me-1"></i> Dispense Stock
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Dispensing Guidelines -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Dispensing Guidelines</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h5 class="text-primary">📋 Batch Requirements</h5>
                                <ul class="mb-0">
                                    <li>Each batch must have a unique batch number</li>
                                    <li>Expiry date must be in the future</li>
                                    <li>Total quantity must match requested amount</li>
                                    <li>Unit cost should be accurate for accounting</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 class="text-warning">⚠️ Important Notes</h5>
                                <ul class="mb-0">
                                    <li>Check expiry dates before dispensing</li>
                                    <li>Verify supplier information</li>
                                    <li>Document any special conditions</li>
                                    <li>Ensure proper storage conditions</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h5 class="text-info">💡 Best Practices</h5>
                                <ul class="mb-0">
                                    <li>Use FIFO (First In, First Out) principle</li>
                                    <li>Group similar expiry dates together</li>
                                    <li>Keep batch records organized</li>
                                    <li>Document quality checks</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Request Batch Modal -->
    <div class="modal fade" id="batchModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Batches for <span id="modal-drug-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="modal-item-index" value="">
                    <input type="hidden" id="modal-item-id" value="">
                    <input type="hidden" id="modal-requested-quantity" value="">
                    <input type="hidden" id="modal-requested-unit-cost" value="">

                    <div class="alert alert-info">
                        <strong>Requested Quantity:</strong> <span id="modal-requested-quantity-display"></span><br>
                        <strong>Requested Unit Cost:</strong> ₦<span id="modal-requested-unit-cost-display"></span>
                    </div>

                    <div id="modal-batches-container">
                        <!-- Initial batch form will be added here -->
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-primary" onclick="addModalBatch()">
                            <i class="ti-plus me-1"></i>Add Another Batch
                        </button>
                    </div>

                    <div class="alert alert-secondary mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total Requested:</strong> <span id="modal-total-requested">0</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Total Dispensed:</strong> <span id="modal-total-dispensed">0</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveBatchesForItem()">Save Batches</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let batchCount = 1;
        let modalBatchCount = 0;
        const requestedQuantity = {{ $stockRequest->quantity_requested }};
        const isBulkRequest = {{ !$stockRequest->drug_id ? 'true' : 'false' }};
        const drugItems = @json($stockRequest->items ?? []);
        let itemBatches = {};

        function addBatch() {
            const container = document.getElementById('batches-container');
            const batchHtml = `
                <div class="batch-item mb-3 p-3 border rounded" data-batch-index="${batchCount}">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Batch ${batchCount + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeBatch(${batchCount})">
                            <i class="ti-x"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Batch Number <span class="text-danger">*</span></label>
                                <input type="text" name="batches[${batchCount}][batch_number]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                <input type="date" name="batches[${batchCount}][expiry_date]" class="form-control" value="{{ date('Y-m-d', strtotime('+2 years')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="batches[${batchCount}][quantity_received]" class="form-control batch-quantity" required min="1" onchange="updateTotalQuantity()">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Unit Cost (₦) <span class="text-danger">*</span></label>
                                <input type="number" name="batches[${batchCount}][unit_cost]" class="form-control" required min="0" step="0.01" value="{{ $stockRequest->estimated_cost && $stockRequest->quantity_requested ? round($stockRequest->estimated_cost / $stockRequest->quantity_requested, 2) : '' }}">
                                <small class="text-muted">Requested: ₦{{ $stockRequest->estimated_cost && $stockRequest->quantity_requested ? number_format($stockRequest->estimated_cost / $stockRequest->quantity_requested, 2) : '0.00' }}</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Supplier <span class="text-danger">*</span></label>
                                <input type="text" name="batches[${batchCount}][supplier]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea name="batches[${batchCount}][notes]" class="form-control" rows="2" placeholder="Batch notes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', batchHtml);

            // Set the unit cost default value for single drug requests
            @if ($stockRequest->drug_id && $stockRequest->estimated_cost)
                const defaultUnitCost = {{ $stockRequest->estimated_cost / $stockRequest->quantity_requested }};
                const unitCostInput = document.querySelector(
                    `[data-batch-index="${batchCount}"] input[name="batches[${batchCount}][unit_cost]"]`);
                if (unitCostInput) {
                    unitCostInput.value = defaultUnitCost;
                }
                // Also set the requested unit cost display
                const costDisplay = document.getElementById(`requested-unit-cost-${batchCount}`);
                if (costDisplay) {
                    costDisplay.textContent = defaultUnitCost.toFixed(2);
                }
            @endif

            batchCount++;
        }

        function removeBatch(index) {
            const batchItem = document.querySelector(`[data-batch-index="${index}"]`);
            if (batchItem) {
                batchItem.remove();
                updateTotalQuantity();
            }
        }

        function updateTotalQuantity() {
            const quantities = document.querySelectorAll('.batch-quantity');
            let total = 0;
            quantities.forEach(input => {
                total += parseInt(input.value) || 0;
            });

            document.getElementById('total-dispensed').textContent = total;

            if (requestedQuantity > 0) {
                const percentage = Math.min((total / requestedQuantity) * 100, 100);
                document.getElementById('quantity-progress').style.width = percentage + '%';
            }
        }

        function showBatchForm(itemIndex, drugName, requestedQty, itemId, estimatedUnitCost) {
            document.getElementById('modal-drug-name').textContent = drugName;
            document.getElementById('modal-item-index').value = itemIndex;
            document.getElementById('modal-item-id').value = itemId;
            document.getElementById('modal-requested-quantity').value = requestedQty;
            document.getElementById('modal-requested-quantity-display').textContent = requestedQty;
            document.getElementById('modal-requested-unit-cost').value = estimatedUnitCost;
            document.getElementById('modal-requested-unit-cost-display').textContent = parseFloat(estimatedUnitCost)
                .toFixed(2);
            document.getElementById('modal-total-requested').textContent = requestedQty;

            // Clear and reset modal batches
            modalBatchCount = 0;
            document.getElementById('modal-batches-container').innerHTML = '';
            addModalBatch();

            // Load existing batches if any
            if (itemBatches[itemIndex]) {
                itemBatches[itemIndex].forEach((batch, index) => {
                    if (index > 0) addModalBatch();
                    // Fill in existing batch data
                    const batchElements = document.querySelectorAll(`[data-modal-batch-index="${index}"] input`);
                    // Implementation for loading existing batches would go here
                });
            }

            updateModalTotal();

            const modal = new bootstrap.Modal(document.getElementById('batchModal'));
            modal.show();
        }

        function addModalBatch() {
            const container = document.getElementById('modal-batches-container');
            const batchHtml = `
                <div class="batch-item mb-3 p-3 border rounded" data-modal-batch-index="${modalBatchCount}">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Batch ${modalBatchCount + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeModalBatch(${modalBatchCount})" ${modalBatchCount === 0 ? 'style="display:none;"' : ''}>
                            <i class="ti-x"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Batch Number <span class="text-danger">*</span></label>
                                <input type="text" id="modal_batch_${modalBatchCount}_number" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Expiry Date <span class="text-danger">*</span></label>
                                <input type="date" id="modal_batch_${modalBatchCount}_expiry" class="form-control" value="{{ date('Y-m-d', strtotime('+2 years')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" id="modal_batch_${modalBatchCount}_quantity" class="form-control modal-batch-quantity" required min="1" onchange="updateModalTotal()">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Unit Cost (₦) <span class="text-danger">*</span></label>
                                <input type="number" id="modal_batch_${modalBatchCount}_cost" class="form-control" required min="0" step="0.01" value="">
                                <small class="text-muted">Requested: ₦<span id="modal-requested-unit-cost-display-${modalBatchCount}"></span></small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Supplier <span class="text-danger">*</span></label>
                                <input type="text" id="modal_batch_${modalBatchCount}_supplier" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea id="modal_batch_${modalBatchCount}_notes" class="form-control" rows="2" placeholder="Batch notes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', batchHtml);

            // Set the requested unit cost display and input value
            const requestedCost = document.getElementById('modal-requested-unit-cost').value;
            if (requestedCost) {
                const costDisplay = document.getElementById(`modal-requested-unit-cost-display-${modalBatchCount}`);
                const costInput = document.getElementById(`modal_batch_${modalBatchCount}_cost`);
                if (costDisplay) {
                    costDisplay.textContent = parseFloat(requestedCost).toFixed(2);
                }
                if (costInput) {
                    costInput.value = parseFloat(requestedCost).toFixed(2);
                }
            }

            modalBatchCount++;
        }

        function removeModalBatch(index) {
            const batchItem = document.querySelector(`[data-modal-batch-index="${index}"]`);
            if (batchItem && modalBatchCount > 1) {
                batchItem.remove();
                modalBatchCount--;
                updateModalTotal();
            }
        }

        function updateModalTotal() {
            const quantities = document.querySelectorAll('.modal-batch-quantity');
            let total = 0;
            quantities.forEach(input => {
                total += parseInt(input.value) || 0;
            });

            document.getElementById('modal-total-dispensed').textContent = total;
        }

        function saveBatchesForItem() {
            console.log('=== SAVING BATCHES FOR ITEM ===');
            const itemIndex = parseInt(document.getElementById('modal-item-index').value);
            const itemId = document.getElementById('modal-item-id').value;
            const batches = [];

            console.log('Item Index:', itemIndex, 'Item ID:', itemId, 'Modal Batch Count:', modalBatchCount);

            for (let i = 0; i < modalBatchCount; i++) {
                const batchNumberEl = document.getElementById(`modal_batch_${i}_number`);
                const expiryDateEl = document.getElementById(`modal_batch_${i}_expiry`);
                const quantityEl = document.getElementById(`modal_batch_${i}_quantity`);
                const unitCostEl = document.getElementById(`modal_batch_${i}_cost`);
                const supplierEl = document.getElementById(`modal_batch_${i}_supplier`);
                const notesEl = document.getElementById(`modal_batch_${i}_notes`);

                if (!batchNumberEl || !expiryDateEl || !quantityEl || !unitCostEl || !supplierEl) {
                    console.error(`Missing batch ${i} elements`);
                    continue;
                }

                const batchNumber = batchNumberEl.value;
                const expiryDate = expiryDateEl.value;
                const quantity = quantityEl.value;
                const unitCost = unitCostEl.value;
                const supplier = supplierEl.value;
                const notes = notesEl ? notesEl.value : '';

                if (batchNumber && expiryDate && quantity && unitCost && supplier) {
                    batches.push({
                        batch_number: batchNumber,
                        expiry_date: expiryDate,
                        quantity_received: quantity,
                        unit_cost: unitCost,
                        supplier: supplier,
                        notes: notes,
                        item_id: itemId
                    });
                    console.log(`Added batch ${i}:`, batches[batches.length - 1]);
                } else {
                    console.warn(`Incomplete batch ${i} data`);
                }
            }

            if (batches.length === 0) {
                alert('Please add at least one complete batch');
                return;
            }

            itemBatches[itemIndex] = batches;
            console.log('Saved batches for item', itemIndex, ':', batches);
            console.log('Current itemBatches object:', itemBatches);

            // Update the button - use data attribute selector for reliability
            const button = document.querySelector(`button[data-item-index="${itemIndex}"]`);
            if (button) {
                const totalQuantity = batches.reduce((sum, batch) => sum + parseInt(batch.quantity_received), 0);
                button.innerHTML = `<i class="ti-check me-1"></i>${batches.length} Batches (${totalQuantity} units)`;
                button.className = 'btn btn-sm btn-success';
                console.log('Updated button for item', itemIndex);
            } else {
                console.error('Could not find button for item', itemIndex);
            }

            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('batchModal'));
            if (modal) {
                modal.hide();
            }
        }


        function submitDispenseForm() {
            console.log('=== AJAX FORM SUBMISSION STARTED ===');

            if (!validateForm()) {
                console.log('Validation failed, not submitting');
                return false;
            }

            // Create form data for AJAX submission
            const form = document.querySelector('form');
            const formData = new FormData(form);

            // Add batch data from itemBatches object
            let batchCounter = 0;
            Object.keys(itemBatches).sort((a, b) => parseInt(a) - parseInt(b)).forEach(itemIndex => {
                console.log(`Adding batches for item ${itemIndex} to form data`);
                itemBatches[itemIndex].forEach((batch, batchIndex) => {
                    console.log(`Adding batch ${batchIndex}:`, batch);
                    Object.keys(batch).forEach(key => {
                        formData.append(`batches[${batchCounter}][${key}]`, batch[key]);
                        console.log(
                            `Added to form data: batches[${batchCounter}][${key}] = ${batch[key]}`
                        );
                    });
                    batchCounter++;
                });
            });

            console.log('Total batches added to form data:', batchCounter);

            // Show loading state
            const submitButton = document.querySelector('button[onclick="submitDispenseForm()"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ti-loader me-1"></i> Processing...';
            submitButton.disabled = true;

            // Submit via AJAX - explicitly use dispense route
            const formAction = "{{ route('drug-stock-requests.dispense', $stockRequest->id) }}";
            const formMethod = 'POST';

            console.log('Submitting to:', formAction, 'Method:', formMethod);

            fetch(formAction, {
                    method: formMethod,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (response.ok) {
                        return response.json();
                    } else {
                        return response.json().then(data => {
                            if (data.errors) {
                                const errorMessages = Object.values(data.errors).flat();
                                throw new Error('Validation failed: ' + errorMessages.join(', '));
                            }
                            throw new Error(data.message || `HTTP ${response.status}: ${response.statusText}`);
                        }).catch(e => {
                            if (e instanceof SyntaxError) {
                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                            }
                            throw e;
                        });
                    }
                })
                .then(data => {
                    console.log('Success response:', data);
                    if (data.success) {
                        // Show success message and redirect
                        alert('Stock dispensed successfully!');
                        window.location.href = data.redirect ||
                            "{{ route('drug-stock-requests.show', $stockRequest->id) }}";
                    } else {
                        throw new Error(data.message || 'Dispensing failed');
                    }
                })
                .catch(error => {
                    console.error('Submission error:', error);
                    alert('Error: ' + error.message);

                    // Restore button state
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                });

            return false;
        }

        function validateForm() {
            console.log('=== FORM VALIDATION STARTED ===');
            console.log('isBulkRequest:', isBulkRequest);
            console.log('itemBatches:', itemBatches);
            console.log('drugItems:', drugItems);

            if (isBulkRequest) {
                // Check if all items have batches
                const itemBatchesCount = Object.keys(itemBatches).length;
                const drugItemsCount = drugItems.length;

                console.log('itemBatches count:', itemBatchesCount, 'drugItems count:', drugItemsCount);

                if (itemBatchesCount !== drugItemsCount) {
                    console.error('Missing batches - itemBatches keys:', Object.keys(itemBatches), 'drugItems length:',
                        drugItemsCount);
                    alert(
                        `Please add batches for all ${drugItemsCount} drug items. You have only added batches for ${itemBatchesCount} item(s).`
                    );
                    return false;
                }

                // Check if total quantities match for each item
                let totalRequested = 0;
                let totalDispensed = 0;
                let allItemsValid = true;

                drugItems.forEach((item, index) => {
                    const requestedQty = parseInt(item.quantity_requested);
                    totalRequested += requestedQty;

                    if (itemBatches[index]) {
                        let itemDispensed = 0;
                        itemBatches[index].forEach(batch => {
                            itemDispensed += parseInt(batch.quantity_received);
                        });
                        totalDispensed += itemDispensed;

                        console.log(
                            `Item ${index} (${item.drug.name}): requested=${requestedQty}, dispensed=${itemDispensed}`
                        );

                        if (itemDispensed !== requestedQty) {
                            alert(
                                `Quantity mismatch for ${item.drug.name}: requested ${requestedQty}, dispensed ${itemDispensed}`
                            );
                            allItemsValid = false;
                        }
                    } else {
                        console.error(`No batches found for item ${index}`);
                        allItemsValid = false;
                    }
                });

                if (!allItemsValid) {
                    return false;
                }

                console.log('Total requested:', totalRequested, 'Total dispensed:', totalDispensed);

                // Remove any existing hidden batch inputs to avoid duplicates
                const form = document.querySelector('form');
                const existingHiddenInputs = form.querySelectorAll('input[name^="batches["]');
                console.log('Removing', existingHiddenInputs.length, 'existing hidden inputs');
                existingHiddenInputs.forEach(input => input.remove());

                // Add hidden inputs for form submission
                console.log('Adding hidden inputs for batches...');

                let batchCounter = 0;
                Object.keys(itemBatches).sort((a, b) => parseInt(a) - parseInt(b)).forEach(itemIndex => {
                    console.log(`Processing item ${itemIndex} with ${itemBatches[itemIndex].length} batches`);
                    itemBatches[itemIndex].forEach((batch, batchIndex) => {
                        console.log(`Creating input for batch ${batchIndex}:`, batch);
                        Object.keys(batch).forEach(key => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = `batches[${batchCounter}][${key}]`;
                            input.value = batch[key];
                            input.className = 'batch-hidden-input';
                            form.appendChild(input);
                            console.log(`Added hidden input: ${input.name} = ${input.value}`);
                        });
                        batchCounter++;
                    });
                });

                console.log('Total hidden batch inputs created:', batchCounter);

            } else {
                // Single drug validation
                const totalDispensed = parseInt(document.getElementById('total-dispensed').textContent);
                console.log('Single drug validation - dispensed:', totalDispensed, 'requested:', requestedQuantity);
                if (totalDispensed !== requestedQuantity) {
                    alert(
                        `Total dispensed quantity (${totalDispensed}) must match requested quantity (${requestedQuantity})`
                    );
                    return false;
                }
            }

            console.log('=== FORM VALIDATION PASSED ===');
            return true;
        }

        // Initialize on page load
        // Set minimum date to today for expiry dates
        document.addEventListener('DOMContentLoaded', function() {
            console.log('=== PAGE LOADED ===');
            console.log('isBulkRequest:', isBulkRequest);

            // Set requested unit cost for initial batch forms
            @if (!$stockRequest->drug_id)
                @foreach ($stockRequest->items as $index => $item)
                    if (document.getElementById('requested-unit-cost-{{ $index }}')) {
                        const unitCost =
                            {{ $item->estimated_cost ? $item->estimated_cost / $item->quantity_requested : 0 }};
                        document.getElementById('requested-unit-cost-{{ $index }}').textContent = unitCost
                            .toFixed(2);
                    }
                @endforeach
            @endif
            console.log('drugItems:', drugItems);
            console.log('requestedQuantity:', requestedQuantity);

            // Test that JavaScript is working
            // alert('JavaScript loaded successfully! Bulk request: ' + isBulkRequest + ', Drug items: ' + drugItems
            //     .length);

            const dateInputs = document.querySelectorAll('input[type="date"]');
            const today = new Date().toISOString().split('T')[0];

            dateInputs.forEach(input => {
                input.setAttribute('min', today);
            });

            // Initialize quantity check
            updateTotalQuantity();
        });
    </script>
@endpush
