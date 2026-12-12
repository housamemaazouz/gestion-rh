@extends('layouts.app')

@section('title', 'Présences')
@section('heading', 'Présences et absences')
@section('subheading', 'Pointage et suivi mensuel')

@section('content')
    <div class="page-head">
        <div>
            <h2>Pointages de {{ ucfirst($monthLabel) }}</h2>
            <div class="sub">{{ $summary['total'] }} enregistrements ce mois-ci</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('attendances.create') }}">Saisie manuelle</a>
        </div>
    </div>

    <div class="grid grid-4 mb-16">
        <div class="card kpi">
            <span class="kpi-label">Présences</span>
            <span class="kpi-value" style="color: var(--success)">{{ $summary['present'] }}</span>
            <span class="kpi-foot">présences et télétravail</span>
        </div>
        <div class="card kpi">
            <span class="kpi-label">Retards</span>
            <span class="kpi-value" style="color: var(--warning)">{{ $summary['retard'] }}</span>
            <span class="kpi-foot">arrivées après 09h15</span>
        </div>
        <div class="card kpi">
            <span class="kpi-label">Absences</span>
            <span class="kpi-value" style="color: var(--danger)">{{ $summary['absent'] }}</span>
            <span class="kpi-foot">non justifiées</span>
        </div>
        <div class="card kpi">
            <span class="kpi-label">Congés</span>
            <span class="kpi-value">{{ $summary['conge'] }}</span>
            <span class="kpi-foot">jours couverts par un congé</span>
        </div>
    </div>

    <div class="card mb-16">
        <div class="card-head">
            <div>
                <h3>Pointage rapide du jour</h3>
                <div class="sub">{{ $today->locale('fr')->translatedFormat('l j F Y') }} · {{ $todayRecords->count() }} employé(s) déjà pointé(s)</div>
            </div>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <form method="POST" action="{{ route('attendances.check-in') }}" class="field">
                    @csrf
                    <label for="check_in_employee">Pointer une arrivée</label>
                    <div style="display:flex;gap:8px">
                        <select id="check_in_employee" name="employee_id" required>
                            <option value="">Employé…</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-success nowrap">Arrivée</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('attendances.check-out') }}" class="field">
                    @csrf
                    <label for="check_out_employee">Pointer un départ</label>
                    <div style="display:flex;gap:8px">
                        <select id="check_out_employee" name="employee_id" required>
                            <option value="">Employé…</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn nowrap">Départ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('attendances.index') }}" data-autosubmit>
            <div class="field">
                <label for="month">Mois</label>
                <input id="month" type="month" name="month" value="{{ $month }}">
            </div>
            <div class="field">
                <label for="employee">Employé</label>
                <select id="employee" name="employee">
                    <option value="">Tous</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(request('employee') == $employee->id)>{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">Statut</label>
                <select id="status" name="status">
                    <option value="">Tous</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Filtrer</button>
        </form>

        @if ($attendances->isEmpty())
            <div class="table-empty">Aucun pointage pour ce mois et ces filtres.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Date</th>
                            <th>Arrivée</th>
                            <th>Sortie</th>
                            <th>Heures</th>
                            <th>Statut</th>
                            <th>Note</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $attendance)
                            <tr>
                                <td>
                                    <div class="person">
                                        @include('partials.avatar', ['employee' => $attendance->employee, 'size' => 'avatar-sm'])
                                        <div>
                                            <div class="name">{{ $attendance->employee->full_name }}</div>
                                            <div class="sub">{{ $attendance->employee->department?->name ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="nowrap">{{ $attendance->date->locale('fr')->translatedFormat('D d/m/Y') }}</td>
                                <td>{{ $attendance->check_in ? substr($attendance->check_in, 0, 5) : '—' }}</td>
                                <td>{{ $attendance->check_out ? substr($attendance->check_out, 0, 5) : '—' }}</td>
                                <td>{{ $attendance->worked_hours ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $attendance->status === 'present' ? 'badge-green' : ($attendance->status === 'absent' ? 'badge-red' : ($attendance->status === 'retard' ? 'badge-amber' : 'badge-blue')) }}">{{ $attendance->status_label }}</span>
                                </td>
                                <td class="cell-sub">{{ $attendance->notes ?? '—' }}</td>
                                <td>
                                    <div class="row-actions">
                                        <form method="POST" action="{{ route('attendances.destroy', $attendance) }}" data-confirm="Supprimer ce pointage ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $attendances])
        @endif
    </div>
@endsection
