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
 * Strings for component 'filter_codelab', language 'tr'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Sınıf';
$string['classworkall'] = 'Tümü';
$string['classworkanon'] = 'Adları gizle';
$string['classworkclose'] = 'Kapat';
$string['classworkcount'] = 'Öğrenci kopyaları: {$a}';
$string['classworkdiff'] = 'Değişiklikleri göster';
$string['classworkempty'] = 'Henüz hiçbir öğrenci bu örneği değiştirmedi.';
$string['classworkerror'] = 'hata';
$string['classworkfilter'] = 'Kopyaları göster';
$string['classworkfull'] = 'Büyük göster';
$string['classworkhand'] = 'yardım istiyor';
$string['classworkhanddone'] = 'Tamam';
$string['classworkhands'] = 'Yardım isteyenler: {$a}';
$string['classworkhint'] = 'Öğrenci için kısa ipucu';
$string['classworkhintsend'] = 'Gönder';
$string['classworknone'] = 'Bu durumda kopya yok.';
$string['classworknotrun'] = 'çalıştırılmadı';
$string['classworknotstarted'] = 'başlamadı';
$string['classworkok'] = 'çalışıyor';
$string['classworkrefresh'] = 'Yenile';
$string['classworkstudent'] = 'Öğrenci {$a}';
$string['classworkuse'] = 'Düzenleyicimde aç';
$string['codelab:answerhelp'] = 'Bir örnekte yardım isteyen öğrencilere yanıt verme';
$string['codelab:broadcast'] = 'Öğrencilerin izlemesi için bir örneği canlı yayınla';
$string['codelab:sharework'] = 'Bir örneğin kendi kopyasını öğretmene gönder (sınıf görünümü)';
$string['codelab:viewclasswork'] = 'Öğrencilerin değiştirdiği örnek kopyalarını gör (sınıf görünümü)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = '{$a} yanıtladı:';
$string['helpask'] = 'Yardım iste';
$string['helpdismiss'] = 'Anladım';
$string['helpdone'] = 'Öğretmen isteğinizi tamamlandı olarak işaretledi.';
$string['helplower'] = 'Eli indir';
$string['helpwaiting'] = 'Yardım istediniz. Öğretmen kodunuzu görüyor; yanıt burada görünecek.';
$string['keepdays'] = 'Kopyaları saklama süresi (gün)';
$string['keepdays_desc'] = 'Öğrencilerin sınıf görünümü için kaydettiği örnek kopyaları bu kadar gün boyunca değişmezse silinir (günde bir kez çalışan zamanlanmış görev). 0 kalıcı olarak saklar.';
$string['livebadge'] = 'Canlı';
$string['livebroadcast'] = 'Canlı yayınla';
$string['livebroadcaststop'] = 'Yayını durdur';
$string['liveended'] = 'Yayın sona erdi.';
$string['livefollow'] = 'Öğretmeni izle';
$string['livefollowers'] = 'yaklaşık {$a} izliyor';
$string['livefollowing'] = '{$a} izleniyor: düzenleyici öğretmenin kodunu ve adımlarını gösteriyor.';
$string['liveoffer'] = '{$a} bu örneği canlı gösteriyor.';
$string['livereconnecting'] = 'Yeniden bağlanıyor…';
$string['livestop'] = 'İzlemeyi bırak';
$string['livetakecopy'] = 'Kopya al';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'CodeLab filtresi sunucuda yalnızca sınıf görünümü için kopyaları (aşağıda) saklar; öğrencinin düzenlediği kopya tarayıcıda da kalır.';
$string['privacy:metadata:help'] = 'Bir örnekte yardım isteyen öğrenciler ve öğretmenin kısa yanıtı. Öğrenci yanıtı kapatınca, en geç değişiklik olmadan 14 gün sonra silinir.';
$string['privacy:metadata:help:reply'] = 'Öğretmenin ipucu';
$string['privacy:metadata:help:timeraised'] = 'Öğrencinin yardım istediği zaman';
$string['privacy:metadata:live'] = 'Canlı yayın sırasında öğretmenin kodu; yayın bitince veya iki saat sonra silinir.';
$string['privacy:metadata:live:code'] = 'Öğretmenin kodu';
$string['privacy:metadata:live:contextid'] = 'Örneğin sayfası';
$string['privacy:metadata:live:timemodified'] = 'Son değişiklik';
$string['privacy:metadata:live:userid'] = 'Öğretmen';
$string['privacy:metadata:work'] = 'Öğretmenin sınıfın çalışmasını yapılırken görebilmesi için her öğrencinin bir örnekte değiştirdiği son kopya.';
$string['privacy:metadata:work:code'] = 'Öğrencinin programı.';
$string['privacy:metadata:work:contextid'] = 'Örneğin bulunduğu sayfa.';
$string['privacy:metadata:work:status'] = 'Kopyanın son çalıştırmasının sorunsuz bitip bitmediği.';
$string['privacy:metadata:work:timemodified'] = 'Kopyanın kaydedildiği zaman.';
$string['privacy:metadata:work:userid'] = 'Öğrenci.';
$string['privacy:path'] = 'CodeLab örnekleri';
$string['privacy:pathhelp'] = 'Yardım istekleri';
$string['privacy:pathlive'] = 'Canlı yayınlar';
$string['taskcleanupwork'] = 'Eski CodeLab örnek kopyalarını sil';
