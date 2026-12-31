<?php

final class Entretien
{
    public function __construct(
        private ?int $id,
        private int $vehiculeId,
        private string $type,
        private string $datePrevue,
        private int $coutCentimes
    ) {
        $this->type = trim($type);

        if (!$this->isNomValid($type)) {
            throw new InvalidArgumentException("type not valid");
        }

        if (!$this->isDateValid($datePrevue)) {
            throw new InvalidArgumentException("date prevue not valid");
        }

        if (!$this->isCoutValid((string) $coutCentimes)) {
            throw new InvalidArgumentException("cout not valid");
        }
    }

    private function isNomValid(string $nom): bool
    {
        $nom = trim($nom);
        return mb_strlen($nom) >= 2 && mb_strlen($nom) <= 40;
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

    private function isCoutValid(string $cout): bool
    {
        return ctype_digit($cout) !== false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVehiculeId(): int
    {
        return $this->vehiculeId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDatePrevue(): string
    {
        return $this->datePrevue;
    }

    public function getCoutCentimes(): int
    {
        return $this->coutCentimes;
    }
}
