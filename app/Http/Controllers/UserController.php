<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $filteredInput = [
            'username' => preg_replace('/[^A-Za-z0-9_]/', '', (string) $request->input('username', '')),
            'email' => filter_var((string) $request->input('email', ''), FILTER_SANITIZE_EMAIL),
        ];

        $validator = Validator::make($filteredInput, [
            'username' => [
                'required',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z0-9_]+$/'
            ],
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($filteredInput);
        }

        $validated = $validator->validated();

        return view('result', [
            'filteredData' => $validated,
        ]);
    }
}