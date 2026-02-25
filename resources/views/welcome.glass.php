<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hexa Framework</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Figtree', sans-serif; }

        .hexa-gradient {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        .bg-grid {
            background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px);
            background-size: 30px 30px;
        }

        @media (prefers-color-scheme: dark) {
            .bg-grid {
                background-image: radial-gradient(circle, #1f2937 1px, transparent 1px);
            }
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>

<body class="antialiased selection:bg-indigo-500 selection:text-white bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 bg-grid">

    <!-- Nav -->
    <div class="absolute top-0 right-0 p-6 flex items-center space-x-6 text-sm font-medium">
        <a href="https://github.com" class="text-gray-500 hover:text-indigo-500 transition-colors">GitHub</a>
        <a href="/login" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-indigo-400 hover:text-indigo-500 transition-all text-sm">
            Login
        </a>
    </div>

    <div class="relative flex flex-col items-center justify-center min-h-screen p-6">

        <!-- Logo -->
        <div class="relative inline-block mb-10">
            <div class="hexa-gradient h-28 w-28 rounded-[2rem] rotate-12 flex items-center justify-center shadow-2xl shadow-indigo-500/40">
                <span class="text-white text-6xl font-black -rotate-12">H</span>
            </div>
            <span class="absolute -top-2 -right-3 bg-indigo-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">v2.0</span>
        </div>

        <!-- Headline -->
        <h1 class="text-6xl md:text-8xl font-black tracking-tighter mb-4 text-center">
            HEXA<span class="text-indigo-500">.</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-500 dark:text-gray-400 font-light max-w-xl mx-auto leading-relaxed text-center">
            The minimal PHP framework for
            <span class="italic font-medium text-gray-900 dark:text-white underline decoration-indigo-500">speed seekers</span>
            and clean coders.
        </p>

        <!-- Terminal -->
        <div class="mt-12 p-1 bg-gray-900 rounded-2xl shadow-2xl overflow-hidden max-w-md w-full mx-auto border border-white/10">
            <div class="bg-gray-800/60 px-4 py-3 flex items-center space-x-2 border-b border-white/5">
                <div class="flex space-x-1.5">
                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                </div>
                <span class="text-xs text-gray-500 font-mono ml-2">terminal — verse cli</span>
            </div>
            <div class="p-6 text-left font-mono text-sm space-y-1.5">
                <p><span class="text-gray-600">$</span> <span class="text-green-400">php verse start</span></p>
                <p class="text-gray-500">→ Server running on http://localhost:8000</p>
                <p class="mt-3"><span class="text-gray-600">$</span> <span class="text-green-400">php verse make:model Product -mcr</span></p>
                <p class="text-gray-500">→ Model, Migration & Controller created.</p>
                <p class="mt-3"><span class="text-gray-600">$</span> <span class="text-green-400">php verse migrate:fresh --seed</span></p>
                <p class="text-gray-500">→ All migrations complete.</p>
                <p class="mt-3 flex items-center space-x-2">
                    <span class="inline-block w-2 h-4 bg-indigo-400 animate-pulse rounded-sm"></span>
                </p>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-4 max-w-3xl w-full">
            <div class="card-hover bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                <div class="text-2xl mb-3">⚡</div>
                <h3 class="font-bold text-sm mb-1">Verse CLI</h3>
                <p class="text-gray-500 text-xs leading-relaxed">Generate models, controllers, migrations, views, dan middleware dari terminal.</p>
            </div>
            <div class="card-hover bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                <div class="text-2xl mb-3">🔷</div>
                <h3 class="font-bold text-sm mb-1">Glass Engine</h3>
                <p class="text-gray-500 text-xs leading-relaxed">Template engine ringan dengan sintaks <code class="text-indigo-400">@if</code>, <code class="text-indigo-400">@foreach</code>, <code class="text-indigo-400">@csrf</code>, dan caching otomatis.</p>
            </div>
            <div class="card-hover bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5">
                <div class="text-2xl mb-3">🧱</div>
                <h3 class="font-bold text-sm mb-1">Query Builder</h3>
                <p class="text-gray-500 text-xs leading-relaxed">Chainable query builder dengan <code class="text-indigo-400">where()</code>, <code class="text-indigo-400">orderBy()</code>, <code class="text-indigo-400">limit()</code>, dan <code class="text-indigo-400">findOrFail()</code>.</p>
            </div>
        </div>

        <footer class="mt-20 text-sm text-gray-400 font-medium text-center">
            Built with <span class="text-red-500">♥</span> by Akmal Raditya &nbsp;·&nbsp; Hexa v2.0 &nbsp;·&nbsp; MIT License
        </footer>
    </div>

</body>
</html>
