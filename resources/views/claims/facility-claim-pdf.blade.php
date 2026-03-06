<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Facility Claim #{{ $claim->claim_number ?? $claim->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #000;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
        }

        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #f0f0f0;
            padding: 8px;
            font-weight: bold;
            font-size: 14px;
            border-left: 4px solid #007bff;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .info-grid {
            display: table;
            width: 100%;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 30%;
            padding: 5px;
        }

        .info-value {
            display: table-cell;
            width: 70%;
            padding: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-draft {
            background-color: #6c757d;
            color: white;
        }

        .status-submitted {
            background-color: #17a2b8;
            color: white;
        }

        .status-verified {
            background-color: #007bff;
            color: white;
        }

        .status-approved {
            background-color: #28a745;
            color: white;
        }

        .status-es_approved {
            background-color: #28a745;
            color: white;
        }

        .status-paid {
            background-color: #28a745;
            color: white;
        }

        .status-rejected {
            background-color: #dc3545;
            color: white;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }

        .page-break {
            page-break-after: always;
        }

        .timeline {
            margin: 20px 0;
        }

        .timeline-item {
            padding: 10px;
            border-left: 3px solid #ddd;
            margin-bottom: 10px;
        }

        .timeline-item.completed {
            border-left-color: #28a745;
        }

        .timeline-item.rejected {
            border-left-color: #dc3545;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ strtoupper(setting('system_name', 'Eliyita')) }} HEALTH INSURANCE</h1>
        <h2>Facility Claim Report</h2>
        <p>Claim #{{ $claim->claim_number ?? 'CLM-' . $claim->id }}</p>
        <p>Generated: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    <!-- Claim Overview -->
    <div class="section">
        <div class="section-title">Claim Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Claim Number:</div>
                <div class="info-value">{{ $claim->claim_number ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Facility:</div>
                <div class="info-value">{{ $claim->facility_name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Claim Type:</div>
                <div class="info-value">{{ ucfirst($claim->claim_type ?? 'N/A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Service Date:</div>
                <div class="info-value">
                    {{ $claim->service_date ? \Carbon\Carbon::parse($claim->service_date)->format('d M Y') : 'N/A' }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Amount:</div>
                <div class="info-value">₦{{ number_format($claim->total_amount ?? 0, 2) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $claim->status }}">
                        {{ ucfirst(str_replace('_', ' ', $claim->status ?? 'draft')) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Information -->
    <div class="section">
        <div class="section-title">Patient Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Patient Name:</div>
                <div class="info-value">{{ $claim->patient_name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">File No.:</div>
                <div class="info-value">{{ $claim->boschma_no ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">NIN:</div>
                <div class="info-value">{{ $claim->nin ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Gender:</div>
                <div class="info-value">{{ $claim->gender ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value">{{ $claim->phone_number ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="section">
        <div class="section-title">Cost Breakdown</div>
        <table>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount (₦)</th>
            </tr>
            <tr>
                <td>Consultation</td>
                <td style="text-align: right;">{{ number_format($claim->consultation_amount ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td>Pharmacy</td>
                <td style="text-align: right;">{{ number_format($claim->pharmacy_amount ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td>Laboratory</td>
                <td style="text-align: right;">{{ number_format($claim->laboratory_amount ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td>Services</td>
                <td style="text-align: right;">{{ number_format($claim->services_amount ?? 0, 2) }}</td>
            </tr>
            <tr style="font-weight: bold; background-color: #f8f9fa;">
                <td>Total Amount</td>
                <td style="text-align: right;">{{ number_format($claim->total_amount ?? 0, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Medications -->
    @if (count($medications) > 0)
        <div class="section">
            <div class="section-title">Medications</div>
            <table>
                <thead>
                    <tr>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Quantity</th>
                        <th>Duration</th>
                        <th style="text-align: right;">Cost (₦)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medications as $med)
                        <tr>
                            <td>{{ $med['name'] }}</td>
                            <td>{{ $med['dosage'] }}</td>
                            <td>{{ $med['quantity'] }}</td>
                            <td>{{ $med['duration'] }} days</td>
                            <td style="text-align: right;">{{ number_format($med['cost'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Laboratory Tests -->
    @if (count($laboratoryTests) > 0)
        <div class="section">
            <div class="section-title">Laboratory Tests</div>
            <table>
                <thead>
                    <tr>
                        <th>Test Name</th>
                        <th>Status</th>
                        <th style="text-align: right;">Cost (₦)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laboratoryTests as $test)
                        <tr>
                            <td>{{ $test['name'] }}</td>
                            <td>{{ ucfirst($test['status']) }}</td>
                            <td style="text-align: right;">{{ number_format($test['price'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Services -->
    @if (count($services) > 0)
        <div class="section">
            <div class="section-title">Rendered Services</div>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th style="text-align: right;">Cost (₦)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td>{{ $service['name'] }}</td>
                            <td>{{ $service['category'] }}</td>
                            <td>{{ ucfirst($service['status']) }}</td>
                            <td style="text-align: right;">{{ number_format($service['price'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Page Break -->
    <div class="page-break"></div>

    <!-- Approval Workflow Timeline -->
    <div class="section">
        <div class="section-title">Approval Workflow Timeline</div>
        <div class="timeline">
            <!-- Submission -->
            <div class="timeline-item completed">
                <strong>Claim Submitted</strong><br>
                <small>{{ $claim->created_at ? \Carbon\Carbon::parse($claim->created_at)->format('d M Y H:i') : 'N/A' }}</small>
            </div>

            <!-- Verifier -->
            <div
                class="timeline-item {{ ($claim->verifier_status ?? 'pending') === 'approved' ? 'completed' : (($claim->verifier_status ?? 'pending') === 'rejected' ? 'rejected' : '') }}">
                <strong>Verifier Review</strong><br>
                <span class="status-badge status-{{ $claim->verifier_status ?? 'pending' }}">
                    {{ ucfirst($claim->verifier_status ?? 'Pending') }}
                </span><br>
                <small>{{ $claim->verifier_updated_at ?? null ? \Carbon\Carbon::parse($claim->verifier_updated_at)->format('d M Y H:i') : 'Not yet verified' }}</small>
            </div>

            <!-- Approver -->
            <div
                class="timeline-item {{ ($claim->approver_status ?? 'pending') === 'approved' ? 'completed' : (($claim->approver_status ?? 'pending') === 'rejected' ? 'rejected' : '') }}">
                <strong>Approver Review</strong><br>
                <span class="status-badge status-{{ $claim->approver_status ?? 'pending' }}">
                    {{ ucfirst($claim->approver_status ?? 'Pending') }}
                </span><br>
                <small>{{ $claim->approver_updated_at ?? null ? \Carbon\Carbon::parse($claim->approver_updated_at)->format('d M Y H:i') : 'Not yet reviewed' }}</small>
            </div>

            <!-- ES -->
            <div
                class="timeline-item {{ ($claim->es_status ?? 'pending') === 'approved' ? 'completed' : (($claim->es_status ?? 'pending') === 'rejected' ? 'rejected' : '') }}">
                <strong>Executive Secretary Approval</strong><br>
                <span class="status-badge status-{{ $claim->es_status ?? 'pending' }}">
                    {{ ucfirst($claim->es_status ?? 'Pending') }}
                </span><br>
                <small>{{ $claim->es_updated_at ?? null ? \Carbon\Carbon::parse($claim->es_updated_at)->format('d M Y H:i') : 'Not yet reviewed' }}</small>
            </div>

            <!-- Finance -->
            <div
                class="timeline-item {{ ($claim->finance_status ?? 'pending') === 'paid' ? 'completed' : (($claim->finance_status ?? 'pending') === 'rejected' ? 'rejected' : '') }}">
                <strong>Finance Payment</strong><br>
                <span class="status-badge status-{{ $claim->finance_status ?? 'pending' }}">
                    {{ ucfirst($claim->finance_status ?? 'Pending') }}
                </span><br>
                <small>{{ $claim->finance_updated_at ?? null ? \Carbon\Carbon::parse($claim->finance_updated_at)->format('d M Y H:i') : 'Not yet processed' }}</small>
            </div>
        </div>
    </div>

    @if ($claim->rejection_reason)
        <div class="section">
            <div class="section-title" style="border-left-color: #dc3545;">Rejection Details</div>
            <p style="color: #dc3545;"><strong>Reason:</strong> {{ $claim->rejection_reason }}</p>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>{{ setting('system_name', 'Eliyita') }} Health Insurance - Facility Claim Report | Generated
            {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
        <p>This is a system-generated document</p>
    </div>
</body>

</html>
