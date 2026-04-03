<x-app-layout>
    <div class="p-6">
        <form action="{{ route('matakuliah.update', $matkul->id) }}" method="post">
            @csrf
            @method('PUT')
            
            <input type="text" name="name" value="{{ $matkul->name }}" class="border p-2">
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">
                Update
            </button>
        </form>
    </div>
</x-app-layout>