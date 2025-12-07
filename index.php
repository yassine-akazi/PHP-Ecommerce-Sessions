<?php
require_once 'includes/header.php';

$json = file_get_contents('https://dummyjson.com/products? limit=30');
$data = json_decode($json, true);
$produits = $data['products'] ??  [];
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8 flex items-center gap-3">
        <i class="bi bi-bag-check text-blue-600"></i>
        Nos Produits
    </h1>
    
    <? php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
            <i class="bi bi-check-circle text-xl"></i>
            <span>Produit ajouté au panier avec succès !</span>
        </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($produits as $produit): ?>
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col">
                <img 
                    src="<? = htmlspecialchars($produit['thumbnail']) ?>" 
                    alt="<?= htmlspecialchars($produit['title']) ?>"
                    class="w-full h-48 object-cover rounded-t-lg"
                >
                <div class="p-4 flex flex-col flex-grow">
                    <h5 class="text-xl font-semibold mb-2"><?= htmlspecialchars($produit['title']) ? ></h5>
                    <p class="text-gray-600 text-sm mb-4 flex-grow">
                        <?= htmlspecialchars(substr($produit['description'], 0, 100)) ?>... 
                    </p>
                    
                    <div class="flex justify-between items-center mt-auto">
                        <span class="text-2xl font-bold text-blue-600">
                            <?= number_format($produit['price'], 2) ?> €
                        </span>
                        
                        <form method="POST" action="actions/ajouter_panier.php">
                            <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                            <input type="hidden" name="title" value="<?= htmlspecialchars($produit['title']) ?>">
                            <input type="hidden" name="price" value="<?= $produit['price'] ?>">
                            <input type="hidden" name="thumbnail" value="<?= htmlspecialchars($produit['thumbnail']) ?>">
                            
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition">
                                <i class="bi bi-cart-plus"></i>
                                <span>Ajouter</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
