<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Class AuthController
 *
 * Handles user authentication operations including registration, login, logout, 
 * and fetching all users. Also manages validation and token generation.
 *
 * @package App\Http\Controllers
 * @author Mehedi
 * @version 1.0
 * @date 2026-02-07
 */

class AuthController extends Controller
{
    // Get all
    public function index()
    {
        $users = User::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'email' => $item->email,
                'password' => $item->password,
                'dob' => $item->dob,
                'phone' => $item->phone,
                'language' => $item->language,
                'last_seen_at' => $item->last_seen_at
            ];
        });

        if ($users->count() > 0) {
            return response()->json([
                'success' => true,
                'users' => $users
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }
    }

    // Registration
    public function registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|string',
            'dob' => 'required|date',
            'phone' => 'required|string|max:11',
            'language'     => 'sometimes|string|in:en,ar',
            'last_seen_at' => 'sometimes|date',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success'     => false,
                'message'     => "Validation failed",
                'errors'    => $validator->errors()->messages(),
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return response()->json([
                'message' => 'user already exists'
            ]);
        }

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'dob' => $request->dob,
            'phone' => $request->phone,
            'language' => $request->input('language', 'en'),
        ]);

        if ($newUser) {
            return response()->json([
                'success' => true,
                'message' => 'users created successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => "user created wrong",
            ], 500);
        }
    }
    // login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'     => false,
                'message'     => "Validation failed",
                'errors'    => $validator->errors()->messages(),
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // plane password,hash password
            return response()->json([
                'message' => 'authentication failed'
            ]);
        }

        //token generate

        $token = $user->createToken('API_Token', ['*'], Carbon::now()->addHourS(5))->plainTextToken;


        return response()->json([
            'message' => 'login successfull',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'dob' => $user->dob,
                'language' => $user->language
            ]
        ]);
    }

    // logout
    public function logout(Request $request)
    {
        // current access token delete
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'logout successful'
        ], 200);
    }
}
