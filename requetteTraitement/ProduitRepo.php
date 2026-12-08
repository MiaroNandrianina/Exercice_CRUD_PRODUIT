<?php
require '../config/connexion.php';

class ProduitRepo
{
   private PDO $conn;

   public function __construct()
   {
      $database = new Database();
      $this->conn = $database->getConnection();
   }

   public function requestCreate(Produit $produit): bool
   {

      $sql = "INSERT INTO produit (nom, prix, lieu, checkedAt, stock) VALUES (?, ? , ?, ?, ?)";
      $stmt = $this->conn->prepare($sql);
      return $stmt->execute([
         $produit->getNom(),
         $produit->getPrix(),
         $produit->getLieu(),
         $produit->getCheckedAt()->format('Y-m-d H:i:s'),
         $produit->getStock()
      ]);
   }

   public function affichageProduit(): array
   {
      $sql = "SELECT * FROM produit";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute();
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }

   public function GetSeul(int $id): array
   {
      $sql = "SELECT * FROM produit WHERE id = ?";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute([$id]);
      return $stmt->fetch(PDO::FETCH_ASSOC);
   }

   public function UpdateProduit(Produit $produit): bool
   {
      $sql = "UPDATE produit SET nom = ?, prix = ?, lieu = ?, checkedAt = ?, stock = ? WHERE id = ?";
      $stmt = $this->conn->prepare($sql);
      return $stmt->execute([
         $produit->getNom(),
         $produit->getPrix(),
         $produit->getLieu(),
         $produit->getCheckedAt()->format('Y-m-d H:i:s'),
         $produit->getStock(),
         $produit->getId()
      ]);
   }

   public function DeleteProduit(int $id): int
   {
      $sql = "DELETE FROM produit WHERE id = ?";
      $stmt = $this->conn->prepare($sql);
      return $stmt->execute([$id]);
   }
   
   public function rechercherProduit(string $motCle): array
   {
      $sql = "SELECT * FROM produit 
              WHERE nom LIKE :q OR lieu LIKE :q OR CAST(prix AS CHAR) LIKE :q 
              ORDER BY id DESC";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute(['q' => '%' . $motCle . '%']);
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }
}
?>
