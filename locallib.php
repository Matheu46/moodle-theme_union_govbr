<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme Union Gov.br - Local library.
 *
 * @package    theme_union_govbr
 * @copyright  2026 Matheus Mathias
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Returns the map of available built-in login page illustrations.
 *
 * Keys are stored in the `login_illustration` setting. Each entry contains:
 * - `pix`: pix path relative to `theme_union_govbr/pix/`
 * - `bgcolor`: default background color when no custom color is configured
 *
 * @return array<string, array{pix: string, bgcolor: string}>
 */
function theme_union_govbr_get_login_illustrations(): array {
    return [
        'default' => [
            'pix' => 'illustrations/login/login',
            'bgcolor' => '#dbe8fb',
        ],
        'connectivity' => [
            'pix' => 'illustrations/login/login2',
            'bgcolor' => '#fff5dc',
        ],
        'education' => [
            'pix' => 'illustrations/login/education',
            'bgcolor' => '#dbe8fb',
        ],
        'community' => [
            'pix' => 'illustrations/login/community',
            'bgcolor' => '#dbe8fb',
        ],
        'digital' => [
            'pix' => 'illustrations/login/digital',
            'bgcolor' => '#dbe8fb',
        ],
    ];
}
