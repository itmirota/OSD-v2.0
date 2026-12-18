<?php

namespace App\Http\Controllers;


//import model
use App\Models\Employee; 
use App\Models\Position; 
use App\Models\WorkArea; 
use App\Models\Departement; 

use App\Services\EmployeeNipService;
use Illuminate\Support\Facades\DB;


//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index() : View
    {
        //get all employees
        $employees = Employee::with([
            'section',
            'position',
            'workArea'
        ])->where('is_active', 1)->paginate(10);

        //render view with employees
        return view('employees.index', compact('employees'));
    }

    public function inactiveEmployee() : View
    {
        //get all employees
        $employees = Employee::with([
            'section',
            'position',
            'workArea'
        ])->where('is_active', 0)->paginate(10);

        //render view with employees
        return view('employees.index', compact('employees'));
    }

    public function create() : View
    {
        $work_areas = WorkArea::all();
        $positions = Position::all();
        $departements = Departement::all();
        $maxNIP =  Employee::max('nip') + 1;

        return view('employees.create', compact('work_areas','positions', 'departements', 'maxNIP'));
    }

    public function store(Request $request, EmployeeNipService $nipService)
    {
        $validated = $request->validate([
            // Identitas
            'attendance_number' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',

            // Organisasi
            'position_id' => 'required|exists:positions,id',
            'section_id' => 'required|exists:sections,id',
            'work_area_id' => 'required|exists:work_areas,id',
            'employment_status' => 'nullable|string|max:20',

            // Data pribadi
            'birth_place' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:L,P',
            'blood_type' => 'nullable|string|max:5',
            'religion' => 'nullable|string',
            'nationality' => 'nullable|string',
            'last_education' => 'nullable|string',
            'major' => 'nullable|string',

            // Kontak dan dokumen
            'personal_email' => 'nullable|email',
            'work_email' => 'nullable|email',
            'phone_number' => 'nullable|string|max:20',
            'national_id_number' => 'nullable|string|max:30',
            'family_card_number' => 'nullable|string|max:30',
            'social_security_number' => 'nullable|string|max:30',
            'tax_id_number' => 'nullable|string',

            // Alamat KTP
            'province_ktp_id' => 'nullable|integer',
            'regence_ktp_id' => 'nullable|integer',
            'district_ktp_id' => 'nullable|integer',
            'village_ktp_id' => 'nullable|integer',
            'ktp_address' => 'nullable|string',
            'ktp_postal_code' => 'nullable|string',

            // Alamat domisili
            'province_domicile_id' => 'nullable|integer',
            'regence_domicile_id' => 'nullable|integer',
            'district_domicile_id' => 'nullable|integer',
            'village_domicile_id' => 'nullable|integer',
            'domicile_address' => 'nullable|string',
            'domicile_postal_code' => 'nullable|string',

            // Pekerjaan
            'join_date' => 'required|date',
            'contract_duration' => 'nullable|integer|min:1',
            'contract_end_date' => 'nullable|date',
            'last_contract_date' => 'nullable|date',
            'resignation_date' => 'nullable|date',
            'termination_reason' => 'nullable|string',

            // Keluarga
            'mother_name' => 'nullable|string',
            'father_name' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'spouse_name' => 'nullable|string',
            'spouse_phone_number' => 'nullable|string',
            'children_names' => 'nullable|string',

            // Kontak darurat
            'emergency_contact_1_name' => 'nullable|string',
            'emergency_contact_1_phone' => 'nullable|string',
            'emergency_contact_1_relationship' => 'nullable|string',
            'emergency_contact_2_name' => 'nullable|string',
            'emergency_contact_2_phone' => 'nullable|string',
            'emergency_contact_2_relationship' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $nipService) {

            $nipNumber = $nipService->generateNextPlaintextNip();

            Employee::create(array_merge($validated, [
                'nip' => 'MRT' . $nipNumber,
                'is_active' => true,
                'warning_level' => 0,
                'updated_by' => auth()->id(),
            ]));

        });

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil disimpan.');
    }
}