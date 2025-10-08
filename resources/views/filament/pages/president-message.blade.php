@extends('home')

@section('content')
   <main class="president-message-section" >
        <div class="container">
        <article class="president-message">
            <!-- President's Image -->
            <div class="president-image-container">
            <img src="{{ asset('/storage/'.$message['image']) }}" alt="President" class="president-image">
            </div>
            
            <!-- Message Content -->
            <div class="message-content">
            <!-- Greeting Header -->
            <header class="message-header">
                <h1 class="main-title">{{ $message['main_title'] }}</h1>
                <h2 class="greeting-title">{{ $message['greeting_title'] }}</h2>
                <p class="namaste">{{ $message['namaste'] }}</p>
                <p class="salutation">{{ $message['salutation'] }}</p>
            </header>
            
            <!-- Message Body -->
            <div class="message-body">
                <p>
               {!! $message['body'] !!}
                </p>
            </div>
            </div>
        </article>
        </div>
    </main>
@endsection