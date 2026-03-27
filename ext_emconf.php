<?php

$EM_CONF['ns_test'] = [
    'title' => 'NS Test',
    'description' => 'Minimal TYPO3 v13 boilerplate extension for workshop and TER upload demo.',
    'category' => 'misc',
    'author' => 'Himanshu NITSAN',
    'author_email' => 'himanshu.ramavat@mail.nitsan.ai',
    'author_company' => 'T3Planet',
    'state' => 'stable',
    'version' => '0.0.1',
    'clearCacheOnLoad' => 1,
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-13.4.999',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
