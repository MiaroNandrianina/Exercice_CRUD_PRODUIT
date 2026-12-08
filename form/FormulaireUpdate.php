<?php

require '../requetteTraitement/ProduitRepo.php';
require '../Entity/Produit.php';

$ProdRepo = new ProduitRepo();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$nom = '';
$prix = '';
$stock = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = $ProdRepo->GetSeul($id);

    $nom = $data['nom'] ?? '';
    $prix = $data['prix'] ?? '';
    $stock = $data['stock'] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];


    $produit = new Produit();
    $produit->setId((int) $id);
    $produit->setNom($nom);
    $produit->setPrix($prix);
    $produit->setStock((int) $stock);

    $ProdRepo->UpdateProduit($produit);
    $success = true;
    header("location:../../templates/affichageProduit.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>

<body>
    <?php if ($success): ?>
        <div id="toast-alert" class="toast toast-top toast-center z-50">
            <div class="alert alert-success text-white shadow-lg">
                <span>Produit modifié avec succès !</span>
            </div>
        </div>
    <?php endif; ?>
    <div class="p-64">
        <div>
            <h1 class="text-3xl">Formulaire modification produit</h1>
        </div>
        <form action="" class="card bg-base-100 w-full shadow-sm p-2" method="POST">
            <div class="flex flex-col gap-4">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id) ?>">

                <div>
                    <label for="name">Nom:</label>
                    <input type="text" placeholder="bus" class="w-full input" name="nom" value="<?= htmlspecialchars((string) $nom) ?>">
                </div>

                <div>
                    <label for="prix">prix</label>
                    <input type="text" placeholder="150000" class="w-full input" name="prix" value="<?= htmlspecialchars((string) $prix) ?>">
                </div>

                <div>
                    <label for="stock">Stock</label>
                    <input type="number" placeholder="15" class="w-full input" name="stock" value="<?= htmlspecialchars((int) $stock) ?>">
                </div>

                <div>
                    <button type="submit" class="bg-blue-500 text-white w-full p-2 cursor-pointer">Créer</button>
                </div>
            </div>
        </form>
    </div>

    <?php if ($success): ?>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-alert');
            if (toast) {
                toast.style.transition = 'opacity 0.5s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }
        }, 3000);
    </script>
    <?php endif; ?>
</body>

</html>