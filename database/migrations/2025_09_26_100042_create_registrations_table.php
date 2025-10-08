<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('membership_type');
            $table->string('fullname');
            $table->boolean('fullname_private')->default(false);
            $table->date('date_of_birth');
            $table->boolean('date_of_birth_private')->default(false);
            $table->string('graduated_from');
            $table->boolean('graduated_from_private')->default(false);
            $table->string('duration_of_study');
            $table->boolean('duration_of_study_private')->default(false);
            $table->string('field_of_study');
            $table->boolean('field_of_study_private')->default(false);
            $table->string('degree_obtained');
            $table->boolean('degree_obtained_private')->default(false);
            $table->string('scholarship');
            $table->boolean('scholarship_private')->default(false);
            $table->string('address');
            $table->boolean('address_private')->default(false);
            $table->string('email')->unique();
            $table->boolean('email_private')->default(false);
            $table->string('phone');
            $table->boolean('phone_private')->default(false);
            $table->string('occupation')->nullable();
            $table->boolean('occupation_private')->default(false);
            $table->string('organization')->nullable();
            $table->boolean('organization_private')->default(false);
            $table->string('image')->nullable();
            $table->boolean('image_private')->default(false);
            $table->string('document')->nullable();
            $table->boolean('document_private')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
