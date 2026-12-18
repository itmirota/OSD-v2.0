<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halaman Bagian') }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="font-bold">Manajemen Bagian</h1>
        <a href="{{ route('bagian.create') }}" class="bg-green-600 text-white text-sm px-2 py-2 rounded-lg hover:bg-green-700">Tambah Divisi</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-4">ID</th>
                    <th class="p-4">Nama Bagian</th>
                    <th class="p-4">Nama Divisi</th>
                    <th class="p-4">Nama Departement</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sections as $section)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4">{{ $loop->iteration }}</td>
                    <td class="p-4 font-semibold">{{ $section->name }}</td>
                    <td class="p-4 font-semibold">{{ $section->division->name}}</td>
                    <td class="p-4 font-semibold">{{ $section->division->departement->name}}</td>
                    <td class="p-4 flex space-x-2">
                        <a href="{{ route('bagian.edit', $section->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('bagian.destroy', $section->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>
