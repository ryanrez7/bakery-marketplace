<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = DB::table('users')->where('id', auth()->id())->first();

        return view('user::profil', compact('user'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore(auth()->id())],
            'no_hp' => ['nullable', 'string', 'max:15', 'regex:/^[0-9+]+$/'],
        ]);

        DB::table('users')
            ->where('id', auth()->id())
            ->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Profil berhasil disimpan.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')
            ->where('id', auth()->id())
            ->update([
                'password'   => Hash::make($data['password']),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}