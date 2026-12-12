@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')
@section('subheading', "Vue d'ensemble des effectifs et de l'activité RH")

@section('content')
    <div class="grid grid-4 mb-16">
        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg></span>
                <span class="kpi-label">Effectif total</span>
            </div>
            <span class="kpi-value">{{ number_format($stats['total'], 0, ',', ' ') }}</span>
            <span class="kpi-foot">{{ $stats['active'] }} actifs · {{ $stats['inactive'] }} inactifs · {{ $stats['suspended'] }} suspendus</span>
        </div>

        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon green"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                <span class="kpi-label">Employés actifs</span>
            </div>
            <span class="kpi-value">{{ $stats['active'] }}</span>
            <span class="kpi-foot">{{ $stats['total'] > 0 ? round($stats['active'] / $stats['total'] * 100) : 0 }} % de l'effectif</span>
        </div>

        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon amber"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg></span>
                <span class="kpi-label">En congé aujourd'hui</span>
            </div>
            <span class="kpi-value">{{ $stats['on_leave'] }}</span>
            <span class="kpi-foot">{{ $stats['pending_leaves'] }} demande(s) en attente</span>
        </div>

        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-icon blue"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                <span class="kpi-label">Présents aujourd'hui</span>
            </div>
            <span class="kpi-value">{{ $stats['present'] }}</span>
            <span class="kpi-foot">{{ $stats['absent'] }} absence(s) · {{ $stats['shifts_week'] }} shifts cette semaine</span>
        </div>
    </div>

    <div class="grid grid-2-1">
        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Congés en cours</h3>
                        <div class="sub">Employés absents aujourd'hui ({{ $today->locale('fr')->translatedFormat('d F Y') }})</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('leaves.index') }}">Tous les congés</a>
                </div>
                @if ($onLeave->isEmpty())
                    <div class="table-empty">Personne n'est en congé aujourd'hui.</div>
                @else
                    <div class="list">
                        @foreach ($onLeave as $leave)
                            <div class="list-item">
                                @include('partials.avatar', ['employee' => $leave->employee])
                                <div class="grow">
                                    <div class="title">{{ $leave->employee->full_name }}</div>
                                    <div class="sub">{{ $leave->employee->position }} · {{ $leave->employee->department?->name ?? 'Sans département' }}</div>
                                </div>
                                <div class="end">
                                    <span class="badge badge-amber">{{ $leave->type_label }}</span>
                                    <div class="sub">jusqu'au {{ $leave->end_date->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Prochains shifts</h3>
                        <div class="sub">Les 7 prochains jours</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('shifts.index') }}">Voir le planning</a>
                </div>
                @if ($upcomingShifts->isEmpty())
                    <div class="table-empty">Aucun shift planifié sur la période.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Employé</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Horaires</th>
                                    <th>Lieu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($upcomingShifts as $shift)
                                    <tr>
                                        <td>
                                            <div class="person">
                                                @include('partials.avatar', ['employee' => $shift->employee, 'size' => 'avatar-sm'])
                                                <span class="name">{{ $shift->employee->full_name }}</span>
                                            </div>
                                        </td>
                                        <td class="nowrap">{{ $shift->date->locale('fr')->translatedFormat('D d/m') }}</td>
                                        <td><span class="badge {{ $shift->type === 'Nuit' ? 'badge-violet' : ($shift->type === 'Apres-midi' ? 'badge-blue' : 'badge-green') }}">{{ $shift->type_label }}</span></td>
                                        <td class="nowrap">{{ $shift->start_time ? substr($shift->start_time, 0, 5).' – '.substr($shift->end_time, 0, 5) : '—' }}</td>
                                        <td class="cell-sub">{{ $shift->location ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Demandes à traiter</h3>
                        <div class="sub">{{ $pending->count() }} en attente de décision</div>
                    </div>
                </div>
                @if ($pending->isEmpty())
                    <div class="table-empty">Aucune demande en attente. Tout est à jour.</div>
                @else
                    <div class="list">
                        @foreach ($pending as $leave)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ $leave->employee->full_name }}</div>
                                    <div class="sub">{{ $leave->type_label }} · {{ $leave->start_date->format('d/m') }} → {{ $leave->end_date->format('d/m/Y') }} ({{ $leave->days }} j)</div>
                                </div>
                                <div class="end">
                                    <form method="POST" action="{{ route('leaves.approve', $leave) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Approuver</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Effectif par département</h3>
                        <div class="sub">{{ $stats['departments'] }} départements</div>
                    </div>
                    <a class="btn btn-sm btn-ghost spacer" href="{{ route('departments.index') }}">Détail</a>
                </div>
                <div class="card-body">
                    @php $maxDept = max(1, $departments->max('employees_count')); @endphp
                    <div class="bar-list">
                        @foreach ($departments as $department)
                            <div class="bar-row">
                                <span class="nowrap" title="{{ $department->name }}">{{ \Illuminate\Support\Str::limit($department->name, 18) }}</span>
                                <span class="bar-track"><span class="bar-fill" style="width: {{ round($department->employees_count / $maxDept * 100) }}%"></span></span>
                                <span class="bar-value">{{ $department->employees_count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Types de contrat</h3>
                        <div class="sub">Répartition de l'effectif</div>
                    </div>
                </div>
                <div class="card-body">
                    @php $maxContract = max(1, $contracts->max() ?? 1); @endphp
                    <div class="bar-list">
                        @foreach ($contracts as $type => $count)
                            <div class="bar-row">
                                <span>{{ $type }}</span>
                                <span class="bar-track"><span class="bar-fill green" style="width: {{ round($count / $maxContract * 100) }}%"></span></span>
                                <span class="bar-value">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Dernières embauches</h3>
                        <div class="sub">Arrivées récentes</div>
                    </div>
                </div>
                <div class="list">
                    @foreach ($recentHires as $hire)
                        <div class="list-item">
                            @include('partials.avatar', ['employee' => $hire, 'size' => 'avatar-sm'])
                            <div class="grow">
                                <div class="title">{{ $hire->full_name }}</div>
                                <div class="sub">{{ $hire->position }}</div>
                            </div>
                            <div class="end small muted nowrap">{{ $hire->hire_date->format('d/m/Y') }}</div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
