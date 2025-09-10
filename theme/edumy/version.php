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

defined('MOODLE_INTERNAL') || die();

// This is the version of the plugin.
$plugin->version = 2025050500; // YYYYMMDDXX format for Moodle plugin versioning

// This is the version of Moodle this plugin requires.
$plugin->requires = 2024042200; // Minimum Moodle 4.5 version (April 2024)

// This is the component name of the plugin - must match folder name.
$plugin->component = 'theme_edumy';

// This is a list of plugins this plugin depends on (and their versions).
$plugin->dependencies = [
    'theme_boost' => 2024042200 // Ensure it uses latest boost version compatible with 4.5
];

// This is a stable release.
$plugin->maturity = MATURITY_STABLE;

// This is the named version.
$plugin->release = 'v4.5-compatible';
