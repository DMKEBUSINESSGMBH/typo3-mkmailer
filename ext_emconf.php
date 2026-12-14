<?php

declare(strict_types=1);

/*
 * Copyright notice
 *
 * (c) DMK E-BUSINESS GmbH <dev@dmk-ebusiness.de>
 * All rights reserved
 *
 * This file is part of the "mkmailer" Extension for TYPO3 CMS.
 *
 * This script is part of the TYPO3 project. The TYPO3 project is
 * free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * GNU Lesser General Public License can be found at
 * www.gnu.org/licenses/lgpl.html
 *
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * This copyright notice MUST APPEAR in all copies of the script!
 */

// Extension Manager/Repository config file for ext: "mkmailer"
//
// Auto generated 19-07-2009 13:45
//
// Manual updates:
// Only the data in the array - anything else is removed by next write.
// "version" and "dependencies" must not be touched!
//
$EM_CONF['mkmailer'] = [
    'title' => 'MK Mailer',
    'description' => 'Provides a asynchronous mail system with full template support',
    'category' => 'services',
    'author' => 'René Nitzsche,Michael Wagner,Hannes Bochmann',
    'author_email' => 'dev@dmk-ebusiness.de',
    'version' => '13.0.1',
    'state' => 'stable',
    'author_company' => 'DMK E-BUSINESS GmbH',
    'constraints' => [
        'depends' => [
            'rn_base' => '1.16.0-',
            'typo3' => '12.4.0-13.4.99',
        ],
        'conflicts' => [
        ],
        'suggests' => [
            'mklib' => '9.5.0-',
            't3users' => '9.0.0-',
        ],
    ],
    'autoload' => [
        'classmap' => [
            'Classes/',
            'scheduler/',
            'actions/',
            'exceptions/',
            'mail/',
            'mod1/',
            'models/',
            'receiver/',
            'services/',
            'tests/',
            'util/',
        ],
    ],
];
