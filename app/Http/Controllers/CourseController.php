<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|mimes:jpg,png,'
        ]);
        $filename = rand() . '.' . $request->image->getClientOriginalExtension();
        $request->image->move("uploads/" . 'course', $filename);
        $path =  "uploads/" . 'course' . "/" . $filename;
        //$path = $request->file('image')->store('uploads', 'public');
        $course = Course::create([
            'title' => $request->title,
            'days' => $request->days,
            'image' => $path,
            'language_id' => $request->language_id,
        ]);

        return response()->json(
            [
                'message' => 'course created',
                'data' => $course
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response('course does not exist', 404);
        }
        $array = [];

        if ($request->title) {
            $array['title'] = $request->title;
        }
        if ($request->image) {
            $array['image'] = $request->image;
        }
        if ($request->days) {
            $array['days'] = $request->days;
        }
        if ($request->language_id) {
            $array['language_id'] = $request->language_id;
        }

        $course->update($array);

        return response()->json(
            [
                'message' => 'course updated',
                'data' => $course
            ],
            200
        );
        ;
    }

    public function list(Request $request)
    {
        $courses = Course::all();

        return response()->json(
            [
                'message' => 'corses',
                'data' => $courses
            ],
            200
        );
        ;

    }

    public function show($id)
    {
        $course = Course::with('language')->find($id);

        return response()->json(
            [
                'message' => 'course was found',
                'data' => $course
            ],
            200
        );
        ;

    }

    public function delete($id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response('course does not exist', 404);
        }
        $course->delete();
        return response()->json(
            [
                'message' => 'course deleted',
            ],
            200
        );

    }
}