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
 * Strings for component 'filter_codelab', language 'ja'.
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'クラス';
$string['classworkall'] = 'すべて';
$string['classworkanon'] = '名前を隠す';
$string['classworkclose'] = '閉じる';
$string['classworkcount'] = '学生のコピー: {$a}';
$string['classworkdiff'] = '変更点を表示';
$string['classworkempty'] = 'このサンプルを変更した学生はまだいません。';
$string['classworkerror'] = 'エラー';
$string['classworkfilter'] = 'コピーを表示';
$string['classworkfull'] = '拡大表示';
$string['classworkhand'] = '助けを求めています';
$string['classworkhanddone'] = '完了';
$string['classworkhands'] = '助けを求めている学生: {$a}';
$string['classworkhint'] = '学生への短いヒント';
$string['classworkhintsend'] = '送信';
$string['classworknone'] = 'この状態のコピーはありません。';
$string['classworknotrun'] = '未実行';
$string['classworknotstarted'] = '未着手';
$string['classworkok'] = '実行成功';
$string['classworkrefresh'] = '更新';
$string['classworkstudent'] = '生徒 {$a}';
$string['classworkuse'] = '自分のエディタで開く';
$string['codelab:answerhelp'] = '例について助けを求める学生に回答する';
$string['codelab:broadcast'] = '学生が追えるように例をライブ配信する';
$string['codelab:sharework'] = 'サンプルの自分のコピーを教師に送信する（クラスビュー）';
$string['codelab:viewclasswork'] = '学生が変更したサンプルのコピーを閲覧する（クラスビュー）';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = '{$a} からの回答:';
$string['helpask'] = '助けを求める';
$string['helpdismiss'] = '了解';
$string['helpdone'] = '教師が依頼を対応済みにしました。';
$string['helplower'] = '手を下ろす';
$string['helpwaiting'] = '助けを求めました。教師にはあなたのコードが見えています。回答はここに表示されます。';
$string['keepdays'] = 'コピーの保存期間（日数）';
$string['keepdays_desc'] = 'クラスビュー用に学生が保存したサンプルのコピーは、この日数のあいだ変更がないと削除されます（1日1回のスケジュールタスクで実行）。0を指定すると無期限に保存されます。';
$string['livebadge'] = 'ライブ';
$string['livebroadcast'] = 'ライブ配信';
$string['livebroadcaststop'] = '配信を停止';
$string['liveended'] = '配信は終了しました。';
$string['livefollow'] = '教師をフォロー';
$string['livefollowers'] = '約 {$a} 人がフォロー中';
$string['livefollowing'] = '{$a} をフォロー中: エディターに教師のコードとステップが表示されます。';
$string['liveoffer'] = '{$a} がこの例をライブで表示しています。';
$string['livereconnecting'] = '再接続しています…';
$string['livestop'] = 'フォローをやめる';
$string['livetakecopy'] = 'コピーを取る';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'CodeLabフィルタがサーバーに保存するのはクラスビュー用のコピーのみです（下記参照）。学生が編集したコピーはブラウザ内にも保持されます。';
$string['privacy:metadata:help'] = '例について助けを求める学生と、教師の短い回答。学生が回答を閉じたとき、または変更がないまま14日後に削除されます。';
$string['privacy:metadata:help:reply'] = '教師のヒント';
$string['privacy:metadata:help:timeraised'] = '学生が助けを求めた日時';
$string['privacy:metadata:live'] = 'ライブ配信中の教師のコード。配信終了時または 2 時間後に削除されます。';
$string['privacy:metadata:live:code'] = '教師のコード';
$string['privacy:metadata:live:contextid'] = '例のあるページ';
$string['privacy:metadata:live:timemodified'] = '最後の変更';
$string['privacy:metadata:live:userid'] = '教師';
$string['privacy:metadata:work'] = '授業中に教師がクラスの作業状況を確認できるよう、各学生が変更したサンプルの最新のコピーを保存します。';
$string['privacy:metadata:work:code'] = '学生のプログラム。';
$string['privacy:metadata:work:contextid'] = 'サンプルがあるページ。';
$string['privacy:metadata:work:status'] = 'コピーの最後の実行が正常に終了したかどうか。';
$string['privacy:metadata:work:timemodified'] = 'コピーが保存された日時。';
$string['privacy:metadata:work:userid'] = '学生。';
$string['privacy:path'] = 'CodeLabサンプル';
$string['privacy:pathhelp'] = '助けの依頼';
$string['privacy:pathlive'] = 'ライブ配信';
$string['taskcleanupwork'] = '古いCodeLabサンプルのコピーを削除';
