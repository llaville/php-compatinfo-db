<?php

declare(strict_types=1);

/**
 * This file is part of the PHP_CompatInfoDB package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @since Release 6.1.0
 * @author Laurent Laville
 */

use Bartlett\GraphUml\Generator\GraphVizGenerator;
use Bartlett\UmlWriter\Generator\GeneratorFactory;
use Bartlett\UmlWriter\Service\ClassDiagramRenderer;

use JBZoo\ComposerGraph\Collection;
use JBZoo\ComposerGraph\ComposerGraph;

use function JBZoo\Data\JSON;

require_once dirname(__DIR__) . '/autoload.php';

$umlWriter = dirname(__DIR__) . '/vendor-bin/umlwriter/vendor/autoload.php';
if (!file_exists($umlWriter) || !class_exists(GeneratorFactory::class)) {
    echo sprintf("[warning] Unable to produce UML graph: %s, package 'bartlett/umlwriter' 4.3 or greater is not installed", $_SERVER['argv'][1] ?? ''), PHP_EOL;
    exit(1);
}

$script = $_SERVER['argv'][1] ?? null;
$folder = $_SERVER['argv'][2] ?? sys_get_temp_dir();
$format = $_SERVER['argv'][3] ?? 'svg';

$graphComposer = dirname(__DIR__) . '/vendor-bin/composer-graph/vendor/autoload.php';
if ('composer-graph' == $script) {
    if (!file_exists($graphComposer)) {
        exit(1);
    }

    $composerFile = dirname(__DIR__) . '/composer.json';
    $composerJson = JSON($composerFile);
    $composerLock = JSON(dirname(__DIR__) . '/composer.lock');
    $vendorDir = $composerJson->find('config.vendor-dir') ?? 'vendor';

    $target = rtrim($folder, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . $script . '.mmd';

    $composerGraph = new ComposerGraph(
        new Collection($composerJson, $composerLock, $vendorDir),
        [
            // -D, --direction=DIRECTION      Direction of graph. Available options: LR,TB,BT,RL [default: "LR"]
            'direction'    => 'LR',
            // -p, --show-php                 Show PHP-node
            'php'          => true,
            // -e, --show-ext                 Show all ext-* nodes (PHP modules)
            'ext'          => true,
            // -d, --show-dev                 Show all dev dependencies
            'dev'          => false,
            // -s, --show-suggests            Show not installed suggests packages
            'suggest'      => false,
            // -l, --show-link-versions       Show version requirements in links
            'link-version' => true,
            // -P, --show-package-versions    Show version of packages
            'lib-version'  => false,
            // -f, --format=FORMAT            Output format. Available options: html,mermaid [default: "html"]
            'format'       => 'mermaid',
        ],
    );

    file_put_contents($target, $composerGraph->build() . PHP_EOL);
    echo "[info] " . (empty($target) ? 'no' : $target) . ' file generated' . PHP_EOL;
    exit();
}

$baseDir = __DIR__ . DIRECTORY_SEPARATOR . $script . DIRECTORY_SEPARATOR;
$available = is_dir($baseDir) && file_exists($baseDir);

if (empty($script) || !$available) {
    throw new LogicException(sprintf('Unable to build a graph for unknown script "%s"', $script));
}

$resources = [
    $baseDir . '/datasource.php',
    $baseDir . '/options.php',
];

foreach ($resources as $resource) {
    if (file_exists($resource)) {
        $variable = basename($resource, '.php');
        $$variable = require $resource;
    }
}

$generatorFactory = new GeneratorFactory();
/** @var GraphVizGenerator $generator */
$generator = $generatorFactory->createInstance('graphviz', $format);

$renderer = new ClassDiagramRenderer();
// generates UML class diagram of all objects found in dataSource (in graphviz format)
$graph = $renderer($datasource(), $generator, $options ?? []);

// writes graph statements to file
$output = rtrim($folder, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $script . '.html.gv';
file_put_contents($output, $generator->createScript($graph));

$output = rtrim($folder, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $script . '.graphviz.' . $format;
$cmdFormat = '%E -T%F %t -o ' . $output;
$target = $generator->createImageFile($graph, $cmdFormat);
echo "[info] " . (empty($target) ? 'no' : $target) . ' file generated' . PHP_EOL;
