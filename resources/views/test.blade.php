<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>اختبار الشات - Laravel Reverb</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f9; }
        #chat-box { width: 400px; height: 300px; border: 1px solid #ccc; background: #fff; overflow-y: scroll; padding: 10px; margin-bottom: 10px; }
        .message { background: #e1f5fe; padding: 6px 10px; border-radius: 5px; margin-bottom: 5px; }
    </style>
</head>
<body>

    <h2>تجربة الشات المباشر (Real-time Chat)</h2>

    <div id="chat-box"></div>

    <input type="text" id="message-input" placeholder="اكتب رسالتك هنا...">
    <button onclick="sendMessage()">إرسال</button>

    <!-- مكتبات Pusher & Echo via CDN -->
    <script src="https://js.pusher.com/8.0.1/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>

    <script>
        // 1. الاتصال بـ Reverb
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ env("REVERB_APP_KEY") }}',
            wsHost: '{{ env("REVERB_HOST", "localhost") }}',
            wsPort: {{ env("REVERB_PORT", 8080) }},
            wssPort: {{ env("REVERB_PORT", 8080) }},
            forceTLS: false,
            enabledTransports: ['ws', 'wss']
        });

        // 2. الاستماع لقناة الشات
        window.Echo.channel('chat-channel')
            .listen('.message.sent', (e) => {
                let chatBox = document.getElementById('chat-box');
                chatBox.innerHTML += `<div class="message">${e.message}</div>`;
                chatBox.scrollTop = chatBox.scrollHeight;
            });

        // 3. إرسال الرسالة للسيرفر عبر Fetch API
        function sendMessage() {
            let input = document.getElementById('message-input');
            let message = input.value;
            if (!message) return;

            fetch('/send-chat-message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: message })
            });

            input.value = '';
        }
    </script>
</body>
</html>
