<?php

declare(strict_types=1);

$finder = new PhpCsFixer\Finder()
    ->in(__DIR__)
    ->exclude([
        'var',
    ])
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
    ])

;

return new PhpCsFixer\Config()
    ->setUnsupportedPhpVersionAllowed(true)
    ->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect())
    ->setRules([
        '@Symfony' => true,
        'declare_strict_types' => true,
        'global_namespace_import' => false,
    ])
    ->setFinder($finder)
    ->setRiskyAllowed(true)
;
