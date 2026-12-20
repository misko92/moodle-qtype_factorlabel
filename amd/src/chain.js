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
 * The chain of fractions: shows the fractions in use, plays cards, and crosses out units that cancel.
 *
 * @module     qtype_factorlabel/chain
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Starts one question.
 *
 * @param {string} id of the element around the question
 */
export const init = (id) => {
    const root = document.getElementById(id);
    if (!root) {
        return;
    }
    const deck = root.querySelector('.qtype_factorlabel_deck');
    const given = root.querySelector('.qtype_factorlabel_given .qtype_factorlabel_unit');
    // Each fraction has four fields: top number, top unit, bottom number, bottom unit.
    const fractions = [...root.querySelectorAll('[data-region="fraction"]')].map((element) => ({
        element,
        fields: [...element.querySelectorAll('input, select')],
        cells: [...element.querySelectorAll('.qtype_factorlabel_cell')],
        remove: element.querySelector('[data-action="remove"]'),
    }));
    const values = (fraction) => fraction.fields.map((field) => field.value.trim());
    const isEmpty = (fraction) => values(fraction).every((value) => value === '');
    const isComplete = (fraction) => values(fraction).every((value) => value !== '');

    /** Shows the fractions in use, and when typing one empty fraction after them. Crosses out the units that cancel. */
    const refresh = () => {
        const last = fractions.findLastIndex((fraction) => !isEmpty(fraction));
        const shown = deck ? last + 1 : last + 1 + (last < 0 || isComplete(fractions[last]) ? 1 : 0);
        fractions.forEach((fraction, index) => {
            fraction.element.hidden = index >= shown;
            fraction.element.classList.toggle('qtype_factorlabel_unused', !deck && index > 0 && index > last);
            fraction.remove.hidden = index > last;
        });
        if (deck) {
            // A card fades when it is in use, either way up.
            const used = fractions.map((fraction) => values(fraction)).flatMap(([a, b, c, d]) => [[a, b, c, d], [c, d, a, b]])
                .map((fact) => JSON.stringify(fact));
            deck.querySelectorAll('button').forEach((card) => {
                card.disabled = shown === fractions.length || used.includes(JSON.stringify(JSON.parse(card.dataset.fact)));
            });
        }
        if (!root.dataset.cancel) {
            return;
        }
        const unitOf = (fraction, part) => fraction.cells[part].querySelector('.qtype_factorlabel_unit');
        const tops = [{label: root.dataset.from, element: given},
            ...fractions.map((fraction) => ({label: fraction.fields[1].value, element: unitOf(fraction, 0)}))];
        const crossed = new Set();
        fractions.forEach((fraction) => {
            const label = fraction.fields[3].value;
            const match = label ? tops.findIndex((top) => top.label === label) : -1;
            if (match >= 0) {
                crossed.add(tops[match].element).add(unitOf(fraction, 1));
                tops.splice(match, 1);
            }
        });
        root.querySelectorAll('.qtype_factorlabel_chain .qtype_factorlabel_unit').forEach((element) => {
            element.classList.toggle('qtype_factorlabel_cancelled', crossed.has(element));
        });
    };

    /** Lets the quiz save a change that was not typed. */
    const changed = () => fractions[0].fields[0].dispatchEvent(new Event('change', {bubbles: true}));

    const actions = {
        // The later fractions move up, so that no empty one is left in between.
        remove: (button) => {
            const index = fractions.findIndex((fraction) => fraction.element.contains(button));
            for (let i = index; i < fractions.length; i++) {
                const next = fractions[i + 1];
                fractions[i].fields.forEach((field, part) => {
                    field.value = next ? next.fields[part].value : '';
                });
                if (deck && next) {
                    fractions[i].cells.forEach((cell, part) => cell.replaceChildren(...next.cells[part].childNodes));
                }
            }
            changed();
            // The button may be gone now.
            if (!button.checkVisibility()) {
                root.querySelector('.qtype_factorlabel_answer input').focus({preventScroll: true});
            }
        },
        card: (button) => {
            const fraction = fractions.find(isEmpty);
            const fact = JSON.parse(button.dataset.fact);
            const quantities = button.querySelectorAll('.qtype_factorlabel_quantity');
            fraction.fields.forEach((field, part) => {
                field.value = fact[part];
            });
            fraction.cells.forEach((cell, part) => cell.replaceChildren(quantities[part].cloneNode(true)));
            changed();
        },
        flip: (button) => {
            const {fields, cells} = fractions.find((fraction) => fraction.element.contains(button));
            [fields[0].value, fields[1].value, fields[2].value, fields[3].value] =
                [fields[2].value, fields[3].value, fields[0].value, fields[1].value];
            const top = [...cells[0].childNodes];
            cells[0].replaceChildren(...cells[1].childNodes);
            cells[1].replaceChildren(...top);
            changed();
        },
    };

    root.addEventListener('click', (e) => {
        const button = e.target.closest('button[data-action]');
        if (button) {
            actions[button.dataset.action](button);
        }
    });
    root.addEventListener('input', refresh);

    // Moves on to the next empty field: after Enter in a box, and after choosing a unit by touch or mouse. Choosing
    // with the arrow keys changes the menu at every step, so there the focus has to stay.
    let pointer = false;
    const advance = (field) => {
        const all = [...root.querySelectorAll('.qtype_factorlabel_factor:not([hidden]) :is(input, select), '
            + '.qtype_factorlabel_answer input')].filter((element) => element.type !== 'hidden');
        const next = all[all.indexOf(field) + 1];
        if (next && next.value === '') {
            next.focus({preventScroll: true});
        }
    };
    root.addEventListener('pointerdown', () => {
        pointer = true;
    });
    root.addEventListener('keydown', (e) => {
        pointer = false;
        if (e.key === 'Enter' && e.target.matches('input')) {
            // Without this, Enter would leave the page.
            e.preventDefault();
            advance(e.target);
        }
    });
    root.addEventListener('change', (e) => {
        refresh();
        if (pointer && e.target.matches('select') && e.target.value) {
            advance(e.target);
        }
    });
    refresh();
};
