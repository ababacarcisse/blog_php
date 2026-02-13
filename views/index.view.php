<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <!-- Navbar -->
    <?php require "partials/navbar.php"; ?>

    <!-- Main Content -->
    <main class="bg-gray-50 min-h-screen">
        <div class="px-8 py-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-4xl font-bold">Posts</h1>
                <a href="/posts/create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Créer un post</a>
            </div>
            <div class="grid gap-4">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h2 class="text-2xl font-bold mb-2"><?= htmlspecialchars($post['title']) ?></h2>
                            <p class="text-gray-600 mb-4"><?= substr(htmlspecialchars($post['content']), 0, 100) ?>...</p>
                            <a href="/posts?id=<?= $post['id'] ?>" class="text-blue-500 hover:text-blue-700 font-semibold">Lire plus</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500">Aucun post disponible</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
