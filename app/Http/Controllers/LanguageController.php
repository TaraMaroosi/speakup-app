<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function store(Request $request)
    {
        $language = Language::create([
            'title' => $request->title,
        ]);

        return response()->json(
            [
                'message' => 'language created',
                'data' => $language
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $language = Language::find($id);
        if (!$language) {
            return response('language does not exist', 404);
        }
        $array = [];

        if ($request->title) {
            $array['title'] = $request->title;
        }

        $language->update($array);

        return response()->json(
            [
                'message' => 'language updated',
                'data' => $language
            ],
            200
        );;
    }

    public function list(Request $request)
    {
        $languages = Language::all();

        return response()->json(
            [
                'message' => 'languages',
                'data' => $languages
            ],
            200
        );;

    }

    public function show($id)
    {
        $language = Language::find($id);

        return response()->json(
            [
                'message' => 'language was found',
                'data' => $language
            ],
            200
        );;

    }

    public function delete($id)
    {
        $language = Language::find($id);
        if (!$language) {
            return response('language does not exist', 404);
        }
        $language->delete();
        return response()->json(
            [
                'message' => 'corse deleted',
            ],
            200
        );;

    }
}
