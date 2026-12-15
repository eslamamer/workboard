<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UpdateAccountRequest;
class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(UpdateAccountRequest $request)
    {
        $request->user()->update($request->validated());
        return to_route('account.edit')->with('status' ,'user information updated successfully');
    }
}
