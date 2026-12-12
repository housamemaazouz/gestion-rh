@php
    $employee = $certificate->employee;
    $company = config('company');
    $isActive = $employee->status === 'actif';
    $civility = 'M./Mme';
@endphp
<style>
    .doc { background: #fff; color: #1a1a1a; font-family: "DejaVu Sans", Helvetica, Arial, sans-serif; font-size: 12px; line-height: 1.65; }
    .doc-inner { padding: 34px 42px 40px; border: 1px solid #d7dbe0; border-radius: 6px; }
    .doc-head { display: flex; justify-content: space-between; gap: 20px; border-bottom: 2px solid #1f2937; padding-bottom: 14px; margin-bottom: 26px; }
    .doc-company-name { font-size: 16px; font-weight: bold; letter-spacing: .01em; }
    .doc-company-meta { font-size: 10px; color: #4b5563; line-height: 1.55; }
    .doc-ref { text-align: right; font-size: 10px; color: #4b5563; line-height: 1.6; white-space: nowrap; }
    .doc-title { text-align: center; font-size: 15px; font-weight: bold; letter-spacing: .14em; text-transform: uppercase; margin: 6px 0 4px; }
    .doc-subtitle { text-align: center; font-size: 10.5px; color: #6b7280; margin-bottom: 26px; }
    .doc p { margin: 0 0 12px; text-align: justify; }
    .doc .doc-employee { margin: 18px 0; padding: 12px 14px; background: #f6f7f9; border-left: 3px solid #4338ca; font-size: 11.5px; }
    .doc .doc-employee strong { font-size: 12.5px; }
    .doc-sign { margin-top: 40px; text-align: right; font-size: 11px; }
    .doc-sign .line { display: inline-block; text-align: center; min-width: 210px; }
    .doc-sign .stamp { margin-top: 44px; border-top: 1px solid #9ca3af; padding-top: 5px; color: #4b5563; }
    .doc-foot { margin-top: 26px; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 8.5px; color: #9ca3af; text-align: center; }
</style>

<div class="doc">
    <div class="doc-inner">
        <div class="doc-head">
            <div>
                <div class="doc-company-name">{{ $company['name'] }}</div>
                <div class="doc-company-meta">
                    {{ $company['legal_form'] }}<br>
                    {{ $company['address'] }} — {{ $company['city'] }}<br>
                    Tél. {{ $company['phone'] }} · {{ $company['email'] }}<br>
                    {{ $company['rc'] }} · {{ $company['cnss'] }} · ICE {{ $company['ice'] }}
                </div>
            </div>
            <div class="doc-ref">
                Référence : <strong>{{ $certificate->reference }}</strong><br>
                Émis le : {{ $certificate->issued_on->format('d/m/Y') }}<br>
                Objet : {{ $certificate->purpose_label }}
            </div>
        </div>

        <div class="doc-title">Certificat de travail</div>
        <div class="doc-subtitle">Attestation d'emploi délivrée par l'employeur</div>

        <p>
            Nous soussignés, <strong>{{ $company['name'] }}</strong>, {{ $company['legal_form'] }}, dont le siège social est situé
            à {{ $company['address'] }}, {{ $company['city'] }}, immatriculée au registre du commerce sous la référence
            {{ $company['rc'] }} et affiliée à la CNSS sous le numéro {{ $company['cnss'] }}, attestons par la présente que :
        </p>

        <div class="doc-employee">
            <strong>{{ $civility }} {{ mb_strtoupper($employee->last_name) }} {{ $employee->first_name }}</strong><br>
            Matricule : {{ $employee->matricule }}@if ($employee->birth_date) · Né(e) le {{ $employee->birth_date->format('d/m/Y') }}@endif<br>
            Poste : {{ $employee->position }} — Département {{ $employee->department?->name ?? 'non affecté' }}<br>
            Contrat : {{ $employee->contract_type }} · Date d'embauche : {{ $employee->hire_date->format('d/m/Y') }}
        </div>

        <p>
            est employé(e) au sein de notre société depuis le <strong>{{ $employee->hire_date->format('d/m/Y') }}</strong>
            en qualité de <strong>{{ $employee->position }}</strong>, dans le cadre d'un contrat de travail de type
            {{ $employee->contract_type }}.
        </p>

        <p>
            @if ($isActive)
                À la date de délivrance du présent certificat, l'intéressé(e) fait toujours partie de notre effectif.
            @elseif ($employee->status === 'suspendu')
                À la date de délivrance du présent certificat, le contrat de l'intéressé(e) est suspendu.
            @else
                L'intéressé(e) a quitté notre société le {{ $employee->end_date?->format('d/m/Y') ?? 'date non précisée' }}.
            @endif
            L'intéressé(e) a exercé ses fonctions avec sérieux et professionnalisme.
        </p>

        <p>
            La présente attestation est délivrée à l'intéressé(e) à sa demande, dans le cadre de la démarche suivante :
            <strong>{{ mb_strtolower($certificate->purpose_label) }}</strong>. Elle est établie pour servir et valoir ce que de droit.
        </p>

        <div class="doc-sign">
            <div class="line">
                Fait à {{ $company['city'] }}, le {{ $certificate->issued_on->format('d/m/Y') }}<br><br>
                <strong>{{ $company['hr_manager'] }}</strong>
                <div class="stamp">{{ $company['hr_manager_title'] }}</div>
            </div>
        </div>

        <div class="doc-foot">
            {{ $company['name'] }} · {{ $company['address'] }}, {{ $company['city'] }} · {{ $company['patente'] }} ·
            Document généré par GestRH le {{ now()->format('d/m/Y à H:i') }}
        </div>
    </div>
</div>
