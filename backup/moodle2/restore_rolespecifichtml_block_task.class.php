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

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

/**
 * Restore rolespecifichtml block task of the block_rolespecifichtml plugin.
 *
 * @package     block_rolespecifichtml
 * @subpackage  backup-moodle2
 * @copyright 2003 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Specialised restore task for the rolespecifichtml block
 * (has own DB structures to backup)
 *
 * TODO: Finish phpdocs
 */
class restore_rolespecifichtml_block_task extends restore_block_task {

    /**
     * Define my settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define my steps.
     */
    protected function define_my_steps() {
    }

    /**
     * Get fileareas.
     * @return array
     */
    public function get_fileareas() {
        return ['content', 'specific'];
    }

    /**
     * Get configdata encoded attributes.
     * @return array
     */
    public function get_configdata_encoded_attributes() {
        return []; // We need to encode some attrs in configdata.
    }

    /**
     * Define decode contents.
     * @return array
     */
    public static function define_decode_contents() {
        return [];
    }

    /**
     * Define decode rules.
     * @return array
     */
    public static function define_decode_rules() {
        return [];
    }
}
