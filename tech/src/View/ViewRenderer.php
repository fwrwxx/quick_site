<?php
namespace App\View;

final class ViewRenderer
{
    public function __construct(private readonly string $templatesPath)
    {
        if (!is_dir($this->templatesPath)) {
            throw new \InvalidArgumentException("Templates path not found: {$this->templatesPath}");
        }
    }

    public function render(string $template, array $vars = []): string
    {
        $file = rtrim($this->templatesPath, '/\\') . DIRECTORY_SEPARATOR . $template;
        if (!is_file($file)) {
            throw new \RuntimeException("Template not found: {$file}");
        }
        extract($vars, EXTR_OVERWRITE);
        ob_start();
        include $file;
        return (string)ob_get_clean();
    }
}
