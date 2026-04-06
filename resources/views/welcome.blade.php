<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Gateway</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen font-sans">
    <div class="text-center px-4">
        <div class="mb-8 inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 text-indigo-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h1 class="text-5xl font-extrabold text-gray-900 mb-6 tracking-tight">Enterprise API Gateway</h1>
        <p class="text-lg text-gray-500 mb-10 max-w-xl mx-auto">Generate secure API keys, manage custom rate limits, and monitor your traffic in real-time with our high-performance edge network.</p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-colors shadow-sm">
                    Go to Dashboard &rarr;
                </a>
            @else
                <a href="{{ route('login') }}" class="px-8 py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-gray-800 transition-colors shadow-sm">
                    Log In
                </a>
                <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-gray-700 border border-gray-200 rounded-xl font-bold hover:bg-gray-50 transition-colors shadow-sm">
                    Create Account
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
