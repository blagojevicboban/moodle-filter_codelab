<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'filter_codelab', language 'es' (Spanish).
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Clase';
$string['classworkall'] = 'Todas';
$string['classworkanon'] = 'Ocultar nombres';
$string['classworkclose'] = 'Cerrar';
$string['classworkcount'] = 'Copias de los estudiantes: {$a}';
$string['classworkdiff'] = 'Mostrar cambios';
$string['classworkempty'] = 'Ningún estudiante ha cambiado todavía este ejemplo.';
$string['classworkerror'] = 'error';
$string['classworkfilter'] = 'Mostrar copias';
$string['classworkfull'] = 'Mostrar en grande';
$string['classworkhand'] = 'pide ayuda';
$string['classworkhanddone'] = 'Hecho';
$string['classworkhands'] = 'Piden ayuda: {$a}';
$string['classworkhint'] = 'Pista breve para el estudiante';
$string['classworkhintsend'] = 'Enviar';
$string['classworknone'] = 'Ninguna copia tiene este estado.';
$string['classworknotrun'] = 'sin ejecutar';
$string['classworknotstarted'] = 'sin empezar';
$string['classworkok'] = 'funciona';
$string['classworkrefresh'] = 'Actualizar';
$string['classworkstudent'] = 'Estudiante {$a}';
$string['classworkuse'] = 'Abrir en mi editor';
$string['codelab:answerhelp'] = 'Responder a los estudiantes que piden ayuda con un ejemplo';
$string['codelab:broadcast'] = 'Transmitir un ejemplo en directo para que los estudiantes lo sigan';
$string['codelab:sharework'] = 'Enviar la propia copia de un ejemplo al profesor (vista de la clase)';
$string['codelab:viewclasswork'] = 'Ver las copias de un ejemplo que cambiaron los estudiantes (vista de la clase)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Respuesta de {$a}:';
$string['helpask'] = 'Pedir ayuda';
$string['helpdismiss'] = 'Entendido';
$string['helpdone'] = 'El profesor ha marcado su petición como atendida.';
$string['helplower'] = 'Bajar la mano';
$string['helpwaiting'] = 'Ha pedido ayuda. El profesor ve su código; la respuesta aparecerá aquí.';
$string['keepdays'] = 'Conservar las copias (días)';
$string['keepdays_desc'] = 'Las copias de los ejemplos que los estudiantes guardaron para la vista de la clase se borran cuando no han cambiado durante este número de días (una tarea programada, una vez al día). 0 las conserva para siempre.';
$string['livebadge'] = 'En directo';
$string['livebroadcast'] = 'Transmitir en directo';
$string['livebroadcaststop'] = 'Detener la transmisión';
$string['liveended'] = 'La transmisión terminó.';
$string['livefollow'] = 'Seguir al profesor';
$string['livefollowers'] = 'unos {$a} siguiendo';
$string['livefollowing'] = 'Siguiendo a {$a}: el editor muestra el código y los pasos del profesor.';
$string['liveoffer'] = '{$a} está mostrando este ejemplo en directo.';
$string['livereconnecting'] = 'Reconectando…';
$string['livestop'] = 'Dejar de seguir';
$string['livetakecopy'] = 'Tomar una copia';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'El filtro CodeLab guarda en el servidor solo las copias para la vista de la clase (abajo); la copia editada de un estudiante también queda en el navegador.';
$string['privacy:metadata:help'] = 'Los estudiantes que piden ayuda con un ejemplo y la respuesta breve del profesor. Se elimina cuando el estudiante cierra la respuesta, a más tardar tras 14 días sin cambios.';
$string['privacy:metadata:help:reply'] = 'La pista del profesor';
$string['privacy:metadata:help:timeraised'] = 'Cuándo pidió ayuda el estudiante';
$string['privacy:metadata:live'] = 'El código del profesor durante una transmisión en directo; se borra al terminar o dos horas después.';
$string['privacy:metadata:live:code'] = 'El código del profesor';
$string['privacy:metadata:live:contextid'] = 'La página del ejemplo';
$string['privacy:metadata:live:timemodified'] = 'El último cambio';
$string['privacy:metadata:live:userid'] = 'El profesor';
$string['privacy:metadata:work'] = 'La última copia de un ejemplo que cambió cada estudiante, para que el profesor pueda ver el trabajo de la clase mientras se hace.';
$string['privacy:metadata:work:code'] = 'El programa del estudiante.';
$string['privacy:metadata:work:contextid'] = 'La página con el ejemplo.';
$string['privacy:metadata:work:status'] = 'Si la última ejecución de la copia terminó bien.';
$string['privacy:metadata:work:timemodified'] = 'Cuándo se guardó la copia.';
$string['privacy:metadata:work:userid'] = 'El estudiante.';
$string['privacy:path'] = 'Ejemplos de CodeLab';
$string['privacy:pathhelp'] = 'Peticiones de ayuda';
$string['privacy:pathlive'] = 'Transmisiones en directo';
$string['taskcleanupwork'] = 'Borrar las copias antiguas de los ejemplos de CodeLab';
