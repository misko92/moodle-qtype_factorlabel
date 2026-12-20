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
 * Question definition class for the conversion setup question type.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_factorlabel\local\problem;

/**
 * A conversion setup question. The response fields are t1n, t1u, b1n, b1u (top and bottom number and unit), ..., and ans.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_factorlabel_question extends question_graded_automatically {
    /** @var string[] The kinds of mistakes, for the response analysis. Each one is the code of a hint, see problem::grade(). */
    const CLASSES = ['upsidedown', 'swapped', 'ratio', 'ratioswapped', 'molarmass', 'avogadro', 'fact', 'bigstep',
        'gap', 'continue',
        'extra', 'nocancel', 'unrelated', 'same', 'incomplete', 'number', 'nofractions', 'calculate', 'noanswer', 'answernumber'];

    /** @var string The problems, one version per line, see problem. */
    public $problems;
    /** @var int Are conversion cards tapped, instead of typing the fractions? */
    public $cards = 0;
    /** @var int Percentage of the mark for the final number. */
    public $answerweight = 25;
    /** @var int How far the final number may be off, in percent. */
    public $tolerance = 2;
    /** @var int Cross out units that cancel while the student works? */
    public $showcancel = 1;
    /** @var int Say what is wrong after an attempt? */
    public $showhints = 1;
    /** @var string Feedback for any correct response. */
    public $correctfeedback;
    /** @var int */
    public $correctfeedbackformat;
    /** @var string Feedback for any partially correct response. */
    public $partiallycorrectfeedback;
    /** @var int */
    public $partiallycorrectfeedbackformat;
    /** @var string Feedback for any incorrect response. */
    public $incorrectfeedback;
    /** @var int */
    public $incorrectfeedbackformat;
    /** @var int Not used. */
    public $shownumcorrect = 0;

    /** @var int Which version (line of the key) this attempt uses, from 0. */
    protected $versionindex = 0;

    /**
     * The versions: one per non-empty line. Lines starting with # are comments.
     *
     * @param string $text the stored text
     * @return array of ['problem' => string, 'note' => string]
     */
    public static function split_versions(string $text): array {
        $out = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            [$problem, $note] = array_map('trim', explode('|', $line, 2) + [1 => '']);
            $out[] = ['problem' => $problem, 'note' => $note];
        }
        return $out;
    }

    /**
     * The version this attempt uses.
     *
     * @return array ['problem' => string, 'note' => string]
     */
    public function get_version(): array {
        $v = self::split_versions((string)$this->problems);
        return $v[min($this->versionindex, count($v) - 1)];
    }

    /**
     * The problem of this attempt's version.
     *
     * @return problem
     */
    public function get_problem(): problem {
        foreach (['atoms', 'formula units', 'ions', 'molecules', 'particles'] as $unit) {
            problem::$words[$unit] = get_string('unit_' . str_replace(' ', '', $unit), 'qtype_factorlabel');
        }
        return new problem($this->get_version()['problem']);
    }

    #[\Override]
    public function get_num_variants() {
        return max(1, count(self::split_versions((string)$this->problems)));
    }

    #[\Override]
    public function start_attempt(question_attempt_step $step, $variant) {
        $step->set_qt_var('_version', (int)$variant);
        $this->set_version((int)$variant);
    }

    #[\Override]
    public function apply_attempt_state(question_attempt_step $step) {
        $this->set_version((int)($step->get_qt_var('_version') ?? 1));
    }

    /**
     * Chooses the version.
     *
     * @param int $variant from 1
     */
    protected function set_version(int $variant): void {
        $this->versionindex = max(0, min($variant, $this->get_num_variants()) - 1);
    }

    #[\Override]
    public function validate_can_regrade_with_other_version(question_definition $otherversion): ?string {
        $error = parent::validate_can_regrade_with_other_version($otherversion);
        if ($error) {
            return $error;
        }
        if ($otherversion->get_num_variants() != $this->get_num_variants()) {
            return get_string('regradeissuenumversions', 'qtype_factorlabel');
        }
        return null;
    }

    /**
     * Fills in {given}, {target}, {targetsubstance}, {answer} and {note}. Formulas stay plain text, for the formula filter.
     *
     * @param string $text
     * @return string
     */
    protected function fill_in(string $text): string {
        $p = $this->get_problem();
        $target = problem::translate($p->target);
        return str_replace(['{given}', '{target}', '{targetsubstance}', '{answer}', '{note}'], [
            s(problem::prettynumber($p->giventext) . ' ' . problem::translate($p->from)), s($target),
            s(problem::split($p->target)[1]), s(problem::prettynumber($p->answertext()) . ' ' . $target),
            s($this->get_version()['note']),
        ], $text);
    }

    #[\Override]
    public function format_text($text, $format, $qa, $component, $filearea, $itemid, $clean = false) {
        return parent::format_text($this->fill_in((string)$text), $format, $qa, $component, $filearea, $itemid, $clean);
    }

    #[\Override]
    public function get_question_summary() {
        return $this->html_to_text($this->fill_in($this->questiontext), $this->questiontextformat);
    }

    #[\Override]
    public function get_expected_data() {
        $out = ['ans' => PARAM_RAW_TRIMMED];
        for ($i = 1; $i <= problem::SLOTS; $i++) {
            $out += array_fill_keys(["t{$i}n", "t{$i}u", "b{$i}n", "b{$i}u"], PARAM_RAW_TRIMMED);
        }
        return $out;
    }

    #[\Override]
    public function get_correct_response() {
        return $this->get_problem()->correct_response();
    }

    #[\Override]
    public function is_complete_response(array $response) {
        return problem::fractions($response) || trim((string)($response['ans'] ?? '')) !== '';
    }

    #[\Override]
    public function is_gradable_response(array $response) {
        return $this->is_complete_response($response);
    }

    #[\Override]
    public function get_validation_error(array $response) {
        return $this->is_complete_response($response) ? '' : get_string('pleaseanswer', 'qtype_factorlabel');
    }

    #[\Override]
    public function is_same_response(array $prevresponse, array $newresponse) {
        foreach (array_keys($this->get_expected_data()) as $field) {
            if (!question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, $field)) {
                return false;
            }
        }
        return true;
    }

    #[\Override]
    public function summarise_response(array $response) {
        return $this->is_complete_response($response) ? $this->get_problem()->write($response) : null;
    }

    /**
     * Grades a response.
     *
     * @param array $response
     * @return array see problem::grade()
     */
    public function grade_details(array $response): array {
        return $this->get_problem()->grade($response, $this->answerweight / 100, $this->tolerance / 100);
    }

    #[\Override]
    public function grade_response(array $response) {
        $fraction = $this->grade_details($response)['fraction'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    #[\Override]
    public function classify_response(array $response) {
        if (!$this->is_gradable_response($response)) {
            return [$this->id => question_classified_response::no_response()];
        }
        $grade = $this->grade_details($response);
        $class = $grade['codes'][0]['code'] ?? 'right';
        return [$this->id => new question_classified_response($class, $this->summarise_response($response), $grade['fraction'])];
    }

    #[\Override]
    public function check_file_access($qa, $options, $component, $filearea, $args, $forcedownload) {
        $combined = ['correctfeedback', 'partiallycorrectfeedback', 'incorrectfeedback'];
        if ($component === 'question' && in_array($filearea, $combined, true)) {
            return $this->check_combined_feedback_file_access($qa, $options, $filearea, $args);
        }
        if ($component === 'question' && $filearea === 'hint') {
            return $this->check_hint_file_access($qa, $options, $args);
        }
        return parent::check_file_access($qa, $options, $component, $filearea, $args, $forcedownload);
    }
}
