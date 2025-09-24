<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Container\Container;

$container = new Container();
$filesystem = new Filesystem();

$viewPaths = [__DIR__ . '/../resources/views'];
$cachePath = __DIR__ . '/../storage/framework/views';

if (!is_dir($cachePath)) {
    mkdir($cachePath, 0755, true);
}

$finder = new FileViewFinder($filesystem, $viewPaths);
$compiler = new BladeCompiler($filesystem, $cachePath);
$resolver = new EngineResolver();
$resolver->register('blade', function() use ($compiler) {
    return new CompilerEngine($compiler);
});

$factory = new Factory($resolver, $finder, new \Illuminate\Events\Dispatcher());

$request = Request::createFromGlobals();

if ($request->getPathInfo() === '/') {
    $content = $factory->make('welcome')->render();
    $response = new Response($content);
} else {
    $response = new Response('Página não encontrada', 404);
}

$response->send();