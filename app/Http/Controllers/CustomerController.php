<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cname' => 'required|string|max:100',
            'age' => 'required|integer|min:18',
            'mail' => 'required|email|unique:customer,mail',
            'gender' => 'required',
            'hobby' => 'nullable|array',
            'hobby.*' => 'string',
            'city' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pass' => 'required|min:6',
            'rpass' => 'required|same:pass'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads'), $imageName);
        }
        $customer = Customer::create([
            'cname' => $request->cname,
            'age' => $request->age,
            'mail' => $request->mail,
            'gender' => $request->gender,
            'hobby' => implode(',', $request['hobby']),
            'city' => $request->city,
            'image' => $imageName,
            'pass' => Hash::make($request->pass),
            'rpass' => Hash::make($request->rpass),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully!',
            'data'    => $customer
        ]);
    }
}
