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
 * News block settings.
 *
 * @package   block_news
 * @copyright 2023 Stuart Lamour
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    if ($ADMIN->fulltree) {
        $default = '';
        $inputsize = 95;

        // Add 3 slots for news.
        foreach (\block_news\display_order::slots() as $position => $i) {
            // Heading.
            $setting = new admin_setting_heading(
                "h{$i}",
                get_string('newsposition', 'block_news', $position + 1),
                '',
            );
            $settings->add($setting);

            // Display order.
            $setting = new \block_news\admin_setting_order($i, $position + 1);
            $settings->add($setting);

            // Link.
            $setting = new admin_setting_configtext(
                "block_news/link{$i}",
                get_string('link', 'block_news'),
                '',
                $default,
                PARAM_URL,
                $inputsize,
            );
            $settings->add($setting);

            // Title.
            $setting = new admin_setting_configtext(
                "block_news/title{$i}",
                get_string('title', 'block_news'),
                '',
                $default,
                PARAM_TEXT,
                $inputsize,
            );
            $settings->add($setting);

            // Description.
            $setting = new admin_setting_configtextarea(
                "block_news/description{$i}",
                get_string('description', 'block_news'),
                get_string('description_help', 'block_news'),
                $default,
                PARAM_TEXT,
                $inputsize,
                4,
            );
            $settings->add($setting);

            // Adding a file upload element for an image.
            $setting = new admin_setting_configstoredfile(
                "block_news/image{$i}",
                get_string('image', 'block_news'),
                get_string('image_help', 'block_news'),
                'block_news',
                $i,
            );
            $settings->add($setting);
        }
    }
}
