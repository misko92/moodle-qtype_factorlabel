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
 * Tests of the checking that need no Moodle: php tests/run_standalone.php.
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

use qtype_factorlabel\local\problem;
use qtype_factorlabel\local\problem_exception;

if (PHP_SAPI !== 'cli') {
    die();
}
require_once(__DIR__ . '/../classes/local/problem_exception.php');
require_once(__DIR__ . '/../classes/local/problem.php');

$passed = 0;
$failed = 0;
$check = function (string $name, $got, $want) use (&$passed, &$failed) {
    if ($got === $want) {
        $passed++;
        return;
    }
    $failed++;
    echo "FAIL $name\n   got:  " . json_encode($got) . "\n   want: " . json_encode($want) . "\n";
};
// Turns "1 mol H2 / 2.02 g H2, ..., 71" into a response.
$respond = function (string $text): array {
    $out = [];
    $parts = explode(',', $text);
    $out['ans'] = trim(array_pop($parts));
    foreach ($parts as $i => $part) {
        [$t, $b] = array_map(fn($s) => explode(' ', trim($s), 2) + ['', ''], explode('/', $part));
        $n = $i + 1;
        $out += ["t{$n}n" => $t[0], "t{$n}u" => $t[1], "b{$n}n" => $b[0], "b{$n}u" => $b[1]];
    }
    return $out;
};
$stoich = '8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; 1 mol O2 = 2 mol H2O; also g O2';
$nh3 = '10.0 g N2 -> g NH3; 1 mol N2 = 28.02 g N2; 1 mol N2 = 2 mol NH3; 1 mol NH3 = 17.04 g NH3';
$metric = '2.5 km -> cm; 1 km = 1000 m; 1 m = 100 cm';
$atoms = '3.01E23 atoms Fe -> g Fe; 1 mol Fe = 6.02E23 atoms Fe; 1 mol Fe = 55.85 g Fe';

foreach (
    ['6.02E23' => 6.02e23, '6.02 x 10^23' => 6.02e23, '6.02×10^(23)' => 6.02e23, '6.02*10^-4' => 6.02e-4, '10^3' => 1000.0,
        '1,000' => 1000.0, '.5' => 0.5, '5.' => 5.0, '0' => null, '-3' => null, '2,5' => null, 'two' => null,
        '' => null] as $t => $v
) {
    $check("number $t", problem::number((string)$t), $v);
}
$check(
    'pretty',
    array_map([problem::class, 'pretty'], ['g H2O', 'cm^3', 'mol Ca(NO3)2', 'mol SO4^2-', 'formula units Na2SO4', 'km']),
    ['g H₂O', 'cm³', 'mol Ca(NO₃)₂', 'mol SO₄²⁻', 'formula units Na₂SO₄', 'km']
);
$check('pretty number', problem::prettynumber('6.02E23'), '6.02 × 10²³');
$check(
    'answers',
    array_map(fn($t) => (new problem($t))->answertext(), [$stoich, $nh3, $metric, $atoms]),
    ['71', '12.2', '2.5E5', '27.9']
);

foreach ([$stoich, $nh3, $metric, $atoms] as $t) {
    $p = new problem($t);
    $g = $p->grade($p->correct_response());
    $check("key of $t", [$g['fraction'], $g['codes']], [1.0, []]);
}

