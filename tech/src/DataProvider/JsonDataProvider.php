<?php
namespace App\DataProvider;

final class JsonDataProvider implements DataProviderInterface
{
    public function __construct(private readonly string $file)
    {
        if (!is_file($file)) {
            throw new \InvalidArgumentException("JSON file not found: {$file}");
        }
    }

    public function fetchRaw(): array
    {
        $raw = json_decode((string)file_get_contents($this->file), true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($raw)) {
            throw new \RuntimeException('Invalid JSON structure');
        }
        return $raw;
    }
}
