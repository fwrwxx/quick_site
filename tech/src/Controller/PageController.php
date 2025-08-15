<?php
namespace App\Controller;

use App\Repository\ModelRepository;
use App\View\ViewRenderer;

final class PageController
{
    public function __construct(
        private readonly ModelRepository $repo,
        private readonly ViewRenderer $renderer
    ) {}

    public function showPage(): void
    {
        $models = $this->repo->getFive();
        echo $this->renderer->render('page.php', compact('models'));
    }
}
