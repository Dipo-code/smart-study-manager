<x-app-layout>

    <div class="p-6">
        <h1 class="text-3xl font-bold mb-4">Semester</h1>

        {{-- Form Tambag --}}
        <form action="{{ route('semester.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Nama Semester" class="border p-2 rounded">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Tambah</button>
        </form>

        {{-- LIST --}}
        <div class="mt-6">
            @foreach ($semesters as $semester )
                <div class="flex item-center justify-between bg-white border p-4 mb-2 rounded shadow">
                    <div>
                        {{ $semester->name }}

                        @if ($semester->is_active)
                            <span class="text-green-500">( Aktif )</span>
                        @endif
                    </div>

                    <div class="flex gap-2">
                        {{-- SET AKTIF --}}
                        <form action="{{ route('semester.active', $semester->id) }}" method="POST">
                            @csrf
                            <button class="bg-yellow-500 text-white px-2 py-1 rounded">
                                Aktifkan
                            </button>
                        </form>

                        {{-- DELETE --}}
                        <form action="{{ route('semester.destroy', $semester->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>