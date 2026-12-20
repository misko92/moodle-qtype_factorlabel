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
 * Question type class for the conversion setup question type.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/type/factorlabel/question.php');

/**
 * The conversion setup question type: students build the chain of fractions and type the answer.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_factorlabel extends question_type {
    /** @var string[] The settings stored with the key, in the options table. */
    const SETTINGS = ['problems', 'cards', 'answerweight', 'tolerance', 'showcancel', 'showhints'];

    #[\Override]
    public function extra_question_fields() {
        return array_merge(['qtype_factorlabel_options'], self::SETTINGS, [
            'correctfeedback', 'correctfeedbackformat', 'partiallycorrectfeedback', 'partiallycorrectfeedbackformat',
            'incorrectfeedback', 'incorrectfeedbackformat', 'shownumcorrect',
        ]);
    }

    #[\Override]
    public function move_files($questionid, $oldcontextid, $newcontextid) {
        parent::move_files($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_combined_feedback($questionid, $oldcontextid, $newcontextid);
        $this->move_files_in_hints($questionid, $oldcontextid, $newcontextid);
    }

    #[\Override]
    protected function delete_files($questionid, $contextid) {
        parent::delete_files($questionid, $contextid);
        $this->delete_files_in_combined_feedback($questionid, $contextid);
        $this->delete_files_in_hints($questionid, $contextid);
    }

    #[\Override]
    public function save_defaults_for_new_questions(stdClass $fromform): void {
        parent::save_defaults_for_new_questions($fromform);
        foreach (['cards', 'answerweight', 'tolerance', 'showcancel', 'showhints'] as $f) {
            if (isset($fromform->$f)) {
                $this->set_default_value($f, $fromform->$f);
            }
        }
    }

    #[\Override]
    public function save_question_options($question) {
        global $DB;
        $context = $question->context;
        $options = $DB->get_record('qtype_factorlabel_options', ['questionid' => $question->id]);
        if (!$options) {
            $options = (object)['questionid' => $question->id, 'problems' => '', 'correctfeedback' => '',
                'partiallycorrectfeedback' => '', 'incorrectfeedback' => ''];
            $options->id = $DB->insert_record('qtype_factorlabel_options', $options);
        }
        $options->problems = trim($question->problems);
        $options->cards = empty($question->cards) ? 0 : 1;
        $options->answerweight = min(max((int)($question->answerweight ?? 25), 0), 100);
        $options->tolerance = min(max((int)($question->tolerance ?? 2), 0), 20);
        $options->showcancel = isset($question->showcancel) ? (empty($question->showcancel) ? 0 : 1) : 1;
        $options->showhints = isset($question->showhints) ? (empty($question->showhints) ? 0 : 1) : 1;
        $options = $this->save_combined_feedback_helper($options, $question, $context);
        $DB->update_record('qtype_factorlabel_options', $options);
        $this->save_hints($question);
    }

    #[\Override]
    protected function initialise_question_instance(question_definition $question, $questiondata) {
        parent::initialise_question_instance($question, $questiondata);
        foreach (self::SETTINGS as $f) {
            $question->$f = $questiondata->options->$f;
        }
        $this->initialise_combined_feedback($question, $questiondata);
    }

    #[\Override]
    public function get_random_guess_score($questiondata) {
        return 0;
    }

    #[\Override]
    public function get_possible_responses($questiondata) {
        $classes = ['right' => new question_possible_response(get_string('class_right', 'qtype_factorlabel'), 1)];
        foreach (qtype_factorlabel_question::CLASSES as $code) {
            $classes[$code] = new question_possible_response(get_string("class_$code", 'qtype_factorlabel'), 0);
        }
        return [$questiondata->id => $classes + ['' => question_possible_response::no_response()]];
    }

    #[\Override]
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (!isset($data['@']['type']) || $data['@']['type'] !== 'factorlabel') {
            return false;
        }
        $qo = $format->import_headers($data);
        $qo->qtype = 'factorlabel';
        $qo->problems = $format->getpath($data, ['#', 'problems', 0, '#'], '', true);
        $qo->cards = (int)$format->getpath($data, ['#', 'cards', 0, '#'], 0);
        $qo->answerweight = (int)$format->getpath($data, ['#', 'answerweight', 0, '#'], 25);
        $qo->tolerance = (int)$format->getpath($data, ['#', 'tolerance', 0, '#'], 2);
        $qo->showcancel = (int)$format->getpath($data, ['#', 'showcancel', 0, '#'], 1);
        $qo->showhints = (int)$format->getpath($data, ['#', 'showhints', 0, '#'], 1);
        $format->import_combined_feedback($qo, $data, false);
        $format->import_hints($qo, $data, false, false, $format->get_format($qo->questiontextformat));
        return $qo;
    }

    #[\Override]
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        $o = $question->options;
        $out = '    <problems>' . $format->xml_escape($o->problems) . "</problems>\n";
        foreach (['cards', 'answerweight', 'tolerance', 'showcancel', 'showhints'] as $f) {
            $out .= "    <$f>" . $format->xml_escape((string)(0 + $o->$f)) . "</$f>\n";
        }
        $out .= $format->write_combined_feedback($o, $question->id, $question->contextid);
        return $out;
    }
}
