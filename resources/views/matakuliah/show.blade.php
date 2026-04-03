<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $matkul->name }}
        </h2>
        <p class="text-gray-500 text-sm">
            {{ $matkul->semester->name }}
        </p>
    </x-slot>

    <div class="p-12">
        {{-- TAB --}}
        <div class="flex gap-5 mb-6">
            <button class="px-3 py-2 bg-blue-500 text-white rounded">
                Tugas
            </button>
            <button class="px-3 py-2 bg-gray-200  rounded">
                Materi
            </button>
            <button class="px-3 py-2 bg-gray-200 rounded">
                Project
            </button>
        </div>
        
        {{-- CONTECT --}}

        {{-- TUGAS --}}
        <h2 class="font-semibold text-xl text-gray-800  mb-2">
            Tugas
        </h2>
        <form action="{{ route('tugas.store') }}" method="post" class="mb-4">
            @csrf
            <input type="hidden" name="mata_kuliah_id" value="{{ $matkul->id }}">
            <input type="text" name="judul" placeholder="Judul"
            class="border p-2 rounded">
            <input type="date" name="deadline"
            class="border p-2 rounded">
            <button class="bg-blue-500 text-white px-3 py-2 rounded">
                Tambah
            </button>
        </form>

        {{-- LIST TUGAS --}}
        @forelse ($tugas as $t )
            <div class="border p-3 mb-2 rounded bg-white shadow px-4 py-2">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-bold">{{$t->judul}}</h3>
        
                        <p class="text-sm text-gray-500">
                            Deadline: {{  $t->deadline ?? '-' }}
                        </p>
                    </div>
                    <span class="text-xs bg-gray-200 px-2 py-1 rounded ">
                        {{ $t->status }}
                    </span>

                </div>
                {{-- CATATAN --}}
                <form action="{{ route('catatan.store') }}" method="post" class="mt-3">
                    @csrf
                    <input type="hidden" name="tugas_id" value="{{ $t->id }}">

                    <textarea name="isi" class="w-full border p-2 rounded" placeholder="Tulis Catatan...">{{ $t->catatan->isi ?? '' }}</textarea>

                    <button class="mt-2 bg-gray-800 text-white px-3 py-1 rounded">Simpan Catatan</button>
                </form>
            </div>
        @empty
            <p>Tidak ada tugas</p>
        @endforelse

        {{-- END TUGAS --}}

        {{-- MATERI --}}
        <h2 class="font-semibold text-xl text-gray-800  mb-2">
            Materi
        </h2>
        <form action="{{ route('materi.store') }}" method="post" enctype="multipart/form-data" class="mb-4">
            @csrf
            <input type="hidden" name="mata_kuliah_id" value="{{ $matkul->id }}">
            
            <input type="text" name="nama" placeholder="Nama Materi"
            class="border p-2 rounded">

            <input type="file" name="file"
            class="border p-2 rounded">

            <button class="bg-green-500 text-white px-3 py-2 rounded">Upload</button>
        </form>
        {{-- LIST MATERI --}}
        @forelse ($materi as $m)
            <div class="border p-3 mb-2 rounded flex justify-between">
                <span>{{$m->nama}}</span>

                <a href="{{ asset('storage/' . $m->file) }}"
                    class="text-blue-500 underline" target="_blank">
                        Download
                </a>
            </div>
        @empty
            <p>Tidak ada Materi</p>
        @endforelse
        {{-- END MATERI --}}

        {{-- PROJECT --}}
        <h2 class="font-semibold text-xl text-gray-800  mb-2">
            Project
        </h2>
        <form action="{{ route('project.store') }}" method="post" enctype="multipart/form-data" class="mb-4">
            @csrf
            <input type="hidden" name="mata_kuliah_id" value="{{ $matkul->id }}">

            <input type="text" name="nama" placeholder="Nama Project" class="border p-2 rounded">

            <input type="text" name="link" placeholder="Link (optional)" class="border p-2 rounded">

            <input type="file" name="file" class="border p-2 rounded">

            <button class="bg-purple-500 text-white px-3 py-2 rounded">
                Tambah
            </button>
        </form>
        {{-- LIST PROJECT --}}
        @forelse ($project as $p )
            <div class="border p-3 mb-2 rounded">
                <h3 class="font-bold">{{$p->nama}}</h3>

                @if ($p->link)
                    <a href="{{ $p->link }}" target="_blank" class="text-blue-500 underline"> Buka Link </a>
                @endif

                @if ($p->file)
                    <a href="{{ asset('storage/' . $p->file) }}" target="_blank" class="text-hreen-500 underline">Download File</a>
                @endif

            </div>
        @empty
            <p>Tidak ada project</p>
        @endforelse
        {{-- END PROJEC --}}

    </div>    

</x-app-layout>