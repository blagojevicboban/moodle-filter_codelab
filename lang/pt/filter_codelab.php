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
 * Strings for component 'filter_codelab', language 'pt' (Portuguese).
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Turma';
$string['classworkall'] = 'Todas';
$string['classworkanon'] = 'Ocultar nomes';
$string['classworkclose'] = 'Fechar';
$string['classworkcount'] = 'Cópias dos alunos: {$a}';
$string['classworkdiff'] = 'Mostrar alterações';
$string['classworkempty'] = 'Nenhum aluno alterou ainda este exemplo.';
$string['classworkerror'] = 'erro';
$string['classworkfilter'] = 'Mostrar cópias';
$string['classworkfull'] = 'Mostrar em grande';
$string['classworkhand'] = 'pede ajuda';
$string['classworkhanddone'] = 'Concluído';
$string['classworkhands'] = 'Pedem ajuda: {$a}';
$string['classworkhint'] = 'Dica curta para o aluno';
$string['classworkhintsend'] = 'Enviar';
$string['classworknone'] = 'Nenhuma cópia tem este estado.';
$string['classworknotrun'] = 'não executada';
$string['classworknotstarted'] = 'não começou';
$string['classworkok'] = 'funciona';
$string['classworkrefresh'] = 'Atualizar';
$string['classworkstudent'] = 'Aluno {$a}';
$string['classworkuse'] = 'Abrir no meu editor';
$string['codelab:answerhelp'] = 'Responder aos alunos que pedem ajuda num exemplo';
$string['codelab:broadcast'] = 'Transmitir um exemplo em direto para os estudantes seguirem';
$string['codelab:sharework'] = 'Enviar ao professor a própria cópia de um exemplo (vista da turma)';
$string['codelab:viewclasswork'] = 'Ver as cópias de um exemplo que os alunos alteraram (vista da turma)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Resposta de {$a}:';
$string['helpask'] = 'Pedir ajuda';
$string['helpdismiss'] = 'Percebi';
$string['helpdone'] = 'O professor marcou o seu pedido como concluído.';
$string['helplower'] = 'Baixar a mão';
$string['helpwaiting'] = 'Pediu ajuda. O professor vê o seu código; a resposta aparecerá aqui.';
$string['keepdays'] = 'Guardar as cópias durante (dias)';
$string['keepdays_desc'] = 'As cópias dos exemplos que os alunos guardaram para a vista da turma são apagadas quando não mudaram durante este número de dias (uma tarefa agendada, uma vez por dia). 0 guarda-as para sempre.';
$string['livebadge'] = 'Em direto';
$string['livebroadcast'] = 'Transmitir em direto';
$string['livebroadcaststop'] = 'Parar a transmissão';
$string['liveended'] = 'A transmissão terminou.';
$string['livefollow'] = 'Seguir o professor';
$string['livefollowers'] = 'cerca de {$a} a seguir';
$string['livefollowing'] = 'A seguir {$a}: o editor mostra o código e os passos do professor.';
$string['liveoffer'] = '{$a} está a mostrar este exemplo em direto.';
$string['livereconnecting'] = 'A ligar de novo…';
$string['livestop'] = 'Deixar de seguir';
$string['livetakecopy'] = 'Ficar com uma cópia';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'O filtro CodeLab guarda no servidor apenas as cópias para a vista da turma (abaixo); a cópia editada de um aluno também fica no navegador.';
$string['privacy:metadata:help'] = 'Os alunos que pedem ajuda num exemplo e a resposta curta do professor. Eliminado quando o aluno fecha a resposta, no máximo após 14 dias sem alterações.';
$string['privacy:metadata:help:reply'] = 'A dica do professor';
$string['privacy:metadata:help:timeraised'] = 'Quando o aluno pediu ajuda';
$string['privacy:metadata:live'] = 'O código do professor durante uma transmissão em direto; removido no fim ou duas horas depois.';
$string['privacy:metadata:live:code'] = 'O código do professor';
$string['privacy:metadata:live:contextid'] = 'A página do exemplo';
$string['privacy:metadata:live:timemodified'] = 'A última alteração';
$string['privacy:metadata:live:userid'] = 'O professor';
$string['privacy:metadata:work'] = 'A última cópia de um exemplo que cada aluno alterou, para que o professor possa ver o trabalho da turma enquanto é feito.';
$string['privacy:metadata:work:code'] = 'O programa do aluno.';
$string['privacy:metadata:work:contextid'] = 'A página com o exemplo.';
$string['privacy:metadata:work:status'] = 'Se a última execução da cópia terminou bem.';
$string['privacy:metadata:work:timemodified'] = 'Quando a cópia foi guardada.';
$string['privacy:metadata:work:userid'] = 'O aluno.';
$string['privacy:path'] = 'Exemplos CodeLab';
$string['privacy:pathhelp'] = 'Pedidos de ajuda';
$string['privacy:pathlive'] = 'Transmissões em direto';
$string['taskcleanupwork'] = 'Apagar as cópias antigas dos exemplos CodeLab';
