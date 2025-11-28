@extends('layouts.app')

@section('content')



    <!-- Main -->
    <main class="main">
        @if(!session('result'))
        <!-- Welcome -->
        <section class="welcome" id="welcomeSection">
            <h1>How can I help you today?</h1>
            <p>I'm here to assist you with writing, analysis, coding, math, and much more.</p>

            <div class="suggestions">
                <div class="suggestion-card" data-prompt="Write a creative short story about">
                    <h4><i class="fas fa-pen-fancy"></i> Write a story</h4>
                    <p>Create engaging narratives</p>
                </div>
                <div class="suggestion-card" data-prompt="Explain the concept of">
                    <h4><i class="fas fa-graduation-cap"></i> Explain a concept</h4>
                    <p>Break down complex topics</p>
                </div>
                <div class="suggestion-card" data-prompt="Help me write code for">
                    <h4><i class="fas fa-code"></i> Help with code</h4>
                    <p>Debug and write programs</p>
                </div>
                <div class="suggestion-card" data-prompt="Give me ideas for">
                    <h4><i class="fas fa-lightbulb"></i> Brainstorm ideas</h4>
                    <p>Generate creative solutions</p>
                </div>
            </div>
        </section>
        @endif

        @if(session('result'))
        <!-- Response -->
        <section class="response-section" id="responseSection">
            <div class="message">
                <div class="message-header">
                    <div class="message-avatar ai">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <span class="message-name">AI Assistant</span>
                </div>

                <div class="message-content" id="responseText">
                    {{ session('result') }}
                </div>

                <div class="message-actions">
                    <button class="action-btn" id="copyBtn"><i class="far fa-copy"></i></button>
                    <button class="action-btn" id="speakBtn"><i class="fas fa-volume-up"></i></button>
                    <button class="action-btn" id="downloadBtn"><i class="fas fa-download"></i></button>
                    <button class="action-btn" id="regenerateBtn"><i class="fas fa-rotate"></i></button>
                    <div class="action-divider"></div>
                    <button class="action-btn" id="likeBtn"><i class="far fa-thumbs-up"></i></button>
                    <button class="action-btn" id="dislikeBtn"><i class="far fa-thumbs-down"></i></button>
                </div>
            </div>
        </section>
        @endif

        <!-- Input -->
        <section class="input-section">
            <div class="quick-actions" id="quickActions">
                <button class="quick-action" data-prompt="Explain this simply: ">
                    <i class="fas fa-lightbulb"></i> Explain
                </button>
                <button class="quick-action" data-prompt="Write code for: ">
                    <i class="fas fa-code"></i> Code
                </button>
                <button class="quick-action" data-prompt="Summarize this: ">
                    <i class="fas fa-compress-alt"></i> Summarize
                </button>
            </div>

            <form id="generateForm" method="POST" action="{{ route('gemini.generate') }}">
                @csrf
                <div class="input-container" id="inputContainer">
                    <div class="input-wrapper">
                        <textarea class="prompt-textarea" id="promptInput" name="prompt"
                                  placeholder="Message AI..." rows="1" maxlength="4000" required></textarea>

                        <button type="submit" class="send-btn" id="sendBtn">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                    </div>

                    <div class="input-footer">
                        <span class="input-info"><kbd>Ctrl</kbd> + <kbd>Enter</kbd> to send</span>
                        <span class="char-counter" id="charCounter">0 / 4,000</span>
                    </div>
                </div>
            </form>
        </section>
    </main>
</div>

<div class="toast-container" id="toastContainer"></div>

@endsection
