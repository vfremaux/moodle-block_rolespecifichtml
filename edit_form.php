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
// phpcs:disable moodle.Commenting.ValidTags.Invalid

/**
 * Block instance edition form of the block_rolespecifichtml plugin.
 *
 * @package   block_rolespecifichtml
 * @author    Valery Fremaux (valery.fremaux@gmail.com)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  2003 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 */

/**
 * Block rolespecifichtml edit form class.
 */
class block_rolespecifichtml_edit_form extends block_edit_form {
    /** @var object The context of the roles. */
    public $context;

    /**
     * Specific definition.
     * @param mixed $mform
     */
    protected function specific_definition($mform) {
        global $COURSE;

        // Fields for editing HTML block title and contents.
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        $mform->addElement('text', 'config_title', get_string('configtitle', 'block_rolespecifichtml'));
        $mform->setType('config_title', PARAM_MULTILANG);

        $contextopts['course'] = get_string('course', 'block_rolespecifichtml');
        $contextopts['system'] = get_string('system', 'block_rolespecifichtml');
        $mform->addElement('select', 'config_context', get_string('configcontext', 'block_rolespecifichtml'), $contextopts);
        $mform->setType('config_context', PARAM_TEXT);
        $mform->setDefault('config_context', 'course');
        $mform->addHelpButton('config_context', 'context', 'block_rolespecifichtml');

        $displayopts['allmatches'] = get_string('showallmatches', 'block_rolespecifichtml');
        $displayopts['highest'] = get_string('showhighest', 'block_rolespecifichtml');
        $mform->addElement('select', 'config_display', get_string('configdisplay', 'block_rolespecifichtml'), $displayopts);
        $mform->setDefault('config_display', 'highest');

        $editoroptions = ['maxfiles' => EDITOR_UNLIMITED_FILES, 'noclean' => true, 'context' => $this->block->context];
        $label = get_string('configcontentforall', 'block_rolespecifichtml');
        $mform->addElement('editor', 'config_text_all', $label, null, $editoroptions);
        $mform->setType('config_text_all', PARAM_RAW); // XSS is prevented when printing the block contents and serving files.

        // TODO : restrict to endorsable roles...
        // TODO program roles available on context.

        if (empty($this->context)) {
            $this->context = context_course::instance($COURSE->id);
        }

        $contextroles = get_roles_for_contextlevels($this->context->contextlevel);
        $roles = role_fix_names(get_all_roles(), $this->context, ROLENAME_ORIGINAL);

        $rids = [];
        foreach ($roles as $r) {
            if (!in_array($r->id, $contextroles)) {
                continue;
            }
            $label = get_string('configcontent', 'block_rolespecifichtml', $r->localname);
            $mform->addElement('editor', 'config_text_'.$r->id, $label, null, $editoroptions);
            // XSS is prevented when printing the block contents and serving files.
            $mform->setType('config_text_'.$r->id, PARAM_RAW);
            $rids[] = $r->id;
        }

        $mform->addElement('hidden', 'config_textids');
        $mform->setType('config_textids', PARAM_TEXT);
        $mform->setDefault('config_textids', implode(',', $rids));
    }

    /**
     * Prepare the form data, with a draft file area for each content.
     *
     * @param object $defaults
     * @param array $files
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function set_data($defaults, &$files = null) {
        global $COURSE;

        if (empty($this->block->config) || $this->block->config->context == 'course') {
            $contextlevel = CONTEXT_COURSE;
            $context = context_course::instance($COURSE->id);
        } else {
            $contextlevel = CONTEXT_SYSTEM;
            $context = context_system::instance();
        }
        $this->context = $context;

        $contextroles = get_roles_for_contextlevels($contextlevel);
        $roles = role_fix_names(get_all_roles(), $context, ROLENAME_ORIGINAL);

        if (!empty($this->block->config) && is_object($this->block->config)) {
            // Draft file handling for all.
            $textall = $this->block->config->text_all;
            $draftideditor = file_get_submitted_draft_itemid('config_text_all');

            if (empty($textall)) {
                $currenttext = '';
            } else {
                $currenttext = $textall;
            }

            $defaults->config_text_all['text'] = file_prepare_draft_area(
                $draftideditor,
                $this->block->context->id,
                'block_rolespecifichtml',
                'content',
                0,
                ['subdirs' => true],
                $currenttext
            );
            $defaults->config_text_all['itemid'] = $draftideditor;
            $defaults->config_text_all['format'] = @$this->block->config->format;

            if (!empty($roles)) {
                foreach ($roles as $r) {
                    if (!in_array($r->id, $contextroles)) {
                        continue;
                    }
                    // Draft file handling for each.
                    $textvar = 'text_'.$r->id;
                    $configtextvar = 'config_text_'.$r->id;
                    $draftideditor = file_get_submitted_draft_itemid($configtextvar);

                    if (empty($this->block->config->$textvar)) {
                        $currenttext = '';
                    } else {
                        $currenttext = $this->block->config->$textvar;
                    }

                    $defaults->{$configtextvar}['text'] = file_prepare_draft_area(
                        $draftideditor,
                        $this->block->context->id,
                        'block_rolespecifichtml',
                        'specific',
                        $r->id,
                        ['subdirs' => true],
                        $currenttext
                    );
                    $defaults->{$configtextvar}['itemid'] = $draftideditor;
                    $defaults->{$configtextvar}['format'] = @$this->block->config->format;
                }
            }
        } else {
            $textall = '';
            if (!empty($roles)) {
                foreach ($roles as $r) {
                    $textvar = 'text_'.$r->id;
                    $$textvar = '';
                }
            }
        }

        if (!$this->block->user_can_edit() && !empty($this->block->config->title)) {
            // If a title has been set but the user cannot edit it format it nicely.
            $title = $this->block->config->title;
            $defaults->config_title = format_string($title, true, $this->page->context);
            // Remove the title from the config so that parent::set_data doesn't set it.
            unset($this->block->config->title);
        }

        // Have to delete text here, otherwise parent::set_data will empty content of editor.
        unset($this->block->config->text_all);
        if (!empty($roles)) {
            foreach ($roles as $r) {
                $textvar = 'text_'.$r->id;
                unset($this->block->config->{$textvar});
            }
        }
        parent::set_data($defaults, $files);

        // Restore $text.
        if (!isset($this->block->config)) {
            $this->block->config = new StdClass();
        }
        $this->block->config->text_all = $textall;
        if (!empty($roles)) {
            foreach ($roles as $r) {
                $textvar = 'text_'.$r->id;
                $this->block->config->{$textvar} = @$$textvar;
            }
        }

        if (isset($title)) {
            // Reset the preserved title.
            $this->block->config->title = $title;
        }
    }
}
