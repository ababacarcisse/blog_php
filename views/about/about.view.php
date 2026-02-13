<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <!-- Navbar -->
    <?php require __DIR__ . "/../partials/navbar.php"; ?>

    <!-- Main Content -->
    <main class="bg-gray-50 min-h-screen">
        <div class="px-8 py-6">
            <h1 class="text-4xl font-bold mb-4">À propos</h1>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-gray-700 text-lg">Bienvenue sur notre plateforme de partage de posts. Créez et partagez vos contenus avec la communauté.</p>
            </div>
        </div>
    </main>
</body>
</html>
