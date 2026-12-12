@extends('layouts.app')

@section('title', 'Congés')
@section('heading', 'Congés')
@section('subheading', 'Demandes, validations et soldes')

@section('content')
    <div class="page-head">
        <div>
            <h2>Demandes de congés</h2>
            <div class="sub">{{ $counts['en_attente'] }} en attente · {{ $counts['approuve'] }} approuvées · {{ $counts['refuse'] }} refusées</div>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('leaves.create') }}">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Nouvelle demande
            </a>
        </div>
    </div>

    <div class="card">
        <div class="tabs">
            <a class="tab {{ ! $status ? 'is-active' : '' }}" href="{{ route('leaves.index', request()->except('status', 'page')) }}">Toutes <span class="count">{{ $counts['all'] }}</span></a>
            <a class="tab {{ $status === 'en_attente' ? 'is-active' : '' }}" href="{{ route('leaves.index', array_merge(request()->except('page'), ['status' => 'en_attente'])) }}">En attente <span class="count">{{ $counts['en_attente'] }}</span></a>
            <a class="tab {{ $status === 'approuve' ? 'is-active' : '' }}" href="{{ route('leaves.index', array_merge(request()->except('page'), ['status' => 'approuve'])) }}">Approuvées <span class="count">{{ $counts['approuve'] }}</span></a>
            <a class="tab {{ $status === 'refuse' ? 'is-active' : '' }}" href="{{ route('leaves.index', array_merge(request()->except('page'), ['status' => 'refuse'])) }}">Refusées <span class="count">{{ $counts['refuse'] }}</span></a>
        </div>

        <form class="filters" method="GET" action="{{ route('leaves.index') }}" data-autosubmit>
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="field grow">
                <label for="q">Rechercher</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nom ou matricule">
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
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">Tous</option>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Filtrer</button>
        </form>

        @if ($leaves->isEmpty())
            <div class="table-empty">Aucune demande pour ces critères.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Type</th>
                            <th>Période</th>
                            <th class="num">Jours</th>
                            <th>Statut</th>
                            <th>Décision</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leaves as $leave)
                            <tr>
                                <td>
                                    <div class="person">
                                        @include('partials.avatar', ['employee' => $leave->employee, 'size' => 'avatar-sm'])
                                        <div>
                                            <div class="name"><a href="{{ route('employees.show', $leave->employee) }}">{{ $leave->employee->full_name }}</a></div>
                                            <div class="sub">{{ $leave->employee->department?->name ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-gray">{{ $leave->type_label }}</span></td>
                                <td class="nowrap">{{ $leave->start_date->format('d/m/Y') }} → {{ $leave->end_date->format('d/m/Y') }}</td>
                                <td class="num">{{ $leave->days }}</td>
                                <td>
                                    <span class="badge {{ $leave->status === 'approuve' ? 'badge-green' : ($leave->status === 'refuse' ? 'badge-red' : 'badge-amber') }}">{{ $leave->status_label }}</span>
                                </td>
                                <td class="cell-sub">
                                    @if ($leave->decidedBy)
                                        {{ $leave->decidedBy->name }}<br>{{ $leave->decided_at?->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($leave->status === 'en_attente')
                                        <div class="row-actions" style="align-items:flex-start">
                                            <form method="POST" action="{{ route('leaves.approve', $leave) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Approuver</button>
                                            </form>
                                            <details style="position:relative">
                                                <summary class="btn btn-sm" style="list-style:none">Refuser</summary>
                                                <form method="POST" action="{{ route('leaves.reject', $leave) }}" style="position:absolute;right:0;z-index:5;background:#fff;border:1px solid var(--border);border-radius:10px;padding:12px;width:260px;box-shadow:var(--shadow);margin-top:6px">
                                                    @csrf
                                                    <div class="field">
                                                        <label for="comment-{{ $leave->id }}">Motif du refus</label>
                                                        <textarea id="comment-{{ $leave->id }}" name="decision_comment" rows="3" placeholder="Ex. effectif insuffisant sur la période"></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-sm btn-danger btn-block mt-16">Confirmer le refus</button>
                                                </form>
                                            </details>
                                        </div>
                                    @else
                                        <div class="row-actions">
                                            <form method="POST" action="{{ route('leaves.destroy', $leave) }}" data-confirm="Supprimer cette demande de congé ?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-ghost">Supprimer</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @if ($leave->reason || $leave->decision_comment)
                                <tr>
                                    <td colspan="7" class="cell-sub" style="padding-top:0">
                                        @if ($leave->reason)<div><strong>Motif :</strong> {{ $leave->reason }}</div>@endif
                                        @if ($leave->decision_comment)<div><strong>Commentaire RH :</strong> {{ $leave->decision_comment }}</div>@endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $leaves])
        @endif
    </div>
@endsection
