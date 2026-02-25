<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $_ENV['APP_NAME'] ?? 'Hexa' ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>

<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 min-h-screen" style="font-family: 'Figtree', sans-serif;">

    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 px-6 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="/" class="text-xl font-black tracking-tight">
                HEXA<span class="text-indigo-500">.</span>
            </a>
            <div class="flex items-center space-x-6 text-sm font-medium">
                <a href="/" class="text-gray-500 hover:text-indigo-500 transition-colors">Home</a>

                <?php $session = new \Hexa\Core\Session(); ?>
                <?php if ($session->get('user')): ?>
                    <a href="/dashboard" class="text-gray-500 hover:text-indigo-500 transition-colors">Dashboard</a>
                    <span class="text-gray-400">Halo, <?= htmlspecialchars($session->get('user')['name'] ?? 'User') ?>!</span>
                    <form method="POST" action="/logout" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-red-400 hover:text-red-500 transition-colors">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="/login" class="text-gray-500 hover:text-indigo-500 transition-colors">Login</a>
                    <a href="/register" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg transition-colors text-sm">
                        Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php $successMsg = $session->getFlash('success'); ?>
    <?php $errorMsg   = $session->getFlash('error'); ?>
    <?php if ($successMsg): ?>
        <div class="max-w-6xl mx-auto mt-4 px-6">
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-5 py-3 text-sm flex items-center space-x-2">
                <span>✓</span><span><?= htmlspecialchars($successMsg) ?></span>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($errorMsg): ?>
        <div class="max-w-6xl mx-auto mt-4 px-6">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-3 text-sm flex items-center space-x-2">
                <span>✕</span><span><?= htmlspecialchars($errorMsg) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Content -->
    <main class="max-w-6xl mx-auto px-6 py-8">
        {{content}}
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-100 dark:border-gray-800 mt-16 py-6 text-center text-xs text-gray-400">
        &copy; <?= date('Y') ?> Hexa Framework &nbsp;·&nbsp; Built with <span class="text-red-400">♥</span> by Akmal Raditya
    </footer>

    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
