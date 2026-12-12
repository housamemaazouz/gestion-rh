<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = Certificate::query()
            ->with(['employee.department', 'issuedBy'])
            ->when($request->filled('employee'), fn ($q) => $q->where('employee_id', $request->integer('employee')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where('reference', 'like', $term)
                    ->orWhereHas('employee', fn ($sub) => $sub->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term));
            })
            ->orderByDesc('issued_on')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('certificates.index', [
            'certificates' => $certificates,
            'employees' => Employee::orderBy('last_name')->get(),
            'thisYear' => Certificate::whereYear('issued_on', now()->year)->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('certificates.create', [
            'certificate' => new Certificate([
                'issued_on' => now()->toDateString(),
                'purpose' => 'Demarche administrative',
                'employee_id' => $request->integer('employee') ?: null,
            ]),
            'employees' => Employee::with('department')->orderBy('last_name')->get(),
            'purposes' => Certificate::PURPOSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'issued_on' => ['required', 'date'],
            'purpose' => ['required', 'in:'.implode(',', array_keys(Certificate::PURPOSES))],
        ], [
            'employee_id.required' => 'Choisissez un employé.',
            'issued_on.required' => "La date d'émission est obligatoire.",
        ]);

        $certificate = Certificate::create([
            'employee_id' => $data['employee_id'],
            'issued_on' => $data['issued_on'],
            'purpose' => $data['purpose'],
            'reference' => Certificate::nextReference((int) Carbon::parse($data['issued_on'])->year),
            'issued_by' => $request->user()->id,
        ]);

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'Certificat de travail '.$certificate->reference.' généré.');
    }

    public function show(Certificate $certificate): View
    {
        $certificate->load(['employee.department', 'issuedBy']);

        return view('certificates.show', compact('certificate'));
    }

    public function pdf(Certificate $certificate): Response
    {
        $certificate->load(['employee.department', 'issuedBy']);

        $pdf = Pdf::loadView('certificates.pdf', [
            'certificate' => $certificate,
            'company' => config('company'),
        ])->setPaper('a4');

        $filename = 'certificat-'.$certificate->employee->matricule.'-'.$certificate->reference.'.pdf';

        return $pdf->download($filename);
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return redirect()->route('certificates.index')->with('success', 'Certificat supprimé.');
    }
}
