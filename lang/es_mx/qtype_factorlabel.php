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
 * Strings for the conversion setup question type (es_mx).
 *
 * @package    qtype_factorlabel
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allright'] = '✅ ¡Correcto! Tu planteamiento y tu respuesta están bien.';
$string['answer'] = 'Respuesta';
$string['answerlabel'] = 'Respuesta final: número';
$string['answerweight'] = 'Puntos por el número final';
$string['answerweight_help'] = 'Qué parte de la calificación es para el número final. El resto es para el planteamiento, con crédito parcial por cada fracción correcta.';
$string['bottom'] = 'abajo';
$string['cards'] = 'Cómo construyen el planteamiento los estudiantes';
$string['cards_help'] = '**Escribir los números y elegir las unidades**: los estudiantes piensan cada conversión por su cuenta.

**Tocar tarjetas de conversión**: los datos del problema son tarjetas. Los estudiantes eligen las correctas, las ponen en orden y las voltean. Agrega tarjetas incorrectas con `not`, como `not 1 mol N2 = 14.01 g N2`.';
$string['cards_tap'] = 'Tocar tarjetas de conversión';
$string['cards_type'] = 'Escribir los números y elegir las unidades';
$string['choose'] = 'unidad';
$string['class_answernumber'] = 'Planteamiento correcto, la respuesta no se puede leer';
$string['class_avogadro'] = 'Número incorrecto de partículas en un mol';
$string['class_bigstep'] = 'Se saltó pasos, con números incorrectos';
$string['class_calculate'] = 'Planteamiento correcto, error de cálculo';
$string['class_continue'] = 'Se detuvo demasiado pronto';
$string['class_extra'] = 'Una fracción de más';
$string['class_fact'] = 'Números de conversión incorrectos';
$string['class_gap'] = 'Falta un paso en medio';
$string['class_incomplete'] = 'Una fracción no está terminada';
$string['class_molarmass'] = 'Masa molar incorrecta';
$string['class_noanswer'] = 'Planteamiento correcto, sin respuesta';
$string['class_nocancel'] = 'Una unidad no se cancela';
$string['class_nofractions'] = 'Sin planteamiento';
$string['class_number'] = 'Un número de una fracción no se puede leer';
$string['class_ratio'] = 'Proporción molar incorrecta';
$string['class_ratioswapped'] = 'Proporción molar al revés';
$string['class_right'] = 'Planteamiento y respuesta correctos';
$string['class_same'] = 'La misma unidad arriba y abajo';
$string['class_swapped'] = 'Números en las unidades equivocadas';
$string['class_unrelated'] = 'Unidades que no van juntas';
$string['class_upsidedown'] = 'Una fracción está al revés';
$string['correctsetup'] = 'Un planteamiento correcto:';
$string['deck'] = 'Tarjetas de conversión';
$string['deck_molarmass'] = 'Masas molares';
$string['deck_other'] = 'Otras conversiones';
$string['deck_ratio'] = 'Proporciones molares';
$string['flip'] = 'Voltear la fracción {$a}';
$string['fraction'] = 'Fracción {$a}';
$string['hint_answernumber'] = 'Tu planteamiento está bien, pero tu respuesta no se pudo leer como número. Escribe solo el número, como 12.5 o 1.5E-3.';
$string['hint_answerright'] = 'Tu número final está bien. Ahora corrige el planteamiento para que muestre cómo llegar a él.';
$string['hint_avogadro'] = 'Fracción {$a->n}: revisa cuántas partículas hay en 1 mol.';
$string['hint_bigstep'] = 'La fracción {$a->n} va de {$a->bottom} a {$a->top} de un solo salto, y los números no coinciden. Usa pasos más pequeños.';
$string['hint_calculate'] = '¡Tu planteamiento está bien! Intenta otra vez la parte de la calculadora: multiplica por todos los números de arriba y luego divide entre todos los números de abajo.';
$string['hint_continue'] = 'Hasta ahora tu planteamiento da {$a->here}. La respuesta debe estar en {$a->target}. Usa otra fracción.';
$string['hint_extra'] = 'No necesitas la fracción {$a->n}. Las unidades ya estaban bien sin ella.';
$string['hint_fact'] = 'Fracción {$a->n}: revisa los números. ¿Cuántos {$a->bottom} equivalen a cuántos {$a->top}?';
$string['hint_gap'] = 'Falta un paso: todavía nada convierte {$a->here} en {$a->there}.';
$string['hint_incomplete'] = 'La fracción {$a->n} no está terminada. Necesita un número y una unidad arriba y abajo.';
$string['hint_molarmass'] = 'Fracción {$a->n}: revisa la masa molar de {$a->substance}.';
$string['hint_noanswer'] = '¡Tu planteamiento está bien! Ahora calcula la respuesta y escríbela después del signo =.';
$string['hint_nocancel'] = 'Fracción {$a->n}: {$a->bottom} abajo no se cancela con nada. La unidad que quieres eliminar va abajo.';
$string['hint_nofractions'] = 'Muestra tu planteamiento: empieza con {$a->from} y agrega fracciones hasta llegar a {$a->target}.';
$string['hint_number'] = 'Fracción {$a->n}: uno de los números no se pudo leer. Escribe los números como 12.5 o 1.5E-3.';
$string['hint_ratio'] = 'Fracción {$a->n}: revisa la proporción molar. Usa los coeficientes de la ecuación balanceada.';
$string['hint_ratioswapped'] = 'Fracción {$a->n}: la proporción molar está al revés. Cada coeficiente va con su propia sustancia.';
$string['hint_same'] = 'La fracción {$a->n} tiene la misma unidad arriba y abajo, así que no cambia nada.';
$string['hint_swapped'] = 'Fracción {$a->n}: las unidades están bien, pero los dos números están en las unidades equivocadas.';
$string['hint_unrelated'] = 'Fracción {$a->n}: en este problema no puedes pasar directamente de {$a->bottom} a {$a->top}. Revisa las unidades y las sustancias.';
$string['hint_upsidedown'] = 'La fracción {$a->n} está al revés. Pon {$a->here} abajo para que se cancele.';
$string['howto'] = 'Cómo construir un planteamiento';
$string['howto_add'] = '<strong>Más pasos:</strong> aparece una fracción nueva cuando terminas una. Déjala vacía si no la necesitas. El bote de basura quita una fracción.';
$string['howto_answer'] = '<strong>Termina:</strong> cuando solo quede la unidad que quieres, calcula la respuesta y escríbela después del signo =.';
$string['howto_cancel'] = '<strong>Cancela:</strong> la unidad que quieres eliminar va abajo.';
$string['howto_cards'] = '<strong>Tarjetas:</strong> toca una tarjeta para agregarla como fracción. No todas las tarjetas son correctas, y no las necesitas todas.';
$string['howto_flip'] = '<strong>Voltear:</strong> toca una fracción para voltearla. La unidad que quieres eliminar va abajo. El bote de basura quita una fracción.';
$string['howto_fraction'] = '<strong>Cada fracción:</strong> escribe un número y elige una unidad, arriba y abajo. Los dos deben ser iguales, como 12 huevos y 1 docena.';
$string['howto_power'] = '<strong>Potencias de diez:</strong> escribe <code>1.5E-3</code> para 1.5 × 10⁻³.';
$string['key_arrow'] = 'Empieza con lo que se da y lo que se pide, como 8.0 g H2 -> g H2O.';
$string['key_conflict'] = '"{$a}" no coincide con los datos anteriores.';
$string['key_fact'] = '"{$a}" no es un dato como 1 mol H2 = 2.02 g H2.';
$string['key_line'] = 'Línea {$a->line}: {$a->problem}';
$string['key_long'] = 'Se necesitan más de 6 fracciones para llegar a {$a}.';
$string['key_notwrong'] = '"{$a}" es correcto, así que no puede ser una tarjeta incorrecta.';
$string['key_path'] = 'Los datos no llevan a {$a}.';
$string['key_quantity'] = '"{$a}" no es un número con una unidad.';
$string['keyheader'] = 'Los problemas';
$string['number'] = 'número';
$string['numberlabel'] = 'Fracción {$a->n}, {$a->part}: número';
$string['pleaseanswer'] = 'Construye tu planteamiento y escribe tu respuesta.';
$string['pluginname'] = 'Planteamiento de conversiones';
$string['pluginname_help'] = 'Los estudiantes construyen la cadena de fracciones de una conversión (análisis dimensional, estequiometría) y escriben la respuesta. El planteamiento y la respuesta se califican por separado, y las pistas dicen qué fracción corregir.';
$string['pluginnameadding'] = 'Agregar una pregunta de planteamiento de conversiones';
$string['pluginnameediting'] = 'Editar una pregunta de planteamiento de conversiones';
$string['pluginnamesummary'] = 'Los estudiantes construyen la cadena de fracciones de un problema de conversión o estequiometría. Las unidades se tachan al cancelarse, y se califica cada paso.';
$string['privacy:metadata'] = 'El tipo de pregunta de planteamiento de conversiones no guarda datos personales propios. Las respuestas las guarda el motor de preguntas.';
$string['problems'] = 'Problemas';
$string['problems_help'] = 'Un problema por línea. Cada estudiante recibe una línea al azar.

