<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ======== API JSON ===========
    public function index()
    {
        return response()->json(['status' => 'success', 'data' => User::all()]);
    }

    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $user]);
    }

    public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make('default123'), // password default
    ]);

    return redirect('/users')->with('success', 'User berhasil ditambahkan!');
}

    // ======== HALAMAN WEB ===========

    public function indexWeb()
    {
        $users = User::all();
        return view('users', compact('users'));
    }

    public function createWeb()
    {
        return view('user_add');
    }

    public function storeWeb(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make('default123'), // password default
    ]);

    return redirect('/users')->with('success', 'User berhasil ditambahkan!');
}

    public function showWeb($id)
    {
        $user = User::findOrFail($id);
        return view('user_detail', compact('user'));
    }

    public function storeApi(Request $request)
{
    $validated = $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'User berhasil ditambahkan',
        'data' => $user
    ], 201);
}

    public function showApi($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $user
        ]);
}

}

