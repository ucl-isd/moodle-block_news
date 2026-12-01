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

namespace block_news;

/**
 * News item display order.
 *
 * @package   block_news
 * @copyright 2023 Stuart Lamour
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class display_order {
    /**
     * Get slot numbers in display order.
     *
     * @return int[]
     */
    public static function slots(): array {
        $slots = [];
        for ($slot = 1; $slot <= 3; $slot++) {
            $order = get_config('block_news', "order{$slot}");
            if ($order === false) {
                $order = $slot;
            }
            if (!in_array((string) $order, ['1', '2', '3'], true)) {
                throw new \coding_exception("Invalid display order for news item {$slot}");
            }
            $slots[(int) $order * 10 + $slot] = $slot;
        }
        ksort($slots);
        return array_values($slots);
    }
}
