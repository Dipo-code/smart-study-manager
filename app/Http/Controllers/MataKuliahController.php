<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    public function index()
    {
        $semester = Semester::where('user_id', Auth::id())
        ->where('is_active', true)
        ->first();
        
        $mataKuliahs = $semester
            ? $semester->mataKuliahs
            : collect();
            
       return view('matakuliah.index', compact('mataKuliahs','semester'));
        
       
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
            'name' => 'required'
        ]);

        $semester = Semester::where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();
            
        if (!$semester){
            return redirect()->back()->with('error','Pilih semester aktif dulu!');
        }

        Matakuliah::create([
            'semester_id' => $semester->id,
            'name' => $request->name,
        ]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $matkul = \App\Models\MataKuliah::findOrFail($id);
        $tugas = $matkul->tugas;
        $materi = $matkul->materi;
        $project = $matkul->project;
        if($matkul->semester->user_id !== Auth::id()){
            abort(403);
        }

        return view('matakuliah.show',compact('matkul','tugas','materi','project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        return view('matakuliah.edit', compact('matkul'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $matkul = MataKuliah::findOrFail($id);

        $request->validate([
            'name'=> 'required'
        ]);

        $matkul->update([
            'name' => $request->name
        ]);

        return redirect()->route('matakuliah.index')
            ->with('Success',"Mastakuliah Berhasil di Update");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        $matkul->delete();
        
        return back()->with('success','Matakuliah berhasil dihapus');
    }
}
