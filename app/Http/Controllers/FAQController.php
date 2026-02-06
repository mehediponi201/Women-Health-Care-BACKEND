<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use Illuminate\Support\Facades\Validator;

/**
 * Class FAQController
 *
 * This controller handles CRUD operations for Frequently Asked Questions (FAQs).
 * It provides methods to list all FAQs and create a new FAQ entry.
 *
 * @package App\Http\Controllers
 * @author Mehedi
 */

class FAQController extends Controller
{
    // get
    public function index()
    {
        $faq = Faq::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'question' => $item->question,
                'answer' => $item->answer
            ];
        });

        if ($faq->count() > 0) {
            return response()->json([
                'success' => true,
                'faq' => $faq
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }
    }

    //create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation failed",
                'errors'  => $validator->errors()->messages(),
            ]);
        }

        $faq = Faq::create([
            'question' => $request->question,
            'answer'   => $request->answer,
        ]);

        if ($faq) {
            return response()->json([
                'success' => true,
                'message' => 'FAQ created successfully',
                'faq'     => $faq
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Something went wrong",
            ], 500);
        }
    }
}