`8.0 g H2 -> g H2O; 1 mol H2 = 2.02 g H2; 2 mol H2 = 2 mol H2O; 1 mol H2O = 18.02 g H2O; also g O2, mol O2 | 2H2 + O2 -> 2H2O`

* Primero lo que se da, `->` y la unidad de la respuesta.
* Después los datos que los conectan. Cualquier planteamiento que coincida con los datos es correcto, en cualquier orden.
* `also` agrega unidades para elegir que no se necesitan.
* `not 1 mol H2 = 1.01 g H2` es una tarjeta incorrecta, para preguntas con tarjetas.
* El texto después de `|` es la nota.

En el texto de la pregunta, {given}, {target}, {targetsubstance}, {answer} y {note} se llenan con los datos de la línea.';
$string['regradeissuenumversions'] = 'El número de versiones ha cambiado.';
$string['remove'] = 'Quitar la fracción {$a}';
$string['showcancel'] = 'Tachar las unidades que se cancelan';
$string['showcancel_help'] = 'Mientras el estudiante trabaja, una línea roja tacha las unidades que se cancelan. Desactívalo para que los estudiantes lo revisen por su cuenta.';
$string['showhints'] = 'Mostrar pistas';
$string['showhints_help'] = 'Después de un intento, dice qué fracción corregir y por qué. No se dan los números correctos.';
$string['tolerance'] = 'Tolerancia del número final';
$string['tolerance_help'] = 'Qué tan lejos puede estar el número final. La respuesta exacta redondeada a dos o más cifras siempre es correcta, y también el resultado del planteamiento del propio estudiante cuando está bien. Los números de las fracciones pueden variar 1%, así que 18 y 18.02 g funcionan.';
$string['top'] = 'arriba';
$string['unit_atoms'] = 'átomos';
$string['unit_formulaunits'] = 'unidades fórmula';
$string['unit_ions'] = 'iones';
$string['unit_molecules'] = 'moléculas';
$string['unit_particles'] = 'partículas';
$string['unitlabel'] = 'Fracción {$a->n}, {$a->part}: unidad';
