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

namespace qtype_factorlabel;

use question_attempt_step;
use question_bank;
use question_state;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Tests for the conversion setup question: grading, versions, saving, XML export and import.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_factorlabel_question::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_factorlabel::class)]
final class question_test extends \advanced_testcase {
    /** @var string[] The setup for water without its last fraction. */
    const UNFINISHED = ['t1n' => '1', 't1u' => 'mol H2', 'b1n' => '2.02', 'b1u' => 'g H2',
        't2n' => '2', 't2u' => 'mol H2O', 'b2n' => '2', 'b2u' => 'mol H2', 'ans' => '3.96'];

    public function test_grading(): void {
        $q = test_question_maker::make_question('factorlabel', 'water');
        $q->start_attempt(new question_attempt_step(), 1);
        $this->assertEquals([1.0, question_state::$gradedright], $q->grade_response($q->get_correct_response()));
        $this->assertEquals([0.5, question_state::$gradedpartial], $q->grade_response(self::UNFINISHED));
        $this->assertEquals('continue', $q->classify_response(self::UNFINISHED)[$q->id]->responseclassid);
        $this->assertFalse($q->is_complete_response(['ans' => ' ', 't1n' => '']));
        $this->assertTrue($q->is_same_response(self::UNFINISHED, self::UNFINISHED + ['t3n' => '']));
        $this->assertFalse($q->is_same_response(self::UNFINISHED, ['ans' => '4'] + self::UNFINISHED));
        $this->assertEquals(
            '8.0 g H2 × (1 mol H2 / 2.02 g H2) × (2 mol H2O / 2 mol H2) = 3.96 g H2O',
            $q->summarise_response(self::UNFINISHED)
        );
        $this->assertNull($q->summarise_response([]));
    }

    public function test_every_mistake_has_its_strings(): void {
        foreach (\qtype_factorlabel_question::CLASSES as $code) {
            $this->assertTrue(get_string_manager()->string_exists("class_$code", 'qtype_factorlabel'), $code);
            $this->assertTrue(get_string_manager()->string_exists("hint_$code", 'qtype_factorlabel'), $code);
        }
    }

    public function test_rendering(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $q = test_question_maker::make_question('factorlabel', 'water');
        $quba = \question_engine::make_questions_usage_by_activity('core_question_preview', \context_system::instance());
        $quba->set_preferred_behaviour('adaptivenopenalty');
        $slot = $quba->add_question($q);
        $quba->start_question($slot, 1);
        $html = $quba->render_question($slot, new \question_display_options());
        $this->assertStringContainsString('Convert 8.0 g H2 to g H2O.', $html);
        $this->assertEquals(\qtype_factorlabel\local\problem::SLOTS - 1, substr_count($html, 'hidden="hidden"'));
        $quba->process_action($slot, self::UNFINISHED + ['-submit' => 1]);
        $html = $quba->render_question($slot, new \question_display_options());
        $this->assertStringContainsString('So far your setup gives mol H₂O.', $html);
        $this->assertEquals(\qtype_factorlabel\local\problem::SLOTS - 2, substr_count($html, 'hidden="hidden"'));
        $quba->finish_all_questions();
        $options = new \question_display_options();
        $options->readonly = true;
        $html = $quba->render_question($slot, $options);
        $this->assertStringContainsString('One correct setup:', $html);
        $this->assertStringContainsString('qtype_factorlabel_cancelled', $html);
        $this->assertStringNotContainsString('<select', $html);
    }

    public function test_cards(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $q = test_question_maker::make_question('factorlabel', 'water');
        $q->problems = str_replace('; also', '; not 1 mol H2 = 1.01 g H2; also', $q->problems);
        $q->cards = 1;
        $quba = \question_engine::make_questions_usage_by_activity('core_question_preview', \context_system::instance());
        $quba->set_preferred_behaviour('deferredfeedback');
        $slot = $quba->add_question($q);
        $quba->start_question($slot, 1);
        $html = $quba->render_question($slot, new \question_display_options());
        $this->assertEquals(4, substr_count($html, 'data-action="card"'));
        $this->assertStringNotContainsString('<select', $html);
        $quba->process_action($slot, $q->get_correct_response());
        $quba->finish_all_questions();
        $this->assertEquals(1.0, $quba->get_question_fraction($slot));
    }

    public function test_versions(): void {
        $q = test_question_maker::make_question('factorlabel', 'versions');
        $this->assertEquals(2, $q->get_num_variants());
        $step = new question_attempt_step();
        $q->start_attempt($step, 2);
        $this->assertStringContainsString('36.0 g H2O', $q->get_question_summary());
        $again = test_question_maker::make_question('factorlabel', 'versions');
        $again->apply_attempt_state($step);
        $this->assertEquals(1.0, $again->grade_response($q->get_correct_response())[0]);
        $other = test_question_maker::make_question('factorlabel', 'water');
        $this->assertNotNull($q->validate_can_regrade_with_other_version($other));
    }

    public function test_save_and_xml_round_trip(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category([]);
        $saved = $generator->create_question('factorlabel', 'water', ['category' => $category->id, 'answerweight' => 40]);
        $q = question_bank::load_question($saved->id);
        $this->assertEquals(40, $q->answerweight);
        $this->assertEquals(1.0, $q->grade_response($q->get_correct_response())[0]);

        $format = new \qformat_xml();
        $xml = $format->writequestion(question_bank::load_question_data($saved->id));
        $parsed = (new \core\xml_parser())->parse($xml);
        $imported = $format->try_importing_using_qtypes($parsed['question'], null, null, 'factorlabel');
        $this->assertEquals('factorlabel', $imported->qtype);
        foreach (['problems', 'cards', 'answerweight', 'tolerance', 'showcancel', 'showhints'] as $field) {
            $this->assertEquals($q->$field, $imported->$field, $field);
        }
        $this->assertCount(1, $imported->hint);
    }
}
