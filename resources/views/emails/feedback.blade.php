<!DOCTYPE html>
<html>
<head>
    <title>Góp ý mới từ Website</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { padding: 20px; border: 1px solid #eee; max-width: 600px; margin: 20px auto; }
        h2 { color: #E75480; } /* Màu hồng */
        p { margin-bottom: 15px; }
        strong { font-weight: bold; }
        blockquote {
            border-left: 4px solid #eee;
            padding-left: 15px;
            margin-left: 0;
            font-style: italic;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Góp ý mới từ Sachtruyen</h2>

        <p>Bạn vừa nhận được một góp ý mới:</p>

        <p>
            <strong>Người gửi:</strong> {{ $name }}
            @if ($email)
                (<a href="mailto:{{ $email }}">{{ $email }}</a>)
            @endif
        </p>

        @if ($subject)
            <p><strong>Chủ đề:</strong> {{ $subject }}</p>
        @endif

        <p><strong>Nội dung:</strong></p>
        <blockquote>
            {!! nl2br(e($feedbackMessage)) !!} {{-- nl2br để giữ xuống dòng, e() để tránh XSS --}}
        </blockquote>

        <hr>
        <p><small>Email này được gửi tự động từ form góp ý trên website.</small></p>
    </div>
</body>
</html>