<?php

class Client
{
    public function __construct(
        private ?int $id,
        private string $nom,
        private string $prenom,
        private string $telephone
    ) {
        $this->nom = trim($nom);
        $this->prenom = trim($prenom);
        $this->telephone = str_replace(' ', '', $telephone);

        if (!$this->isNomValid($nom)) {
            throw new InvalidArgumentException("nom not valid");
        }

        if (!$this->isNomValid($prenom)) {
            throw new InvalidArgumentException("prenom not valid");
        }

        if (!$this->isTelephoneValid($telephone)) {
            throw new InvalidArgumentException("telephone not valid");
        }
    }

    private function isNomValid(string $nom): bool
    {
        $nom = trim($nom);
        return mb_strlen($nom) >= 2 && mb_strlen($nom) <= 40;
    }

    private function isTelephoneValid(string $tel): bool
    {
        $tel = str_replace(' ', '', $tel);
        return preg_match('/^06[0-9]{8}$/', $tel) == 1;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
