<?php

namespace App\Http\Controllers;
use App\Helpers\ResponseHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function registration(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8|confirmed'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'error' => $validator->errors()
                ], 422);
            }

            //query insert
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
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
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|min:8'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'error' => $validator->errors()
                ], 422);
            }

            $user = User::where('email', $request->email)->first();
            if (!$user || !Hash::check($request->password, $user->password)) {
                // return response()->json([
                //     'status' => false,
                //     'message' => "email or password fail!!",
                // ], 401); //anauthtentication
                return ResponseHelper::error('email or password fail!!', '', 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'login success',
                'data' => $user,
                'token' => $token,
            ]);
        } catch (\Throwable $th) {
            // return response()->json([
            //     'status' => false,
            //     'message' => 'internal server error',
            //     'error' => $th->getMessage()
            // ], 500);
            return ResponseHelper::error('Internal server', $th->getMessage(), 500);
        }
    }
}
