@extends('layouts.app')

@section('title', 'Claims Analytics & Reports')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="page-title mb-1">Claims Analytics & Reports</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('claims.index') }}">Claims</a></li>
                                <li class="breadcrumb-item active">Analytics</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('claims.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Claims
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form method="GET" action="{{ route('claims.analytics') }}">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <label for="date_range" class="form-label">Date Range</label>
                                    <select name="date_range" id="date_range" class="form-select"
                                        onchange="this.form.submit()">
                                        <option value="7" {{ $dateRange == '7' ? 'selected' : '' }}>Last 7 days
                                        </option>
                                        <option value="30" {{ $dateRange == '30' ? 'selected' : '' }}>Last 30 days
                                        </option>
                                        <option value="90" {{ $dateRange == '90' ? 'selected' : '' }}>Last 90 days
                                        </option>
                                        <option value="365" {{ $dateRange == '365' ? 'selected' : '' }}>Last year
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Period</label>
                                    <div class="text-muted">
                                        {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Actions</label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="btn btn-outline-primary"
                                            onclick="generateReport('summary', 'excel')">
                                            <i class="fas fa-file-excel me-1"></i>Export Excel
                                        </button>
                                        <button type="button" class="btn btn-outline-info"
                                            onclick="generateReport('detailed', 'excel')">
                                            <i class="fas fa-file-export me-1"></i>Detailed Report
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overview Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Claims</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalClaims) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($pendingClaims) }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($approvedClaims) }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($rejectedClaims) }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Overview -->
        <div class="row mb-4">
            <div class="col-lg-4 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Financial Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="small text-gray-500">Total Claim Amount</div>
                            <div class="h5 text-gray-900">₦{{ number_format($totalAmount, 2) }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="small text-gray-500">Approved Amount</div>
                            <div class="h5 text-success">₦{{ number_format($approvedAmount, 2) }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="small text-gray-500">Paid Amount</div>
                            <div class="h5 text-info">₦{{ number_format($paidAmount, 2) }}</div>
                        </div>
                        <div class="mb-0">
                            <div class="small text-gray-500">Paid Claims</div>
                            <div class="h5 text-primary">{{ number_format($paidClaims) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-warning">Regional Officer Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="small text-gray-500">Pending RO Review</div>
                            <div class="h5 text-warning">{{ number_format($roPending) }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="small text-gray-500">RO Approved</div>
                            <div class="h5 text-success">{{ number_format($roApproved) }}</div>
                        </div>
                        <div class="mb-0">
                            <div class="small text-gray-500">RO Rejected</div>
                            <div class="h5 text-danger">{{ number_format($roRejected) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-info">E5 Authority Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="small text-gray-500">Pending E5 Review</div>
                            <div class="h5 text-info">{{ number_format($e5Pending) }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="small text-gray-500">E5 Approved</div>
                            <div class="h5 text-success">{{ number_format($e5Approved) }}</div>
                        </div>
                        <div class="mb-0">
                            <div class="small text-gray-500">E5 Rejected</div>
                            <div class="h5 text-danger">{{ number_format($e5Rejected) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Claims by Type</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="claimsByTypeChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Status Distribution</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="statusDistributionChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Section -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Claims by Healthcare Provider</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Provider</th>
                                        <th class="text-center">Claims</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($claimsByProvider as $provider)
                                        <tr>
                                            <td>{{ $provider->healthcare_provider }}</td>
                                            <td class="text-center">{{ $provider->count }}</td>
                                            <td class="text-end">₦{{ number_format($provider->total_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Top Beneficiaries</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Beneficiary</th>
                                        <th class="text-center">Claims</th>
                                        <th class="text-end">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topBeneficiaries as $beneficiary)
                                        <tr>
                                            <td>{{ $beneficiary->beneficiary_name }}</td>
                                            <td class="text-center">{{ $beneficiary->claim_count }}</td>
                                            <td class="text-end">₦{{ number_format($beneficiary->total_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trends -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary">Monthly Trends</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="text-center">Claims Count</th>
                                        <th class="text-end">Total Amount</th>
                                        <th class="text-end">Average Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($monthlyTrends as $trend)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $trend->month)->format('F Y') }}
                                            </td>
                                            <td class="text-center">{{ number_format($trend->count) }}</td>
                                            <td class="text-end">₦{{ number_format($trend->total_amount, 2) }}</td>
                                            <td class="text-end">
                                                ₦{{ number_format($trend->count > 0 ? $trend->total_amount / $trend->count : 0, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden form for report generation -->
    <form id="reportForm" method="POST" action="{{ route('claims.generate.report') }}" style="display: none;">
        @csrf
        <input type="hidden" name="report_type" id="reportType">
        <input type="hidden" name="format" id="reportFormat">
        <input type="hidden" name="date_range" value="{{ $dateRange }}">
    </form>
@endsection

@push('styles')
    <style>
        .border-left-primary {
            border-left: 4px solid #4e73df !important;
        }

        .border-left-success {
            border-left: 4px solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 4px solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 4px solid #f6c23e !important;
        }

        .border-left-danger {
            border-left: 4px solid #e74a3b !important;
        }

        .text-gray-300 {
            color: #dddfeb !important;
        }

        .text-gray-500 {
            color: #858796 !important;
        }

        .text-gray-800 {
            color: #5a5c69 !important;
        }

        .text-gray-900 {
            color: #3a3b45 !important;
        }

        .text-xs {
            font-size: 0.7rem;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Claims by Type Chart
            const claimsByTypeCtx = document.getElementById('claimsByTypeChart').getContext('2d');
            new Chart(claimsByTypeCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($claimsByType->pluck('claim_type')),
                    datasets: [{
                        data: @json($claimsByType->pluck('count')),
                        backgroundColor: [
                            '#4e73df',
                            '#1cc88a',
                            '#36b9cc',
                            '#f6c23e',
                            '#e74a3b'
                        ],
                        hoverBackgroundColor: [
                            '#2e59d9',
                            '#17a673',
                            '#2c9faf',
                            '#f4b619',
                            '#e02d1b'
                        ],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Status Distribution Chart
            const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected', 'Paid'],
                    datasets: [{
                        label: 'Claims',
                        data: [{{ $pendingClaims }}, {{ $approvedClaims }},
                            {{ $rejectedClaims }}, {{ $paidClaims }}
                        ],
                        backgroundColor: [
                            '#f6c23e',
                            '#1cc88a',
                            '#e74a3b',
                            '#36b9cc'
                        ],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });

        function generateReport(type, format) {
            $('#reportType').val(type);
            $('#reportFormat').val(format);
            $('#reportForm').submit();
        }
    </script>
@endpush
