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
 * Strings for component 'filter_codelab', language 'uk'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Клас';
$string['classworkall'] = 'Усі';
$string['classworkanon'] = 'Сховати імена';
$string['classworkclose'] = 'Закрити';
$string['classworkcount'] = 'Копії учнів: {$a}';
$string['classworkdiff'] = 'Показати зміни';
$string['classworkempty'] = 'Ще жоден учень не змінював цей приклад.';
$string['classworkerror'] = 'помилка';
$string['classworkfilter'] = 'Показати копії';
$string['classworkfull'] = 'Показати великим';
$string['classworkhand'] = 'просить допомоги';
$string['classworkhanddone'] = 'Готово';
$string['classworkhands'] = 'Просять допомоги: {$a}';
$string['classworkhint'] = 'Коротка підказка студенту';
$string['classworkhintsend'] = 'Надіслати';
$string['classworknone'] = 'Немає копій із таким статусом.';
$string['classworknotrun'] = 'не запускалося';
$string['classworknotstarted'] = 'не розпочато';
$string['classworkok'] = 'працює';
$string['classworkrefresh'] = 'Оновити';
$string['classworkstudent'] = 'Учень {$a}';
$string['classworkuse'] = 'Відкрити в моєму редакторі';
$string['codelab:answerhelp'] = 'Відповідати студентам, які просять допомоги з прикладом';
$string['codelab:broadcast'] = 'Транслювати приклад наживо, щоб студенти стежили';
$string['codelab:sharework'] = 'Надсилати власну копію прикладу викладачу (перегляд класу)';
$string['codelab:viewclasswork'] = 'Переглядати копії прикладу, змінені учнями (перегляд класу)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Відповідь ({$a}):';
$string['helpask'] = 'Попросити допомоги';
$string['helpdismiss'] = 'Зрозуміло';
$string['helpdone'] = 'Викладач позначив запит як виконаний.';
$string['helplower'] = 'Опустити руку';
$string['helpwaiting'] = 'Ви попросили допомоги. Викладач бачить ваш код; відповідь з’явиться тут.';
$string['keepdays'] = 'Зберігати копії (днів)';
$string['keepdays_desc'] = 'Копії прикладів, які учні зберегли для перегляду класу, видаляються, якщо вони не змінювалися протягом зазначеної кількості днів (заплановане завдання раз на день). 0 — зберігати безстроково.';
$string['livebadge'] = 'Наживо';
$string['livebroadcast'] = 'Трансляція';
$string['livebroadcaststop'] = 'Зупинити трансляцію';
$string['liveended'] = 'Трансляція закінчилася.';
$string['livefollow'] = 'Стежити за викладачем';
$string['livefollowers'] = 'стежать приблизно {$a}';
$string['livefollowing'] = 'Ви стежите: {$a}. Редактор показує код і кроки викладача.';
$string['liveoffer'] = '{$a} показує цей приклад наживо.';
$string['livereconnecting'] = 'Повторне підключення…';
$string['livestop'] = 'Припинити стежити';
$string['livetakecopy'] = 'Взяти копію';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'Фільтр CodeLab зберігає на сервері лише копії для перегляду класу (див. нижче); відредагована копія учня також зберігається в його браузері.';
$string['privacy:metadata:help'] = 'Студенти, які просять допомоги з прикладом, і коротка відповідь викладача. Видаляється, коли студент закриває відповідь, щонайпізніше через 14 днів без змін.';
$string['privacy:metadata:help:reply'] = 'Підказка викладача';
$string['privacy:metadata:help:timeraised'] = 'Коли студент попросив допомоги';
$string['privacy:metadata:live'] = 'Код викладача під час трансляції; видаляється після її завершення або через дві години.';
$string['privacy:metadata:live:code'] = 'Код викладача';
$string['privacy:metadata:live:contextid'] = 'Сторінка з прикладом';
$string['privacy:metadata:live:timemodified'] = 'Остання зміна';
$string['privacy:metadata:live:userid'] = 'Викладач';
$string['privacy:metadata:work'] = 'Остання копія прикладу, змінена кожним учнем, щоб викладач міг бачити роботу класу під час заняття.';
$string['privacy:metadata:work:code'] = 'Програма учня.';
$string['privacy:metadata:work:contextid'] = 'Сторінка з прикладом.';
$string['privacy:metadata:work:status'] = 'Чи завершився останній запуск копії успішно.';
$string['privacy:metadata:work:timemodified'] = 'Коли копію було збережено.';
$string['privacy:metadata:work:userid'] = 'Учень.';
$string['privacy:path'] = 'Приклади CodeLab';
$string['privacy:pathhelp'] = 'Запити про допомогу';
$string['privacy:pathlive'] = 'Трансляції';
$string['taskcleanupwork'] = 'Видалити старі копії прикладів CodeLab';
