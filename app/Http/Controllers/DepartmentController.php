<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Employee;
use App\models\Department;
use App\Models\Jabatan;
use App\Http\Requests\DepartmentRequest;

class DepartmentController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with(['department'], )->get();
        return view('department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $managerSkrng = Department::pluck('manager_id')->toArray();
        $managerPosition = Jabatan::where('name', 'Manager')->first();
        if(!$managerPosition){
            return back()->with('error', 'Posisi "Manager" belum ada di database!');
        } else {
            return view('department.create', compact('managerSkrng', 'managerPosition'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DepartmentRequest $request)
    {
        //
        $validated = $request->validated();
        Department::create($validated);
        return redirect()->route('department.index')->with('success', 'data department berjasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        //
        $managerSkrng = Department::pluck('manager_id')->toArray();
        $managerPosition = Jabatan::where('name', 'Manager')->first();
        if(!$managerPosition){
            return back()->with('error', 'Posisi "Manager" belum ada di database!');
        } else {
            return view('department.edit', compact('managerSkrng', 'managerPosition', 'department'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DepartmentRequest $request, Department $department)
    {
        //
        $validated = $request->validated();
        $department->update($validated);
        return redirect()->route('department.index')->with('success', 'Department berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {   
        //
        $department->delete();
        return redirect()->route('department.index')
        ->with('success', 'Department berhasil dihapus (employees otomatis di-null-kan).');
    }
}
