<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Counselor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

/**
 * Class CounselorController
 *
 * This controller handles all CRUD operations for counselors.
 * It includes methods to list, create, view, update, and delete counselors.
 * 
 * Each counselor is linked to a user, and some user details are also returned in responses.
 * 
 * @package App\Http\Controllers
 * @author Mehedi
 * @version 1.0
 *  * @date 2026-02-07
 */

class CounselorController extends Controller
{
    //get
    public function index()
    {
        $counselors = Counselor::with('user')->get()->map(function ($item) {
            return [
                'id'            => $item->id,
                'user_id'       => $item->user_id,

                // User table data
                'name'          => $item->user->name ?? null,
                'email'         => $item->user->email ?? null,
                //'dob'           => $item->user->dob ?? null,
                'dob' => $item->user && $item->user->dob
                    ? Carbon::parse($item->user->dob)->format('Y-m-d')
                    : null,
                'phone'         => $item->user->phone ?? null,
                'role'          => $item->user->role ?? null,
                'language'      => $item->user->language ?? null,
                'last_seen_at'  => $item->user->last_seen_at ?? null,
                'is_active'     => $item->user->is_active ?? null,

                // Counselor table data
                'specialization'      => $item->specialization,
                'qualification'       => $item->qualification,
                'bio'                 => $item->bio,
                'availability_status' => $item->availability_status,
            ];
        });


        if ($counselors->count() > 0) {
            return response()->json([
                'success' => true,
                'users' => $counselors
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }
    }

    // post 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'specialization'       => 'required|string|max:255',
            'qualification'        => 'required|string|max:255',
            'bio'                  => 'required|string',
            'availability_status'  => 'sometimes|in:online,offline',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success'     => false,
                'message'     => "Validation failed",
                'errors'    => $validator->errors()->messages(),
            ]);
        }
        $counselors = Counselor::create([
            'user_id'             => $request->user_id,
            'specialization'      => $request->specialization,
            'qualification'       => $request->qualification,
            'bio'                 => $request->bio,
            'availability_status' => $request->availability_status ?? 'offline', // default
        ]);
        if ($counselors) {
            return response()->json([
                'success' => true,
                'message' => 'Counselors created successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => "something went wrong",
            ], 500);
        }
    }

    // Get by id
    public function show($id)
    {
        $counselors = Counselor::find($id);

        if (!$counselors) {
            return response()->json([
                'success' => false,
                'message' => "No such counselors found",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'counselors' => $counselors,
        ], 200);
    }

    // edit
    public function edit($id)
    {
        $counselors = Counselor::find($id);

        if ($counselors) {
            return response()->json([
                'success' => true,
                'counselors' => $counselors
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No such found counselors'
            ], 404);
        }
    }

    // update
    // public function update(Request $request, int $id)
    // {
    //     $validator = Validator::make($request->all(), [

    //         'specialization'       => 'sometimes|string|max:255',
    //         'qualification'        => 'sometimes|string|max:255',
    //         'bio'                  => 'sometimes|string',
    //         'availability_status'  => 'sometimes|in:online,offline',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success'     => false,
    //             'message'     => "Validation failed",
    //             'errors'    => $validator->errors()->messages(),
    //         ]);
    //     }
    //     $counselors = Counselor::find($id);

    //     if ($counselors) {
    //         $counselors->update([
    //             'user_id'             => $request->user_id,
    //             'specialization'      => $request->specialization,
    //             'qualification'       => $request->qualification,
    //             'bio'                 => $request->bio,
    //             'availability_status' => $request->availability_status ?? 'offline', // default
    //         ]);
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'counselors updated successfully'
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No such counselors found'
    //         ], 404);
    //     }
    // }
    public function update(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'specialization'      => 'sometimes|string|max:255',
            'qualification'       => 'sometimes|string|max:255',
            'bio'                 => 'sometimes|string',
            'availability_status' => 'sometimes|in:online,offline',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors()->messages(),
            ], 422);
        }

        $counselor = Counselor::find($id);

        if (! $counselor) {
            return response()->json([
                'success' => false,
                'message' => 'No such counselor found'
            ], 404);
        }

        // Only update provided fields
        $data = $request->only([
            'specialization',
            'qualification',
            'bio',
            'availability_status',
        ]);

        $counselor->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Counselor updated successfully'
        ], 200);
    }


    // delete
    public function destroy($id)
    {
        $counselors = Counselor::find($id);

        if ($counselors) {

            $counselors->delete();

            return response()->json([
                'success' => true,
                'message' => 'counselors deleted successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No such counselors found'
            ], 404);
        }
    }
}
