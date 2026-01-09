<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Edit Note') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/css/tw-elements.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/tw-elements"></script>
</head>
<body class="bg-gray-50">
<?php partial('nav') ?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Note</h1>

        <!-- Success message -->
        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded mb-6">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <!-- Error messages -->
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded mb-6">
                <ul class="list-disc ml-4">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= url('notes/update') ?>" method="POST" class="space-y-6">
            <!-- Method override for RESTful API -->
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="id" value="<?= $note['id'] ?>">

            <div>
                <label for="body" class="block text-sm font-medium text-gray-700 mb-2">
                    Note Content
                </label>
                <textarea
                    id="body"
                    name="body"
                    rows="8"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter your note here..."
                ><?= isset($body) ? htmlspecialchars($body) : htmlspecialchars($note['body']) ?></textarea>
                <?php if (isset($errors['body'])): ?>
                    <p class="mt-1 text-sm text-red-600"><?= htmlspecialchars($errors['body']) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                >
                    Update Note
                </button>

                <a
                    href="<?= url('note') ?>?id=<?= $note['id'] ?>"
                    class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</main>
</body>
</html>