$cases = [
    // Right: steps in any order, scaled facts, whole numbers for molar masses, big steps, rounding.
    [$nh3, '2 mol NH3 / 1 mol N2, 17 g NH3 / 1 mol NH3, 1 mol N2 / 28 g N2, 12.1', 1.0, ''],
    [$metric, '1 m / .001 km, 1 cm / 0.01 m, 250,000', null, ''],
    [$metric, '100000 cm / 1 km, 250000', 1.0, ''],
    [$metric, '1 m / 0.001 km, 1 cm / 0.01 m, 2.5E5', 1.0, ''],
    // Mistakes.
    [$nh3, '28.02 g N2 / 1 mol N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 9540', 0.5, 'upsidedown'],
    [$nh3, '1 mol N2 / 28.02 g N2, 17.04 g NH3 / 1 mol NH3, 1', 0.5, 'gap'],
    [$nh3, '1 mol N2 / 28.02 g N2, 1 mol NH3 / 2 mol N2, 17.04 g NH3 / 1 mol NH3, 3.04', 0.5, 'ratioswapped'],
    [$nh3, '1 mol N2 / 28.02 g N2, 3 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 18', 0.5, 'ratio'],
    [$nh3, '1 mol N2 / 14.01 g N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 24', 0.5, 'molarmass'],
    [$nh3, '28.02 mol N2 / 1 g N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 9540', 0.5, 'swapped'],
    [$nh3, '1 mol N2 / 28.02 g N2, 2 mol NH3 / 1 mol N2, 0.71', 0.5, 'continue'],
    [$nh3, '1 mol N2 / 28.02 g N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 122', 0.75, 'calculate'],
    [$nh3, '1 mol N2 / 28.02 g N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, ', 0.75, 'noanswer'],
    [$nh3, '1 mol N2 / 28.02 g N2, 2 mol NH3 / 1 mol N2, 17.04 g NH3 / 1 mol NH3, 12 g', 0.75, 'answernumber'],
    [$nh3, '12.2', 0.25, 'nofractions|answerright'],
    [$nh3, '17.04 g NH3 / 28.02 g N2, 6.08', 0.0, 'bigstep'],
    [$nh3, '1 mol N2 / 28.02 , 1', 0.0, 'incomplete'],
    [$nh3, '1 mol N2 / x g N2, 1', 0.0, 'number'],
    [$nh3, '1 mol N2 / 1 mol N2, 1', 0.0, 'same'],
    [$stoich, '1 mol H2 / 2.02 g O2, 1', 0.0, 'unrelated'],
    [$metric, '100 m / 1 km, 100 cm / 1 m, 1', 0.375, 'fact'],
    [$atoms, '1 mol Fe / 6.02E22 atoms Fe, 55.85 g Fe / 1 mol Fe, 1', 0.375, 'avogadro'],
    [$atoms, '1 mol Fe / 6.02x10^23 atoms Fe, 55.85 g Fe / 1 mol Fe, 28', 1.0, ''],
    [$metric, '1000 m / 1 km, 100 cm / 1 m, 1 km / 1000 m, 1', 0.375, 'extra'],
];
foreach ($cases as [$key, $text, $fraction, $codes]) {
    if ($fraction === null) {
        continue; // A comma in a number cannot be written in this short form.
    }
    $g = (new problem($key))->grade($respond($text));
    $check($text, [$g['fraction'], implode('|', array_column($g['codes'], 'code'))], [$fraction, $codes]);
}
$cards = new problem('2 km -> m; 1 km = 1000 m; not 1 km = 100 m');
$check('cards', [array_map('count', $cards->cards()), $cards->answertext()], [['other' => 2], '2.0E3']);
$cards = (new problem("$nh3; not 2 mol N2 = 1 mol NH3"))->cards();
$check('kinds of cards', array_map('count', $cards), ['molarmass' => 2, 'ratio' => 2]);
problem::$words = ['formula units' => 'unidades fórmula'];
$check('words', problem::pretty('formula units NaCl2'), 'unidades fórmula NaCl₂');
problem::$words = [];
foreach (
    ['2 km -> m; 1 km = 1000 m; not 2 km = 2000 m' => 'notwrong', '2 km' => 'arrow',
        'km -> m; 1 km = 1000 m' => 'quantity', '2 km -> m' => 'path', '2 km -> m; 1 km' => 'fact',
        '2 km -> cm; 1 km = 1000 m; 1 m = 100 cm; 1 km = 10 cm' => 'conflict'] as $text => $code
) {
    try {
        new problem($text);
        $got = '';
    } catch (problem_exception $e) {
        $got = $e->errorcode;
    }
    $check("key error $text", $got, $code);
}
echo "$passed passed, $failed failed\n";
exit($failed ? 1 : 0);
