<?php
namespace App\DataProvider;

interface DataProviderInterface
{
    /** @return array<int, array<string, mixed>> */
    public function fetchRaw(): array;
}
