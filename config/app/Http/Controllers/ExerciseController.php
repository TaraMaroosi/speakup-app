<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function store(Request $request)
    {
        $Exercise = Exercise::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
        ]);

        return response()->json(
            [
                'message' => 'Exercise created',
                'data' => $Exercise
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $Exercise = Exercise::find($id);
        if (!$Exercise) {
            return response('Exercise does not exist', 404);
        }
        $array = [];

        if ($request->title) {
            $array['title'] = $request->title;
        }

        if ($request->course_id) {
            $array['course_id'] = $request->course_id;
        }

        $Exercise->update($array);

        return response()->json(
            [
                'message' => 'Exercise updated',
                'data' => $Exercise
            ],
            200
        );
        ;
    }

    public function list(Request $request)
    {
        $Exercises = Exercise::all();

        return response()->json(
            [
                'message' => 'Exercise',
                'data' => $Exercises
            ],
            200
        );
        ;

    }

    public function show($id)
    {
        $Exercise = Exercise::with('course')->find($id);

        return response()->json(
            [
                'message' => 'Exercise was found',
                'data' => $Exercise
            ],
            200
        );
        ;

    }

    public function delete($id)
    {
        $Exercise = Exercise::find($id);
        if (!$Exercise) {
            return response('Exercise does not exist', 404);
        }
        $Exercise->delete();
        return response()->json(
            [
                'message' => 'Exercise deleted',
            ],
            200
        );
        ;

    }
}
