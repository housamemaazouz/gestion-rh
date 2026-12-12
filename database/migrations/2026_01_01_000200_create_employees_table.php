<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('matricule', 20)->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable()->unique();
            $table->string('phone', 30)->nullable();
            $table->string('position');
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('contract_type', ['CDI', 'CDD', 'Stage', 'Interim'])->default('CDI');
            $table->date('hire_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->unsignedSmallInteger('annual_leave_days')->default(18);
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('address')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
