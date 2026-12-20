# Conversion setup question type (qtype_factorlabel)

A Moodle question type for dimensional analysis and stoichiometry. Students build the chain of fractions for a conversion and type the answer. Units cross out as they cancel, and the setup and the answer are marked separately.

## Writing a question

Each line of **Problems** is one version of the question. Every student gets one line.

```
8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; also g O2, mol O2 | 2H2 + O2 -> 2H2O
```

- First what is given, `->`, and the unit of the answer.
- Then the facts that connect them. Any setup that agrees with the facts is right, in any order.
- `also` adds units to choose from that are not needed. `not 1 mol H2 = 1.01 g H2` is a wrong card.
- Text after `|` is the note. In the question text, `{given}`, `{target}`, `{targetsubstance}`, `{answer}` and `{note}` are filled in from the line.

## Settings

- **How students build the setup**: students type the numbers and choose the units, or tap conversion cards, put them in order and turn them over.
- **Cross out units that cancel**: a red line crosses out units that cancel while the student works. Turn it off for tests.
- **Mark for the final number**: how much of the mark is for the final number. The rest is for the setup, with partial credit for each right fraction.
- **Tolerance of the final number**: how far the final number may be off. The numbers inside the fractions may be off by 1%, so 18 and 18.02 g both work.
- **Show hints**: after an attempt, say which fraction to fix and why, without giving the numbers.

Chemistry is typed as plain text (H2O); filter_chemformula, if installed, shows it with subscripts. Strings are in English, Spanish and Mexican Spanish.

## Requirements

Moodle 5.2 or later.

## Tests

`php tests/run_standalone.php` runs the setup checks without Moodle. The PHPUnit suite is `qtype_factorlabel_testsuite`.

## License

GNU GPL v3 or later.
