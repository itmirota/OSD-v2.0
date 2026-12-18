<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'nip',
        'attendance_number',
        'name',
        'nickname',
        'position_id',
        'section_id',
        'work_area_id',
        'employment_status',
        'birth_place',
        'birth_date',
        'chinese_zodiac',
        'zodiac_sign',
        'weton_sign',
        'gender',
        'last_education',
        'major',
        'blood_type',
        'religion',
        'province_ktp_id',
        'regence_ktp_id',
        'district_ktp_id',
        'village_ktp_id',
        'ktp_address',
        'ktp_postal_code',
        'province_domicile_id',
        'regence_domicile_id',
        'district_domicile_id',
        'village_domicile_id',
        'domicile_postal_code',
        'domicile_address',
        'phone_number',
        'national_id_number',
        'family_card_number',
        'social_security_number',
        'tax_id_number',
        'join_date',
        'contract_end_date',
        'resignation_date',
        'last_contract_date',
        'termination_reason',
        'contract_duration',
        'annual_leave_quota',
        'remaining_leave',
        'personal_email',
        'work_email',
        'mother_name',
        'father_name',
        'marital_status',
        'spouse_name',
        'spouse_phone_number',
        'children_names',
        'emergency_contact_1_name',
        'emergency_contact_1_phone',
        'emergency_contact_1_relationship',
        'emergency_contact_2_name',
        'emergency_contact_2_phone',
        'emergency_contact_2_relationship',
        'is_active',
        'warning_level',
        'nationality',
        'updated_by',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function workArea()
    {
        return $this->belongsTo(WorkArea::class, 'work_area_id');
    }
}
