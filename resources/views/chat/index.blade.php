@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Chat - Request #{{ $serviceRequest->id }}</h2>
    </div>
</div>
@endsection

@section('content')
<div class="card" style="height: 600px">
    <div class="card-body scrollable" id="chat-container">
        <div class="chat">
            <div class="chat-bubbles">
                @foreach($messages as $message)
                <div class="chat-item {{ $message->user_id == Auth::id() ? 'chat-item-right' : '' }}">
                    <div class="chat-item-header">
                        <div class="chat-item-author">{{ $message->user->name }}</div>
                        <div class="chat-item-time">{{ $message->created_at->format('H:i') }}</div>
                    </div>
                    <div class="chat-item-content">
                        <div class="chat-bubble">
                            <div class="chat-bubble-body">
                                <p>{{ $message->message }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="card-footer">
        <form action="{{ route('chat.store', $serviceRequest) }}" method="POST">
            @csrf
            <div class="input-group">
                <input type="text" name="message" class="form-control" placeholder="Type your message..." required autocomplete="off">
                <button type="submit" class="btn btn-primary">Send</button>
            </div>
        </form>
    </div>
</div>

<script>
    const container = document.getElementById('chat-container');
    container.scrollTop = container.scrollHeight;
</script>
@endsection
