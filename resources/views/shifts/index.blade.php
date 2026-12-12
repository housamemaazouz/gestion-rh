@extends('layouts.app')

@section('title', 'Plannings')
@section('heading', 'Plannings')
@section('subheading', 'Planning hebdomadaire des shifts')

@section('content')
    <div class="page-head">
        <div>
            <h2>Semaine du {{ $start->format('d/m/Y') }}</h2>
            <div class="sub">Du {{ $start->locale('fr')->translatedFormat('l j F') }} au {{ $start->copy()->addDays(6)->locale('fr')->translatedFormat('l j F Y') }}</div>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('shifts.index', ['week' => $start->copy()->subWeek()->toDateString(), 'department' => request('department'), 'employee' => request('employee')]) }}">‹ Semaine précédente</a>
            <a class="btn" href="{{ route('shifts.index', ['department' => request('department'), 'employee' => request('employee')]) }}">Cette semaine</a>
            <a class="btn" href="{{ route('shifts.index', ['week' => $start->copy()->addWeek()->toDateString(), 'department' => request('department'), 'employee' => request('employee')]) }}">Semaine suivante ›</a>
            <a class="btn btn-primary" href="{{ route('shifts.create', ['date' => $start->toDateString()]) }}">Ajouter un shift</a>
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('shifts.index') }}" data-autosubmit>
            <input type="hidden" name="week" value="{{ $start->toDateString() }}">
            <div class="field">
                <label for="department">Département</label>
                <select id="department" name="department">
                    <option value="">Tous</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="employee">Employé</label>
                <select id="employee" name="employee">
                    <option value="">Tous</option>
                    @foreach ($allEmployees as $employee)
                        <option value="{{ $employee->id }}" @selected(request('employee') == $employee->id)>{{ $employee->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Filtrer</button>
            <div style="margin-left:auto;display:flex;gap:12px;align-items:center;flex-wrap:wrap" class="small muted">
                <span><span class="slot slot-matin" style="display:inline-block;padding:2px 8px">Matin</span></span>
                <span><span class="slot slot-apres-midi" style="display:inline-block;padding:2px 8px">Après-midi</span></span>
                <span><span class="slot slot-nuit" style="display:inline-block;padding:2px 8px">Nuit</span></span>
                <span><span class="slot slot-repos" style="display:inline-block;padding:2px 8px">Repos</span></span>
            </div>
        </form>

        @if ($employees->isEmpty())
            <div class="table-empty">Aucun employé actif pour ce filtre.</div>
        @else
            <div class="table-wrap">
                <table class="planning">
                    <thead>
                        <tr>
                            <th style="text-align:left;padding-left:16px">Employé</th>
                            @foreach ($days as $day)
                                <th class="{{ $day->isToday() ? 'is-today' : '' }}">
                                    {{ $day->locale('fr')->translatedFormat('D') }}<br>{{ $day->format('d/m') }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="emp">
                                    <div class="person">
                                        @include('partials.avatar', ['employee' => $employee, 'size' => 'avatar-sm'])
                                        <div>
                                            <div class="name" style="font-weight:600">{{ $employee->full_name }}</div>
                                            <div class="sub">{{ $employee->department?->code ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                @foreach ($days as $day)
                                    @php $shift = $shifts->get($employee->id.'|'.$day->toDateString()); @endphp
                                    <td>
                                        @if ($shift)
                                            <a class="slot slot-{{ strtolower(str_replace('è', 'e', $shift->type)) }}" href="{{ route('shifts.edit', $shift) }}" title="Modifier ce shift">
                                                {{ $shift->type_label }}
                                                <small>{{ $shift->start_time ? substr($shift->start_time, 0, 5).'–'.substr($shift->end_time, 0, 5) : '—' }}</small>
                                            </a>
                                        @else
                                            <a class="slot-empty" href="{{ route('shifts.create', ['date' => $day->toDateString()]) }}" title="Planifier">+</a>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <p class="small muted mt-16">Cliquez sur un créneau pour le modifier. Un seul shift par employé et par jour : enregistrer un nouveau shift remplace l'ancien.</p>
@endsection
