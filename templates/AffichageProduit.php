<?php
require '../requetteTraitement/ProduitRepo.php';



$repo = new ProduitRepo();
$produit = $repo->affichageProduit();
$success = false;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $produit = $repo->GetSeul($id);
    $produit = $repo->DeleteProduit($id);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $repo->DeleteProduit($id);
    $success = true;

    header("Location:" . $_SERVER['PHP_SELF']);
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />
    <title>Document</title>
</head>

<body>
    <?php if ($success): ?>
        <div id="toast-alert" class="toast toast-top toast-center z-50">
            <div class="alert alert-success text-white shadow-lg">
                <span>Produit supprimer avec succès !</span>
            </div>
        </div>
    <?php endif; ?>
    <div class="p-14 space-y-4">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl">Liste des produits:</h2>
                <input type="search" id="searchInput" class="input" placeholder="recherche">
            </div>
            <a href="../form/formulaire.php" class="bg-blue-700 p-2 cursor-pointer rounded">
                <i class="fa-regular fa-square-plus text-white text-xl"></i>
            </a>
        </div>
        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
            <table class="table text-center">
                <thead class="uppercase bg-blue-700 text-white">
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>prix</th>
                        <th>lieu</th>
                        <th>stock</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody id="produitBody">

                    <?php
                    foreach ($produit as $pr) { ?>
                        <tr>
                            <th><?php echo $pr['id'] ?></th>
                            <td><?php echo $pr['nom'] ?></td>
                            <td><?php echo $pr['prix'] ?> Ar</td>
                            <td><?php echo $pr['lieu'] ?></td>
                            <td><?php echo $pr['stock'] ?></td>
                            <td>
                                <div class="flex justify-center items-center gap-4">
                                    <button
                                        type="button"
                                        onclick="document.getElementById('modal_<?= $pr['id'] ?>').showModal()"
                                        class="bg-blue-700 p-2 rounded cursor-pointer">
                                        <i class="fa-regular fa-eye text-white text-xl"></i>
                                    </button>

                                    <a href="../form/FormulaireUpdate.php?id=<?= $pr['id'] ?>" class="bg-blue-700 p-2 rounded cursor-pointer">
                                        <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                                    </a>

                                    <input type="hidden" name="delete_id" value="<?= (int) $pr['id'] ?>">
                                    <button type="button" class="bg-red-700 p-2 rounded cursor-pointer" onclick="document.getElementById('del_modal_<?= (int) $pr['id'] ?>').showModal()" title="Supprimer">
                                        <i class="fa-solid fa-trash text-white text-xl"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- début modal detail produit -->
                        <dialog id="modal_<?= $pr['id'] ?>" class="modal">
                            <div class="modal-box">

                                <h3 class="font-bold text-xl mb-4">
                                    Détail du produit
                                </h3>

                                <div class="space-y-3">
                                    <p>
                                        <strong>Numéro :</strong>
                                        <?= htmlspecialchars($pr['id']) ?>
                                    </p>

                                    <p>
                                        <strong>Nom :</strong>
                                        <?= htmlspecialchars($pr['nom']) ?>
                                    </p>

                                    <p>
                                        <strong>Prix :</strong>
                                        <?= htmlspecialchars($pr['prix']) ?> Ar
                                    </p>

                                    <p>
                                        <strong>Lieu :</strong>
                                        <?= htmlspecialchars($pr['lieu']) ?>
                                    </p>

                                    <p>
                                        <strong>Date :</strong>
                                        <?= htmlspecialchars($pr['checkedAt']) ?>
                                    </p>

                                </div>

                                <div class="modal-action">
                                    <form method="dialog">
                                        <button class="btn btn-primary">
                                            Fermer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </dialog>
                        <!-- fin modal détail produit -->

                        <!-- début modal delete produit -->
                        <dialog id="del_modal_<?= (int) $pr['id'] ?>" class="modal">
                            <div class="modal-box">
                                <h3 class="font-bold text-xl mb-4">
                                    Suppression du produit
                                </h3>

                                <div class="space-y-3">
                                    <p>
                                        Êtes-vous vraiment sûr de vouloir supprimer le produit ?
                                    </p>
                                </div>

                                <div class="modal-action">
                                    <form method="POST" class="flex justify-center gap-2 items-center">
                                        <form method="" action="" class="inline">
                                            <input type="hidden" name="delete_id" value="<?= (int) $pr['id'] ?>">
                                            <button type="submit" class="bg-red-700 text-white p-2 rounded cursor-pointer" title="Supprimer">
                                                Oui
                                            </button>
                                        </form>
                                        <form method="dialog">
                                            <button class="bg-blue-700 text-white p-2 rounded cursor-pointer">
                                                Non
                                            </button>
                                        </form>
                                    </form>
                                </div>
                            </div>
                        </dialog>
                        <!-- fin modal delete produit -->
                    <?php } ?>
                </tbody>
            </table>
        </div>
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
        <script>
            const searchInput = document.getElementById('searchInput');
            const produitBody = document.getElementById('produitBody');
            let timer;

            searchInput.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(async () => {
                    const q = encodeURIComponent(searchInput.value.trim());
                    const response = await fetch(`recherche_produit.php?q=${q}`);
                    produitBody.innerHTML = await response.text();
                }, 200);
            });
        </script>
</body>

</html>