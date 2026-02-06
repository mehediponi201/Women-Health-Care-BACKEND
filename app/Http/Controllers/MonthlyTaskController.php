<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyTask;
use Illuminate\Support\Facades\Validator;

/**
 * Class MonthlyTaskController
 *
 * This controller handles all CRUD operations related to monthly tasks.
 * It provides methods to list all tasks and to create new tasks for users.
 *
 * @package App\Http\Controllers
 * @author Mehedi
 * @version 1.0
 */

class MonthlyTaskController extends Controller
{
    // get
    public function index()
    {
        $monthlyTasks = MonthlyTask::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'month' => $item->month,
                'is_active' => $item->is_active
            ];
        });

        if ($monthlyTasks->count() > 0) {
            return response()->json([
                'success' => true,
                'monthlyTasks' => $monthlyTasks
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
            'user_id'     => 'required|exists:users,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'month'       => 'required|date_format:Y-m', // e.g. 2026-02
            'is_active'   => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation failed",
                'errors'  => $validator->errors()->messages(),
            ]);
        }

        $monthlyTask = MonthlyTask::create([
            'user_id'     => $request->user_id,
            'title'       => $request->title,
            'description' => $request->description,
            'month'       => $request->month,
            'is_active'   => $request->is_active ?? true, // default true
        ]);

        if ($monthlyTask) {
            return response()->json([
                'success' => true,
                'message' => 'Monthly task created successfully',
                'monthlyTask' => $monthlyTask
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Something went wrong",
            ], 500);
        }
    }
}
