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
 * Strings for component 'filter_codelab', language 'fr' (French).
 *
 * @package    filter_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classwork'] = 'Classe';
$string['classworkall'] = 'Toutes';
$string['classworkanon'] = 'Masquer les noms';
$string['classworkclose'] = 'Fermer';
$string['classworkcount'] = 'Copies des élèves : {$a}';
$string['classworkdiff'] = 'Afficher les modifications';
$string['classworkempty'] = 'Aucun élève n\'a encore modifié cet exemple.';
$string['classworkerror'] = 'erreur';
$string['classworkfilter'] = 'Afficher les copies';
$string['classworkfull'] = 'Afficher en grand';
$string['classworkhand'] = 'demande de l’aide';
$string['classworkhanddone'] = 'Terminé';
$string['classworkhands'] = 'Demandes d’aide : {$a}';
$string['classworkhint'] = 'Court indice pour l’étudiant';
$string['classworkhintsend'] = 'Envoyer';
$string['classworknone'] = 'Aucune copie n\'a ce statut.';
$string['classworknotrun'] = 'non exécutée';
$string['classworknotstarted'] = 'pas commencé';
$string['classworkok'] = 'fonctionne';
$string['classworkrefresh'] = 'Actualiser';
$string['classworkstudent'] = 'Élève {$a}';
$string['classworkuse'] = 'Ouvrir dans mon éditeur';
$string['codelab:answerhelp'] = 'Répondre aux étudiants qui demandent de l’aide sur un exemple';
$string['codelab:broadcast'] = 'Diffuser un exemple en direct pour que les étudiants le suivent';
$string['codelab:sharework'] = 'Envoyer sa propre copie d\'un exemple à l\'enseignant (vue de la classe)';
$string['codelab:viewclasswork'] = 'Voir les copies d\'un exemple modifiées par les élèves (vue de la classe)';
$string['filtername'] = 'CodeLab';
$string['helpanswer'] = 'Réponse de {$a} :';
$string['helpask'] = 'Demander de l’aide';
$string['helpdismiss'] = 'Compris';
$string['helpdone'] = 'L’enseignant a marqué votre demande comme traitée.';
$string['helplower'] = 'Baisser la main';
$string['helpwaiting'] = 'Vous avez demandé de l’aide. L’enseignant voit votre code ; la réponse apparaîtra ici.';
$string['keepdays'] = 'Conserver les copies (jours)';
$string['keepdays_desc'] = 'Les copies des exemples que les élèves ont enregistrées pour la vue de la classe sont supprimées lorsqu\'elles n\'ont pas changé depuis ce nombre de jours (une tâche planifiée, une fois par jour). 0 les conserve définitivement.';
$string['livebadge'] = 'En direct';
$string['livebroadcast'] = 'Diffuser en direct';
$string['livebroadcaststop'] = 'Arrêter la diffusion';
$string['liveended'] = 'La diffusion est terminée.';
$string['livefollow'] = 'Suivre l\'enseignant';
$string['livefollowers'] = 'environ {$a} suivent';
$string['livefollowing'] = 'Vous suivez {$a} : l\'éditeur montre le code et les pas de l\'enseignant.';
$string['liveoffer'] = '{$a} montre cet exemple en direct.';
$string['livereconnecting'] = 'Reconnexion…';
$string['livestop'] = 'Arrêter de suivre';
$string['livetakecopy'] = 'Prendre une copie';
$string['pluginname'] = 'CodeLab';
$string['privacy:metadata'] = 'Le filtre CodeLab ne conserve sur le serveur que les copies pour la vue de la classe (ci-dessous) ; la copie modifiée d\'un élève reste aussi dans le navigateur.';
$string['privacy:metadata:help'] = 'Les étudiants qui demandent de l’aide sur un exemple et la courte réponse de l’enseignant. Supprimé quand l’étudiant ferme la réponse, au plus tard après 14 jours sans changement.';
$string['privacy:metadata:help:reply'] = 'L’indice de l’enseignant';
$string['privacy:metadata:help:timeraised'] = 'Quand l’étudiant a demandé de l’aide';
$string['privacy:metadata:live'] = 'Le code de l’enseignant dans un exemple pendant une diffusion en direct (suivre l’enseignant), supprimé à la fin de la diffusion ou deux heures plus tard.';
$string['privacy:metadata:live:code'] = 'Le code de l\'enseignant';
$string['privacy:metadata:live:contextid'] = 'La page de l\'exemple';
$string['privacy:metadata:live:timemodified'] = 'La dernière modification';
$string['privacy:metadata:live:userid'] = 'L\'enseignant';
$string['privacy:metadata:work'] = 'La dernière copie d\'un exemple modifiée par chaque élève, pour que l\'enseignant puisse voir le travail de la classe pendant qu\'il se fait.';
$string['privacy:metadata:work:code'] = 'Le programme de l\'élève.';
$string['privacy:metadata:work:contextid'] = 'La page contenant l\'exemple.';
$string['privacy:metadata:work:status'] = 'Si la dernière exécution de la copie s\'est bien terminée.';
$string['privacy:metadata:work:timemodified'] = 'Quand la copie a été enregistrée.';
$string['privacy:metadata:work:userid'] = 'L\'élève.';
$string['privacy:path'] = 'Exemples CodeLab';
$string['privacy:pathhelp'] = 'Demandes d’aide';
$string['privacy:pathlive'] = 'Diffusions en direct';
$string['taskcleanupwork'] = 'Supprimer les anciennes copies des exemples CodeLab';
