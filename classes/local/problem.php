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

namespace qtype_factorlabel\local;

/**
 * One conversion problem: what is given, what is asked for, the facts that connect them, and the grading.
 *
 * Written as "8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; also g O2, mol O2".
 * "not 1 mol H2 = 1.01 g H2" is a wrong fact, for the cards.
 * A label is a unit with or without a substance: "cm", "g H2O".
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class problem {
    /** @var int The most fractions a student can use. */
    const SLOTS = 6;

    /** @var float How far the numbers of a fraction may be off: 18 or 18.02 for water. */
    const FACT_TOLERANCE = 0.01;

    /** @var string[] Units that count particles. */
    const PARTICLES = ['atoms', 'molecules', 'ions', 'particles', 'formula units', 'atom', 'molecule', 'ion', 'electrons'];

    /** @var string[] Unit words in the language of the student: molecules => moléculas. */
    public static array $words = [];

    /** @var string The given number as it was written. */
    public string $giventext;
    /** @var float The given number. */
    public float $given;
    /** @var string The label of the given number. */
    public string $from;
    /** @var string The label of the answer. */
    public string $target;
    /** @var array[] The facts: [number as text, label, number as text, label]. */
    public array $facts = [];
    /** @var array[] Wrong facts, for the cards. Same form as the facts. */
    public array $wrong = [];
    /** @var string[] Labels that are offered but not needed. */
    public array $also = [];

    /**
     * Reads a problem.
     *
     * @param string $text
     */
    public function __construct(string $text) {
        $parts = array_values(array_filter(array_map('trim', explode(';', $text)), fn($p) => $p !== ''));
        $ends = array_map('trim', explode('->', $parts[0] ?? ''));
        if (count($ends) !== 2 || $ends[1] === '') {
            throw new problem_exception('arrow', $parts[0] ?? '');
        }
        [$this->giventext, $this->from] = self::quantity($ends[0]);
        $this->given = self::number($this->giventext);
        $this->target = self::label($ends[1]);
        foreach (array_slice($parts, 1) as $part) {
            if (preg_match('/^also\s+(.+)$/iu', $part, $m)) {
                $this->also = array_merge($this->also, array_map([self::class, 'label'], explode(',', $m[1])));
                continue;
            }
            $wrong = preg_match('/^not\s+(.+)$/iu', $part, $m) === 1;
            $sides = explode('=', $wrong ? $m[1] : $part);
            if (count($sides) !== 2) {
                throw new problem_exception('fact', $part);
            }
            $fact = array_merge(self::quantity($sides[0]), self::quantity($sides[1]));
            if ($wrong) {
                $this->wrong[] = $fact;
                continue;
            }
            $known = $this->convert($fact[1], $fact[3]);
            if ($fact[1] === $fact[3] || ($known !== null && !self::close(self::factvalue($fact), $known, self::FACT_TOLERANCE))) {
                throw new problem_exception('conflict', $part);
            }
            $this->facts[] = $fact;
        }
        foreach ($this->wrong as $fact) {
            $known = $this->convert($fact[1], $fact[3]);
            if ($known !== null && self::close(self::factvalue($fact), $known, self::FACT_TOLERANCE)) {
                throw new problem_exception('notwrong', "$fact[0] $fact[1] = $fact[2] $fact[3]");
            }
        }
        $path = $this->path($this->from, $this->target);
        if (!$path) {
            throw new problem_exception('path', $this->target);
        }
        if (count($path) > self::SLOTS) {
            throw new problem_exception('long', $this->target);
        }
    }

    /**
     * Reads a number: 2.02, 1,000, 6.02E23, 6.02 x 10^23.
     *
     * @param string $text
     * @return float|null null if it is not a positive number
     */
    public static function number(string $text): ?float {
        $text = preg_replace('/\s+/u', '', $text);
        $text = preg_replace('/(?<=\d)(?:[x×*·]|\\\\times)10\^?[({]?([-−+]?\d+)[)}]?$/iu', 'E$1', $text);
        $text = preg_replace('/^10\^[({]?([-−+]?\d+)[)}]?$/u', '1E$1', $text);
        $text = str_replace('−', '-', $text);
        if (preg_match('/^\d{1,3}(,\d{3})+(\.\d*)?$/', $text)) {
            $text = str_replace(',', '', $text);
        }
        if (!preg_match('/^(\d+\.?\d*|\.\d+)(E[-+]?\d{1,3})?$/i', $text)) {
            return null;
        }
        $value = (float)$text;
        return $value > 0 && is_finite($value) ? $value : null;
    }

    /**
     * Splits "2.02 g H2" into the number and the label.
     *
     * @param string $text
     * @return string[]
     */
    protected static function quantity(string $text): array {
        $number = '(?:\d[\d.,]*|\.\d+)(?:E[-+]?\d+|\s*[x×*]\s*10\^?[({]?[-−+]?\d+[)}]?)?';
        if (!preg_match("/^($number)\\s+(\\S.*)$/iu", trim($text), $m) || self::number($m[1]) === null) {
            throw new problem_exception('quantity', trim($text));
        }
        return [$m[1], self::label($m[2])];
    }

    /**
     * Tidies a label.
     *
     * @param string $text
     * @return string
     */
    protected static function label(string $text): string {
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * Splits a label into its unit and its substance.
     *
     * @param string $label
     * @return string[]
     */
    public static function split(string $label): array {
        preg_match('/^(formula units?|unidades fórmula|\S+)\s*(.*)$/iu', $label, $m);
        return [$m[1] ?? '', $m[2] ?? ''];
    }

    /**
     * A label with its unit in the language of the student.
     *
     * @param string $label
     * @return string
     */
    public static function translate(string $label): string {
        [$unit, $substance] = self::split($label);
        return trim((self::$words[$unit] ?? $unit) . ' ' . $substance);
    }

    /**
     * A label as students see it: g H₂O, cm³.
     *
     * @param string $label
     * @return string
     */
    public static function pretty(string $label): string {
        $sub = fn($s) => strtr($s, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆',
            '7' => '₇', '8' => '₈', '9' => '₉']);
        $super = fn($s) => strtr($s, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶',
            '7' => '⁷', '8' => '⁸', '9' => '⁹', '+' => '⁺', '-' => '⁻', '−' => '⁻']);
        [$unit, $substance] = self::split(self::translate($label));
        $raise = fn($s) => preg_replace_callback('/\^([-−+\d]+)/u', fn($m) => $super($m[1]), $s);
        $lower = fn($s) => preg_replace_callback('/(?<=[A-Za-z)\]])\d+/u', fn($m) => $sub($m[0]), $s);
        return trim($raise($unit) . ' ' . $raise($lower($substance)));
    }

    /**
     * A number as students see it: 6.02 × 10²³.
     *
     * @param string $text
     * @return string
     */
    public static function prettynumber(string $text): string {
        $pattern = '/^([\d.,]+)\s*(?:E|[x×*]\s*10\^?)[({]?\+?([-−]?\d+)[)}]?$/iu';
        if (self::number($text) !== null && preg_match($pattern, trim($text), $m)) {
            return $m[1] . ' × ' . str_replace('x ', '', self::pretty('x 10^' . $m[2]));
        }
        return $text;
    }

    /**
     * The labels a student can choose from, by substance.
     *
     * @return string[]
     */
    public function labels(): array {
        $facts = array_merge($this->facts, $this->wrong);
        $labels = array_merge([$this->from, $this->target], array_column($facts, 1), array_column($facts, 3), $this->also);
        $labels = array_values(array_unique($labels));
        usort($labels, fn($a, $b) => strnatcasecmp(self::split($a)[1], self::split($b)[1]) ?: strnatcasecmp($a, $b));
        return $labels;
    }

    /**
     * The conversion cards: the right and the wrong facts, mixed, always in the same order.
     *
     * @return array[][] by kind: molarmass, ratio, other
     */
    public function cards(): array {
        $cards = array_merge($this->facts, $this->wrong);
        usort($cards, fn($a, $b) => strcmp(md5(implode(' ', $a)), md5(implode(' ', $b))));
        $out = ['molarmass' => [], 'ratio' => [], 'other' => []];
        foreach ($cards as $card) {
            [[$u1, $s1], [$u2, $s2]] = [self::split($card[1]), self::split($card[3])];
            $units = [$u1, $u2];
            sort($units);
            $kind = $units === ['mol', 'mol'] ? 'ratio' : ($units === ['g', 'mol'] && $s1 === $s2 ? 'molarmass' : 'other');
            $out[$kind][] = $card;
        }
        return array_filter($out);
    }

    /**
     * How many of the second label equal one of the first, in one fact.
     *
     * @param array $fact
     * @return float
     */
    protected static function factvalue(array $fact): float {
        return self::number($fact[2]) / self::number($fact[0]);
    }

    /**
     * Are two numbers the same, within a tolerance?
     *
     * @param float $a
     * @param float $b
     * @param float $tolerance
     * @return bool
     */
    protected static function close(float $a, float $b, float $tolerance): bool {
        return abs($a - $b) <= $tolerance * abs($b) + 1e-9 * abs($b);
    }

    /**
     * The shortest way from one label to another.
     *
     * @param string $from
     * @param string $to
     * @return array[]|null facts as [bottom number, bottom label, top number, top label]
     */
    public function path(string $from, string $to): ?array {
        $found = [$from => []];
        for ($queue = [$from]; $queue;) {
            $here = array_shift($queue);
            foreach ($this->facts as $f) {
                foreach ([$f, [$f[2], $f[3], $f[0], $f[1]]] as $step) {
                    if ($step[1] === $here && !isset($found[$step[3]])) {
                        $found[$step[3]] = [...$found[$here], $step];
                        $queue[] = $step[3];
                    }
                }
            }
        }
        return $found[$to] ?? null;
    }

    /**
     * How many of one label equal one of another?
     *
     * @param string $from
     * @param string $to
     * @return float|null null if the facts do not connect them
     */
    public function convert(string $from, string $to): ?float {
        $path = $this->path($from, $to);
        return $path === null ? null : array_product(array_map([self::class, 'factvalue'], $path));
    }

    /**
     * The exact answer.
     *
     * @return float
     */
    public function answer(): float {
        return $this->given * $this->convert($this->from, $this->target);
    }

    /**
     * The answer, rounded for showing.
     *
     * @return string
     */
    public function answertext(): string {
        $number = preg_replace('/(E|\s*[x×*]).*$/iu', '', $this->giventext);
        // Zeros at the end only count with a decimal point: 42000 has two significant figures.
        $number = str_contains($number, '.') ? $number : rtrim($number, '0');
        $digits = strlen(ltrim(preg_replace('/\D/', '', $number), '0'));
        $digits = min(max($digits, 2), 5);
        $answer = $this->answer();
        $power = (int)floor(log10($answer));
        $rounded = round($answer, $digits - 1 - $power);
        $power = (int)floor(log10($rounded) + 1e-12);
        if ($power >= 5 || $power < -3 || $power >= $digits) {
            return number_format($rounded / 10 ** $power, $digits - 1, '.', '') . 'E' . $power;
        }
        return number_format($rounded, $digits - 1 - $power, '.', '');
    }

    /**
     * The fractions of a response. Unused ones are left out.
     *
     * @param array $response t1n, t1u, b1n, b1u, ...
     * @return array[] [top number, top label, bottom number, bottom label], by position from 1
     */
    public static function fractions(array $response): array {
        $out = [];
        for ($i = 1; $i <= self::SLOTS; $i++) {
            $f = array_map(fn($k) => trim((string)($response[$k] ?? '')), ["t{$i}n", "t{$i}u", "b{$i}n", "b{$i}u"]);
            if (implode('', $f) !== '') {
                $out[$i] = $f;
            }
        }
        return $out;
    }

    /**
     * What is wrong with the numbers or the labels of one fraction?
     *
     * @param array $f see fractions()
     * @return string|null a code, or null if the fraction equals 1
     */
    protected function problem_with(array $f): ?string {
        [$topnumber, $top, $bottomnumber, $bottom] = $f;
        if (in_array('', $f, true)) {
            return 'incomplete';
        }
        $topnumber = self::number($topnumber);
        $bottomnumber = self::number($bottomnumber);
        if ($topnumber === null || $bottomnumber === null) {
            return 'number';
        }
        if ($top === $bottom) {
            return 'same';
        }
        $wanted = $this->convert($bottom, $top);
        if ($wanted === null) {
            return 'unrelated';
        }
        $got = $topnumber / $bottomnumber;
        if (self::close($got, $wanted, self::FACT_TOLERANCE)) {
            return null;
        }
        [$u1, $s1] = self::split($top);
        [$u2, $s2] = self::split($bottom);
        $units = [$u1, $u2];
        $ratio = $units === ['mol', 'mol'] && $s1 !== $s2;
        if (self::close($got, 1 / $wanted, self::FACT_TOLERANCE)) {
            return $ratio ? 'ratioswapped' : 'swapped';
        }
        if (count($this->path($bottom, $top)) > 1) {
            return 'bigstep';
        }
        if ($ratio) {
            return 'ratio';
        }
        if (in_array('mol', $units, true) && $s1 === $s2) {
            $other = strtolower($u1 === 'mol' ? $u2 : $u1);
            return $other === 'g' ? 'molarmass' : (in_array($other, self::PARTICLES, true) ? 'avogadro' : 'fact');
        }
        return 'fact';
    }

    /**
     * Grades a response.
     *
     * @param array $response see fractions(); ans is the final number
     * @param float $answerweight how much of the mark is for the final number, 0 to 1
     * @param float $tolerance how far the final number may be off, 0.02 for 2%
     * @return array ['fraction' => float, 'setup' => bool, 'answer' => bool, 'codes' => [['code' => string, 'a' => array]],
     *     'good' => bool[] by position]
     */
    public function grade(array $response, float $answerweight = 0.25, float $tolerance = 0.02): array {
        $fractions = self::fractions($response);
        $codes = [];
        $good = [];
        $sound = [];
        foreach ($fractions as $i => $f) {
            $code = $this->problem_with($f);
            $sound[$i] = $code === null;
            if ($code !== null) {
                [$bigger, $smaller] = [self::split($f[1]), self::split($f[3])];
                $codes[$i] = ['code' => $code, 'a' => ['n' => $i, 'top' => self::pretty($f[1]), 'bottom' => self::pretty($f[3]),
                    'substance' => self::pretty('x ' . ($bigger[1] ?: $smaller[1]))]];
                $codes[$i]['a']['substance'] = preg_replace('/^x ?/', '', $codes[$i]['a']['substance']);
            }
        }

        // Follow the labels from the given one: each fraction must cancel what is left so far. The order does not matter.
        $here = $this->from;
        $left = array_filter($fractions, fn($f) => $f[1] !== '' && $f[3] !== '' && $f[1] !== $f[3]);
        do {
            $next = null;
            foreach ($left as $i => $f) {
                if ($f[3] === $here) {
                    $next = $i;
                    break;
                }
            }
            if ($next !== null) {
                $here = $left[$next][1];
                $good[$next] = $sound[$next];
                unset($left[$next]);
                continue;
            }
            // One that is upside down: say so, and go on as if it was not, so that the others are not blamed for it.
            foreach ($here === $this->target ? [] : $left as $i => $f) {
                if ($f[1] === $here) {
                    $next = $i;
                    $codes[$i] ??= ['code' => 'upsidedown', 'a' => ['n' => $i, 'here' => self::pretty($here)]];
                    $good[$i] = false;
                    $here = $f[3];
                    unset($left[$i]);
                    break;
                }
            }
        } while ($next !== null);
        // A step in the middle may be missing: follow the labels back from the target too.
        $there = $this->target;
        while ($here !== $this->target && ($last = array_filter($left, fn($f) => $f[1] === $there))) {
            $i = array_key_first($last);
            $there = $left[$i][3];
            $good[$i] = $sound[$i];
            unset($left[$i]);
        }
        foreach ($left as $i => $f) {
            $good[$i] = false;
            if (isset($codes[$i])) {
                continue;
            }
            $code = $here === $this->target ? 'extra' : 'nocancel';
            $codes[$i] = ['code' => $code, 'a' => ['n' => $i, 'top' => self::pretty($f[1]), 'bottom' => self::pretty($f[3]),
                'here' => self::pretty($here)]];
        }
        ksort($codes);
        ksort($good);
        if ($there !== $this->target && !$codes) {
            $codes[] = ['code' => 'gap', 'a' => ['here' => self::pretty($here), 'there' => self::pretty($there)]];
        }
        $setup = $fractions && !$codes && $here === $this->target;
        if (!$setup && !$codes) {
            $codes[] = ['code' => $fractions ? 'continue' : 'nofractions', 'a' => ['here' => self::pretty($here),
                'target' => self::pretty($this->target), 'from' => self::pretty($this->from)]];
        }

        $typed = trim((string)($response['ans'] ?? ''));
        $number = self::number($typed);
        $right = [$this->answer()];
        if ($setup) {
            $right[] = $this->given * array_product(array_map(fn($f) => self::number($f[0]) / self::number($f[2]), $fractions));
        }
        $answer = $number !== null && (bool)array_filter($right, fn($r) => self::close($number, $r, $tolerance)
            || self::is_rounded($typed, $number, $r));
        if ($setup && !$answer) {
            $codes[] = ['code' => $typed === '' ? 'noanswer' : ($number === null ? 'answernumber' : 'calculate'), 'a' => []];
        } else if ($answer && !$setup) {
            $codes[] = ['code' => 'answerright', 'a' => []];
        }

        $needed = count($this->path($this->from, $this->target));
        $part = $setup ? 1 : min(count(array_filter($good)), $needed - 1) / $needed;
        return [
            'fraction' => $setup && $answer ? 1.0 : round($part * (1 - $answerweight) + ($answer ? $answerweight : 0), 5),
            'setup' => $setup, 'answer' => $answer, 'codes' => array_values($codes), 'good' => $good,
        ];
    }

    /**
     * Is a typed number the exact one, rounded to at least two significant figures?
     *
     * @param string $typed
     * @param float $number
     * @param float $exact
     * @return bool
     */
    protected static function is_rounded(string $typed, float $number, float $exact): bool {
        $mantissa = preg_replace('/(E|\s*[x×*]).*$/iu', '', $typed);
        $digits = strlen(ltrim(preg_replace('/\D/', '', $mantissa), '0'));
        return $digits >= 2 && self::close($number, round($exact, $digits - 1 - (int)floor(log10($exact))), 1e-9);
    }

    /**
     * The fields of a correct response.
     *
     * @return string[]
     */
    public function correct_response(): array {
        $out = [];
        foreach ($this->path($this->from, $this->target) as $i => $step) {
            $n = $i + 1;
            $out += ["t{$n}n" => $step[2], "t{$n}u" => $step[3], "b{$n}n" => $step[0], "b{$n}u" => $step[1]];
        }
        return $out + ['ans' => $this->answertext()];
    }

    /**
     * A response on one line: 8.0 g H2 × (1 mol H2 / 2.02 g H2) = 4.0 mol H2.
     *
     * @param array $response
     * @return string
     */
    public function write(array $response): string {
        $blank = fn($s) => $s === '' ? '?' : $s;
        $out = "$this->giventext $this->from";
        foreach (self::fractions($response) as $f) {
            $f = array_map($blank, $f);
            $out .= " × ($f[0] $f[1] / $f[2] $f[3])";
        }
        return "$out = " . $blank(trim((string)($response['ans'] ?? ''))) . " $this->target";
    }
}
