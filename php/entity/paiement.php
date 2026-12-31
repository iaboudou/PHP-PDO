<?php

class Paiement
{
    public function __construct(
        private ?int $id,
        private Reservation $reservation,
        private string $datePaiement,
        private int $montantCentimes,
        private string $mode,
        int $dejaPaye
    ) {
        if (!$this->isDateValid($datePaiement)) {
            throw new InvalidArgumentException("date paiement not valid");
        }

        if (!$this->isMontantValid($montantCentimes, $dejaPaye)) {
            throw new InvalidArgumentException("montant not valid");
        }

        if (!$this->isModeValid($mode)) {
            throw new InvalidArgumentException("mode not valid");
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

    private function isMontantValid(int $montant, int $dejaPaye): bool
    {
        return $montant > 0 && $montant <= $this->reservation->resteAPayer($dejaPaye);
    }

    private function isModeValid(string $mode): bool
    {
        return in_array($mode, ["especes", "carte", "virement"]);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReservation(): Reservation
    {
        return $this->reservation;
    }

    public function getDatePaiement(): string
    {
        return $this->datePaiement;
    }

    public function getMontantCentimes(): int
    {
        return $this->montantCentimes;
    }

    public function getMode(): string
    {
        return $this->mode;
    }
}
