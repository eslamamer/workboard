<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Support\Facades\Auth;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('account.password');
    }

    public function update(UpdatePasswordRequest $request)
    {
        $request->user()->update(['password' => $request->validated('password')]);
        Auth::logoutOtherDevices($request->validated('password'));
        dd($request->validated());
        return to_route('account.password.edit')
        ->with('status', 'password updated successfully');
    }
}
