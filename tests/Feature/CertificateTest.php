<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_certificate_can_be_generated_and_downloaded_as_pdf(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $employee = Employee::where('status', 'actif')->firstOrFail();

        $response = $this->actingAs($admin)->post('/certificates', [
            'employee_id' => $employee->id,
            'issued_on' => now()->toDateString(),
            'purpose' => 'Ouverture de compte bancaire',
        ]);

        $certificate = Certificate::where('employee_id', $employee->id)
            ->where('purpose', 'Ouverture de compte bancaire')
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('certificates.show', $certificate));
        $this->assertStringStartsWith('CERT-', $certificate->reference);

        $this->actingAs($admin)->get(route('certificates.show', $certificate))->assertOk()->assertSee('Certificat de travail');

        $pdf = $this->actingAs($admin)->get(route('certificates.pdf', $certificate));
        $pdf->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('content-type'));
    }

    public function test_certificate_references_are_unique(): void
    {
        $year = (int) now()->year;
        $first = Certificate::nextReference($year);
        Certificate::create([
            'employee_id' => Employee::firstOrFail()->id,
            'reference' => $first,
            'issued_on' => now()->toDateString(),
            'purpose' => 'Visa',
        ]);

        $this->assertNotSame($first, Certificate::nextReference($year));
    }
}
