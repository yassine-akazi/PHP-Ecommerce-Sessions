<?php
require_once 'includes/header. php';

$total = 0;
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 flex items-center gap-3">
        <i class="bi bi-cart3 text-blue-600"></i>
        Mon Panier
    </h1>
    
    <? php if (empty($_SESSION['panier'])): ?>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-6 py-8 rounded-lg">
            <h4 class="text-2xl font-bold mb-3 flex items-center gap-2">
                <i class="bi bi-info-circle"></i>
                Votre panier est vide
            </h4>
            <p class="mb-4">Vous n'avez pas encore ajouté de produits à votre panier.</p>
            <a href="index.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition">
                <i class="bi bi-shop"></i> Découvrir nos produits
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left">Produit</th>
                            <th class="px-6 py-4 text-left">Prix unitaire</th>
                            <th class="px-6 py-4 text-center">Quantité</th>
                            <th class="px-6 py-4 text-right">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($_SESSION['panier'] as $article): ?>
                            <? php
                            $sous_total = $article['price'] * $article['quantite'];
                            $total += $sous_total;
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img 
                                            src="<?= htmlspecialchars($article['thumbnail']) ?>" 
                                            alt="<?= htmlspecialchars($article['title']) ? >"
                                            class="w-12 h-12 object-cover rounded"
                                        >
                                        <strong><?= htmlspecialchars($article['title']) ?></strong>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><?= number_format($article['price'], 2) ?> €</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-gray-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        <? = $article['quantite'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold">
                                    <?= number_format($sous_total, 2) ?> €
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-gray-100">
                        <tr>
                            <th colspan="3" class="px-6 py-4 text-right text-lg">Total :</th>
                            <th class="px-6 py-4 text-right text-2xl text-blue-600">
                                <?= number_format($total, 2) ?> €
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="flex justify-between mt-8">
            <a href="index.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition">
                <i class="bi bi-arrow-left"></i>
                <span>Continuer les achats</span>
            </a>
            
            <form method="POST" action="actions/vider_panier.php" onsubmit="return confirm('Êtes-vous sûr de vouloir vider le panier ?');">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition">
                    <i class="bi bi-trash"></i>
                    <span>Vider le panier</span>
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
