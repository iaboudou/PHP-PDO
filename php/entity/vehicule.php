<?php

class Vehicule
{
    public function __construct(
        private ?int $id,
        private string $immatriculation,
        private string $marque,
        private string $modele,
        private int $prixJourCentimes
    ) {
        $this->immatriculation = strtoupper($immatriculation);
        $this->marque = trim($marque);
        $this->modele = trim($modele);

        if (!$this->isImmatriculationValid($immatriculation)) {
            throw new InvalidArgumentException("immatriculation not valid");
        }

        if (!$this->isNomValid($marque)) {
            throw new InvalidArgumentException("marque not valid");
        }

        if (!$this->isNomValid($modele)) {
            throw new InvalidArgumentException("modele not valid");
        }

        if (!self::isPrixJourValid((string) $prixJourCentimes)) {
            throw new InvalidArgumentException("prix jour not valid");
        }
    }

    private function isImmatriculationValid(string $immatriculation): bool
    {
        return preg_match("/^[0-9]{5}-[a-zA-Z]-[0-9]$/", $immatriculation) == 1;
    }

    private function isNomValid(string $nom): bool
    {
        $nom = trim($nom);
        return mb_strlen($nom) >= 2 && mb_strlen($nom) <= 40;
    }

    public static function isPrixJourValid(string $prix): bool
    {
        if (!ctype_digit($prix)) {
            return false;
        }
        $num = (int) $prix;
        return $num >= 20000 && $num <= 80000;
    }

    public function prixPour(int $jours): int
    {
        return $this->prixJourCentimes * $jours;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getImmatriculation(): string
    {
        return $this->immatriculation;
    }

    public function getMarque(): string
    {
        return $this->marque;
    }

    public function getModele(): string
    {
        return $this->modele;
    }

    public function getPrixJourCentimes(): int
    {
        return $this->prixJourCentimes;
    }
}
