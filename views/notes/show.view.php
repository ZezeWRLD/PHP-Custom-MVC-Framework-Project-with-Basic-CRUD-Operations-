<!doctype html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?=htmlspecialchars($title)  ?> </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="h-full">
<div class="min-h-full">
    <?php partial('nav', ['title' => $title]) ?>
    <?php partial('banner', ['title' => $title]) ?>
    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Note Details</h2>
                <p class="text-gray-300">Viewing your note</p>
            </div>

            <?php if (!empty($note)): ?>
                <div class="bg-gray-800 rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-white">Note #<?= htmlspecialchars($note['id']) ?></h3>
                        <?php if (isset($note['created_at'])): ?>
                            <span class="text-sm text-gray-400">Created: <?= htmlspecialchars($note['created_at']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="prose prose-invert max-w-none">
                        <p class="text-gray-300 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($note['body'])) ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-gray-800 rounded-lg p-6 text-center">
                    <p class="text-gray-300">No note found.</p>
                    <p class="text-gray-400 text-sm mt-2">The note may have been deleted or you don't have permission to view it.</p>
                </div>
            <?php endif; ?>
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <a
                            href="<?= url('notes') ?>"
                            class="px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500"
                    >
                        ← Back to Notes
                    </a>

                    <div class="space-x-3">
                        <!-- Edit button -->
                        <a
                                href="<?= url('notes/edit') ?>?id=<?= $note['id'] ?>"
                                class="px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            Edit Note
                        </a>

                        <!-- Delete form -->
                        <form
                                action="<?= url('notes/delete') ?>"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this note?');"
                        >
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $note['id'] ?>">
                            <button
                                    type="submit"
                                    class="px-4 py-2 bg-red-600 text-white font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                            >
                                Delete Note
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>