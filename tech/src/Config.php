<?php
namespace App;

final class Config
{
    public function __construct(private readonly string $file)
    {
        if (!is_file($file)) {
            throw new \InvalidArgumentException("Config file not found: {$file}");
        }
    }

    public function get(string $key): mixed
    {
        static $data = null;
        if ($data === null) {
            $data = require $this->file;
            if (!is_array($data)) {
                throw new \RuntimeException('Config file must return array');
            }
        }
        return $data[$key] ?? null;
    }
}
