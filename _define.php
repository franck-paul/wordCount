<?php

/**
 * @brief wordCount, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */
declare(strict_types=1);

if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'Word Count',
        'Counts characters, words and folios, reading time of entry',
        'Franck Paul',
        '9.1',
        [
            'date'     => '2026-12-19T10:49:13+0100',
            'requires' => [
                ['core', '2.40'],
                ['TemplateHelper'],
            ],
            'permissions' => 'My',
            'type'        => 'plugin',
            'settings'    => [],

            'details'    => 'https://open-time.net/?q=wordCount',
            'support'    => 'https://github.com/franck-paul/wordCount',
            'repository' => 'https://raw.githubusercontent.com/franck-paul/wordCount/main/dcstore.xml',
            'license'    => 'gpl2',
        ]
    );
}
