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
 * Strings for component 'filter_codelab', language 'ru'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Класс';
$string['classworkall'] = 'Все';
$string['classworkanon'] = 'Скрыть имена';
$string['classworkclose'] = 'Закрыть';
$string['classworkcount'] = 'Копий учеников: {$a}';
$string['classworkdiff'] = 'Показать изменения';
$string['classworkempty'] = 'Ни один ученик ещё не изменял этот пример.';
$string['classworkerror'] = 'ошибка';
$string['classworkfilter'] = 'Показать копии';
$string['classworkfull'] = 'Развернуть';
$string['classworkhand'] = 'просит помощи';
$string['classworkhanddone'] = 'Готово';
$string['classworkhands'] = 'Просят помощи: {$a}';
$string['classworkhint'] = 'Короткая подсказка студенту';
$string['classworkhintsend'] = 'Отправить';
$string['classworknone'] = 'Нет копий с таким статусом.';
$string['classworknotrun'] = 'не запускалось';
$string['classworknotstarted'] = 'не начато';
$string['classworkok'] = 'работает';
$string['classworkrefresh'] = 'Обновить';
$string['classworkstudent'] = 'Ученик {$a}';
$string['classworkuse'] = 'Открыть в моём редакторе';
$string['codelab:answerhelp'] = 'Отвечать студентам, которые просят помощи с примером';
$string['codelab:broadcast'] = 'Транслировать пример в прямом эфире, чтобы студенты следили';
$string['codelab:sharework'] = 'Отправлять свою копию примера преподавателю (просмотр класса)';
$string['codelab:viewclasswork'] = 'Просматривать изменённые учениками копии примера (просмотр класса)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Ответ ({$a}):';
$string['helpask'] = 'Попросить помощи';
$string['helpdismiss'] = 'Понятно';
$string['helpdone'] = 'Преподаватель отметил запрос как выполненный.';
$string['helplower'] = 'Опустить руку';
$string['helpwaiting'] = 'Вы попросили помощи. Преподаватель видит ваш код; ответ появится здесь.';
$string['keepdays'] = 'Хранить копии (дней)';
$string['keepdays_desc'] = 'Копии примеров, сохранённые учениками для просмотра класса, удаляются, если не изменялись указанное число дней (запланированная задача, раз в сутки). Значение 0 хранит их бессрочно.';
$string['livebadge'] = 'В эфире';
$string['livebroadcast'] = 'Трансляция';
$string['livebroadcaststop'] = 'Остановить трансляцию';
$string['liveended'] = 'Трансляция закончилась.';
$string['livefollow'] = 'Следить за преподавателем';
$string['livefollowers'] = 'следят примерно {$a}';
$string['livefollowing'] = 'Вы следите: {$a}. Редактор показывает код и шаги преподавателя.';
$string['liveoffer'] = '{$a} показывает этот пример в прямом эфире.';
$string['livereconnecting'] = 'Повторное подключение…';
$string['livestop'] = 'Перестать следить';
$string['livetakecopy'] = 'Взять копию';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'Фильтр CodeLab хранит на сервере только копии для просмотра класса (ниже); отредактированная копия ученика также сохраняется в браузере.';
$string['privacy:metadata:help'] = 'Студенты, которые просят помощи с примером, и короткий ответ преподавателя. Удаляется, когда студент закрывает ответ, не позднее чем через 14 дней без изменений.';
$string['privacy:metadata:help:reply'] = 'Подсказка преподавателя';
$string['privacy:metadata:help:timeraised'] = 'Когда студент попросил помощи';
$string['privacy:metadata:live'] = 'Код преподавателя во время трансляции; удаляется по её окончании или через два часа.';
$string['privacy:metadata:live:code'] = 'Код преподавателя';
$string['privacy:metadata:live:contextid'] = 'Страница с примером';
$string['privacy:metadata:live:timemodified'] = 'Последнее изменение';
$string['privacy:metadata:live:userid'] = 'Преподаватель';
$string['privacy:metadata:work'] = 'Последняя копия примера, изменённая каждым учеником, чтобы преподаватель мог видеть работу класса в реальном времени.';
$string['privacy:metadata:work:code'] = 'Программа ученика.';
$string['privacy:metadata:work:contextid'] = 'Страница с примером.';
$string['privacy:metadata:work:status'] = 'Завершился ли последний запуск копии успешно.';
$string['privacy:metadata:work:timemodified'] = 'Время сохранения копии.';
$string['privacy:metadata:work:userid'] = 'Ученик.';
$string['privacy:path'] = 'Примеры CodeLab';
$string['privacy:pathhelp'] = 'Запросы о помощи';
$string['privacy:pathlive'] = 'Трансляции';
$string['taskcleanupwork'] = 'Удаление старых копий примеров CodeLab';
