<div class="container-fluid pt-3 pb-5">
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header">
                <div class="header-content">
                    <div class="header-left">
                        <div class="logo-circle">
                            <img src="{{ setting('logo') ? asset('storage/' . setting('logo')) : asset('assets/img/brand/logo.png') }}" alt="{{ setting('system_name', 'Eliyita') }}"
                                onerror="this.src='{{ setting('favicon') ? asset('storage/' . setting('favicon')) : asset('assets/img/brand/favicon.png') }}'">
                        </div>
                        <div class="header-text">
                            <h2 class="mb-1">{{ setting('system_name', 'Eliyita') }} Dashboard</h2>
                            <p class="text-white-75 mb-0">
                                <i class="fe fe-calendar me-2"></i>{{ date('l, F d, Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="header-right">
                        <div class="admin-info">
                            <span class="admin-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <span class="admin-role">System Administrator</span>
                        </div>
                    </div>
                </div>
                <div class="header-pattern"></div>
            </div>
        </div>
    </div>

    <!-- Primary Stats -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon"><i class="fe fe-users"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Total Patients</span>
                    <h3 class="stat-number">{{ number_format($totalPatients ?? 0) }}</h3>
                    <span class="stat-trend up"><i class="fe fe-user-plus"></i> {{ number_format($newPatientsThisMonth ?? 0) }} this month</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-success">
                <div class="stat-icon"><i class="fe fe-activity"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Total Encounters</span>
                    <h3 class="stat-number">{{ number_format($totalEncounters ?? 0) }}</h3>
                    <span class="stat-trend up"><i class="fe fe-trending-up"></i> {{ number_format($monthlyEncounters ?? 0) }} this month</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon"><i class="fe fe-home"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Facilities</span>
                    <h3 class="stat-number">{{ number_format($totalFacilities ?? 0) }}</h3>
                    <span class="stat-trend neutral"><i class="fe fe-check-circle"></i> {{ number_format($activeFacilities ?? 0) }} active</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-info">
                <div class="stat-icon"><i class="fe fe-clipboard"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Today's Encounters</span>
                    <h3 class="stat-number">{{ number_format($todayEncounters ?? 0) }}</h3>
                    <span class="stat-trend {{ ($activeEncounters ?? 0) > 0 ? 'up' : 'neutral' }}"><i class="fe fe-zap"></i> {{ number_format($activeEncounters ?? 0) }} active</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-secondary">
                <div class="stat-icon"><i class="fe fe-user"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Male Patients</span>
                    <h3 class="stat-number">{{ number_format($malePatients ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon"><i class="fe fe-user"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Female Patients</span>
                    <h3 class="stat-number">{{ number_format($femalePatients ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-success">
                <div class="stat-icon"><i class="fe fe-check-circle"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Completed</span>
                    <h3 class="stat-number">{{ number_format($completedEncounters ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-card-info">
                <div class="stat-icon"><i class="fe fe-package"></i></div>
                <div class="stat-content">
                    <span class="stat-label">Drug Catalog</span>
                    <h3 class="stat-number">{{ number_format($totalDrugs ?? 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('patients.index') }}" class="action-card action-card-primary">
                <div class="action-icon"><i class="fe fe-users"></i></div>
                <div class="action-content">
                    <h5>Patients</h5>
                    <p>View & manage patient records</p>
                </div>
                <i class="fe fe-arrow-right action-arrow"></i>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('facilities.index') }}" class="action-card action-card-success">
                <div class="action-icon"><i class="fe fe-home"></i></div>
                <div class="action-content">
                    <h5>Facilities</h5>
                    <p>Manage healthcare facilities</p>
                </div>
                <i class="fe fe-arrow-right action-arrow"></i>
            </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('reports.index') }}" class="action-card action-card-info">
                <div class="action-icon"><i class="fe fe-bar-chart-2"></i></div>
                <div class="action-content">
                    <h5>Reports</h5>
                    <p>Generate system reports</p>
                </div>
                <i class="fe fe-arrow-right action-arrow"></i>
            </a>
        </div>
    </div>

    <!-- Encounter Status Breakdown & Recent Patients -->
    <div class="row g-4 mb-4">
        <!-- Encounter Status -->
        <div class="col-lg-5">
            <div class="timeline-card h-100">
                <div class="timeline-header">
                    <h5 class="mb-0"><i class="fe fe-pie-chart me-2"></i>Encounter Status</h5>
                </div>
                <div class="timeline-body">
                    @php
                        $statusColors = [
                            'Registered' => '#3b82f6',
                            'Triaged' => '#f59e0b',
                            'In Consultation' => '#8b5cf6',
                            'Awaiting Lab' => '#06b6d4',
                            'Awaiting Pharmacy' => '#f97316',
                            'Completed' => '#10b981',
                            'Cancelled' => '#ef4444',
                        ];
                    @endphp
                    @forelse($encountersByStatus ?? [] as $status => $count)
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:12px;height:12px;border-radius:3px;background:{{ $statusColors[$status] ?? '#6b7280' }}"></div>
                                <span class="text-dark fw-medium">{{ $status }}</span>
                            </div>
                            <span class="badge" style="background:{{ $statusColors[$status] ?? '#6b7280' }};color:#fff">{{ number_format($count) }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">No encounter data</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Patients -->
        <div class="col-lg-7">
            <div class="timeline-card h-100">
                <div class="timeline-header">
                    <h5 class="mb-0"><i class="fe fe-user-plus me-2"></i>Recently Registered Patients</h5>
                    <a href="{{ route('patients.index') }}" class="timeline-badge" style="text-decoration:none">View All</a>
                </div>
                <div class="timeline-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background:#f8f9fa">
                                <tr>
                                    <th class="border-0">Patient</th>
                                    <th class="border-0">File No.</th>
                                    <th class="border-0">Gender</th>
                                    <th class="border-0">Facility</th>
                                    <th class="border-0">Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPatients ?? [] as $patient)
                                    <tr>
                                        <td><strong>{{ $patient->fullname }}</strong></td>
                                        <td><span class="badge bg-light text-dark">{{ $patient->file_number }}</span></td>
                                        <td>{{ $patient->gender }}</td>
                                        <td class="text-muted">{{ $patient->facility->name ?? 'N/A' }}</td>
                                        <td><small class="text-muted">{{ $patient->created_at->diffForHumans() }}</small></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No patient records yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Facilities by Encounters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="timeline-card">
                <div class="timeline-header">
                    <h5 class="mb-0"><i class="fe fe-award me-2"></i>Top Facilities by Encounters</h5>
                    <span class="timeline-badge">Ranked</span>
                </div>
                <div class="timeline-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background:#f8f9fa">
                                <tr>
                                    <th class="border-0" style="width:60px">#</th>
                                    <th class="border-0">Facility Name</th>
                                    <th class="border-0">LGA</th>
                                    <th class="border-0 text-center">Total Encounters</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topFacilities ?? [] as $index => $facility)
                                    <tr>
                                        <td>
                                            @if($index == 0)
                                                <span class="badge bg-warning text-dark"><i class="fe fe-award"></i> 1</span>
                                            @elseif($index == 1)
                                                <span class="badge bg-secondary">2</span>
                                            @elseif($index == 2)
                                                <span class="badge bg-info">3</span>
                                            @else
                                                <span class="text-muted">{{ $index + 1 }}</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $facility->name }}</strong></td>
                                        <td class="text-muted">{{ $facility->lga ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ number_format($facility->encounters_count) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No data available</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Encounters -->
    <div class="row">
        <div class="col-12">
            <div class="timeline-card">
                <div class="timeline-header">
                    <h5 class="mb-0"><i class="fe fe-activity me-2"></i>Recent Encounters</h5>
                </div>
                <div class="timeline-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background:#f8f9fa">
                                <tr>
                                    <th class="border-0">Patient</th>
                                    <th class="border-0">Facility</th>
                                    <th class="border-0">Nature of Visit</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentEncounters ?? [] as $encounter)
                                    @php
                                        $statusColors = [
                                            'Registered' => 'info',
                                            'Triaged' => 'warning',
                                            'In Consultation' => 'primary',
                                            'Awaiting Lab' => 'secondary',
                                            'Awaiting Pharmacy' => 'dark',
                                            'Completed' => 'success',
                                            'Cancelled' => 'danger',
                                        ];
                                        $color = $statusColors[$encounter->status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $encounter->patient->fullname ?? 'N/A' }}</strong></td>
                                        <td class="text-muted">{{ $encounter->facility->name ?? 'N/A' }}</td>
                                        <td>{{ $encounter->nature_of_visit ?? '-' }}</td>
                                        <td><span class="badge bg-{{ $color }}">{{ $encounter->status }}</span></td>
                                        <td><small class="text-muted">{{ $encounter->created_at->diffForHumans() }}</small></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No encounters yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-color: #016634;
        --primary-dark: #014525;
        --primary-light: #02803f;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --info-color: #3b82f6;
        --danger-color: #ef4444;
    }

    .dashboard-header {
        position: relative;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 16px;
        padding: 32px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(1, 102, 52, 0.2);
    }
    .header-content { position:relative;z-index:2;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:20px }
    .header-left { display:flex;align-items:center;gap:20px }
    .logo-circle { width:80px;height:80px;background:#fff;border-radius:20px;padding:12px;box-shadow:0 8px 16px rgba(0,0,0,.1);display:flex;align-items:center;justify-content:center }
    .logo-circle img { width:100%;height:100%;object-fit:contain }
    .header-text h2 { color:#fff;font-weight:700;font-size:28px;margin:0 }
    .text-white-75 { color:rgba(255,255,255,.75);font-size:14px }
    .admin-info { text-align:right;display:flex;flex-direction:column;gap:4px }
    .admin-name { color:#fff;font-weight:600;font-size:16px }
    .admin-role { color:rgba(255,255,255,.7);font-size:13px }
    .header-pattern { position:absolute;top:0;right:0;width:400px;height:100%;background:radial-gradient(circle,rgba(255,255,255,.1) 1px,transparent 1px);background-size:20px 20px;opacity:.3 }

    .stat-card { background:#fff;border-radius:16px;padding:24px;display:flex;align-items:center;gap:20px;transition:all .3s;border:2px solid transparent;box-shadow:0 4px 12px rgba(0,0,0,.08);height:100% }
    .stat-card:hover { transform:translateY(-6px);box-shadow:0 12px 28px rgba(0,0,0,.15) }
    .stat-card-primary:hover { border-color:var(--primary-color) }
    .stat-card-success:hover { border-color:var(--success-color) }
    .stat-card-warning:hover { border-color:var(--warning-color) }
    .stat-card-info:hover { border-color:var(--info-color) }
    .stat-card-danger:hover { border-color:var(--danger-color) }
    .stat-card-secondary:hover { border-color:#6b7280 }

    .stat-icon { width:64px;height:64px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:28px;flex-shrink:0 }
    .stat-card-primary .stat-icon { background:linear-gradient(135deg,var(--primary-color),var(--primary-light));color:#fff }
    .stat-card-success .stat-icon { background:linear-gradient(135deg,#10b981,#34d399);color:#fff }
    .stat-card-warning .stat-icon { background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff }
    .stat-card-info .stat-icon { background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff }
    .stat-card-danger .stat-icon { background:linear-gradient(135deg,#ef4444,#f87171);color:#fff }
    .stat-card-secondary .stat-icon { background:linear-gradient(135deg,#6b7280,#9ca3af);color:#fff }

    .stat-content { flex:1 }
    .stat-label { display:block;font-size:13px;color:#6b7280;font-weight:500;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px }
    .stat-number { font-size:32px;font-weight:700;color:#111827;margin:0;line-height:1 }
    .stat-trend { display:inline-flex;align-items:center;gap:4px;font-size:12px;margin-top:8px;padding:4px 8px;border-radius:6px;font-weight:500 }
    .stat-trend.up { background:#d1fae5;color:#065f46 }
    .stat-trend.neutral { background:#e5e7eb;color:#374151 }

    .action-card { display:flex;align-items:center;gap:16px;background:#fff;border-radius:14px;padding:24px;text-decoration:none;transition:all .3s;border:2px solid #f3f4f6;position:relative;overflow:hidden;height:100% }
    .action-card::before { content:'';position:absolute;top:0;left:0;width:4px;height:100%;transition:all .3s }
    .action-card-primary::before { background:var(--primary-color) }
    .action-card-success::before { background:var(--success-color) }
    .action-card-info::before { background:var(--info-color) }
    .action-card:hover { transform:translateX(8px);border-color:currentColor;box-shadow:0 8px 24px rgba(0,0,0,.12) }
    .action-card-primary { color:var(--primary-color) }
    .action-card-success { color:var(--success-color) }
    .action-card-info { color:var(--info-color) }
    .action-icon { width:56px;height:56px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0 }
    .action-card-primary .action-icon { background:rgba(1,102,52,.1);color:var(--primary-color) }
    .action-card-success .action-icon { background:rgba(16,185,129,.1);color:var(--success-color) }
    .action-card-info .action-icon { background:rgba(59,130,246,.1);color:var(--info-color) }
    .action-content { flex:1 }
    .action-content h5 { font-size:18px;font-weight:600;margin:0 0 4px }
    .action-content p { font-size:14px;color:#6b7280;margin:0 }
    .action-arrow { font-size:20px;transition:all .3s;opacity:.6 }
    .action-card:hover .action-arrow { transform:translateX(4px);opacity:1 }

    .timeline-card { background:#fff;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,.08);overflow:hidden }
    .timeline-header { background:linear-gradient(135deg,#f9fafb,#f3f4f6);padding:20px 24px;display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #e5e7eb }
    .timeline-header h5 { color:#111827;font-weight:600;font-size:16px;margin:0 }
    .timeline-badge { background:var(--primary-color);color:#fff;padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px }
    .timeline-body { padding:24px }

    @media (max-width:768px) {
        .dashboard-header { padding:24px }
        .header-content { flex-direction:column;align-items:flex-start }
        .stat-number { font-size:24px }
        .action-card { padding:20px }
    }
</style>
