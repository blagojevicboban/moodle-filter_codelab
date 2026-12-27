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
 * Strings for component 'filter_codelab', language 'mk' (Macedonian).
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Одделение';
$string['classworkall'] = 'Сите';
$string['classworkanon'] = 'Скриј ги имињата';
$string['classworkclose'] = 'Затвори';
$string['classworkcount'] = 'Копии на учениците: {$a}';
$string['classworkdiff'] = 'Прикажи промени';
$string['classworkempty'] = 'Ниеден ученик сè уште не го променил овој пример.';
$string['classworkerror'] = 'грешка';
$string['classworkfilter'] = 'Прикажи копии';
$string['classworkfull'] = 'Прикажи големо';
$string['classworkhand'] = 'бара помош';
$string['classworkhanddone'] = 'Готово';
$string['classworkhands'] = 'Бараат помош: {$a}';
$string['classworkhint'] = 'Краток совет за ученикот';
$string['classworkhintsend'] = 'Испрати';
$string['classworknone'] = 'Ниедна копија нема ваква состојба.';
$string['classworknotrun'] = 'не е извршено';
$string['classworknotstarted'] = 'не започнал';
$string['classworkok'] = 'работи';
$string['classworkrefresh'] = 'Освежи';
$string['classworkstudent'] = 'Ученик {$a}';
$string['classworkuse'] = 'Отвори во мојот уредувач';
$string['codelab:answerhelp'] = 'Одговарање на ученици кои бараат помош за пример';
$string['codelab:broadcast'] = 'Пренесување пример во живо за учениците да го следат';
$string['codelab:sharework'] = 'Праќање на сопствената копија од пример до наставникот (приказ на одделението)';
$string['codelab:viewclasswork'] = 'Гледање на копиите од пример што ги промениле учениците (приказ на одделението)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Одговор ({$a}):';
$string['helpask'] = 'Побарај помош';
$string['helpdismiss'] = 'Во ред';
$string['helpdone'] = 'Наставникот означи дека помошта е завршена.';
$string['helplower'] = 'Спушти рака';
$string['helpwaiting'] = 'Побаравте помош. Наставникот го гледа вашиот код; одговорот ќе се појави тука.';
$string['keepdays'] = 'Чувај ги копиите (денови)';
$string['keepdays_desc'] = 'Копиите од примерите што учениците ги зачувале за приказот на одделението се бришат кога не се промениле толку денови (закажана задача, еднаш дневно). 0 ги чува засекогаш.';
$string['livebadge'] = 'Во живо';
$string['livebroadcast'] = 'Пренесувај во живо';
$string['livebroadcaststop'] = 'Запри го преносот';
$string['liveended'] = 'Преносот заврши.';
$string['livefollow'] = 'Следи го наставникот';
$string['livefollowers'] = 'следат околу {$a}';
$string['livefollowing'] = 'Следите: {$a}. Уредувачот го прикажува кодот и чекорите на наставникот.';
$string['liveoffer'] = '{$a} го прикажува овој пример во живо.';
$string['livereconnecting'] = 'Повторно поврзување…';
$string['livestop'] = 'Престани да следиш';
$string['livetakecopy'] = 'Земи копија';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'CodeLab филтерот на серверот ги чува само копиите за приказот на одделението (подолу); уредената копија на ученикот останува и во прелистувачот.';
$string['privacy:metadata:help'] = 'Учениците кои бараат помош за пример и краткиот одговор на наставникот. Се брише кога ученикот ќе го затвори одговорот, најдоцна по 14 дена без промена.';
$string['privacy:metadata:help:reply'] = 'Советот на наставникот';
$string['privacy:metadata:help:timeraised'] = 'Кога ученикот побарал помош';
$string['privacy:metadata:live'] = 'Кодот на наставникот за време на пренос во живо; се брише на крајот или два часа подоцна.';
$string['privacy:metadata:live:code'] = 'Кодот на наставникот';
$string['privacy:metadata:live:contextid'] = 'Страницата со примерот';
$string['privacy:metadata:live:timemodified'] = 'Последната промена';
$string['privacy:metadata:live:userid'] = 'Наставникот';
$string['privacy:metadata:work'] = 'Последната копија од пример што ја променил секој ученик, за наставникот да може да ја гледа работата на одделението додека трае.';
$string['privacy:metadata:work:code'] = 'Програмата на ученикот.';
$string['privacy:metadata:work:contextid'] = 'Страницата со примерот.';
$string['privacy:metadata:work:status'] = 'Дали последното извршување на копијата завршило добро.';
$string['privacy:metadata:work:timemodified'] = 'Кога е зачувана копијата.';
$string['privacy:metadata:work:userid'] = 'Ученикот.';
$string['privacy:path'] = 'CodeLab примери';
$string['privacy:pathhelp'] = 'Барања за помош';
$string['privacy:pathlive'] = 'Преноси во живо';
$string['taskcleanupwork'] = 'Бришење стари копии од CodeLab примери';
