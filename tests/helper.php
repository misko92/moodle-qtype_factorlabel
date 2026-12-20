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
 * Test helper for the conversion setup question type.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_factorlabel_test_helper extends question_test_helper {
    /** @var array name => problems */
    const EXAMPLES = [
        'water' => '8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; also g O2, mol O2'
            . ' | 2H2 + O2 -> 2H2O',
        'versions' => "2.5 km -> cm; 1 km = 1000 m; 1 m = 100 cm\n# a comment\n36.0 g H2O -> mol H2O; 1 mol H2O = 18.02 g H2O",
    ];

    #[\Override]
    public function get_test_questions() {
        return array_keys(self::EXAMPLES);
    }

    /**
     * Makes a question object.
     *
     * @param string $which a name from EXAMPLES
     * @return qtype_factorlabel_question
     */
    public function make(string $which): qtype_factorlabel_question {
        question_bank::load_question_definition_classes('factorlabel');
        $q = new qtype_factorlabel_question();
        test_question_maker::initialise_a_question($q);
        $q->name = "conversion setup $which";
        $q->questiontext = 'Convert {given} to {target}.';
        $q->generalfeedback = 'Note: {note}';
        $q->problems = self::EXAMPLES[$which];
        test_question_maker::set_standard_combined_feedback_fields($q);
        $q->qtype = question_bank::get_qtype('factorlabel');
        return $q;
    }

    /**
     * Makes the form data for a question.
     *
     * @param string $which a name from EXAMPLES
     * @return stdClass
     */
    protected function form(string $which): stdClass {
        $form = new stdClass();
        $form->name = "conversion setup $which";
        $form->questiontext = ['text' => 'Convert {given} to {target}.', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => 'Note: {note}', 'format' => FORMAT_HTML];
        $form->defaultmark = 1;
        $form->penalty = 0.3333333;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        $form->problems = self::EXAMPLES[$which];
        $form->cards = 0;
        $form->answerweight = 25;
        $form->tolerance = 2;
        $form->showcancel = 1;
        $form->showhints = 1;
        test_question_maker::set_standard_combined_feedback_form_data($form);
        $form->hint = [['text' => 'Start with what is given.', 'format' => FORMAT_HTML]];
        return $form;
    }

    /**
     * The water question.
     *
     * @return qtype_factorlabel_question
     */
    public function make_factorlabel_question_water() {
        return $this->make('water');
    }

    /**
     * The form data of the water question.
     *
     * @return stdClass
     */
    public function get_factorlabel_question_form_data_water() {
        return $this->form('water');
    }

    /**
     * The versions question.
     *
     * @return qtype_factorlabel_question
     */
    public function make_factorlabel_question_versions() {
        return $this->make('versions');
    }

    /**
     * The form data of the versions question.
     *
     * @return stdClass
     */
    public function get_factorlabel_question_form_data_versions() {
        return $this->form('versions');
    }
}
