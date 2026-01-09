<!doctype html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?=htmlspecialchars($title)  ?> </title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="h-full">
<div class="min-h-full">
    <?php partial('nav', ['title' => $title]) ?>
    <?php partial('banner', ['title' => $title]) ?>
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    <h3 class="text-lg font-medium leading-6 text-white">Create Note</h3>
                    <p class="mt-1 text-sm text-gray-400">
                        Write a new note. You can use markdown formatting.
                    </p>
                </div>
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <form action="<?= url('notes/create') ?>" method="POST">
                        <div class="shadow sm:rounded-md sm:overflow-hidden">
                            <div class="px-4 py-5 bg-gray-800 space-y-6 sm:p-6">
                                <div>
                                    <label for="body" class="block text-sm font-medium text-white">
                                        Note Content
                                    </label>
                                    <div class="mt-1">
                                        <textarea id="body" name="body" rows="8"
                                                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border border-gray-700 rounded-md bg-gray-900 text-white px-3 py-2"
                                                  placeholder="Here's an idea for a note..."
                                                  required><?= htmlspecialchars($old['body'] ?? '') ?></textarea>
                                    </div>
                                    <?php if (!empty($errors['body'])): ?>
                                        <p class="mt-2 text-sm text-red-500">
                                            <?= htmlspecialchars($errors['body']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <p class="mt-2 text-sm text-gray-400">
                                        Write your note here. Maximum 1000 characters.
                                    </p>
                                </div>
                            </div>
                            <div class="px-4 py-3 bg-gray-800 text-right sm:px-6">
                                <a href="<?= url('notes') ?>"
                                   class="inline-flex justify-center py-2 px-4 border border-gray-700 shadow-sm text-sm font-medium rounded-md text-white bg-gray-700 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 mr-3">
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Save Note
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>