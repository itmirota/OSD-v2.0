<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halaman Karyawan') }}
        </h2>
    </x-slot>
    
    <form action="{{ route('employees.store') }}" method="POST" class="space-y-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf

        {{-- 1. Data Pekerjaan & Status --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Data Pekerjaan & Status</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">NIP</label>
                    <input type="text" name="nip" value="{{ 'MRT'.$maxNIP }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" disabled readonly>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">No. Absensi</label>
                    <input type="text" name="attendance_number" value="{{ old('attendance_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Panggilan</label>
                    <input type="text" name="nickname" value="{{ old('nickname') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Posisi</label>
                    <select name="position_id" id="position_id" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors">
                        <option value="" disabled selected>-- Pilih posisi --</option>
                    
                        <!-- Melakukan perulangan (loop) untuk menampilkan semua nama kategori -->
                        @foreach($positions as $position)
                        <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                            {{ $position->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Area Kerja</label>
                    <select name="work_area_id_id" id="work_area_id_id" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors">
                        <option value="" disabled selected>-- Pilih area kerja --</option>
                        <!-- Melakukan perulangan (loop) untuk menampilkan semua nama kategori -->
                        @foreach($work_areas as $work_area)
                        <option value="{{ $work_area->id }}" {{ old('work_area_id') == $work_area->id ? 'selected' : '' }}>
                            {{ $work_area->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- Dropdown Departement --}}
                <div>
                    <label for="departement_id" class="block text-sm font-medium text-gray-700 mb-1">Departement</label>

                    <select id="departement_id"  required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors">
                        <option value="">Pilih Departement</option>

                        @foreach ($departements as $departement)
                            <option value="{{ $departement->id }}">
                                {{ $departement->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Dropdown Divisi --}}
                <div>
                    <label for="division_id" class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>

                    <select id="division_id" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors" required>
                        <option value="">Pilih Departement Terlebih Dahulu</option>
                    </select>
                </div>

                {{-- Dropdown Section --}}
                <div>
                    <label for="section_id" class="block text-sm font-medium text-gray-700 mb-1">Bagian</label>

                    <select name="section_id" id="section_id" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors" required>
                        <option value="">Pilih Divisi Terlebih Dahulu</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Status Kerja</label>
                    <input type="text" name="employment_status" value="{{ old('employment_status') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                    <input type="date" name="join_date" value="{{ old('join_date') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Durasi Kontrak</label>
                    <input type="text" name="contract_duration" value="{{ old('contract_duration') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>

        {{-- 2. Data Pribadi --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Data Pribadi</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <select name="gender" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('gender') == 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender') == 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Golongan Darah</label>
                    <input type="text" name="blood_type" value="{{ old('blood_type') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Agama</label>
                    <input type="text" name="religion" value="{{ old('religion') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kewarganegaraan</label>
                    <input type="text" name="nationality" value="{{ old('nationality') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
                    <input type="text" name="last_education" value="{{ old('last_education') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Jurusan</label>
                    <input type="text" name="major" value="{{ old('major') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>

        {{-- 3. Kontak & Dokumen --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Kontak & Dokumen</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Email Pribadi</label>
                    <input type="email" name="personal_email" value="{{ old('personal_email') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Email Kantor</label>
                    <input type="email" name="work_email" value="{{ old('work_email') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">No. Telepon</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">NIK</label>
                    <input type="text" name="national_id_number" value="{{ old('national_id_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">No. KK</label>
                    <input type="text" name="family_card_number" value="{{ old('family_card_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">No. BPJS / Jaminan Sosial</label>
                    <input type="text" name="social_security_number" value="{{ old('social_security_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">NPWP</label>
                    <input type="text" name="tax_id_number" value="{{ old('tax_id_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>

        {{-- 4. Alamat KTP --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Alamat KTP</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Provinsi KTP</label>
                    <input type="text" name="province_ktp_id" value="{{ old('province_ktp_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kab./Kota KTP</label>
                    <input type="text" name="regence_ktp_id" value="{{ old('regence_ktp_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kecamatan KTP</label>
                    <input type="text" name="district_ktp_id" value="{{ old('district_ktp_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kelurahan/Desa KTP</label>
                    <input type="text" name="village_ktp_id" value="{{ old('village_ktp_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kode Pos KTP</label>
                    <input type="text" name="ktp_postal_code" value="{{ old('ktp_postal_code') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700">Alamat KTP</label>
                    <textarea name="ktp_address" rows="2" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('ktp_address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- 5. Alamat Domisili --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Alamat Domisili</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Provinsi Domisili</label>
                    <input type="text" name="province_domicile_id" value="{{ old('province_domicile_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kab./Kota Domisili</label>
                    <input type="text" name="regence_domicile_id" value="{{ old('regence_domicile_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kecamatan Domisili</label>
                    <input type="text" name="district_domicile_id" value="{{ old('district_domicile_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kelurahan/Desa Domisili</label>
                    <input type="text" name="village_domicile_id" value="{{ old('village_domicile_id') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kode Pos Domisili</label>
                    <input type="text" name="domicile_postal_code" value="{{ old('domicile_postal_code') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-1 block text-sm font-medium text-gray-700">Alamat Domisili</label>
                    <textarea name="domicile_address" rows="2" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('domicile_address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- 6. Keluarga & Kontak Darurat --}}
        <div>
            <h3 class="mb-4 border-b border-gray-200 pb-2 text-base font-semibold text-gray-900">Keluarga & Kontak Darurat</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Status Pernikahan</label>
                    <input type="text" name="marital_status" value="{{ old('marital_status') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Pasangan</label>
                    <input type="text" name="spouse_name" value="{{ old('spouse_name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">No. Telp Pasangan</label>
                    <input type="text" name="spouse_phone_number" value="{{ old('spouse_phone_number') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Ibu</label>
                    <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Ayah</label>
                    <input type="text" name="father_name" value="{{ old('father_name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Nama Anak</label>
                    <input type="text" name="children_names" value="{{ old('children_names') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 1 (Nama)</label>
                    <input type="text" name="emergency_contact_1_name" value="{{ old('emergency_contact_1_name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 1 (Telp)</label>
                    <input type="text" name="emergency_contact_1_phone" value="{{ old('emergency_contact_1_phone') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 1 (Hubungan)</label>
                    <input type="text" name="emergency_contact_1_relationship" value="{{ old('emergency_contact_1_relationship') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 2 (Nama)</label>
                    <input type="text" name="emergency_contact_2_name" value="{{ old('emergency_contact_2_name') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 2 (Telp)</label>
                    <input type="text" name="emergency_contact_2_phone" value="{{ old('emergency_contact_2_phone') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Kontak Darurat 2 (Hubungan)</label>
                    <input type="text" name="emergency_contact_2_relationship" value="{{ old('emergency_contact_2_relationship') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>
        

        <div class="flex justify-end gap-3 border-t border-gray-200 pt-4">
            <button type="reset" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Reset
            </button>
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Simpan Data
            </button>
        </div>
    </form>
</x-app-layout>

<script>
document.getElementById('departement_id').addEventListener('change', function () {

    const departementId = this.value;
    const divisionSelect = document.getElementById('division_id');

    // Reset dropdown division
    divisionSelect.innerHTML = '<option value="">Memuat data...</option>';
    divisionSelect.disabled = true;

    if (!departementId) {
        divisionSelect.innerHTML =
            '<option value="">Pilih Departement Terlebih Dahulu</option>';
        return;
    }

    fetch(`/departements/${departementId}/divisions`)
        .then(response => response.json())
        .then(data => {

            divisionSelect.innerHTML =
                '<option value="">Pilih Division</option>';

            data.forEach(division => {
                const option = document.createElement('option');

                option.value = division.id;
                option.textContent = division.name;

                divisionSelect.appendChild(option);
            });

            divisionSelect.disabled = false;
        })
        .catch(error => {
            console.error(error);

            divisionSelect.innerHTML =
                '<option value="">Gagal memuat Division</option>';
        });
});

document.getElementById('division_id').addEventListener('change', function () {

    const divisionId = this.value;
    const sectionSelect = document.getElementById('section_id');

    // Reset dropdown section
    sectionSelect.innerHTML = '<option value="">Memuat data...</option>';
    sectionSelect.disabled = true;

    if (!divisionId) {
        sectionSelect.innerHTML =
            '<option value="">Pilih Bagian Terlebih Dahulu</option>';
        return;
    }

    fetch(`/divisions/${divisionId}/sections`)
        .then(response => response.json())
        .then(data => {

            sectionSelect.innerHTML =
                '<option value="">Pilih Bagian</option>';

            data.forEach(section => {
                const option = document.createElement('option');

                option.value = section.id;
                option.textContent = section.name;

                sectionSelect.appendChild(option);
            });

            sectionSelect.disabled = false;
        })
        .catch(error => {
            console.error(error);

            sectionSelect.innerHTML =
                '<option value="">Gagal memuat Bagian</option>';
        });
});
</script>