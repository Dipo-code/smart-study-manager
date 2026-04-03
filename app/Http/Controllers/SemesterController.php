<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semesters = Semester::where('user_id', Auth::id())->get();
        return view('semester.index', compact('semesters'));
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

        Semester::create([
            'user_id' =>Auth::id(),
            'name' => $request->name,
        ]);

        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show(Semester $semester)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Semester $semester)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $semester = Semester::findOrFail($id);

        $request->validate([
            'name'=>'required'
        ]);

        $semester->update([
            'name'=> $request->name
        ]);

        return redirect()->back()->with('success', 'Semester Berhasil Diupdate');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $semester = Semester::findOrFail($id);
        $semester->delete();

        return redirect()->back()->with('success','Semester berhasil dihapus');
    }

    public function setActive($id){
        Semester::where('user_id',Auth::id())->update(['is_active' => false]);

        Semester::where('id', $id)->update(['is_active' => true]);

        return redirect()->back();
    }

}
