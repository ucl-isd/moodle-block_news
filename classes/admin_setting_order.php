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
 * Setting for moving a news item to a display position.
 *
 * @package   block_news
 * @copyright 2023 Stuart Lamour
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class admin_setting_order extends \admin_setting_configselect {
    /** @var int The item's original slot number. */
    private $slot;

    /** @var string The order shown when the settings page was loaded. */
    private $originalorder;

    /**
     * Create an order setting for a news item.
     *
     * @param int $slot The item's original slot number.
     * @param int $defaultorder The item's current position.
     */
    public function __construct(int $slot, int $defaultorder) {
        parent::__construct(
            "block_news/order{$slot}",
            get_string('displayorder', 'block_news'),
            get_string('displayorder_help', 'block_news'),
            $defaultorder,
            [1 => '1', 2 => '2', 3 => '3'],
        );
        $this->slot = $slot;
        $order = get_config('block_news', "order{$slot}");
        $this->originalorder = (string) ($order === false ? $defaultorder : $order);
    }

    /**
     * Move the changed item and update the remaining positions.
     *
     * @param mixed $data The selected position.
     * @return string An error message, or an empty string on success.
     */
    public function write_setting($data) {
        if (!is_scalar($data) || !in_array((string) $data, ['1', '2', '3'], true)) {
            return get_string('errorsetting', 'admin');
        }
        if ((string) $data === $this->originalorder) {
            return '';
        }

        $slots = display_order::slots();
        $index = array_search($this->slot, $slots, true);
        array_splice($slots, $index, 1);
        array_splice($slots, (int) $data - 1, 0, [$this->slot]);
        foreach ($slots as $position => $slot) {
            if (!$this->config_write("order{$slot}", $position + 1)) {
                return get_string('errorsetting', 'admin');
            }
        }
        return '';
    }
}
