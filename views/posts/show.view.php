<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php require __DIR__ . "/../partials/navbar.php"; ?>
    
    <main class="bg-gray-50 min-h-screen">
        <div class="px-8 py-6" style="max-width: 800px; margin: 0 auto;">
            <a href="/" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Retour</a>
            <div class="bg-white p-6 rounded-lg shadow">
                <h1 class="text-4xl font-bold mb-4"><?= htmlspecialchars($post['title']) ?></h1>
                <p class="text-gray-700 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <form action="/posts/delete" method="POST">
                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded mt-6">Supprimer</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>