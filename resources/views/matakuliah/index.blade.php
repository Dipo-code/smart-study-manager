<x-app-layout>

    <div class="p-6">

        <h1>Matakuliah ({{ $semester->name ?? 'Belum ada semester aktif' }})</h1>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('matakuliah.store') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="Nama Matkul"
            class="border p-2 rounded">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
        </form>

        {{-- LIST --}}
        <div class="mt-6">
            @forelse ($mataKuliahs as $matkul)
                <div class="flex justify-between border p-4 mb-2 bg-white shadow">
                    <div>
                        <strong>{{$matkul->name}}</strong>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('matakuliah.edit',$matkul->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">
                            Edit
                        </a>
                        <form action="{{ route('matakuliah.destroy', $matkul->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>    
                        </form>    
                    </div>
                </div>
            @empty
            <p>Tidak ada matakuliah</p>
            @endforelse
        </div>
    </div>
</x-app-layout>