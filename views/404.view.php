<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/css/tw-elements.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/tw-elements"></script>
</head>
<body class="bg-gray-50">
<?php partial('nav') ?>

<main class="container mx-auto px-4 py-16 text-center">
    <div class="max-w-md mx-auto">
        <div class="text-6xl font-bold text-gray-300 mb-4">404</div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Page Not Found</h1>

        <p class="text-gray-600 mb-8">
            <?= htmlspecialchars($message ?? 'The page you are looking for does not exist.') ?>
        </p>

        <div class="space-y-4">
            <a
                href="<?= url() ?>"
                class="inline-block px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                Go Home
            </a>

            <a
                href="<?= url('notes') ?>"
                class="ml-4 inline-block px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
            >
                View Notes
            </a>
        </div>
    </div>
</main>
</body>
</html>
