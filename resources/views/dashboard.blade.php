@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back, ' . auth()->user()->name)

@php
    $party = fn ($name) => \Illuminate\Support\Str::of($name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
    $hour = (int) now()->format('H');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $statusColors = [
        'Scheduled' => '#2563eb',
        'Confirmed' => '#0d9488',
        'Completed' => '#22c55e',
        'Cancelled' => '#ef4444',
        'No Show' => '#f59e0b',
    ];
@endphp

@section('content')
    {{-- Welcome banner --}}
    <div class="dash-hero">
        <div>
            <h2>{{ $greeting }}, {{ auth()->user()->name }}</h2>
            <p>{{ now()->format('l, d F Y') }} · Here is what is happening at the hospital today.</p>
        </div>
        <div class="dash-hero-actions">
            @if (auth()->user()->isAdminOrReceptionist())
                <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-hero-light">
                    <i class="bi bi-calendar2-plus-fill me-1"></i> New Appointment
                </a>
                <a href="{{ route('patients.index') }}" class="btn btn-sm btn-hero">
                    <i class="bi bi-person-plus-fill me-1"></i> Add Patient
                </a>
            @else
                <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-hero-light">
                    <i class="bi bi-calendar2-week-fill me-1"></i> My Schedule
                </a>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-sm btn-hero">
                    <i class="bi bi-clipboard2-pulse-fill me-1"></i> Prescriptions
                </a>
            @endif
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon teal"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-label">Total Patients</div>
                    <div class="stat-value">{{ number_format($stats['patients']) }}</div>
                    <div class="stat-hint">{{ $isDoctor ? 'Patients you have seen' : 'Registered in system' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon navy"><i class="bi bi-person-badge-fill"></i></div>
                <div>
                    <div class="stat-label">Total Doctors</div>
                    <div class="stat-value">{{ number_format($stats['doctors']) }}</div>
                    <div class="stat-hint">Across all departments</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon indigo"><i class="bi bi-diagram-3-fill"></i></div>
                <div>
                    <div class="stat-label">Departments</div>
                    <div class="stat-value">{{ number_format($stats['departments']) }}</div>
                    <div class="stat-hint">Active hospital units</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon amber"><i class="bi bi-calendar2-check-fill"></i></div>
                <div>
                    <div class="stat-label">Today's Visits</div>
                    <div class="stat-value">{{ number_format($stats['today_appointments']) }}</div>
                    <div class="stat-hint">{{ now()->format('D, d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon green"><i class="bi bi-check2-circle"></i></div>
                <div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-value">{{ number_format($stats['completed']) }}</div>
                    <div class="stat-hint">All-time completed visits</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="dash-stat">
                <div class="stat-icon teal"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="stat-label">Upcoming</div>
                    <div class="stat-value">{{ number_format($stats['upcoming']) }}</div>
                    <div class="stat-hint">Scheduled &amp; confirmed</div>
                </div>
            </div>
        </div>

        @if ($isDoctor)
            <div class="col-12 col-xl-6">
                <div class="dash-stat">
                    <div class="stat-icon navy"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                    <div>
                        <div class="stat-label">Prescriptions Written</div>
                        <div class="stat-value">{{ number_format($stats['prescriptions']) }}</div>
                        <div class="stat-hint">Medical records created by you</div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-6 col-xl-3">
                <div class="dash-stat">
                    <div class="stat-icon rose"><i class="bi bi-exclamation-circle-fill"></i></div>
                    <div>
                        <div class="stat-label">Outstanding</div>
                        <div class="stat-value text-danger">Rs {{ number_format($stats['outstanding'], 0) }}</div>
                        <div class="stat-hint">Pending balances</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="dash-stat">
                    <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="stat-label">Collected</div>
                        <div class="stat-value text-success">Rs {{ number_format($stats['collected'], 0) }}</div>
                        <div class="stat-hint">Lifetime collections</div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-3 mb-3">
        {{-- Appointments trend chart --}}
        <div class="col-xl-8">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Appointments Overview</h3>
                        <p>Monthly visit volume over the last six months</p>
                    </div>
                    <span class="panel-pill">{{ number_format($monthlyTrend->sum('count')) }} total</span>
                </div>
                <div class="panel-body">
                    <div class="chart-box">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Next appointment --}}
        <div class="col-xl-4">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Next Patient</h3>
                        <p>Upcoming confirmed visit</p>
                    </div>
                    <i class="bi bi-arrow-right-circle text-secondary"></i>
                </div>
                <div class="panel-body">
                    @if ($nextAppointment)
                        <div class="next-appt">
                            <div class="avatar-lg">{{ strtoupper($party($nextAppointment->patient->patient_name)) }}</div>
                            <div class="min-w-0">
                                <div class="s-name text-truncate">{{ $nextAppointment->patient->patient_name }}</div>
                                <div class="s-sub text-truncate">
                                    {{ $nextAppointment->reason ?: 'General consultation' }}
                                </div>
                                <div class="s-sub mt-1">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $nextAppointment->appointment_date->format('d M') }}, {{ $nextAppointment->formatted_time }}
                                </div>
                            </div>
                            <a href="{{ route('patients.show', $nextAppointment->patient) }}" class="call-btn" title="View patient">
                                <i class="bi bi-person-lines-fill"></i>
                            </a>
                        </div>
                        <div class="section-divider"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge {{ $nextAppointment->status_badge_class }}">{{ $nextAppointment->status }}</span>
                            @unless ($isDoctor)
                                <span class="text-muted small">Dr. {{ $nextAppointment->doctor->doctor_name }}</span>
                            @endunless
                        </div>
                    @else
                        <div class="empty-state py-4">
                            <i class="bi bi-calendar2-plus"></i>
                            No upcoming appointments scheduled.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Secondary charts --}}
    <div class="row g-3 mb-3">
        <div class="col-md-6 {{ $isDoctor ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Weekly Visits</h3>
                        <p>Appointments per day</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="chart-box-sm">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 {{ $isDoctor ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Department Visits</h3>
                        <p>Appointments by unit</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="chart-box-sm">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 {{ $isDoctor ? 'col-xl-4' : 'col-xl-3' }}">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Patient Demographics</h3>
                        <p>Gender distribution</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="chart-box-sm">
                        <canvas id="genderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        @unless ($isDoctor)
            <div class="col-md-6 col-xl-3">
                <div class="dash-panel">
                    <div class="panel-head">
                        <div>
                            <h3>Billing Status</h3>
                            <p>Invoices by payment state</p>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="chart-box-sm">
                            <canvas id="billingChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        @endunless
    </div>

    <div class="row g-3">
        {{-- Today's schedule --}}
        <div class="col-xl-5">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Today's Schedule</h3>
                        <p>{{ $todaySchedule->count() }} appointment(s) for {{ now()->format('l, d F') }}</p>
                    </div>
                    <a href="{{ route('appointments.index') }}" class="panel-pill text-decoration-none">View all</a>
                </div>
                <div class="panel-body">
                    <div class="schedule-list">
                        @forelse ($todaySchedule->take(5) as $appointment)
                            <div class="schedule-item">
                                <div class="time-chip">
                                    {{ $appointment->formatted_time }}
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="s-name text-truncate">{{ $appointment->patient->patient_name }}</div>
                                    <div class="s-sub text-truncate">
                                        {{ $appointment->reason ?: 'General consultation' }}
                                        @unless ($isDoctor)
                                            · {{ $appointment->doctor->doctor_name }}
                                        @endunless
                                    </div>
                                </div>
                                <span class="badge {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                            </div>
                        @empty
                            <div class="empty-state py-4">
                                <i class="bi bi-calendar-x"></i>
                                No appointments scheduled for today.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Appointment status donut --}}
        <div class="col-xl-3">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Appointment Status</h3>
                        <p>All-time breakdown</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="chart-box-sm mb-3">
                        <canvas id="statusChart"></canvas>
                    </div>
                    <div class="legend-list">
                        @foreach (\App\Models\Appointment::STATUSES as $status)
                            <div class="legend-row">
                                <span class="legend-label">
                                    <span class="dot" style="background: {{ $statusColors[$status] ?? '#94a3b8' }};"></span>
                                    {{ $status }}
                                </span>
                                <strong>{{ number_format($statusBreakdown[$status] ?? 0) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Department overview --}}
        <div class="col-xl-4">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Department Overview</h3>
                        <p>Doctors &amp; visits per unit</p>
                    </div>
                </div>
                <div class="panel-body">
                    @php($maxAppointments = max(1, (int) $departmentStats->max('appointments_count')))
                    @forelse ($departmentStats as $department)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $department->department_name }}</span>
                                <span class="text-muted">
                                    {{ $department->doctors_count }} doctors · {{ $department->appointments_count }} visits
                                </span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ round(($department->appointments_count / $maxAppointments) * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state py-4"><i class="bi bi-diagram-3"></i>No departments yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-0">
        {{-- Upcoming appointments table --}}
        <div class="col-xl-8">
            <div class="dash-panel">
                <div class="panel-head">
                    <div>
                        <h3>Upcoming Appointments</h3>
                        <p>Next confirmed and scheduled visits</p>
                    </div>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-soft">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                @unless ($isDoctor)
                                    <th>Doctor</th>
                                @endunless
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingAppointments as $appointment)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $appointment->appointment_date->format('d M Y') }}</div>
                                        <div class="text-muted small">{{ $appointment->formatted_time }}</div>
                                    </td>
                                    <td>
                                        {{ $appointment->patient->patient_name }}
                                        <div class="text-muted small">{{ $appointment->patient->patient_code }}</div>
                                    </td>
                                    @unless ($isDoctor)
                                        <td>{{ $appointment->doctor->doctor_name }}</td>
                                    @endunless
                                    <td><span class="badge {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isDoctor ? 3 : 4 }}">
                                        <div class="empty-state">
                                            <i class="bi bi-calendar-plus"></i>
                                            No upcoming appointments.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="dash-panel mb-3">
                <div class="panel-head">
                    <div>
                        <h3>Recent Patients</h3>
                        <p>Latest registrations</p>
                    </div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentPatients as $patient)
                        <a href="{{ route('patients.show', $patient) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 border-top">
                            <div>
                                <div class="fw-semibold">{{ $patient->patient_name }}</div>
                                <div class="text-muted small">{{ $patient->patient_code }} · {{ $patient->gender }} · {{ $patient->age }} yrs</div>
                            </div>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </a>
                    @empty
                        <div class="empty-state"><i class="bi bi-people"></i>No patients yet.</div>
                    @endforelse
                </div>
            </div>

            @unless ($isDoctor)
                <div class="dash-panel">
                    <div class="panel-head">
                        <div>
                            <h3>Recent Billing Activity</h3>
                            <p>Latest invoices</p>
                        </div>
                        <a href="{{ route('bills.index') }}" class="btn btn-sm btn-soft">View all</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($recentBills as $bill)
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 border-top">
                                <div>
                                    <div class="fw-semibold">{{ $bill->bill_number }}</div>
                                    <div class="text-muted small">{{ $bill->patient->patient_name }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-semibold">Rs {{ number_format($bill->total_amount, 0) }}</div>
                                    <span class="badge {{ $bill->payment_status_badge_class }}">{{ $bill->payment_status }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state"><i class="bi bi-receipt"></i>No bills recorded.</div>
                        @endforelse
                    </div>
                </div>
            @endunless
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;

            function initCharts() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const gridColor = isDark ? '#1e2b42' : '#eef2f8';
            const emptyColor = isDark ? '#1e2b42' : '#e5e9f2';
            Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
            Chart.defaults.color = isDark ? '#94a3b8' : '#6b7280';

            const trendCanvas = document.getElementById('trendChart');
            if (trendCanvas) {
                const ctx = trendCanvas.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 250);
                gradient.addColorStop(0, 'rgba(37, 99, 235, .28)');
                gradient.addColorStop(1, 'rgba(37, 99, 235, .02)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($monthlyTrend->pluck('label')),
                        datasets: [{
                            label: 'Appointments',
                            data: @json($monthlyTrend->pluck('count')),
                            borderColor: '#2563eb',
                            backgroundColor: gradient,
                            fill: true,
                            tension: .4,
                            borderWidth: 3,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#2563eb',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f2557',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: false,
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: gridColor },
                                border: { display: false },
                            },
                            x: {
                                grid: { display: false },
                                border: { display: false },
                            },
                        },
                    },
                });
            }

            const statusCanvas = document.getElementById('statusChart');
            if (statusCanvas) {
                const statuses = @json(\App\Models\Appointment::STATUSES);
                const statusValues = @json($statusBreakdown);
                const statusColors = @json($statusColors);
                const colors = statuses.map(s => statusColors[s] || '#94a3b8');
                const values = statuses.map(s => statusValues[s] || 0);
                const total = values.reduce((a, b) => a + b, 0);

                new Chart(statusCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: statuses,
                        datasets: [{
                            data: total > 0 ? values : [1],
                            backgroundColor: total > 0 ? colors : [emptyColor],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: total > 0,
                                backgroundColor: '#0f2557',
                                padding: 10,
                                cornerRadius: 10,
                            },
                        },
                    },
                });
            }

            const weeklyCanvas = document.getElementById('weeklyChart');
            if (weeklyCanvas) {
                new Chart(weeklyCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($weeklyAppointments->pluck('label')),
                        datasets: [{
                            label: 'Appointments',
                            data: @json($weeklyAppointments->pluck('count')),
                            backgroundColor: 'rgba(37, 99, 235, .82)',
                            hoverBackgroundColor: '#2563eb',
                            borderRadius: 7,
                            maxBarThickness: 26,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: gridColor },
                                border: { display: false },
                            },
                            x: { grid: { display: false }, border: { display: false } },
                        },
                    },
                });
            }

            const departmentCanvas = document.getElementById('departmentChart');
            if (departmentCanvas) {
                new Chart(departmentCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($departmentStats->pluck('department_name')),
                        datasets: [{
                            label: 'Visits',
                            data: @json($departmentStats->pluck('appointments_count')),
                            backgroundColor: [
                                '#2563eb', '#0d9488', '#22c55e', '#f59e0b',
                                '#8b5cf6', '#ef4444', '#06b6d4', '#ec4899',
                            ],
                            borderRadius: 6,
                            maxBarThickness: 20,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: gridColor },
                                border: { display: false },
                            },
                            y: { grid: { display: false }, border: { display: false } },
                        },
                    },
                });
            }

            const genderCanvas = document.getElementById('genderChart');
            if (genderCanvas) {
                const genderData = @json($genderDistribution);
                const labels = Object.keys(genderData);
                const values = Object.values(genderData);
                const palette = ['#2563eb', '#ec4899', '#f59e0b', '#0d9488'];

                new Chart(genderCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: labels.length ? labels : ['No data'],
                        datasets: [{
                            data: values.length ? values : [1],
                            backgroundColor: labels.length ? palette.slice(0, labels.length) : [emptyColor],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, padding: 12 },
                            },
                        },
                    },
                });
            }

            const billingCanvas = document.getElementById('billingChart');
            if (billingCanvas) {
                const billingData = @json($paymentDistribution);
                const statuses = @json(\App\Models\Bill::PAYMENT_STATUSES);
                const values = statuses.map(s => billingData[s] || 0);
                const total = values.reduce((a, b) => a + b, 0);
                const palette = { 'Paid': '#22c55e', 'Partially Paid': '#f59e0b', 'Unpaid': '#ef4444' };

                new Chart(billingCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: statuses,
                        datasets: [{
                            data: total > 0 ? values : [1],
                            backgroundColor: total > 0 ? statuses.map(s => palette[s] || '#94a3b8') : [emptyColor],
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, padding: 12 },
                            },
                        },
                    },
                });
            }
            }

            initCharts();

            window.addEventListener('themechange', function () {
                Object.values(Chart.instances).forEach(function (chart) {
                    chart.destroy();
                });
                initCharts();
            });
        })();
    </script>
@endpush
