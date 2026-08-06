<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function createTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:' . config('edu.auth.password_min_length'),
            'bio' => 'nullable|string',
        ]);

        $teacherRole = Role::where('name', 'teacher')->first();

        $teacher = DB::transaction(function () use ($validated, $teacherRole) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $teacherRole->id,
                'email_verified_at' => now(),
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'bio' => $validated['bio'] ?? null,
            ]);

            return $user;
        });

        return response()->json($teacher->load('teacherProfile'), 201);
    }
}
