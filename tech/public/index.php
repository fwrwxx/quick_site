<?php
declare(strict_types=1);

require __DIR__ . '/../src/Config.php';
require __DIR__ . '/../src/DataProvider/DataProviderInterface.php';

use App\Config;
use App\DataProvider\JsonDataProvider;
use App\Repository\ModelRepository;
use App\View\ViewRenderer;
use App\Controller\PageController;

require __DIR__ . '/../vendor/autoload.php';

$config    = new Config(__DIR__ . '/../config.php');
$provider  = new JsonDataProvider($config->get('data.file'));
$repo      = new ModelRepository($provider);
$renderer  = new ViewRenderer($config->get('templates.path'));
$controller= new PageController($repo, $renderer);
$controller->showPage();
