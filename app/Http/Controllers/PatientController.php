<?php

namespace App\Http\Controllers;

use App\Models\patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients=patient::all();
        return view('patients.index',compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'age'        => 'required|integer|min:1',
            'visit_date' => 'required|date',
        ]);

        Patient::create($request->all());

        return redirect()->route('patients.index');
    }

    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $patient=patient::findOrfail($id);
        return view('patients.show',compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $patient=patient::findOrfail($id);
        return view('patients.edit',compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $request->validate([
            'name'       => 'required|string|max:255',
            'age'        => 'required|integer|min:1',
            'visit_date' => 'required|date',
        ]);

        $patient=patient::findOrfail($id);
        $patient->update($request->all());

        return redirect()->route('patients.index');
    }

    /**
     * Remove the specified resource from storage.
     */

    
    public function destroy($id)
    {
    $patient = Patient::findOrFail($id);
    $patient->delete();

    return redirect()->route('patients.index');

    }
}
