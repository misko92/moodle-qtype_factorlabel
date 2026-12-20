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
 * Renderer for the conversion setup question type.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_factorlabel\local\problem;

/**
 * Shows the chain of fractions, to work on or finished, and the hints.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_factorlabel_renderer extends qtype_with_combined_feedback_renderer {
    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        /** @var qtype_factorlabel_question $question */
        $question = $qa->get_question();
        $response = [];
        foreach (array_keys($question->get_expected_data()) as $field) {
            $response[$field] = trim((string)$qa->get_last_qt_var($field, ''));
        }
        $out = html_writer::div($question->format_questiontext($qa), 'qtext');
        if ($options->readonly) {
            $grade = $options->correctness ? $question->grade_details($response) : null;
            $out .= html_writer::div($this->finished($question->get_problem(), $response, $grade), 'ablock');
        } else {
            $out .= html_writer::div($this->workspace($question, $qa, $response), 'ablock');
        }
        if ($qa->get_state() == question_state::$invalid) {
            $out .= html_writer::div($question->get_validation_error($qa->get_last_qt_data()), 'validationerror');
        }
        return $out;
    }

    /**
     * The chain of fractions to work on. Every fraction is in the page; the script shows the ones that are in use.
     *
     * @param qtype_factorlabel_question $question
     * @param question_attempt $qa
     * @param array $response
     * @return string
     */
    protected function workspace(qtype_factorlabel_question $question, question_attempt $qa, array $response): string {
        $problem = $question->get_problem();
        $cards = (bool)$question->cards;
        $str = fn($s, $a = null) => get_string($s, 'qtype_factorlabel', $a);
        // A number pad has no letter E, so only problems without powers of ten use it.
        $written = implode(' ', [$problem->giventext, ...array_merge(...array_map(
            fn($f) => [$f[0], $f[2]],
            $problem->path($problem->from, $problem->target)
        ))]);
        $box = ['type' => 'text', 'class' => 'form-control', 'autocomplete' => 'off', 'autocapitalize' => 'off',
            'autocorrect' => 'off', 'spellcheck' => 'false',
            'inputmode' => preg_match('/[a-z×]/iu', $written) ? 'text' : 'decimal'];
        $used = array_key_last(problem::fractions($response)) ?? 0;
        $chain = html_writer::div($this->quantity($problem->giventext, $problem->from), 'qtype_factorlabel_given');
        for ($i = 1; $i <= problem::SLOTS; $i++) {
            $remove = html_writer::tag('button', $this->output->pix_icon('t/delete', ''), ['type' => 'button',
                'data-action' => 'remove', 'class' => 'btn btn-link btn-sm', 'title' => $str('remove', $i),
                'aria-label' => $str('remove', $i)]);
            $fraction = $cards ? $this->card_fraction($qa, $response, $i)
                : $this->typed_fraction($qa, $response, $i, $problem, $box);
            $chain .= html_writer::div(
                html_writer::span('×', 'qtype_factorlabel_sign') . $fraction . $remove,
                'qtype_factorlabel_factor',
                ['role' => 'group', 'aria-label' => $str('fraction', $i), 'data-region' => 'fraction']
                    + ($i > ($cards ? $used : max(1, $used)) ? ['hidden' => 'hidden'] : [])
            );
        }
        $deck = '';
        $kinds = $cards ? $problem->cards() : [];
        foreach ($kinds as $kind => $facts) {
            $group = '';
            foreach ($facts as [$n1, $u1, $n2, $u2]) {
                $group .= html_writer::tag('button', $this->quantity($n1, $u1) . ' = ' . $this->quantity($n2, $u2), [
                    'type' => 'button', 'class' => 'btn btn-outline-secondary', 'data-action' => 'card',
                    'data-fact' => json_encode([$n1, $u1, $n2, $u2])]);
            }
            $deck .= (count($kinds) > 1 ? html_writer::div($str("deck_$kind"), 'qtype_factorlabel_kind') : '')
                . html_writer::div($group, 'qtype_factorlabel_cards');
        }
        $answer = html_writer::span('=', 'qtype_factorlabel_sign')
            . html_writer::empty_tag('input', ['name' => $qa->get_qt_field_name('ans'), 'value' => $response['ans'],
                'aria-label' => $str('answerlabel'), 'placeholder' => $str('answer')] + $box)
            . html_writer::span(s(problem::pretty($problem->target)), 'qtype_factorlabel_target');
        $howto = $cards ? ['cards', 'flip', 'answer', 'power'] : ['fraction', 'cancel', 'add', 'answer', 'power'];
        $howto = html_writer::tag('details', html_writer::tag('summary', $str('howto'))
            . html_writer::alist(array_map(fn($h) => $str("howto_$h"), $howto)), ['class' => 'qtype_factorlabel_howto']);
        $id = html_writer::random_id('factorlabel');
        $this->page->requires->js_call_amd('qtype_factorlabel/chain', 'init', [$id]);
        return html_writer::div(
            $howto . ($deck ? html_writer::div($deck, 'qtype_factorlabel_deck', ['role' => 'group', 'aria-label' => $str('deck')])
                : '')
                . html_writer::div($chain, 'qtype_factorlabel_chain', ['aria-live' => $cards ? 'polite' : 'off'])
                . html_writer::div($answer, 'qtype_factorlabel_answer'),
            'qtype_factorlabel',
            ['id' => $id, 'data-from' => $problem->from, 'data-cancel' => $question->showcancel ? '1' : '']
        );
    }

    /**
     * A fraction with boxes to type in and menus with units.
     *
     * @param question_attempt $qa
     * @param array $response
     * @param int $i its position
     * @param problem $problem
     * @param array $box the attributes of a box
     * @return string
     */
    protected function typed_fraction(question_attempt $qa, array $response, int $i, problem $problem, array $box): string {
        $choices = ['' => get_string('choose', 'qtype_factorlabel')];
        foreach ($problem->labels() as $label) {
            $choices[$label] = problem::pretty($label);
        }
        $out = '';
        foreach (['t' => 'top', 'b' => 'bottom'] as $part => $name) {
            $where = ['n' => $i, 'part' => get_string($name, 'qtype_factorlabel')];
            $number = html_writer::empty_tag('input', ['name' => $qa->get_qt_field_name("{$part}{$i}n"),
                'value' => $response["{$part}{$i}n"], 'aria-label' => get_string('numberlabel', 'qtype_factorlabel', $where),
                'placeholder' => get_string('number', 'qtype_factorlabel')] + $box);
            $unit = html_writer::select(
                $choices,
                $qa->get_qt_field_name("{$part}{$i}u"),
                $response["{$part}{$i}u"],
                false,
                ['class' => 'form-select', 'aria-label' => get_string('unitlabel', 'qtype_factorlabel', $where)]
            );
            $unit = html_writer::span($unit, 'qtype_factorlabel_unit');
            $out .= html_writer::div($number . $unit, 'qtype_factorlabel_cell', ['data-part' => $part]);
        }
        return html_writer::div($out, 'qtype_factorlabel_fraction');
    }

    /**
     * A fraction that comes from a card: a button that turns it over. Its numbers and units are in hidden fields.
     *
     * @param question_attempt $qa
     * @param array $response
     * @param int $i its position
     * @return string
     */
    protected function card_fraction(question_attempt $qa, array $response, int $i): string {
        $cells = '';
        $fields = '';
        foreach (['t', 'b'] as $part) {
            $cells .= html_writer::span(
                $this->quantity($response["{$part}{$i}n"], $response["{$part}{$i}u"]),
                'qtype_factorlabel_cell',
                ['data-part' => $part]
            );
            foreach (['n', 'u'] as $field) {
                $fields .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $qa->get_qt_field_name("$part$i$field"),
                    'value' => $response["$part$i$field"]]);
            }
        }
        $flip = get_string('flip', 'qtype_factorlabel', $i);
        return html_writer::tag('button', html_writer::span($cells, 'qtype_factorlabel_fraction')
            . html_writer::span('⇅', 'qtype_factorlabel_flip', ['aria-hidden' => 'true'])
            . html_writer::span($flip, 'visually-hidden'), ['type' => 'button', 'data-action' => 'flip',
            'class' => 'btn btn-outline-secondary', 'title' => $flip]) . $fields;
    }

    /**
     * A number with its unit.
     *
     * @param string $number
     * @param string $label
     * @param bool $cancelled
     * @return string
     */
    protected function quantity(string $number, string $label, bool $cancelled = false): string {
        $number = $number === '' ? '?' : problem::prettynumber($number);
        $label = $label === '' ? '?' : problem::pretty($label);
        return html_writer::span(
            html_writer::span(s($number), 'qtype_factorlabel_number') . ' '
            . html_writer::span(s($label), 'qtype_factorlabel_unit' . ($cancelled ? ' qtype_factorlabel_cancelled' : '')),
            'qtype_factorlabel_quantity'
        );
    }

    /**
     * A finished chain of fractions.
     *
     * @param problem $problem
     * @param array $response
     * @param array|null $grade see problem::grade(); null = do not mark what is right
     * @return string
     */
    protected function finished(problem $problem, array $response, ?array $grade = null): string {
        $fractions = problem::fractions($response);
        // Which units cancel: each bottom one takes the first top one with the same label.
        $tops = [0 => $problem->from] + array_map(fn($f) => $f[1], $fractions);
        $cancelled = [];
        foreach ($fractions as $i => $f) {
            $match = $f[3] === '' ? false : array_search($f[3], $tops, true);
            if ($match !== false) {
                unset($tops[$match]);
                $cancelled["t$match"] = $cancelled["b$i"] = true;
            }
        }
        $given = $this->quantity($problem->giventext, $problem->from, isset($cancelled['t0']));
        $chain = html_writer::div($given, 'qtype_factorlabel_given');
        foreach ($fractions as $i => $f) {
            $chain .= html_writer::div(
                html_writer::span('×', 'qtype_factorlabel_sign') . html_writer::div(
                    html_writer::div(
                        $this->quantity($f[0], $f[1], isset($cancelled["t$i"])),
                        'qtype_factorlabel_cell',
                        ['data-part' => 't']
                    )
                        . html_writer::div(
                            $this->quantity($f[2], $f[3], isset($cancelled["b$i"])),
                            'qtype_factorlabel_cell',
                            ['data-part' => 'b']
                        ),
                    'qtype_factorlabel_fraction'
                ) . ($grade ? $this->feedback_image($grade['good'][$i] ? 1 : 0) : ''),
                'qtype_factorlabel_factor'
            );
        }
        $chain .= html_writer::div(
            html_writer::span('=', 'qtype_factorlabel_sign') . $this->quantity($response['ans'] ?? '', $problem->target)
                . ($grade ? $this->feedback_image($grade['answer'] ? 1 : 0) : ''),
            'qtype_factorlabel_factor'
        );
        $chain = html_writer::div($chain, 'qtype_factorlabel_chain');
        return html_writer::div($chain, 'qtype_factorlabel qtype_factorlabel_finished');
    }

    #[\Override]
    public function specific_feedback(question_attempt $qa) {
        /** @var qtype_factorlabel_question $question */
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $out = '';
        if ($question->is_gradable_response($response)) {
            $grade = $question->grade_details($response);
            if (!$grade['codes'] && trim(strip_tags((string)$question->correctfeedback)) === '') {
                $out = html_writer::div(get_string('allright', 'qtype_factorlabel'), 'qtype_factorlabel_allright');
            } else if ($question->showhints) {
                $items = array_map(fn($c) => get_string(
                    'hint_' . $c['code'],
                    'qtype_factorlabel',
                    array_map(fn($v) => s($v), $c['a'])
                ), $grade['codes']);
                $out = $items ? html_writer::alist($items, ['class' => 'qtype_factorlabel_hints']) : '';
            }
        }
        return $out . $this->combined_feedback($qa);
    }

    #[\Override]
    public function correct_response(question_attempt $qa) {
        $problem = $qa->get_question()->get_problem();
        return html_writer::div(get_string('correctsetup', 'qtype_factorlabel'))
            . $this->finished($problem, $problem->correct_response());
    }
}
