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

$string['rolespecifichtml:addinstance'] = 'Can add an instance';

// Privacy.
$string['privacy:metadata'] = 'The Role Specific HTML Block does not directly store any personal data about any user.';

$string['blockname'] = 'HTML (per role)';
$string['pluginname'] = 'HTML (per role)';
$string['newhtmlblock'] = 'New Role Html Block';
$string['leaveblanktohide'] = 'Leave blank to hide';
$string['configtitle'] = 'Visible title of the block';
$string['configcontent'] = 'Block content for role : {$a}';
$string['configcontentforall'] = 'Block content for all roles';
$string['configcontext'] = 'Context to check';
$string['configdisplay'] = 'Display';
$string['showallmatches'] = 'All matching roles';
$string['showhighest'] = 'Highest role message only';
$string['system'] = 'System context';
$string['course'] = 'Course (current) context';
$string['context'] = 'Context scope for roles';
$string['context_help'] = 'If you change this context, please register context change and edit back the block configuration to have role list updated.';
