<?php

namespace App\Document;

use Doctrine\ODM\MongoDB\Mapping\Attributes as ODM;

#[ODM\Document(collection: 'reservations')]
class Reservation
{
    #[ODM\Id]
    private string $id;

    #[ODM\ReferenceOne(targetDocument: Session::class)]
    private Session $session;

    #[ODM\ReferenceOne(targetDocument: User::class)]
    private User $user;

    #[ODM\Field(type: 'date')]
    private \DateTime $reservationDate;

    public function getId(): string
    {
        return $this->id;
    }

    public function getSession(): Session
    {
        return $this->session;
    }

    public function setSession(Session $session): self
    {
        $this->session = $session;
        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getReservationDate(): \DateTime
    {
        return $this->reservationDate;
    }

    public function setReservationDate(\DateTime $reservationDate): self
    {
        $this->reservationDate = $reservationDate;
        return $this;
    }
}
