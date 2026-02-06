<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

/**
 * Class UserController
 *
 * Controller for managing users in the system. 
 * Handles CRUD operations: list, view, edit, update, and delete users.
 * Formats dates using Carbon and validates input using Laravel Validator.
 *
 * @package App\Http\Controllers
 * @author Mehedi
 * @version 1.0
 */

class UserController extends Controller
{
    // get
    public function index()
    {
        $users = User::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'email' => $item->email,
                //'dob' => $item->dob,
                'dob'   => $item->dob ? Carbon::parse($item->dob)->format('Y-m-d') : null,
                'phone' => $item->phone,
                'role' => $item->role,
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

    // Get By Id
    public function show($id)
    {
        $users = User::find($id);

        if (!$users) {
            return response()->json([
                'success' => false,
                'message' => "No such user found",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'Users' => $users,
        ], 200);
    }

    // Edit
    public function edit($id)
    {
        $users = User::find($id);

        if ($users) {
            return response()->json([
                'success' => true,
                'users' => $users
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No such found users'
            ], 404);
        }
    }

    // update 
    // public function update(Request $request, int $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name'      => 'sometimes|string|max:255',
    //         'email'     => 'sometimes|email:rfc,dns|unique:users,email,' . $id,
    //         'dob'       => 'sometimes|date',
    //         'phone'     => 'sometimes|string|max:11',
    //         'language'  => 'sometimes|string|in:en,ar',
    //         'is_active' => 'sometimes|boolean',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success'     => false,
    //             'message'     => "Validation failed",
    //             'errors'    => $validator->errors()->messages(),
    //         ]);
    //     }
    //     $users = User::find($id);

    //     if ($users) {
    //         $users->update([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             //'dob' => $request->dob,
    //             'dob'   => $request->dob ? Carbon::parse($request->dob)->format('Y-m-d') : null,
    //             'phone' => $request->phone,
    //             //'language' => $request->language,
    //             'language'  => $request->input('language', $users->language),
    //             'is_active' => $request->is_active
    //         ]);
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'user updated successfully'
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No such user found'
    //         ], 404);
    //     }
    // } 
    public function update(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'sometimes|string|max:255',
            'email'     => 'sometimes|email:rfc,dns|unique:users,email,' . $id,
            'dob'       => 'sometimes|date',
            'phone'     => 'sometimes|string|max:11',
            'language'  => 'sometimes|string|in:en,ar',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()->messages(),
            ]);
        }

        $user = User::find($id);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'No such user found'
            ], 404);
        }

        $data = $request->only([
            'name',
            'email',
            'phone',
            'language',
            'is_active'
        ]);

        if ($request->has('dob')) {
            $data['dob'] = Carbon::parse($request->dob)->format('Y-m-d');
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully'
        ], 200);
    }


    // delete
    public function destroy($id)
    {
        $users = User::find($id);

        if ($users) {

            $users->delete();

            return response()->json([
                'success' => true,
                'message' => 'user deleted successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No such user found'
            ], 404);
        }
    }
}
