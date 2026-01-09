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
                <h2 class="text-2xl font-bold text-white mb-4">Notes Page</h2>
                <p class="text-gray-300">Welcome to the notes page!</p>

                <!-- Create Note Button at top -->
                <div class="mt-4 mb-6">
                    <a href="<?= url('notes/create') ?>"
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        + Create New Note
                    </a>
                </div>
            </div>

            <?php if (!empty($notes)): ?>
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-xl font-bold text-white mb-4">Your Notes</h3>
                    <ul class="space-y-4">
                        <?php foreach ($notes as $note): ?>
                            <li class="bg-gray-700 rounded p-4 hover:bg-gray-600 transition duration-150">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="text-lg font-semibold text-white">Note #<?= htmlspecialchars($note['id']) ?></h4>
                                            <?php if (isset($note['body'])): ?>
                                                <p class="text-gray-300 mt-2"><?= htmlspecialchars(substr($note['body'], 0, 150)) ?>...</p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (isset($note['created_at'])): ?>
                                            <span class="text-sm text-gray-400"><?= htmlspecialchars($note['created_at']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <a
                                            href="<?= url('note') ?>?id=<?= $note['id'] ?>"
                                            class="text-blue-600 hover:text-blue-800 font-medium"
                                    >
                                        View
                                    </a>

                                    <div class="space-x-3">
                                        <a
                                                href="<?= url('notes/edit') ?>?id=<?= $note['id'] ?>"
                                                class="text-green-600 hover:text-green-800 font-medium"
                                        >
                                            Edit
                                        </a>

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
                                                    class="text-red-600 hover:text-red-800 font-medium"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>

                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="bg-gray-800 rounded-lg p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-white">No notes yet</h3>
                    <p class="mt-1 text-gray-400">Get started by creating your first note.</p>
                    <div class="mt-6">
                        <a href="<?= url('notes/create') ?>"
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Create Note
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>