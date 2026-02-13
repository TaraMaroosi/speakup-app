<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request)
    {
        $question = Question::create([
            'question' => $request->question,
            'exercise_id' => $request->exercise_id,
            'options' => $request->options,
        ]);

        return response()->json(
            [
                'message' => 'question created',
                'data' => $question
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $question = Question::find($id);
        if (!$question) {
            return response('question does not exist', 404);
        }
        $array = [];

        if ($request->title) {
            $array['title'] = $request->title;
        }

        if ($request->exercise_id) {
            $array['exercise_id'] = $request->exercise_id;
        }

        if ($request->options) {
            $array['options'] = $request->options;
        }

        $question->update($array);

        return response()->json(
            [
                'message' => 'question updated',
                'data' => $question
            ],
            200
        );
        
    }

    public function list(Request $request)
    {
        $questions = Question::all();

        return response()->json(
            [
                'message' => 'question',
                'data' => $questions
            ],
            200
        );
        

    }

    public function show($id)
    {
        $question = Question::with('exercise')->find($id);

        return response()->json(
            [
                'message' => 'question was found',
                'data' => $question
            ],
            200
        );
        

    }

    public function delete($id)
    {
        $question = Question::find($id);
        if (!$question) {
            return response('question does not exist', 404);
        }
        $question->delete();
        return response()->json(
            [
                'message' => 'question deleted',
            ],
            200
        );
        

    }
}
