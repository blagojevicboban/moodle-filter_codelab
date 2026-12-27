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
 * Strings for component 'filter_codelab', language 'ar'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'الصف';
$string['classworkall'] = 'الكل';
$string['classworkanon'] = 'إخفاء الأسماء';
$string['classworkclose'] = 'إغلاق';
$string['classworkcount'] = 'نسخ الطلاب: {$a}';
$string['classworkdiff'] = 'عرض التغييرات';
$string['classworkempty'] = 'لم يقم أي طالب بتعديل هذا المثال بعد.';
$string['classworkerror'] = 'خطأ';
$string['classworkfilter'] = 'عرض النسخ';
$string['classworkfull'] = 'عرض بحجم كبير';
$string['classworkhand'] = 'يطلب المساعدة';
$string['classworkhanddone'] = 'تم';
$string['classworkhands'] = 'يطلبون المساعدة: {$a}';
$string['classworkhint'] = 'تلميح قصير للطالب';
$string['classworkhintsend'] = 'إرسال';
$string['classworknone'] = 'لا توجد نسخة بهذه الحالة.';
$string['classworknotrun'] = 'لم يُشغَّل';
$string['classworknotstarted'] = 'لم يبدأ';
$string['classworkok'] = 'يعمل';
$string['classworkrefresh'] = 'تحديث';
$string['classworkstudent'] = 'الطالب {$a}';
$string['classworkuse'] = 'فتح في محرّري';
$string['codelab:answerhelp'] = 'الرد على الطلاب الذين يطلبون المساعدة في مثال';
$string['codelab:broadcast'] = 'بث مثال مباشرة ليتابعه الطلاب';
$string['codelab:sharework'] = 'إرسال نسخة الطالب من المثال إلى المعلم (عرض الصف)';
$string['codelab:viewclasswork'] = 'عرض نسخ المثال التي عدّلها الطلاب (عرض الصف)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'إجابة من {$a}:';
$string['helpask'] = 'طلب المساعدة';
$string['helpdismiss'] = 'فهمت';
$string['helpdone'] = 'وضع المعلم علامة على طلبك بأنه منتهٍ.';
$string['helplower'] = 'خفض اليد';
$string['helpwaiting'] = 'لقد طلبت المساعدة. يرى المعلم شيفرتك؛ ستظهر الإجابة هنا.';
$string['keepdays'] = 'الاحتفاظ بالنسخ لمدة (بالأيام)';
$string['keepdays_desc'] = 'تُحذف نسخ الأمثلة التي حفظها الطلاب لعرض الصف عندما لا تتغير طوال هذا العدد من الأيام (مهمة مجدولة، مرة واحدة يومياً). القيمة 0 تعني الاحتفاظ بها دائماً.';
$string['livebadge'] = 'مباشر';
$string['livebroadcast'] = 'بث مباشر';
$string['livebroadcaststop'] = 'إيقاف البث';
$string['liveended'] = 'انتهى البث.';
$string['livefollow'] = 'متابعة المعلم';
$string['livefollowers'] = 'يتابع نحو {$a}';
$string['livefollowing'] = 'تتابع {$a}: يعرض المحرر شيفرة المعلم وخطواته.';
$string['liveoffer'] = '{$a} يعرض هذا المثال مباشرة.';
$string['livereconnecting'] = 'جارٍ إعادة الاتصال…';
$string['livestop'] = 'إيقاف المتابعة';
$string['livetakecopy'] = 'أخذ نسخة';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'يحتفظ مرشّح CodeLab على الخادم بالنسخ المخصّصة لعرض الصف فقط (أدناه)؛ كما تبقى النسخة التي عدّلها الطالب محفوظة في المتصفح.';
$string['privacy:metadata:help'] = 'الطلاب الذين يطلبون المساعدة في مثال وإجابة المعلم القصيرة. تُحذف عندما يغلق الطالب الإجابة، أو بعد 14 يومًا دون تغيير على الأكثر.';
$string['privacy:metadata:help:reply'] = 'تلميح المعلم';
$string['privacy:metadata:help:timeraised'] = 'متى طلب الطالب المساعدة';
$string['privacy:metadata:live'] = 'شيفرة المعلم أثناء البث المباشر؛ تُحذف عند انتهائه أو بعد ساعتين.';
$string['privacy:metadata:live:code'] = 'شيفرة المعلم';
$string['privacy:metadata:live:contextid'] = 'الصفحة التي فيها المثال';
$string['privacy:metadata:live:timemodified'] = 'آخر تغيير';
$string['privacy:metadata:live:userid'] = 'المعلم';
$string['privacy:metadata:work'] = 'آخر نسخة من المثال عدّلها كل طالب، ليتمكّن المعلم من متابعة عمل الصف أثناء تنفيذه.';
$string['privacy:metadata:work:code'] = 'برنامج الطالب.';
$string['privacy:metadata:work:contextid'] = 'الصفحة التي تحتوي على المثال.';
$string['privacy:metadata:work:status'] = 'ما إذا كان آخر تشغيل للنسخة قد انتهى بنجاح.';
$string['privacy:metadata:work:timemodified'] = 'وقت حفظ النسخة.';
$string['privacy:metadata:work:userid'] = 'الطالب.';
$string['privacy:path'] = 'أمثلة CodeLab';
$string['privacy:pathhelp'] = 'طلبات المساعدة';
$string['privacy:pathlive'] = 'البث المباشر';
$string['taskcleanupwork'] = 'حذف النسخ القديمة من أمثلة CodeLab';
