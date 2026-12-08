<?php
class Produit
{
    private ?int $id = null;
    private ?string $nom = null;
    private ?float $prix = null;
    private ?string $lieu = null;
    private ?DateTimeImmutable $checkedAt = null;
    private ?int $stock = null;

    public function __construct()
    {
        $this->id;
        $this->nom;
        $this->prix;
        $this->lieu  = "Antananarivo";
        $this->checkedAt = new DateTimeImmutable();
        $this->stock;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(?float $prix): static
    {
        $this->prix = $prix;
        return $this;
    }

    public function getLieu(): ?string
    {
      return $this->lieu;
    }

    public function getCheckedAt(): ?DateTimeImmutable
    {
        return $this->checkedAt;
    }

    public function getStock():int
    {
      return $this->stock;
    }

    public function setStock(int $stock):static
    {
      $this->stock = $stock;
      return $this;
    }
}
?>
