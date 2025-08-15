<?php
namespace App\Repository;

use App\DataProvider\DataProviderInterface;
use App\Model\Model;

final class ModelRepository
{
    public function __construct(private readonly DataProviderInterface $provider) {}

    /** @return Model[] exactly five */
    public function getFive(): array
    {
        $raw = $this->provider->fetchRaw();
        if (count($raw) < 5) {
            throw new \DomainException('Expected at least 5 records');
        }
        return array_map(function(array $r): Model {
            return new Model(
                id: (int)$r['id'],
                name: (string)$r['name'],
                age: (int)$r['age'],
                photoUrl: (string)$r['photoUrl'],
                description: (string)$r['description'],
                services: array_map('strval', (array)$r['services'])
            );
        }, array_slice($raw, 0, 5));
    }
}
