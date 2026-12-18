<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halaman Karyawan '.(request()->routeIs('employees.index') ? '':'Non-Aktif')) }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="font-bold">Manajemen Karyawan {{(request()->routeIs('employees.index') ? '':'Non-Aktif')}}</h1>

        @if(request()->routeIs('employees.index'))
        <a href="{{ route('employees.create') }}" class="bg-green-600 text-white text-sm px-2 py-2 rounded-lg hover:bg-green-700">Tambah Data</a>
        @endif

    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif
    <div class="w-full overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-max w-full divide-y divide-gray-200 bg-white text-left text-sm text-gray-700">
            <thead class="bg-gray-50 text-xs font-medium uppercase tracking-wider text-gray-600">
                <tr>
                    <th scope="col" class="sticky left-0 z-20 bg-gray-100 px-4 py-3">Nama</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">No. Absensi</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Posisi</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Status</th>
                    @if (request()->routeIs('employees.index'))
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Durasi Kontrak</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Kuota Cuti</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Sisa Cuti</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Peringatan</th>
                    @else
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Tanggal Keluar</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Alasan</th>
                    @endif
                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($employees as $employee)
                    <tr class="group hover:bg-gray-50 transition-colors">
                        <td class="sticky left-0 z-10 bg-white px-4 py-3 whitespace-nowrap font-medium text-gray-900">
                            {{ $employee->name }}<br>
                            <span class="text-xs font-light">{{ $employee->section?->name ?? '-' }}</span><br>
                            <span class="text-xs font-light">Area {{ $employee->workArea?->name ?? '-' }}</span><br>
                            <span class="text-xs font-light">MRT{{ $employee->nip }}</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->attendance_number }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->position->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if ($employee->employment_status == 'tetap')
                                <x-ui.badge variant="success">PKWT</x-ui.badge>
                            @else
                                <x-ui.badge variant="info">PKWTT</x-ui.badge>
                            @endif
                        </td>
                        @if (request()->routeIs('employees.index'))
                        <td class="px-2 py-3 whitespace-nowrap">{{ $employee->contract_duration == 0 ? '-' : $employee->contract_duration }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->annual_leave_quota }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->remaining_leave }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->warning_level == 0 ? "" : $employee->warning_level }}</td>
                        @else
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->resignation_date }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $employee->termination_reason }}</td>
                        @endif
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="63" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada data untuk ditampilkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="my-4">
    {{ $employees->onEachSide(1)->links() }}
    </div>
</x-app-layout>