@extends('layouts.admin')
@section('title')
    Dashboard
@endsection
@section('main')

<style>
    :root {
        --bg: #f4f5fb;
        --surface: #ffffff;
        --surface-2: #fafbff;
        --border: #eceef7;
        --text: #171a2e;
        --text-muted: #8b8fa8;
        --primary: #6c5ce7;
        --primary-soft: #eeeaff;
        --success: #16c98d;
        --success-soft: #e4faf1;
        --warning: #ffab2e;
        --warning-soft: #fff3e0;
        --danger: #ff5c6a;
        --danger-soft: #ffe9eb;
        --info: #3ea6ff;
        --info-soft: #e7f4ff;
        --radius-lg: 20px;
        --radius-md: 14px;
        --shadow-sm: 0 1px 2px rgba(20,20,50,.04);
        --shadow-md: 0 10px 30px -12px rgba(30,30,80,.12);
        --shadow-hover: 0 16px 40px -14px rgba(30,30,80,.18);
    }

    #dash-root {
        background: var(--bg);
        padding: 28px clamp(12px, 2vw, 28px) 60px;
        color: var(--text);
        font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    #dash-root * {
        box-sizing: border-box;
    }

    /* ---------- Header ---------- */
    .dash-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
    }
    .dash-header h1 {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -.02em;
        margin: 0 0 4px;
        color: var(--text);
    }
    .dash-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 14px;
    }
    .dash-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 999px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        box-shadow: var(--shadow-sm);
    }
    .dash-pill .dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: var(--success);
        box-shadow: 0 0 0 4px var(--success-soft);
    }

    /* ---------- KPI cards ---------- */
    .kpi-card {
        position: relative;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 22px 22px 20px;
        box-shadow: var(--shadow-sm);
        transition: transform .25s ease, box-shadow .25s ease;
        overflow: hidden;
        height: 100%;
    }
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
    }
    .kpi-card .kpi-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .kpi-icon {
        width: 46px; height: 46px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .kpi-icon.violet { background: var(--primary-soft); color: var(--primary); }
    .kpi-icon.green { background: var(--success-soft); color: var(--success); }
    .kpi-icon.amber { background: var(--warning-soft); color: var(--warning); }
    .kpi-icon.blue { background: var(--info-soft); color: var(--info); }
    .kpi-icon.danger { background: var(--danger-soft); color: var(--danger); }

    .kpi-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 8px;
        background: var(--surface-2);
        color: var(--text-muted);
        border: 1px solid var(--border);
    }
    .kpi-value {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.02em;
        line-height: 1;
        margin-bottom: 6px;
    }
    .kpi-label {
        font-size: 13.5px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ---------- Generic card ---------- */
    .modern-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 22px;
        margin-bottom: 22px;
        transition: box-shadow .25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .modern-card:hover { box-shadow: var(--shadow-md); }
    .modern-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 18px;
        gap: 10px;
    }
    .modern-card-head h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 2px;
        color: var(--text);
    }
    .modern-card-head p {
        margin: 0;
        font-size: 12.5px;
        color: var(--text-muted);
    }
    .card-tag {
        font-size: 11px;
        font-weight: 700;
        color: var(--primary);
        background: var(--primary-soft);
        padding: 4px 10px;
        border-radius: 8px;
        white-space: nowrap;
    }

    /* ---------- Legend chips ---------- */
    .legend-chip-row {
        display: flex;
        gap: 12px;
        margin-top: 18px;
        flex-wrap: wrap;
    }
    .legend-chip {
        flex: 1 1 140px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 12px 14px;
    }
    .legend-chip .icon {
        width: 38px; height: 38px;
        border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .legend-chip .icon.success { background: var(--success-soft); color: var(--success); }
    .legend-chip .icon.warning { background: var(--warning-soft); color: var(--warning); }
    .legend-chip .txt-label { font-size: 12px; color: var(--text-muted); font-weight: 600; margin-bottom: 2px; }
    .legend-chip .txt-value { font-size: 17px; font-weight: 800; color: var(--text); }

    /* ---------- Gender mini stat ---------- */
    .gender-row {
        display: flex;
        gap: 14px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .gender-pill {
        flex: 1 1 120px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 12px 14px;
    }
    .gender-pill i { font-size: 22px; }
    .gender-pill.male i { color: var(--info); }
    .gender-pill.female i { color: #ff6fa5; }
    .gender-pill .txt-value { font-weight: 800; font-size: 16px; color: var(--text); }
    .gender-pill .txt-label { font-size: 11.5px; color: var(--text-muted); font-weight: 600; }

    /* ---------- Distribution list ---------- */
    .dist-list { list-style: none; margin: 0; padding: 0; }
    .dist-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 4px;
        border-bottom: 1px solid var(--border);
    }
    .dist-item:last-child { border-bottom: none; }
    .dist-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .dist-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .dist-icon.success { background: var(--success-soft); color: var(--success); }
    .dist-icon.warning { background: var(--warning-soft); color: var(--warning); }
    .dist-icon.danger { background: var(--danger-soft); color: var(--danger); }
    .dist-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .dist-count {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-muted);
        background: var(--surface-2);
        border: 1px solid var(--border);
        padding: 4px 10px;
        border-radius: 8px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .section-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 38px 0 22px;
    }
    .section-divider h2 {
        font-size: 18px;
        font-weight: 800;
        margin: 0;
        white-space: nowrap;
        color: var(--text);
    }
    .section-divider .line {
        height: 1px;
        background: var(--border);
        flex: 1;
    }

    .chart-wrap { 
        position: relative; 
        width: 100%; 
        min-height: 230px;
    }
    .chart-wrap.tall { 
        min-height: 380px; 
    }

    canvas { max-width: 100% !important; }

    /* ---------- Status Distribution KPI Grid ---------- */
    .status-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }





    /* In layouts.admin (or global admin CSS) */
