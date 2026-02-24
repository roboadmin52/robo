<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(ServiceRequest $serviceRequest)
    {
        $this->authorize('view', $serviceRequest);
        $messages = ChatMessage::where('service_request_id', $serviceRequest->id)
            ->with('user')
            ->oldest()
            ->get();
        return view('chat.index', compact('serviceRequest', 'messages'));
    }

    public function store(Request $request, ServiceRequest $serviceRequest)
    {
        $this->authorize('view', $serviceRequest);
        $request->validate(['message' => 'required|string']);

        $message = ChatMessage::create([
            'service_request_id' => $serviceRequest->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        // broadcast(new MessageSent($message))->toOthers();

        return back();
    }
}
