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
 * Strings for the conversion setup question type (en).
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allright'] = '✅ Correct! Your setup and your answer are both right.';
$string['answer'] = 'Answer';
$string['answerlabel'] = 'Final answer: number';
$string['answerweight'] = 'Mark for the final number';
$string['answerweight_help'] = 'How much of the mark is for the final number. The rest is for the setup, with partial credit for each fraction that is right.';
$string['bottom'] = 'bottom';
$string['cards'] = 'How students build the setup';
$string['cards_help'] = '**Type the numbers and choose the units**: students come up with every conversion themselves.

**Tap conversion cards**: the facts of the problem are cards. Students choose the right ones, put them in order and turn them over. Add wrong cards with "not", like "not 1 mol N2 = 14.01 g N2".';
$string['cards_tap'] = 'Tap conversion cards';
$string['cards_type'] = 'Type the numbers and choose the units';
$string['choose'] = 'unit';
$string['class_answernumber'] = 'Right setup, the answer cannot be read';
$string['class_avogadro'] = 'Wrong number of particles in a mole';
$string['class_bigstep'] = 'Skipped steps, with the wrong numbers';
$string['class_calculate'] = 'Right setup, calculation mistake';
$string['class_continue'] = 'Stopped too early';
$string['class_extra'] = 'A fraction too many';
$string['class_fact'] = 'Wrong conversion numbers';
$string['class_gap'] = 'A step is missing in the middle';
$string['class_incomplete'] = 'A fraction is not finished';
$string['class_molarmass'] = 'Wrong molar mass';
$string['class_noanswer'] = 'Right setup, no answer';
$string['class_nocancel'] = 'A unit does not cancel';
$string['class_nofractions'] = 'No setup';
$string['class_number'] = 'A number in a fraction cannot be read';
$string['class_ratio'] = 'Wrong mole ratio';
$string['class_ratioswapped'] = 'Mole ratio backwards';
$string['class_right'] = 'Right setup and answer';
$string['class_same'] = 'Same unit on the top and the bottom';
$string['class_swapped'] = 'Numbers on the wrong units';
$string['class_unrelated'] = 'Units that do not go together';
$string['class_upsidedown'] = 'A fraction is upside down';
$string['correctsetup'] = 'One correct setup:';
$string['deck'] = 'Conversion cards';
$string['deck_molarmass'] = 'Molar masses';
$string['deck_other'] = 'Other conversions';
$string['deck_ratio'] = 'Mole ratios';
$string['flip'] = 'Flip fraction {$a}';
$string['fraction'] = 'Fraction {$a}';
$string['hint_answernumber'] = 'Your setup is right, but your answer could not be read as a number. Type only the number, like 12.5 or 1.5E-3.';
$string['hint_answerright'] = 'Your final number is right. Now fix the setup so that it shows how to get there.';
$string['hint_avogadro'] = 'Fraction {$a->n}: check how many particles there are in 1 mol.';
$string['hint_bigstep'] = 'Fraction {$a->n} goes from {$a->bottom} to {$a->top} in one jump, and the numbers do not match. Use smaller steps.';
$string['hint_calculate'] = 'Your setup is right! Try the calculator part again: multiply by every number on the top, then divide by every number on the bottom.';
$string['hint_continue'] = 'So far your setup gives {$a->here}. The answer needs to be in {$a->target}. Use another fraction.';
$string['hint_extra'] = 'You do not need fraction {$a->n}. The units were already right without it.';
$string['hint_fact'] = 'Fraction {$a->n}: check the numbers. How many {$a->bottom} are equal to how many {$a->top}?';
$string['hint_gap'] = 'A step is missing: nothing changes {$a->here} into {$a->there} yet.';
$string['hint_incomplete'] = 'Fraction {$a->n} is not finished. It needs a number and a unit on the top and on the bottom.';
$string['hint_molarmass'] = 'Fraction {$a->n}: check the molar mass of {$a->substance}.';
$string['hint_noanswer'] = 'Your setup is right! Now calculate the answer and type it after the = sign.';
$string['hint_nocancel'] = 'Fraction {$a->n}: {$a->bottom} on the bottom does not cancel with anything. The unit you want to get rid of goes on the bottom.';
$string['hint_nofractions'] = 'Show your setup: start with {$a->from}, and add fractions until you reach {$a->target}.';
$string['hint_number'] = 'Fraction {$a->n}: one of the numbers could not be read. Type numbers like 12.5 or 1.5E-3.';
$string['hint_ratio'] = 'Fraction {$a->n}: check the mole ratio. Use the coefficients in the balanced equation.';
$string['hint_ratioswapped'] = 'Fraction {$a->n}: the mole ratio is backwards. Each coefficient stays with its own substance.';
$string['hint_same'] = 'Fraction {$a->n} has the same unit on the top and the bottom, so it does not change anything.';
$string['hint_swapped'] = 'Fraction {$a->n}: the units are fine, but the two numbers are on the wrong units.';
$string['hint_unrelated'] = 'Fraction {$a->n}: you cannot go straight from {$a->bottom} to {$a->top} in this problem. Check the units and the substances.';
$string['hint_upsidedown'] = 'Fraction {$a->n} is upside down. Put {$a->here} on the bottom so that it cancels.';
$string['howto'] = 'How to build a setup';
$string['howto_add'] = '<strong>More steps:</strong> a new fraction appears when you finish one. Leave it empty if you do not need it. The trash can takes a fraction away.';
$string['howto_answer'] = '<strong>Finish:</strong> when only the unit you want is left, calculate the answer and type it after the = sign.';
$string['howto_cancel'] = '<strong>Cancel:</strong> the unit you want to get rid of goes on the bottom.';
$string['howto_cards'] = '<strong>Cards:</strong> tap a card to add it as a fraction. Not every card is right, and you do not need them all.';
$string['howto_flip'] = '<strong>Flip:</strong> tap a fraction to turn it over. The unit you want to get rid of goes on the bottom. The trash can takes a fraction away.';
$string['howto_fraction'] = '<strong>Each fraction:</strong> type a number and choose a unit, on the top and on the bottom. The two must be equal, like 12 eggs and 1 dozen.';
$string['howto_power'] = '<strong>Powers of ten:</strong> type <code>1.5E-3</code> for 1.5 × 10⁻³.';
$string['key_arrow'] = 'Start with what is given and what is asked for, like 8.0 g H2 -> g H2O.';
$string['key_conflict'] = '"{$a}" does not agree with the facts before it.';
$string['key_fact'] = '"{$a}" is not a fact like 1 mol H2 = 2.02 g H2.';
$string['key_line'] = 'Line {$a->line}: {$a->problem}';
$string['key_long'] = 'It takes more than 6 fractions to get to {$a}.';
$string['key_notwrong'] = '"{$a}" is right, so it cannot be a wrong card.';
$string['key_path'] = 'The facts do not lead to {$a}.';
$string['key_quantity'] = '"{$a}" is not a number with a unit.';
$string['keyheader'] = 'The problems';
$string['number'] = 'number';
$string['numberlabel'] = 'Fraction {$a->n}, {$a->part}: number';
$string['pleaseanswer'] = 'Please build your setup and type your answer.';
$string['pluginname'] = 'Conversion setup';
$string['pluginname_help'] = 'Students build the chain of fractions for a conversion (dimensional analysis, stoichiometry) and type the answer. The setup and the answer are marked separately, and the hints say which fraction to fix.';
$string['pluginnameadding'] = 'Adding a conversion setup question';
$string['pluginnameediting'] = 'Editing a conversion setup question';
$string['pluginnamesummary'] = 'Students build the chain of fractions for a conversion or stoichiometry problem. Units cross out as they cancel, and each step is marked.';
$string['privacy:metadata'] = 'The conversion setup question type does not store any personal data of its own. Answers are stored by the question engine.';
$string['problems'] = 'Problems';
$string['problems_help'] = 'One problem per line. Each student gets one line at random.

