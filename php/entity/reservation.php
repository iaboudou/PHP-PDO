<?php

class Reservation
{
    public function __construct(
        private ?int $id,
        private Client $client,
        private Vehicule $vehicule,
        private string $dateDebut,
        private string $dateFin,
        private int $prixJourCentimes,
        private int $cautionCentimes,
        private string $statut
    ) {
        if (!$this->isDateValid($dateDebut)) {
            throw new InvalidArgumentException("date debut not valid");
        }

        if (!$this->isDateValid($dateFin)) {
            throw new InvalidArgumentException("date fin not valid");
        }

        if (!$this->isPeriodValid($dateDebut, $dateFin)) {
            throw new InvalidArgumentException("date fin should be after date debut");
        }

        if (!Vehicule::isPrixJourValid((string) $prixJourCentimes)) {
            throw new InvalidArgumentException("prix jour not valid");
        }

        if (!$this->isCautionValid((string) $cautionCentimes)) {
            throw new InvalidArgumentException("caution not valid");
        }

        if (!$this->isStatutValid($statut)) {
            throw new InvalidArgumentException("statut not valid");
        }
    }

    private function isDateValid(string $date_debut): bool
    {
        if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date_debut) == 1) {
            return false;
        }

        try {
            new dateTime($date_debut);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    private function isPeriodValid(string $date_debut, string $date_fin): bool
    {
        return $date_debut < $date_fin;
    }

    private function isCautionValid(string $caution): bool
    {
        if (!ctype_digit($caution)) {
            return false;
        }
        $num = (int) $caution;
        return $num >= 0 && $num <= 500000;
    }

    private function isStatutValid(string $statut): bool
    {
        return in_array($statut, ["en_attente", "confirmee", "en_cours", "terminee", "annulee"]);
    }

    public function nbJours(): int
    {
        $debut = new DateTime($this->dateDebut);
        $fin = new DateTime($this->dateFin);
        return $debut->diff($fin)->days;
    }

    public function prixTotal(): int
    {
        return $this->prixJourCentimes * $this->nbJours();
    }

    public function resteAPayer(int $dejaPaye): int
    {
        return $this->prixTotal() - $dejaPaye;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClient(): Client
    {
        return $this->client;
    }

    public function getVehicule(): Vehicule
    {
        return $this->vehicule;
    }

    public function getDateDebut(): string
    {
        return $this->dateDebut;
    }

    public function getDateFin(): string
    {
        return $this->dateFin;
    }

    public function getPrixJourCentimes(): int
    {
        return $this->prixJourCentimes;
    }

    public function getCautionCentimes(): int
    {
        return $this->cautionCentimes;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }
}
