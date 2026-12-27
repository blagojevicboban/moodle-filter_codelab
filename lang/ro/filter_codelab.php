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
 * Strings for component 'filter_codelab', language 'ro'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Clasă';
$string['classworkall'] = 'Toate';
$string['classworkanon'] = 'Ascunde numele';
$string['classworkclose'] = 'Închide';
$string['classworkcount'] = 'Copiile elevilor: {$a}';
$string['classworkdiff'] = 'Arată modificările';
$string['classworkempty'] = 'Niciun elev nu a modificat încă acest exemplu.';
$string['classworkerror'] = 'eroare';
$string['classworkfilter'] = 'Afișează copiile';
$string['classworkfull'] = 'Afișează mărit';
$string['classworkhand'] = 'cere ajutor';
$string['classworkhanddone'] = 'Gata';
$string['classworkhands'] = 'Cer ajutor: {$a}';
$string['classworkhint'] = 'Indiciu scurt pentru student';
$string['classworkhintsend'] = 'Trimite';
$string['classworknone'] = 'Nicio copie nu are această stare.';
$string['classworknotrun'] = 'nerulat';
$string['classworknotstarted'] = 'neînceput';
$string['classworkok'] = 'rulează';
$string['classworkrefresh'] = 'Reîmprospătează';
$string['classworkstudent'] = 'Elevul {$a}';
$string['classworkuse'] = 'Deschide în editorul meu';
$string['codelab:answerhelp'] = 'Răspunde studenților care cer ajutor la un exemplu';
$string['codelab:broadcast'] = 'Transmite un exemplu în direct pentru ca studenții să-l urmărească';
$string['codelab:sharework'] = 'Trimite propria copie a unui exemplu profesorului (vizualizare clasă)';
$string['codelab:viewclasswork'] = 'Vezi copiile unui exemplu modificate de elevi (vizualizare clasă)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Răspuns de la {$a}:';
$string['helpask'] = 'Cere ajutor';
$string['helpdismiss'] = 'Am înțeles';
$string['helpdone'] = 'Profesorul a marcat cererea ca rezolvată.';
$string['helplower'] = 'Lasă mâna jos';
$string['helpwaiting'] = 'Ați cerut ajutor. Profesorul vede codul dumneavoastră; răspunsul va apărea aici.';
$string['keepdays'] = 'Păstrează copiile timp de (zile)';
$string['keepdays_desc'] = 'Copiile exemplelor salvate de elevi pentru vizualizarea clasei sunt șterse dacă nu au fost modificate timp de acest număr de zile (o sarcină programată, o dată pe zi). Valoarea 0 le păstrează permanent.';
$string['livebadge'] = 'În direct';
$string['livebroadcast'] = 'Transmite în direct';
$string['livebroadcaststop'] = 'Oprește transmisia';
$string['liveended'] = 'Transmisia s-a încheiat.';
$string['livefollow'] = 'Urmărește profesorul';
$string['livefollowers'] = 'urmăresc aproximativ {$a}';
$string['livefollowing'] = 'Urmăriți: {$a}. Editorul arată codul și pașii profesorului.';
$string['liveoffer'] = '{$a} arată acest exemplu în direct.';
$string['livereconnecting'] = 'Reconectare…';
$string['livestop'] = 'Nu mai urmări';
$string['livetakecopy'] = 'Ia o copie';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'Filtrul CodeLab păstrează pe server doar copiile pentru vizualizarea clasei (mai jos); copia editată de elev rămâne și în browser.';
$string['privacy:metadata:help'] = 'Studenții care cer ajutor la un exemplu și răspunsul scurt al profesorului. Se șterge când studentul închide răspunsul, cel târziu după 14 zile fără modificări.';
$string['privacy:metadata:help:reply'] = 'Indiciul profesorului';
$string['privacy:metadata:help:timeraised'] = 'Când a cerut studentul ajutor';
$string['privacy:metadata:live'] = 'Codul profesorului în timpul unei transmisii în direct; șters la final sau după două ore.';
$string['privacy:metadata:live:code'] = 'Codul profesorului';
$string['privacy:metadata:live:contextid'] = 'Pagina cu exemplul';
$string['privacy:metadata:live:timemodified'] = 'Ultima modificare';
$string['privacy:metadata:live:userid'] = 'Profesorul';
$string['privacy:metadata:work'] = 'Ultima copie a unui exemplu modificată de fiecare elev, astfel încât profesorul să poată urmări munca clasei în timp real.';
$string['privacy:metadata:work:code'] = 'Programul elevului.';
$string['privacy:metadata:work:contextid'] = 'Pagina cu exemplul.';
$string['privacy:metadata:work:status'] = 'Dacă ultima rulare a copiei s-a încheiat cu succes.';
$string['privacy:metadata:work:timemodified'] = 'Când a fost salvată copia.';
$string['privacy:metadata:work:userid'] = 'Elevul.';
$string['privacy:path'] = 'Exemple CodeLab';
$string['privacy:pathhelp'] = 'Cereri de ajutor';
$string['privacy:pathlive'] = 'Transmisii în direct';
$string['taskcleanupwork'] = 'Șterge copiile vechi ale exemplelor CodeLab';
