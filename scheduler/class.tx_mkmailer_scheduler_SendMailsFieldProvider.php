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

/**
 * Send-Mails scheduler task.
 *
 * @author Michael Wagner
 * @license http://www.gnu.org/licenses/lgpl.html
 *          GNU Lesser General Public License, version 3 or later
 */
class tx_mkmailer_scheduler_SendMailsFieldProvider extends tx_mklib_scheduler_GenericFieldProvider
{
    /**
     * Returns the option fields for the SendMails scheduler.
     */
    protected function getAdditionalFieldConfig(): array
    {
        return [
            'cronpage' => [
                'type' => 'input',
                'label' => 'PID of the sendmail path. The ExtConf will be used by default',
                'default' => '0',
                'eval' => 'trim',
            ],
            'user' => [
                'type' => 'input',
                'label' => 'Username for basic authentication',
                'default' => '',
                'eval' => 'trim',
            ],
            'passwd' => [
                'type' => 'input',
                'label' => 'Password for basic authentication',
                'default' => '',
                'eval' => 'trim',
            ],
        ];
    }
}
