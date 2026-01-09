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
                <h2 class="text-2xl font-bold text-white mb-4">Home Page</h2>
                <p class="text-gray-300">Welcome to the home page!</p>
            </div>

            <?php if (!empty($posts)): ?>
                <div class="bg-gray-800 rounded-lg p-6">
                    <h3 class="text-xl font-bold text-white mb-4">Posts from Database</h3>
                    <ul class="space-y-4">
                        <?php foreach ($posts as $post): ?>
                            <li class="bg-gray-700 rounded p-4">
                                <h4 class="text-lg font-semibold text-white"><?= htmlspecialchars($post['title']) ?></h4>
                                <?php if (isset($post['content'])): ?>
                                    <p class="text-gray-300 mt-2"><?= htmlspecialchars(substr($post['content'], 0, 150)) ?>...</p>
                                <?php endif; ?>
                                <?php if (isset($post['created_at'])): ?>
                                    <p class="text-sm text-gray-400 mt-2">Posted on: <?= htmlspecialchars($post['created_at']) ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="bg-gray-800 rounded-lg p-6 text-center">
                    <p class="text-gray-300">No posts found in the database.</p>
                    <p class="text-gray-400 text-sm mt-2">Make sure your database is connected and has posts.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>