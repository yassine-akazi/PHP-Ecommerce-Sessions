<? php
session_start();

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$nombre_articles = 0;
if (! empty($_SESSION['panier'])) {
    $quantites = array_column($_SESSION['panier'], 'quantite');
    $nombre_articles = array_sum($quantites);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique en Ligne</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11. 0/font/bootstrap-icons. css">
</head>
<body class="bg-gray-50">
    <nav class="bg-gray-900 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-2xl font-bold flex items-center gap-2 hover:text-blue-400 transition">
                    <i class="bi bi-shop"></i>
                    <span>Ma Boutique</span>
                </a>
                
                <div class="flex gap-6">
                    <a href="index.php" class="flex items-center gap-2 hover:text-blue-400 transition">
                        <i class="bi bi-grid"></i>
                        <span>Produits</span>
                    </a>
                    <a href="panier.php" class="flex items-center gap-2 hover:text-blue-400 transition relative">
                        <i class="bi bi-cart text-xl"></i>
                        <span>Panier</span>
                        <? php if ($nombre_articles > 0): ?>
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                <?= $nombre_articles ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
