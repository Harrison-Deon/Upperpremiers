<!-- resources/views/components/ai.blade.php -->
<div id="ai-widget" aria-live="polite">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Floating help button -->
    <button id="ai-help-btn" aria-label="Help" title="Help">🤖</button>


    <!-- Chat window -->
    <div id="ai-chat" aria-hidden="true">
        <div id="ai-header">
            <strong>UpperPremiers Help</strong>
            <button id="ai-close" aria-label="Close">✕</button>
        </div>

        <div id="ai-body">
            <div id="ai-messages" class="messages" role="log">
                <!-- bot/user messages appear here -->
            </div>

            <!-- yes/no prompt area -->
            <div id="ai-yesno" class="hidden">
                <p class="bot-message small">Do you need assistance with any of these services?</p>
                <div class="yesno-buttons">
                    <button id="ai-yes" class="primary">Yes</button>
                    <button id="ai-no" class="secondary">No</button>
                </div>
            </div>

            <!-- service selection -->
            <div id="ai-services" class="hidden">
                <p class="bot-message">Please choose the service you need:</p>
                <ul id="ai-service-list" class="service-list"></ul>
            </div>

            <!-- contact form -->
            <div id="ai-contact" class="hidden">
                <p class="bot-message">How should we reach you? Choose one and enter it below.</p>

                <div class="contact-methods">
                    <label><input type="radio" name="contact_method" value="email" checked> Email</label>
                    <label><input type="radio" name="contact_method" value="phone"> Phone</label>
                </div>

                <input id="ai-contact-input" type="text" placeholder="Enter email or phone" />
                <textarea id="ai-user-note" rows="3" placeholder="Optional note (details, deadline, course, etc.)"></textarea>
                <button id="ai-submit-contact" class="primary">Submit</button>
            </div>

            <!-- no-flow (email shown) -->
            <div id="ai-no-flow" class="hidden">
                <p class="bot-message">
                    If you do not need help with the listed services, please contact us at:
                </p>
                <p class="bot-message code">proctoredexamtakers@upperpremiers.com</p>
                <p class="bot-message small">Send that email for any other inquiries.</p>
            </div>

            <!-- success area -->
            <div id="ai-success" class="hidden">
                <p class="success-message">Thank you! We will reach out to you in next few minutes.</p>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('css/ai.css') }}">
    <script src="{{ asset('js/ai.js') }}" defer></script>
</div>
