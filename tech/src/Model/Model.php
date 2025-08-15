<?php
namespace App\Model;

final class Model
{
    public function __construct(
        private int $id,
        private string $name,
        private int $age,
        private string $photoUrl,
        private string $description,
        private array $services
    ) {}

    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
    public function age(): int { return $this->age; }
    public function photoUrl(): string { return $this->photoUrl; }
    public function description(): string { return $this->description; }
    public function services(): array { return $this->services; }
}
