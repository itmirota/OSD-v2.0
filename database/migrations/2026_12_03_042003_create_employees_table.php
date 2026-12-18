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
        Schema::create('employees', function (Blueprint $table) {
            // primary key
            $table->id();

            // employee identity
            $table->string('nip','20');
            $table->string('attendance_number','20')->nullable();
            $table->string('name','255');
            $table->string('nickname','255')->nullable();

            // organization
            $table->foreignId('position_id')->constrained('positions');
            $table->foreignId('section_id')->constrained('sections');
            $table->foreignId('work_area_id')->constrained('work_areas');
            $table->string('employment_status',20)->nullable();

            // personal information
            $table->string('birth_place', 20)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('chinese_zodiac', 20)->nullable();
            $table->string('zodiac_sign', 20)->nullable();
            $table->string('weton_sign',20)->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('last_education')->nullable();
            $table->string('major')->nullable();
            $table->string('blood_type',5)->nullable();
            $table->string('religion')->nullable();

            // address
            $table->foreignId('province_ktp_id')->nullable()->default(0);
            $table->foreignId('regence_ktp_id')->nullable()->default(0);
            $table->foreignId('district_ktp_id')->nullable()->default(0);
            $table->foreignId('village_ktp_id')->nullable()->default(0);
            $table->text('ktp_address')->nullable();
            $table->string('ktp_postal_code')->nullable();
            $table->foreignId('province_domicile_id')->nullable()->default(0);
            $table->foreignId('regence_domicile_id')->nullable()->default(0);
            $table->foreignId('district_domicile_id')->nullable()->default(0);
            $table->foreignId('village_domicile_id')->nullable()->default(0);
            $table->string('domicile_postal_code')->nullable();
            $table->text('domicile_address')->nullable();

            // contact
            $table->string('phone_number',20)->nullable();
            $table->string('national_id_number',30)->nullable();
            $table->string('family_card_number',30)->nullable();
            $table->string('social_security_number',30)->nullable();
            $table->string('tax_id_number')->nullable();

            // employment
            $table->date('join_date');
            $table->date('contract_end_date')->nullable();
            $table->date('resignation_date')->nullable();
            $table->date('last_contract_date')->nullable();
            $table->string('termination_reason')->nullable();
            $table->unsignedInteger('contract_duration')->nullable();
            $table->unsignedInteger('annual_leave_quota')->nullable();
            $table->unsignedInteger('remaining_leave')->nullable();
            $table->string('personal_email')->nullable();
            $table->string('work_email')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('spouse_phone_number')->nullable();
            $table->string('children_names')->nullable();
            $table->string('emergency_contact_1_name')->nullable();
            $table->string('emergency_contact_1_phone')->nullable();
            $table->string('emergency_contact_1_relationship')->nullable();
            $table->string('emergency_contact_2_name')->nullable();
            $table->string('emergency_contact_2_phone')->nullable();
            $table->string('emergency_contact_2_relationship')->nullable();

            // employee status
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('warning_level')->default(0);
            $table->string('nationality')->nullable();

            // audit
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
