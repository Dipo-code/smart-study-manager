<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">All Task</h1>

        <form  method="get" class="mb-4 flex gap-2 flex-wrap">
            <input type="text" name="search" placeholder="Cari Tugas..." class="border p-2 rounded">

            <select name="status">
                <option value="">Semua Status</option>
                <option value="belum">Belum</option>
                <option value="dikerjakan">Dikerjakan</option>
                <option value="selesai">Selesai</option>
            </select>

            <select name="semester_id" class="border p-2 rounded">
                <option value="">Semua Semester</option>
                @foreach ($semesters as $s)
                    <option value="{{ $s->id }}">{{$s->name}}</option>
                @endforeach
            </select>

            <select name="matkul_id" class="border p-2 rounded">
                <option value="">Semua Matkul</option>
                @foreach ($matkuls as $m)
                    <option value="{{ $m->id }}">{{$m->name}}</option>
                @endforeach
            </select>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>

        </form>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2">Judul</th>
                    <th>Matkul</th>
                    <th>Semester</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tugas as $t)
                    <tr class="border-t">
                        <td  class="p-2"> {{$t->judul   }}</td>
                        <td>{{$t->matakuliah->name}}</td>
                        <td>{{$t->mataKuliah->semester->name}}</td>
                        <td>{{$t->deadline ?? ''}}</td>
                        <td>
                            <span class="px-2 py-1 text-xs bg-gray-200 rounded">
                                {{ $t->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class='text-center P-4'> Tidak ada tugas </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>