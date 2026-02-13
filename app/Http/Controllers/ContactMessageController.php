<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $message = ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'problem' => $request->problem,
        ]);

        return response()->json(
            [
                'message' => 'message created',
                'data' => $message
            ],
            200
        );
    }

    public function update(Request $request, $id)
    {
        $message = ContactMessage::find($id);
        if (!$message) {
            return response('message does not exist', 404);
        }
        $array = [];

        if ($request->name) {
            $array['name'] = $request->name;
        }
        if ($request->email) {
            $array['email'] = $request->email;
        }
        if ($request->subject) {
            $array['subject'] = $request->subject;
        }
        if ($request->problem) {
            $array['problem'] = $request->problem;
        }

        $message->update($array);

        return response()->json(
            [
                'message' => 'message updated',
                'data' => $message
            ],
            200
        );
        ;
    }

    public function list(Request $request)
    {
        $messages = ContactMessage::all();

        return response()->json(
            [
                'message' => 'corses',
                'data' => $messages
            ],
            200
        );
        ;

    }

    public function show($id)
    {
        $message = ContactMessage::with('language')->find($id);

        return response()->json(
            [
                'message' => 'message was found',
                'data' => $message
            ],
            200
        );
        ;

    }

    public function delete($id)
    {
        $message = ContactMessage::find($id);
        if (!$message) {
            return response('message does not exist', 404);
        }
        $message->delete();
        return response()->json(
            [
                'message' => 'message deleted',
            ],
            200
        );
        ;

    }
}
