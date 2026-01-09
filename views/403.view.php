<!doctype html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Forbidden</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="h-full">
<div class="min-h-full">
    <?php require PARTIALS_PATH . 'nav.php' ?>
    <?php require PARTIALS_PATH . 'banner.php' ?>

    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">403</h1>
                <p class="text-xl text-gray-300 mb-6">Unauthorized Access</p>
                <p class="text-gray-400 mb-6">You don't have permission to view this page.</p>
                <a href="<?= url() ?>" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700">
                    Go back home
                </a>
            </div>
        </div>
        <?php if (!empty($message)): ?>
            <p class="text-gray-400 mt-4"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
