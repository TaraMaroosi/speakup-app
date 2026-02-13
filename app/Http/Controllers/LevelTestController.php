<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LevelTest;
use Illuminate\Http\Request;

class LevelTestController extends Controller
{
    public function store(Request $request)
    {
        $test = LevelTest::create([
            'question' => $request->question,
            'options' => $request->options,
        ]);

        return response()->json(
            [
                'message' => 'test created',
                'data' => $test
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $test = LevelTest::find($id);
        if (!$test) {
            return response('test does not exist', 404);
        }
        $array = [];

        if ($request->title) {
            $array['title'] = $request->title;
        }

        if ($request->options) {
            $array['options'] = $request->options;
        }

        $test->update($array);

        return response()->json(
            [
                'message' => 'test updated',
                'data' => $test
            ],
            200
        );
        ;
    }

    public function list(Request $request)
    {
        $test = LevelTest::all();

        return response()->json(
            [
                'message' => 'test',
                'data' => $test
            ],
            200
        );
        ;

    }

    public function show($id)
    {
        $test = LevelTest::with('exercise')->find($id);

        return response()->json(
            [
                'message' => 'test was found',
                'data' => $test
            ],
            200
        );
        ;

    }

    public function delete($id)
    {
        $test = LevelTest::find($id);
        if (!$test) {
            return response('test does not exist', 404);
        }
        $test->delete();
        return response()->json(
            [
                'message' => 'test deleted',
            ],
            200
        );
        ;

    }
}
