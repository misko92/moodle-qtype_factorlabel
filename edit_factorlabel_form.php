<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Editing form for the conversion setup question type.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_factorlabel\local\problem;
use qtype_factorlabel\local\problem_exception;

/**
 * Editing form: the problems, the marks and the hints.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_factorlabel_edit_form extends question_edit_form {
    #[\Override]
    protected function definition_inner($mform) {
        $mform->addElement('header', 'keyhdr', get_string('keyheader', 'qtype_factorlabel'));
        $mform->setExpanded('keyhdr');
        $mform->addElement(
            'textarea',
            'problems',
            get_string('problems', 'qtype_factorlabel'),
            ['rows' => 8, 'cols' => 90, 'class' => 'qtype_factorlabel_key', 'spellcheck' => 'false']
        );
        $mform->setType('problems', PARAM_RAW_TRIMMED);
        $mform->addRule('problems', null, 'required', null, 'client');
        $mform->addHelpButton('problems', 'problems', 'qtype_factorlabel');
        $mform->addElement('select', 'cards', get_string('cards', 'qtype_factorlabel'), [
            get_string('cards_type', 'qtype_factorlabel'), get_string('cards_tap', 'qtype_factorlabel'),
        ]);
        $mform->setDefault('cards', $this->get_default_value('cards', 0));
        $mform->addHelpButton('cards', 'cards', 'qtype_factorlabel');
        $percents = fn($values) => array_combine($values, array_map(fn($v) => "$v%", $values));
        $mform->addElement(
            'select',
            'answerweight',
            get_string('answerweight', 'qtype_factorlabel'),
            $percents([0, 10, 20, 25, 30, 40, 50, 75, 100])
        );
        $mform->setDefault('answerweight', $this->get_default_value('answerweight', 25));
        $mform->addHelpButton('answerweight', 'answerweight', 'qtype_factorlabel');
        $mform->addElement(
            'select',
            'tolerance',
            get_string('tolerance', 'qtype_factorlabel'),
            $percents([0, 1, 2, 3, 5, 10])
        );
        $mform->setDefault('tolerance', $this->get_default_value('tolerance', 2));
        $mform->addHelpButton('tolerance', 'tolerance', 'qtype_factorlabel');
        foreach (['showcancel', 'showhints'] as $name) {
            $mform->addElement('selectyesno', $name, get_string($name, 'qtype_factorlabel'));
            $mform->setDefault($name, $this->get_default_value($name, 1));
            $mform->addHelpButton($name, $name, 'qtype_factorlabel');
        }
        $this->add_combined_feedback_fields(false);
        $this->add_interactive_settings();
    }

    #[\Override]
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        if (isset($question->options)) {
            foreach (qtype_factorlabel::SETTINGS as $f) {
                $question->$f = $question->options->$f;
            }
        }
        $question = $this->data_preprocessing_combined_feedback($question, false);
        return $this->data_preprocessing_hints($question);
    }

    #[\Override]
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $versions = qtype_factorlabel_question::split_versions($data['problems'] ?? '');
        $bad = $versions ? [] : [get_string('required')];
        foreach ($versions as $i => $v) {
            try {
                new problem($v['problem']);
            } catch (problem_exception $e) {
                $bad[] = get_string('key_line', 'qtype_factorlabel', ['line' => $i + 1,
                    'problem' => get_string('key_' . $e->errorcode, 'qtype_factorlabel', s($e->detail))]);
            }
        }
        if ($bad) {
            $errors['problems'] = implode('<br>', $bad);
        }
        return $errors;
    }

    #[\Override]
    public function qtype() {
        return 'factorlabel';
    }
}
