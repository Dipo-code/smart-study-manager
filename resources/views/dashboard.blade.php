<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $semester->name }}
        </h2>
    </x-slot>

    
    <div class="p-12">
        @if (!$semester)
            <p class="text-3xl text-red-500 semi-bold">Pilih Semeter Aktif Dulu!</p>
        @endif

    {{-- LIST MATAKULIAH --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        @foreach ($mataKuliahs as $matkul)
        <a href="{{ route('matakuliah.show', $matkul->id) }}">
            <div class="p-4 border shadow bg-white rounded">
                <h2 class="text-lg font-bold">
                    {{ $matkul->name }}
                </h2>

                <p class="text-sm text-gray-500">
                    Matakuliah
                </p>
            </div>
        </a>
        @endforeach
    </div>
    </div>
</x-app-layout>
