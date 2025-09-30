<?php

namespace App\Http\Controllers;

use App\Models\Laravel_Api_Crud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiCrudController extends Controller
{

    public function view()
    {
        $api_data = Laravel_Api_Crud::all()->makeHidden(['pass']);
        return response()->json($api_data);
    }
    public function store(Request $request)
    {
        $request->validate([
            'sname' => 'required|string',
            'contact' => 'required|unique:database_laravel_api_crud,contact',
            'mail' => 'required|string|unique:database_laravel_api_crud,mail',
            'gender' => 'required',
            'hobby' => 'required|array|min:1',
            'hobby.*' => 'string',
            'city' => 'required|string',
            'pass' => 'required',
        ]);
        $api_data = Laravel_Api_Crud::create([
            'sname' => $request->sname,
            'contact' => $request->contact,
            'mail' => $request->mail,
            'gender' => $request['gender'],
            'hobby' => implode(',', $request['hobby']),
            'city' => $request['city'],
            'pass' => Hash::make($request->pass)
        ]);
        return response()->json($api_data, 201);
    }
    public function destroy($id)
    {
        $student = Laravel_Api_Crud::find($id);
        if (!$student) {
            return response()->json(['message' => 'Data Not Found'], 404);
        }
        $student->delete();
        return response()->json(['message' => 'Data Deleted Successfully!..']);
    }
    public function update(Request $request, $id)
    {
        $student = Laravel_Api_Crud::find($id);
        if (!$student) {
            return response()->json(['message' => 'Data not Found'], 404);
        }
        $request->validate([
            'sname' => 'required|string',
            'contact' => 'required|digits:10|unique:database_laravel_api_crud,contact,' . $id . ',sid',
            'mail' => 'required|string|email|unique:database_laravel_api_crud,mail,' . $id . ',sid',
            'gender' => 'required',
            'hobby' => 'required|array|min:1',
            'hobby.*' => 'string',
            'city' => 'required|string',
            'pass' => 'nullable|min:6',
        ]);
        $student->sname = $request->sname;
        $student->contact = $request->contact;
        $student->mail = $request->mail;
        $student->gender = $request->gender;
        $student->hobby = implode(',', $request->hobby);
        $student->city = $request->city;

        // if ($request->filled('pass')) {
        //     $student->pass = \Illuminate\Support\Facades\Hash::make($request->pass);
        // }
        if ($request->filled('pass')) {
            $student->pass = Hash::make($request->pass);
        }
        $student->save();

        return response()->json(['message' => 'Data Updated SuccessFully!...', 'student' => $student]);
    }
}
