@extends('layouts.app')

@section('title', $employee->full_name)
@section('heading', 'Fiche employé')
@section('subheading', $employee->matricule.' · '.$employee->position)

@section('content')
    <div class="card mb-16">
        <div class="card-body" style="display:flex;gap:18px;align-items:center;flex-wrap:wrap">
            @include('partials.avatar', ['employee' => $employee, 'size' => 'avatar-lg'])
            <div style="min-width:220px">
                <h2 style="font-size:19px">{{ $employee->full_name }}</h2>
                <div class="muted small">{{ $employee->position }} · {{ $employee->department?->name ?? 'Sans département' }}</div>
                <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap">
                    <span class="badge {{ $employee->status === 'actif' ? 'badge-green' : ($employee->status === 'suspendu' ? 'badge-amber' : 'badge-gray') }}">{{ $employee->status_label }}</span>
                    <span class="badge badge-gray">{{ $employee->contract_type }}</span>
                    @if ($employee->isOnLeaveOn())
                        <span class="badge badge-amber">En congé aujourd'hui</span>
                    @endif
                </div>
            </div>
            <div class="page-actions" style="margin-left:auto">
                <a class="btn" href="{{ route('certificates.create', ['employee' => $employee->id]) }}">Certificat de travail</a>
                <a class="btn" href="{{ route('leaves.create', ['employee' => $employee->id]) }}">Nouveau congé</a>
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-primary" href="{{ route('employees.edit', $employee) }}">Modifier</a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-2-1">
        <div class="stack">
            <section class="card">
                <div class="card-head"><h3>Informations personnelles et contractuelles</h3></div>
                <div class="card-body">
                    <dl class="def-list">
                        <dt>Matricule</dt><dd>{{ $employee->matricule }}</dd>
                        <dt>E-mail</dt><dd>{{ $employee->email ?? '—' }}</dd>
                        <dt>Téléphone</dt><dd>{{ $employee->phone ?? '—' }}</dd>
                        <dt>Date de naissance</dt><dd>{{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</dd>
                        <dt>Adresse</dt><dd>{{ $employee->address ?? '—' }}</dd>
                        <dt>Département</dt><dd>{{ $employee->department?->name ?? 'Non affecté' }}</dd>
                        <dt>Date d'embauche</dt><dd>{{ $employee->hire_date->format('d/m/Y') }}</dd>
                        <dt>Ancienneté</dt><dd>{{ $employee->hire_date->diffForHumans(short: true) }}</dd>
                        <dt>Fin de contrat</dt><dd>{{ $employee->end_date?->format('d/m/Y') ?? 'Indéterminée' }}</dd>
                        <dt>Salaire brut</dt><dd>{{ $employee->salary ? number_format((float) $employee->salary, 2, ',', ' ').' DH' : 'Non renseigné' }}</dd>
                        <dt>Notes</dt><dd>{{ $employee->notes ?: '—' }}</dd>
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Historique des congés</h3>
                        <div class="sub">8 dernières demandes</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('leaves.index', ['employee' => $employee->id]) }}">Tout voir</a>
                </div>
                @if ($leaves->isEmpty())
                    <div class="table-empty">Aucune demande de congé enregistrée.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr><th>Type</th><th>Période</th><th class="num">Jours</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    <tr>
                                        <td>{{ $leave->type_label }}</td>
                                        <td class="nowrap">{{ $leave->start_date->format('d/m/Y') }} → {{ $leave->end_date->format('d/m/Y') }}</td>
                                        <td class="num">{{ $leave->days }}</td>
                                        <td>
                                            <span class="badge {{ $leave->status === 'approuve' ? 'badge-green' : ($leave->status === 'refuse' ? 'badge-red' : 'badge-amber') }}">{{ $leave->status_label }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Derniers pointages</h3>
                        <div class="sub">10 derniers enregistrements</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('attendances.index', ['employee' => $employee->id]) }}">Vue mensuelle</a>
                </div>
                @if ($attendances->isEmpty())
                    <div class="table-empty">Aucun pointage enregistré.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr><th>Date</th><th>Arrivée</th><th>Sortie</th><th>Heures</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($attendances as $attendance)
                                    <tr>
                                        <td class="nowrap">{{ $attendance->date->locale('fr')->translatedFormat('D d/m/Y') }}</td>
                                        <td>{{ $attendance->check_in ? substr($attendance->check_in, 0, 5) : '—' }}</td>
                                        <td>{{ $attendance->check_out ? substr($attendance->check_out, 0, 5) : '—' }}</td>
                                        <td>{{ $attendance->worked_hours ?? '—' }}</td>
                                        <td>
                                            <span class="badge {{ $attendance->status === 'present' ? 'badge-green' : ($attendance->status === 'absent' ? 'badge-red' : ($attendance->status === 'retard' ? 'badge-amber' : 'badge-blue')) }}">{{ $attendance->status_label }}</span>
                                        </td>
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
                        <h3>Solde de congés {{ $balance['year'] }}</h3>
                        <div class="sub">Congé annuel</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="solde">
                        <div class="item">
                            <div class="label">Droit</div>
                            <div class="value">{{ $balance['allowance'] }}</div>
                        </div>
                        <div class="item">
                            <div class="label">Pris</div>
                            <div class="value">{{ $balance['used'] }}</div>
                        </div>
                        <div class="item">
                            <div class="label">En attente</div>
                            <div class="value">{{ $balance['pending'] }}</div>
                        </div>
                        <div class="item">
                            <div class="label">Restant</div>
                            <div class="value" style="color: {{ $balance['remaining'] > 0 ? 'var(--success)' : 'var(--danger)' }}">{{ $balance['remaining'] }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head"><h3>Présences du mois</h3></div>
                <div class="card-body">
                    <div class="solde">
                        <div class="item">
                            <div class="label">Présences</div>
                            <div class="value">{{ $attendanceSummary['present'] }}</div>
                        </div>
                        <div class="item">
                            <div class="label">Absences</div>
                            <div class="value">{{ $attendanceSummary['absent'] }}</div>
                        </div>
                        <div class="item">
                            <div class="label">Congés</div>
                            <div class="value">{{ $attendanceSummary['leave'] }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Prochains shifts</h3>
                        <div class="sub">Planning à venir</div>
                    </div>
                </div>
                @if ($shifts->isEmpty())
                    <div class="table-empty">Aucun shift planifié.</div>
                @else
                    <div class="list">
                        @foreach ($shifts as $shift)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ $shift->date->locale('fr')->translatedFormat('D d F') }}</div>
                                    <div class="sub">{{ $shift->start_time ? substr($shift->start_time, 0, 5).' – '.substr($shift->end_time, 0, 5) : 'Repos' }}</div>
                                </div>
                                <div class="end">
                                    <span class="badge {{ $shift->type === 'Nuit' ? 'badge-violet' : ($shift->type === 'Apres-midi' ? 'badge-blue' : ($shift->type === 'Repos' ? 'badge-gray' : 'badge-green')) }}">{{ $shift->type_label }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card">
                <div class="card-head">
                    <div>
                        <h3>Certificats de travail</h3>
                        <div class="sub">{{ $employee->certificates->count() }} document(s)</div>
                    </div>
                    <a class="btn btn-sm spacer" href="{{ route('certificates.create', ['employee' => $employee->id]) }}">Générer</a>
                </div>
                @if ($employee->certificates->isEmpty())
                    <div class="table-empty">Aucun certificat généré.</div>
                @else
                    <div class="list">
                        @foreach ($employee->certificates->sortByDesc('issued_on') as $certificate)
                            <div class="list-item">
                                <div class="grow">
                                    <div class="title">{{ $certificate->reference }}</div>
                                    <div class="sub">{{ $certificate->purpose_label }} · {{ $certificate->issued_on->format('d/m/Y') }}</div>
                                </div>
                                <div class="end">
                                    <a class="btn btn-sm" href="{{ route('certificates.pdf', $certificate) }}">PDF</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
