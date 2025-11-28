<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Text Generator</title>

    <!-- Icons & Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Your CSS -->
    <link rel="stylesheet" href="{{ asset('css/assistant.css') }}">
</head>
<div class="bg-pattern"></div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="thinking-container">
        <div class="brain-container">
            <div class="brain-circle"></div>
            <div class="brain-circle"></div>
            <div class="brain-circle"></div>
           
        </div>

        <div class="thinking-emoji" id="thinkingEmoji">🤔</div>

        <div class="thinking-text">
            <span>AI is thinking</span>
            <div class="thinking-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="loading-progress">
            <div class="loading-progress-bar"></div>
        </div>

        <div class="fun-messages" id="funMessage">Analyzing your request...</div>
    </div>
</div>

<div class="app">

    <!-- Header -->
   @include("layouts.header")
<body>

    @yield('content')

</div>
    <!-- JS -->
    <script src="{{ asset('js/assistant.js') }}"></script>
</body>
</html>