.sidenav-overlay,
.drawer-backdrop,
.sidebar-backdrop {
    z-index: 1040;
}
.main-sidebar,
.app-sidebar,
.vertical-menu {
    z-index: 1050;
}
.navbar-toggler,
.menu-toggle,
[data-toggle="sidebar"] {
    position: relative;
    z-index: 1060;
    pointer-events: auto;
}

/* Avoid trapping fixed drawers inside transformed/clipped ancestors */
.content-wrapper,
.app-content,
.main-content {
    transform: none !important;
}
</style>

<div id="dash-root">

    <div class="dash-header">
        <div>
            <h1>Applicants Dashboard</h1>
            <p>Live overview of submissions, demographics and filtration results</p>
        </div>
        <div class="dash-pill"><span class="dot"></span> Live data · {{ date('M d, Y') }}</div>
    </div>

    {{-- Status Distribution Cards --}}
    <div class="section-divider">
        <h2>Status Distribution</h2>
        <div class="line"></div>
    </div>

    @php
        $statusRows = \App\User::selectRaw('status, COUNT(*) as total_students')
            ->groupBy('status')
            ->orderBy('total_students', 'desc')
            ->get();

        $grandTotal = $statusRows->sum('total_students');

        $iconMap = [
            'accepted_1st'   => ['icon' => 'bx-check-circle', 'color' => 'green',  'badge' => 'Accepted 1st',    'label' => 'Accepted – 1st Filtration'],
            'accepted_final' => ['icon' => 'bx-trophy',       'color' => 'amber',  'badge' => 'Accepted Final',  'label' => 'Accepted – Final List'],
            'rejected_pre'   => ['icon' => 'bx-x-circle',     'color' => 'red',    'badge' => 'Rejected Pre',    'label' => 'Rejected (Pre-Interview)'],
            'rejected_final' => ['icon' => 'bx-block',        'color' => 'red',    'badge' => 'Rejected Final',  'label' => 'Rejected – Final List'],
            'in_progress'    => ['icon' => 'bx-loader-circle','color' => 'blue',   'badge' => 'In Progress',     'label' => 'In Progress'],
            'submitted'      => ['icon' => 'bx-send',         'color' => 'violet', 'badge' => 'Submitted',       'label' => 'Submitted and Not Fillterd'],
        ];

        $colorClass = [
            'green'  => 'green',
            'amber'  => 'amber',
            'blue'   => 'blue',
            'violet' => 'violet',
            'red'    => 'danger',
        ];
    @endphp

    <div class="status-kpi-grid">
        @foreach($statusRows as $row)
            @php
                $key  = trim($row->status ?? '');
                $meta = $iconMap[$key] ?? ['icon' => 'bx-user', 'color' => 'violet', 'badge' => 'Status', 'label' => $key ?: '—'];
                $cc   = $colorClass[$meta['color']] ?? 'violet';
            @endphp
            <div class="kpi-card">
                <div class="kpi-top">
                    <div class="kpi-icon {{ $cc }}"><i class="bx {{ $meta['icon'] }}"></i></div>
                    <span class="kpi-badge">{{ $meta['badge'] }}</span>
                </div>
                <div class="kpi-value">{{ number_format($row->total_students) }}</div>
                <div class="kpi-label">{{ $meta['label'] }}</div>
            </div>
        @endforeach

        {{-- Grand total card --}}
        <div class="kpi-card" style="background:#1e293b; border-color:#1e293b;">
            <div class="kpi-top">
                <div class="kpi-icon" style="background:rgba(255,255,255,.1); color:#fff;">
                    <i class="bx bx-sigma"></i>
                </div>
                <span class="kpi-badge" style="background:rgba(255,255,255,.1); color:#94a3b8; border-color:transparent;">Grand Total</span>
            </div>
            <div class="kpi-value" style="color:#fff;">{{ number_format($grandTotal) }}</div>
            <div class="kpi-label" style="color:#94a3b8;">Total</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5 col-md-12 mb-4">
            <div class="modern-card" style="height:100%;">
                <div class="modern-card-head">
                    <div>
                        <h3>Submission Status</h3>
                        <p>Applicants who passed the 2 verification steps</p>
                    </div>
                    <span class="card-tag">This year</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="newUsersChart"></canvas>
                </div>
                <div class="legend-chip-row">
                    <div class="legend-chip">
                        <div class="icon success"><i class="bx bx-check-double"></i></div>
                        <div>
                            <div class="txt-label">Fully Submitted</div>
                            <div class="txt-value">{{ \App\User::where('is_submitted', 1)->count() }}</div>
                        </div>
                    </div>
                    <div class="legend-chip">
                        <div class="icon warning"><i class="bx bx-loader bx-spin"></i></div>
                        <div>
                            <div class="txt-label">Partial Submitted</div>
                            <div class="txt-value">{{ \App\User::where('is_submitted', 0)->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 col-md-12 mb-4">
            <div class="modern-card" style="height:100%;">
                <div class="modern-card-head">
                    <div>
                        <h3>Ages Distribution</h3>
                        <p>Breakdown by gender and age group</p>
                    </div>
                    <span class="card-tag">After May 2025</span>
                </div>

                <div class="gender-row">
                    <div class="gender-pill male">
                        <i class="bx bx-male"></i>
                        <div>
                            <div class="txt-value">{{ App\User::where('gender', 1)->count() }}</div>
                            <div class="txt-label">Male applicants</div>
                        </div>
                    </div>
                    <div class="gender-pill female">
                        <i class="bx bx-female"></i>
                        <div>
                            <div class="txt-value">{{ App\User::where('gender', 0)->count() }}</div>
                            <div class="txt-label">Female applicants</div>
                        </div>
                    </div>
                </div>

                <div class="chart-wrap">
                    <canvas id="myChart-ages"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="modern-card" style="height:100%;">
                <div class="modern-card-head">
                    <div><h3>Educational Background</h3><p>IT vs non-IT applicants</p></div>
                </div>
                <div class="chart-wrap"><canvas id="myChart-background"></canvas></div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="modern-card" style="height:100%;">
                <div class="modern-card-head">
                    <div><h3>Traffic Sources (Ads)</h3><p>Registration source from social media</p></div>
                </div>
                <div class="chart-wrap"><canvas id="myChart-trafficSources"></canvas></div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 mb-4">
            <div class="modern-card" style="height:100%;">
                <div class="modern-card-head">
                    <div><h3>Educational Level</h3><p>Highest degree obtained</p></div>
                </div>
                <div class="chart-wrap"><canvas id="myChart-level"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-12">
            <div class="modern-card">
                <div class="modern-card-head">
                    <div><h3>Cities</h3><p>Applicants by governorate</p></div>
                </div>
                <div class="chart-wrap"><canvas id="myChart-city"></canvas></div>
            </div>
        </div>
    </div>

    <div class="section-divider">
        <h2>Filtration Pipeline</h2>
        <div class="line"></div>
    </div>

    @php
        $submite12   = App\User::where('is_submitted', 1)->count();
        $inprogess12 = App\User::where('is_submitted', 0)->count();
        $acc1st    = App\User::where('result_1', 'accepted_1st')->count();
        $rejPre    = App\User::where('result_1', 'rejected_pre')->count();
        $accFinal  = App\User::where('result_1', 'accepted_final')->count();
        $rejFinal  = App\User::where('result_1', 'rejected_final')->count();
        $waitlist  = App\User::where('result_1', 'waitlist')->count();
        $notFilltred  = App\User::where('status', 'Submitted')->count();

        $pipeTotal = $submite12 +  $inprogess12;

    @endphp
       
    <div class="row g-3">
        <div class="col-lg-12">
            <div class="modern-card">
                <div class="modern-card-head">
                    <div>
                        <h3>Distributions</h3>
                        <p>Applicant status across every filtration stage</p>
                    </div>
                    <span class="card-tag">7 items</span>
                </div>
                <div class="row g-3">
                    <div class="col-lg-4 col-md-12 d-flex align-items-center">
                        @php
                            $inProgress = App\User::where('is_submitted', 0)->count();
                            $submitted  = App\User::where('is_submitted', 1)->count();
                        @endphp

                        <ul class="dist-list" style="width:100%;">

                            {{-- ── Submission status ── --}}

                              {{-- ── Filtration results ── --}}
                            <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon success"><i class="bx bx-check"></i></div>
                                    <span class="dist-title">Accepted – 1st Filtration</span>
                                </div>
                                <span class="dist-count">{{ $acc1st }}</span>
                            </li>
                            <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon warning"><i class="bx bx-loader-circle"></i></div>
                                    <span class="dist-title">In Progress</span>
                                </div>
                                <span class="dist-count">{{ $inProgress }}</span>
                            </li>
                            <!-- <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon" style="background:var(--info-soft);color:var(--info);"><i class="bx bx-send"></i></div>
                                    <span class="dist-title">Fully Submitted</span>
                                </div>
                                <span class="dist-count">{{ $submitted }}</span>
                            </li> -->

                            {{--fillterd--}}

                             <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon danger"><i class="bx bx-x"></i></div>
                                    <span class="dist-title">Not Filtterd</span>
                                </div>
                                <span class="dist-count">{{ $notFilltred }}</span>
                            </li>

                            {{-- ── separator ── --}}

        
                            <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon danger"><i class="bx bx-x"></i></div>
                                    <span class="dist-title">Rejected (Pre-Interview)</span>
                                </div>
                                <span class="dist-count">{{ $rejPre }}</span>
                            </li>
                            <!-- <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon success"><i class="bx bx-trophy"></i></div>
                                    <span class="dist-title">Accepted – Final List</span>
                                </div>
                                <span class="dist-count">{{ $accFinal }}</span>
                            </li> -->
                            <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon danger"><i class="bx bx-x"></i></div>
                                    <span class="dist-title">Rejected – Final List</span>
                                </div>
                                <span class="dist-count">{{ $rejFinal }}</span>
                            </li>
                            <!-- <li class="dist-item">
                                <div class="dist-left">
                                    <div class="dist-icon warning"><i class="bx bx-time"></i></div>
                                    <span class="dist-title">Waitlist</span>
                                </div>
                                <span class="dist-count">{{ $waitlist }}</span>
                            </li> -->
                            <!-- <li class="dist-item" style="border-top:2px solid var(--border); margin-top:6px; padding-top:14px;">
                                <div class="dist-left">
                                    <div class="dist-icon" style="background:#1e293b; color:#fff;">
                                        <i class="bx bx-sigma"></i>
                                    </div>
                                    <span class="dist-title" style="font-weight:700; color:#1e293b;">Total Reviewed</span>
                                </div>
                                <span class="dist-count" style="background:#1e293b; color:#fff; border-color:#1e293b; font-size:14px; padding:5px 13px;">
                                    {{ $pipeTotal }}
                                </span>
                            </li> -->
                        </ul>
                    </div>
                    <div class="col-lg-8 col-md-12">
                        <div class="chart-wrap tall">
                            <canvas id="myChart-filtration"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    Chart.defaults.font.family = "'Inter','Segoe UI',system-ui,sans-serif";
    Chart.defaults.color = '#8b8fa8';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.legend.labels.padding = 16;

    // ---------- Submission Status (doughnut) ----------
    var newFullySubmitted = {{ \App\User::where('is_submitted', 1)->where('active',1)->count() }};
    var newPartiallySubmitted = {{ \App\User::where('is_submitted', 0)->where('active',1)->count() }};
    var ctxNew = document.getElementById('newUsersChart').getContext('2d');
    new Chart(ctxNew, {
        type: 'doughnut',
        data: {
            labels: ['Fully Submitted', 'Partially Submitted'],
            datasets: [{
                data: [newFullySubmitted, newPartiallySubmitted],
                backgroundColor: ['#16c98d', '#ffab2e'],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 6,
                cutout: '72%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });


    // ---------- Ages ----------
    var ctxAges = document.getElementById('myChart-ages').getContext('2d');
    new Chart(ctxAges, {
        type: 'bar',
        data: {
            labels: ['Less than 18', '18 - 20', '21 - 23', '24 - 26', '27 - 30', 'More than 30'],
            datasets: [{
                label: 'Applicants',
                data: [
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('year', '>', 2006)->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->whereBetween('year', [2004, 2006])->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->whereBetween('year', [2001, 2003])->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->whereBetween('year', [1998, 2000])->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->whereBetween('year', [1995, 1997])->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('year', '<', 1995)->count() }}
                ],
                backgroundColor: '#6c5ce7',
                borderRadius: 8,
                maxBarThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: '#eceef7' }, beginAtZero: true }
            }
        }
    });

    // ---------- Educational Background ----------
    var ctxBg = document.getElementById('myChart-background').getContext('2d');
    new Chart(ctxBg, {
        type: 'pie',
        data: {
            labels: ['IT Background', 'Non IT Background'],
            datasets: [{
                data: [
                    {{ \App\User::where('created_at', '>=', '2025-05-05')->where('educational_background', 'it_background')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-05')->where('educational_background', 'non_it_background')->count() }}
                ],
                backgroundColor: ['#ffab2e', '#527edb'],
                borderColor: '#ffffff',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // ---------- Educational Level ----------
    var ctxLevel = document.getElementById('myChart-level').getContext('2d');
    new Chart(ctxLevel, {
        type: 'polarArea',
        data: {
            labels: ['High School', 'Diploma', 'High Diploma', 'Bachelor', 'Master', 'Ph.D'],
            datasets: [{
                data: [
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'high_school')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'diploma')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'high_diploma')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'bachelor')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'master')->count() }},
                    {{ \App\User::where('created_at', '>=', '2025-05-01')->where('educational_level', 'ph.d.')->count() }}
                ],
                backgroundColor: ['#ff5c6a', '#527edb', '#16c98d', '#cd3c14', '#c9cbe0', '#f16e00'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // ---------- Cities ----------
    var ctxCity = document.getElementById('myChart-city').getContext('2d');
    new Chart(ctxCity, {
        type: 'doughnut',
        data: {
            labels: ['Amman', 'Irbid', 'Balqa', 'Zarqa', 'Karak', 'Jarash', 'Tafilah', 'Ajloun', 'Aqaba', 'Madaba', 'Maan', 'Mafraq'],
            datasets: [{
                data: [
                    {{ App\User::where('city', 'amman')->count() }},
                    {{ App\User::where('city', 'irbid')->count() }},
                    {{ App\User::where('city', 'balqa')->count() }},
                    {{ App\User::where('city', 'zarqa')->count() }},
                    {{ App\User::where('city', 'karak')->count() }},
                    {{ App\User::where('city', 'jarash')->count() }},
                    {{ App\User::where('city', 'tafilah')->count() }},
                    {{ App\User::where('city', 'ajloun')->count() }},
                    {{ App\User::where('city', 'aqaba')->count() }},
                    {{ App\User::where('city', 'madaba')->count() }},
                    {{ App\User::where('city', 'maan')->count() }},
                    {{ App\User::where('city', 'mafraq')->count() }}
                ],
                backgroundColor: ['#6c5ce7', '#3ea6ff', '#ff5c6a', '#527edb', '#16c98d', '#cd3c14', '#c9cbe0', '#f16e00', '#0aedb6', '#dc0aed', '#ed570a', '#b3bc81'],
                borderColor: '#ffffff',
                borderWidth: 2,
                cutout: '55%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // ---------- Filtration Pipeline ----------
    var ctxFilt = document.getElementById('myChart-filtration').getContext('2d');
    new Chart(ctxFilt, {
        type: 'bar',
        data: {
            labels: ['Accepted 1st Filtration', 'Rejected (Pre-Interview)', 'Accepted Final List', 'Rejected Final List', 'Waitlist'],
            datasets: [{
                label: '# of applicants',
                data: [
                    {{ $acc1st }},
                    {{ $rejPre }},
                    {{ $accFinal }},
                    {{ $rejFinal }},
                    {{ $waitlist }}
                ],
                backgroundColor: ['#22c55e', '#ef4444', '#f97316', '#dc2626', '#f59e0b'],
                borderRadius: 8,
                maxBarThickness: 34
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: '#eceef7' }, beginAtZero: true, ticks: { precision: 0 } },
                y: { grid: { display: false } }
            }
        }
    });
});


document.addEventListener('click', function (e) {
    const btn = e.target.closest('.menu-toggle, .navbar-toggler, .hamburger, [data-sidebar-toggle]');
    if (!btn) return;

    // Let native Bootstrap/theme handlers run first if they toggle a class
    setTimeout(function () {
        const body = document.body;
        const hasOpenClass =
            body.classList.contains('sidebar-open') ||
            body.classList.contains('menu-open') ||
            body.classList.contains('nav-open');

        if (!hasOpenClass) {
            body.classList.toggle('sidebar-open');
            body.classList.toggle('menu-open');
        }
    }, 0);
});
</script>
@endsection