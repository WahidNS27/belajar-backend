<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ResponseHelper;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // LOAD RELATION ROLE
        $users = User::with('role')->get();

        return ResponseHelper::success('Get user success', $users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
                'role_id' => 'required|exists:roles,id'
            ]);

            if ($validator->fails()) {
                // return response()->json([
                //     'status' => false,
                //     'message' => 'validation error',
                //     'error' => $validator->errors()
                // ], 422);

                return ResponseHelper::error('Validation error', $validator->errors(), 422);
            }

            //query insert
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => $request->role_id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'registration success',
                'data' => $user,
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'internal server',
                'error' => $th->getMessage() //tdk boleh dimunculkan di prod
            ], 500);
        }
        $user->load('role');

        return ResponseHelper::success('Registration success', $user, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('role')->find($id);

        if (!$user) {
            return ResponseHelper::error('User not found', null, 404);
        }

        return ResponseHelper::success('Get user by id success', $user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return ResponseHelper::error('User not found', null, 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email,' . $id,
                'role_id' => 'required|exists:roles,id'
            ]);

            if ($validator->fails()) {
                return ResponseHelper::error('Validation error', $validator->errors(), 422);
            }
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id
            ];

            //jika user mengisi password
            if ($request->filled('password')) {
                $data['password'] = bcrypt($request->password);
            }

            $user = User::find($id);
            $user->update($data);
            return response()->json([
                'status' => true,
                'message' => 'update user success',
                'data' => $user,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Internal server error',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $user->delete();
            return response()->json([
                'status' => true,
                'message' => "delete user success",
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => "internal server error",
                'error' => $th->getMessage(),
            ], 500);
        }
    }

}
