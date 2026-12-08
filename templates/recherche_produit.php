<?php
require '../requetteTraitement/ProduitRepo.php';

$q = trim($_GET['q'] ?? '');
$repo = new ProduitRepo();

$produits = ($q === '')
    ? $repo->affichageProduit()
    : $repo->rechercherProduit($q);

if (empty($produits)) {
    echo '<tr><td colspan="6" class="py-6 text-gray-500">Il n\'y a pas de produit</td></tr>';
    exit;
}

foreach ($produits as $pr):
    $id = (int) $pr['id'];
    $nom = htmlspecialchars($pr['nom']);
    $prix = htmlspecialchars($pr['prix']);
    $lieu = htmlspecialchars($pr['lieu']);
    $stock = htmlspecialchars($pr['stock']);
    $checkedAt = htmlspecialchars($pr['checkedAt']);
?>
    <tr>
        <th><?= $id ?></th>
        <td><?= $nom ?></td>
        <td><?= $prix ?> Ar</td>
        <td><?= $lieu ?></td>
        <td><?= $stock ?></td>
        <td>
            <div class="flex justify-center items-center gap-4">
                <button
                    type="button"
                    onclick="document.getElementById('modal_<?= $id ?>').showModal()"
                    class="bg-blue-700 p-2 rounded cursor-pointer">
                    <i class="fa-regular fa-eye text-white text-xl"></i>
                </button>

                <a href="../form/FormulaireUpdate.php?id=<?= $id ?>" class="bg-blue-700 p-2 rounded cursor-pointer">
                    <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                </a>

                <button
                    type="button"
                    class="bg-red-700 p-2 rounded cursor-pointer"
                    onclick="document.getElementById('del_modal_<?= $id ?>').showModal()"
                    title="Supprimer">
                    <i class="fa-solid fa-trash text-white text-xl"></i>
                </button>
            </div>
        </td>
    </tr>


    <dialog id="modal_<?= $id ?>" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-xl mb-4">Détail du produit</h3>
            <div class="space-y-3">
                <p><strong>Numéro :</strong> <?= $id ?></p>
                <p><strong>Nom :</strong> <?= $nom ?></p>
                <p><strong>Prix :</strong> <?= $prix ?> Ar</p>
                <p><strong>Lieu :</strong> <?= $lieu ?></p>
                <p><strong>Date :</strong> <?= $checkedAt ?></p>
            </div>
            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-primary">Fermer</button>
                </form>
            </div>
        </div>
    </dialog>

    <dialog id="del_modal_<?= $id ?>" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-xl mb-4">Suppression du produit</h3>
            <div class="space-y-3">
                <p>Êtes-vous vraiment sûr de vouloir supprimer le produit ?</p>
            </div>
            <div class="modal-action">
                <form method="POST" class="flex justify-center gap-2 items-center">
                    <input type="hidden" name="delete_id" value="<?= $id ?>">
                    <button type="submit" class="bg-red-700 text-white p-2 rounded cursor-pointer" title="Supprimer">
                        Oui
                    </button>
                    <button type="button" onclick="document.getElementById('del_modal_<?= $id ?>').close()" class="bg-blue-700 text-white p-2 rounded cursor-pointer">
                        Non
                    </button>
                </form>
            </div>
        </div>
    </dialog>
<?php endforeach; ?>