"8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; also g O2, mol O2 | 2H2 + O2 -> 2H2O"

* First what is given, "->", and the unit of the answer.
* Then the facts that connect them. Any setup that agrees with the facts is right, in any order.
* "also" adds units to choose from that are not needed.
* "not 1 mol H2 = 1.01 g H2" is a wrong card, for questions with cards.
* Text after "|" is the note.

In the question text, {given}, {target}, {targetsubstance}, {answer} and {note} are filled in from the line.';
$string['regradeissuenumversions'] = 'The number of versions has changed.';
$string['remove'] = 'Remove fraction {$a}';
$string['showcancel'] = 'Cross out units that cancel';
$string['showcancel_help'] = 'While the student works, a red line crosses out units that cancel. Turn this off to let students check it themselves.';
$string['showhints'] = 'Show hints';
$string['showhints_help'] = 'After an attempt, say which fraction to fix and why. The right numbers are not given.';
$string['tolerance'] = 'Tolerance of the final number';
$string['tolerance_help'] = 'How far the final number may be off. The exact answer rounded to two or more digits is always right, and so is the result of the student\'s own setup when it is right. The numbers inside the fractions may be off by 1%, so 18 and 18.02 g both work.';
$string['top'] = 'top';
$string['unit_atoms'] = 'atoms';
$string['unit_formulaunits'] = 'formula units';
$string['unit_ions'] = 'ions';
$string['unit_molecules'] = 'molecules';
$string['unit_particles'] = 'particles';
$string['unitlabel'] = 'Fraction {$a->n}, {$a->part}: unit';
