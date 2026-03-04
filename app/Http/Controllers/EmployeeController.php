<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\EmployeeRepository;
use mikehaertl\pdftk\Pdf;

class EmployeeController extends Controller
{
    public function __construct(private EmployeeRepository $repository) {}

    public function index(Request $request)
    {
        try {
            $data = $this->repository->index($request);
            return response()->json(['data' => $data], 200);
        } catch(Exception $e) {
            return response()->json(['message' => $e], 500);
        }
    }

    public function store(Request $request, $id = null)
    {
        try {
            $validator = Validator::make($request->all(),
            [
                'name' => 'required',
                'email' => 'required',
                'salary' => 'required|numeric'
            ]);

            if($validator->fails()) return response()->json(['data' => $validator->errors()], 400);

            $data = $this->repository->store($request);
            return response()->json(['data' => $data], 201);
        } catch(Exception $e) {
            return response()->json(['message' => $e], 500);
        }
        
    }

    public function show(Request $request, $id = null)
    {
        try {
            $data = $this->repository->findById($request, $id);
            return $data;
        } catch(Exception $e) {
            return response()->json(['message' => $e], 500);
        }
    }

    public function update(Request $request, $id = null)
    {
        try {
            $validator = Validator::make($request->all(),
            [
                'name' => 'required',
                'email' => 'required',
                'salary' => 'numeric'
            ]);
    
            if($validator->fails()) return response()->json(['data' => $validator->errrors()], 400);
    
            $data = $this->repository->store($request, $id);
            return response()->json(['data' => $data], 201);
        } catch(Exception $e) {
            return response()->json(['message' => $e], 500);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $data = $this->repository->destroy($request);
            return response()->json(['data' => null], 200);
        } catch(Exception $e) {
            return response()->json(['message' => $e], 500);
        }
    }

    public function generateContract($id = null)
    {
        if($id) {
            $data = Employee::where('id', $id)->first();
            if($data) {
                $payload = [
                    'name' => $data->name,
                    'email' => $data->email,
                    'salary' => $data->salary,
                    'phone' => $data->phone
                ];
                $template = public_path() . '/storage/template.pdf';
                $download = public_path() . '/storage' . '/' . $payload['name'];
                $pdf = new Pdf($template);
                $result = $pdf->fillForm($payload)->needAppearances()->saveAs($template);
                return response()->file($template);
            }
        }

    }
}
