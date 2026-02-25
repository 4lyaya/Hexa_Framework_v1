<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Server Error | Hexa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white flex items-center justify-center min-h-screen font-mono">
    <div class="text-center px-6">
        <div class="text-8xl font-black text-red-500 mb-4">500</div>
        <h1 class="text-2xl font-bold mb-2">Internal Server Error</h1>
        <p class="text-gray-400 mb-8">Something broke on our end. Check your logs.</p>
        <a href="/" class="px-6 py-3 bg-red-700 hover:bg-red-600 rounded-lg transition-colors text-sm font-semibold">
            ← Back to Home
        </a>
        <p class="mt-12 text-xs text-gray-600">Hexa Framework · <?= date('Y') ?></p>
    </div>
</body>
</html>
