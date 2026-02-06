<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Validator;

/**
 * Class VideoController
 *
 * Controller for managing video resources.
 * Handles retrieving all videos and creating new videos.
 *
 * @package App\Http\Controllers
 * @author Mehedi
 * @version 1.0
 */

class VideoController extends Controller
{
    // get
    public function index()
    {
        $videos = Video::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'category' => $item->category,
                'description' => $item->description,
                'video_url' => $item->video_url,
                'views' => $item->views
            ];
        });

        if ($videos->count() > 0) {
            return response()->json([
                'success' => true,
                'users' => $videos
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
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'description' => 'required|string',
            'video_url'   => 'required|url',
            'views'       => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation failed",
                'errors'  => $validator->errors()->messages(),
            ]);
        }

        $video = Video::create([
            'title'       => $request->title,
            'category'    => $request->category,
            'description' => $request->description,
            'video_url'   => $request->video_url,
            'views'       => $request->views ?? 0, // default 0
        ]);

        if ($video) {
            return response()->json([
                'success' => true,
                'message' => 'Video created successfully',
                'video'   => $video
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Something went wrong",
            ], 500);
        }
    }
}
