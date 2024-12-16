<?php

use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in([
        'src',
        'tests',
    ]);

$rules = [
    '@Symfony' => true,
    'ordered_imports' => true,
    'blank_line_before_statement' => [
        'statements' => ['continue', 'declare', 'return', 'throw', 'try']
    ],
    'no_useless_else' => true,
    'void_return' => true,
];

$config = new PhpCsFixer\Config();
return $config->setRules($rules)->setIndent("    ")->setFinder($finder);
