<?php

namespace App\Repositories;
use App\Models\Employee;

class EmployeeRepository
{
    public function initModel($id = null)
    {
        $model = new Employee();
        if($id) $model = Employee::where('id', $id)->first();
        return $model;
    }

    public function index($request)
    {
        $data = Employee::all();
        return $data;
    }

    public function store($request, $id = null)
    {
        $data = $this->initModel($id);
        $data->fill($request->all());
        $data->save();
        return $data;
    }

    public function findById($request, $id = null)
    {
        $data = Employee::findOrFail($id);
        return $data;
    }

    public function destroy($request)
    {
        $data = Employee::where('id', $request->id)->delete();
        return $data;
    }
}