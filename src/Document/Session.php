<?php

namespace App\Document;

use Doctrine\ODM\MongoDB\Mapping\Attributes as ODM;
use Symfony\Component\Validator\Constraints as Assert;

#[ODM\Document(collection: 'sessions')]
class Session
{
    #[ODM\Id]
    private string $id;

    #[ODM\Field(type: 'string')]
    #[Assert\NotBlank]
    private string $language;

    #[ODM\Field(type: 'date')]
    #[Assert\NotNull]
    private \DateTime $date;

    #[ODM\Field(type: 'string')]
    #[Assert\NotBlank]
    private string $time;

    #[ODM\Field(type: 'string')]
    #[Assert\NotBlank]
    private string $location;

    #[ODM\Field(type: 'int')]
    #[Assert\Positive]
    private int $capacity;

    public function getId(): string
    {
        return $this->id;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function setLanguage(string $language): self
    {
        $this->language = $language;
        return $this;
    }

    public function getDate(): \DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): self
    {
        $this->date = $date;
        return $this;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function setTime(string $time): self
    {
        $this->time = $time;
        return $this;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function setLocation(string $location): self
    {
        $this->location = $location;
        return $this;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): self
    {
        $this->capacity = $capacity;
        return $this;
    }
}
