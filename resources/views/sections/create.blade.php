<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halaman Bagian') }}
        </h2>
    </x-slot> 

    <div class="max-w-4xl mx-auto py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-lg font-bold text-gray-800">Tambah Bagian Baru</h1>
                <a href="{{ route('bagian.index') }}" class="text-gray-600 hover:text-brand-dark flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>

        <!-- Menampilkan pesan error validasi jika ada -->
        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 border border-red-200">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Create -->
        <!-- Pastikan menambahkan enctype="multipart/form-data" karena ada upload gambar -->
        <form action="{{ route('bagian.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf <!-- CSRF Token Laravel (Wajib) -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Dropdown Departement --}}
                <div class="md:col-span-2">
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
                <div class="md:col-span-2">
                    <label for="division_id" class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>

                    <select name="division_id" id="division_id" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors" required>
                        <option value="">Pilih Departement Terlebih Dahulu</option>
                    </select>
                </div>

                <!-- Field Nama Bagian -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Bagian <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors"
                        placeholder="Masukkan bagian disini">
                </div>

                <!-- Field Keterangan / Deskripsi -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Deskripsi</label>
                    <textarea name="description" id="description" rows="4" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-dark focus:border-brand-dark outline-none transition-colors"
                            placeholder="Deskripsi singkat...">{{ old('description') }}</textarea>
                </div>

            </div>

            <!-- Tombol Aksi -->
            <div class="mt-8 flex justify-end">
                <a href="{{ route('divisions.index') }}" class="bg-white border border-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg mr-3 hover:bg-gray-50 transition-colors">Batal</a>
                <button type="submit" class="bg-green border border-green-700 hover:bg-green-accent text-green-700 font-medium py-2 px-8 rounded-lg transition-colors">Simpan</button>
            </div>
        </form>
        
    </div>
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
</script>