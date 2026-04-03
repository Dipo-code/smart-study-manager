<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deadline' => 'nullable|date',
        ]);

        Tugas::create([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'stauts' => 'belum',
        ]);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Tugas $tugas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tugas $tugas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tugas $tugas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tugas $tugas)
    {
        //
    }

    public function allTasks(Request $request){
        $query = Tugas::with('matakuliah.semester')
            ->whereHas('matakuliah.semester', function ($q){
                $q->where('user_id', Auth::id());
            });

        //SEARCH
        if($request->search){
            $query->where('judul','like','%' . $request->search . '%');
        }

        //FILTER STATUS
        if($request->status){
            $query->where('status', $request->status);
        }

        //FILTER SEMESTER
        if($request->semester_id){
            $query->whereHas('matakuliah.semester', function ($q) use ($request){
                $q->where('id',$request->semester_id);
            });
        }

        //FILTER MATKUL
        if($request->matkul_id){
            $query->where('mata_kuliah_id', $request->matkul_id);
        }

        $tugas = $query->latest()->get();

        //buat dropdown
        $semesters = \App\Models\Semester::where('user_id', Auth::id())->get();
        $matkuls = \App\Models\MataKuliah::all();

        return view('tugas.all', compact('tugas','semesters','matkuls'));


    }

}
