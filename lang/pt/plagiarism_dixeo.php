<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Portuguese language strings for the Dixeo plagiarism plugin.
 *
 * @package    plagiarism_dixeo
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['activity_not_enabled'] = 'Esta funcionalidade do Dixeo não está ativada para este trabalho.';
$string['analysis_aria_label'] = 'Análise de IA';
$string['analyze'] = 'Analisar';
$string['analyzing'] = 'A analisar...';
$string['assign_trigger'] = 'Quando analisar as submissões do trabalho';
$string['assign_trigger_help'] = 'Analisar cada rascunho que o estudante carrega ou esperar que submeta para avaliação. Analisar no carregamento dá um feedback mais rápido, mas consome mais créditos e conta para o limite horário do Dixeo de cada estudante no trabalho.';
$string['assign_trigger_submit'] = 'Apenas na submissão final';
$string['assign_trigger_upload'] = 'Em cada carregamento (rascunho)';
$string['assignment_feedback_enabled'] = 'Feedback do trabalho';
$string['assignment_feedback_enabled_help'] = 'Dar aos estudantes feedback de orientação sobre o seu trabalho antes de submeterem e analisar as submissões automaticamente. Cada trabalho mantém a sua própria cópia deste interruptor.';
$string['authorship_confirm_statement'] = 'Confirmo que este texto é da minha autoria';
$string['authorship_enabled'] = 'Ativar a verificação de autoria';
$string['authorship_enabled_desc'] = 'Se estiver ativado, o texto da submissão pode ser avaliado com uma pontuação de confiança de autoria. Abaixo do limiar, pode ser exigido um questionário de verificação.';
$string['authorship_error_missing_record'] = 'Faltam os dados de verificação. Cancele e tente novamente.';
$string['authorship_quiz_load_error'] = 'Não foi possível carregar o conteúdo de verificação.';
$string['authorship_quiz_modal_title'] = 'Verificação necessária';
$string['authorship_submit_quiz'] = 'Enviar verificação';
$string['authorship_threshold'] = 'Limiar de confiança';
$string['authorship_threshold_help'] = 'Pontuação 0–100. É exigido um questionário de verificação quando a confiança inicial é inferior a este valor. 0 nunca o exige; 100 exige-o a menos que a pontuação seja 100. Predefinição: 75.';
$string['authorship_verifying'] = 'A verificar...';
$string['automation_authorship_failed'] = 'Não foi possível concluir a verificação de autoria: {$a}';
$string['automation_authorship_incomplete'] = 'A verificação de autoria não terminou a tempo (etapa: {$a}).';
$string['automation_grade_failed'] = 'Não foi possível preparar a nota em rascunho: {$a}';
$string['automation_grade_incomplete'] = 'A nota em rascunho não terminou a tempo.';
$string['automation_review_failed'] = 'Não foi possível concluir a análise da submissão: {$a}';
$string['automation_review_incomplete'] = 'A análise da submissão não terminou a tempo.';
$string['close'] = 'Fechar';
$string['display_final_score'] = 'Pontuação final: {$a} %';
$string['display_final_score_visibility_help'] = 'Mostrar ao estudante a pontuação final de autoria. Com «Mostrar pontuação e comentário» também é mostrado como a pontuação inicial e o teste de verificação foram combinados. É a única pontuação mostrada quando não foi gerado um teste de verificação.';
$string['display_initial_score'] = 'Pontuação inicial: {$a} %';
$string['display_initial_score_visibility_help'] = 'Mostrar a pontuação inicial de autoria, obtida da leitura do conteúdo submetido. Com «Mostrar pontuação e comentário» também é mostrada a explicação. Aplica-se apenas quando foi gerado um teste de verificação.';
$string['display_test_score'] = 'Pontuação do teste: {$a} %';
$string['display_test_score_visibility_help'] = 'Mostrar ao estudante a nota do teste de verificação. Com «Mostrar pontuação e comentário» também é mostrado como o teste foi avaliado. Aplica-se apenas quando foi concluído um teste de verificação.';
$string['dixeo:configure'] = 'Configurar as funcionalidades Dixeo de um trabalho';
$string['dixeo:mod_assign_grade_submission'] = 'Avaliar o trabalho com IA';
$string['dixeo:mod_assign_pre_submission'] = 'Obter comentários sobre o trabalho antes de submeter';
$string['enable_auto_grading'] = 'Aplicar as notas automaticamente';
$string['enable_auto_grading_help'] = 'Se estiver ativado, o Dixeo avalia cada submissão em segundo plano pouco depois de o estudante submeter e regista a nota em nome do professor que ativou esta opção. Pode alterar a nota depois. Se esse professor já não puder avaliar este trabalho, a proposta é mantida como rascunho para um professor rever. Se estiver desativado, nada é avaliado até usar o botão Avaliar na vista de avaliação. Requer Avaliação.';
$string['error_connection'] = 'A ligação ao servidor foi perdida. Verifique a sua rede e tente novamente.';
$string['error_unexpected'] = 'Algo correu mal. Tente novamente ou contacte o administrador.';
$string['event_analysis_requested'] = 'Submissão enviada para análise';
$string['event_authorship_checked'] = 'Avaliação de autoria registada';
$string['event_grade_draft_applied'] = 'Nota em rascunho aplicada';
$string['event_grade_draft_created'] = 'Nota em rascunho preparada';
$string['event_verification_started'] = 'Verificação de autoria iniciada';
$string['event_verification_submitted'] = 'Verificação de autoria enviada';
$string['false'] = 'Falso';
$string['grade_draft_notice'] = 'O Dixeo preencheu abaixo uma nota e um comentário sugeridos. Nada foi guardado: reveja a sugestão, altere o que não lhe convencer e guarde o formulário você mesmo.';
$string['grading_ai_disclaimer'] = 'Este comentário foi gerado com IA.';
$string['grading_enabled'] = 'Avaliação';
$string['grading_enabled_help'] = 'Permitir a avaliação assistida e as notas automáticas nos trabalhos. Cada trabalho mantém a sua própria cópia deste interruptor.';
$string['grading_not_enabled'] = 'A avaliação está desativada para este trabalho.';
$string['job_poll_timeout'] = 'A análise está a demorar demasiado. Tente novamente.';
$string['panel_maximize'] = 'Maximizar';
$string['panel_minimize'] = 'Minimizar';
$string['pluginname'] = 'Dixeo';
$string['privacy:metadata:authorship'] = 'Armazena verificações de confiança de autoria e dados opcionais do questionário de verificação das submissões de trabalhos.';
$string['privacy:metadata:authorship:area'] = 'Área dentro do componente (por exemplo submission).';
$string['privacy:metadata:authorship:component'] = 'Componente a que o registo se refere (por exemplo mod_assign).';
$string['privacy:metadata:authorship:final_confidence'] = 'Pontuação final de confiança de autoria após avaliar o questionário, se existir.';
$string['privacy:metadata:authorship:final_explanation'] = 'Explicação da pontuação final de confiança de autoria.';
$string['privacy:metadata:authorship:initial_confidence'] = 'Pontuação inicial de confiança de autoria da IA (0–100).';
$string['privacy:metadata:authorship:initial_explanation'] = 'Explicação da pontuação inicial de confiança de autoria.';
$string['privacy:metadata:authorship:itemid'] = 'Identificador do item no componente (por exemplo id da submissão).';
$string['privacy:metadata:authorship:quiz_data'] = 'Perguntas geradas do questionário de verificação, armazenadas como JSON.';
$string['privacy:metadata:authorship:quiz_explanation'] = 'Conclusão global a partir das respostas do questionário de verificação.';
$string['privacy:metadata:authorship:quiz_grade'] = 'Nota objetiva do questionário derivada das respostas corretas, se existir.';
$string['privacy:metadata:authorship:quiz_question_feedbacks'] = 'Comentários por pergunta sobre as respostas do questionário de verificação, armazenados como JSON.';
$string['privacy:metadata:authorship:quiz_responses'] = 'Respostas do estudante ao questionário de verificação, armazenadas como JSON.';
$string['privacy:metadata:authorship:response_timings'] = 'Quando o questionário de verificação foi iniciado e quanto durou cada resposta.';
$string['privacy:metadata:authorship:source_attempt'] = 'O número da tentativa da submissão descrita por este registo.';
$string['privacy:metadata:authorship:source_timemodified'] = 'Quando a submissão descrita por este registo foi modificada pela última vez.';
$string['privacy:metadata:authorship:status'] = 'Etapa alcançada pela avaliação de autoria.';
$string['privacy:metadata:authorship:timecreated'] = 'Quando o registo de autoria foi criado.';
$string['privacy:metadata:authorship:timemodified'] = 'Quando o registo de autoria foi atualizado pela última vez.';
$string['privacy:metadata:authorship:userid'] = 'O estudante a quem o registo de autoria pertence.';
$string['privacy:metadata:dixeo'] = 'O conteúdo da submissão é enviado para o serviço Dixeo através do plugin local_dixeo para produzir comentários, pontuações de confiança de autoria e notas propostas. O local_dixeo regista cada pedido como uma tarefa em nome do utilizador que o iniciou. O serviço não armazena resultados para além da duração do pedido.';
$string['privacy:metadata:dixeo:activity_context'] = 'O nome da atividade, as instruções e os critérios de avaliação em relação aos quais a submissão é avaliada.';
$string['privacy:metadata:dixeo:grading_criteria'] = 'O método de avaliação e os critérios do guia de avaliação ou da rubrica com que a submissão é avaliada.';
$string['privacy:metadata:dixeo:initial_confidence'] = 'A pontuação inicial de confiança de autoria do estudante, reenviada para a avaliação final.';
$string['privacy:metadata:dixeo:quiz_questions'] = 'As perguntas do teste de verificação geradas para o estudante, reenviadas para a avaliação final.';
$string['privacy:metadata:dixeo:quiz_responses'] = 'As respostas do estudante ao questionário de verificação de autoria.';
$string['privacy:metadata:dixeo:submission_content'] = 'O texto e os anexos que o estudante submeteu.';
$string['privacy:metadata:dixeo:submission_files'] = 'Os ficheiros anexados à submissão (PDF ou texto, no máximo cinco), enviados juntamente com o texto.';
$string['privacy:metadata:gradefeedback'] = 'Armazena notas e comentários propostos para uma submissão, pendentes de confirmação do docente.';
$string['privacy:metadata:gradefeedback:analysis'] = 'Avaliação da submissão visível apenas para o pessoal docente.';
$string['privacy:metadata:gradefeedback:area'] = 'Área dentro do componente (por exemplo submission).';
$string['privacy:metadata:gradefeedback:component'] = 'Componente a que o registo se refere (por exemplo mod_assign).';
$string['privacy:metadata:gradefeedback:criteria'] = 'Pontuações e observações propostas do guia de avaliação ou rubrica, armazenadas como JSON.';
$string['privacy:metadata:gradefeedback:feedback'] = 'Comentário proposto para o estudante.';
$string['privacy:metadata:gradefeedback:grade'] = 'Nota numérica proposta, para avaliação direta simples.';
$string['privacy:metadata:gradefeedback:gradingmethod'] = 'Método de avaliação para o qual a proposta foi produzida.';
$string['privacy:metadata:gradefeedback:itemid'] = 'Identificador do item no componente (por exemplo id da submissão).';
$string['privacy:metadata:gradefeedback:source_attempt'] = 'O número da tentativa da submissão descrita por este registo.';
$string['privacy:metadata:gradefeedback:source_timemodified'] = 'Quando a submissão descrita por este registo foi modificada pela última vez.';
$string['privacy:metadata:gradefeedback:status'] = 'Se um docente confirmou a proposta.';
$string['privacy:metadata:gradefeedback:timecreated'] = 'Quando a proposta foi criada.';
$string['privacy:metadata:gradefeedback:timemodified'] = 'Quando a proposta foi atualizada pela última vez.';
$string['privacy:metadata:gradefeedback:userid'] = 'O estudante para quem a nota é proposta.';
$string['privacy:metadata:plagiarism_dixeo_autograde'] = 'O professor que ativou a avaliação automática num trabalho. As notas automáticas desse trabalho são registadas em nome deste professor.';
$string['privacy:metadata:plagiarism_dixeo_autograde:cmid'] = 'O trabalho em que a avaliação automática foi ativada.';
$string['privacy:metadata:plagiarism_dixeo_autograde:timemodified'] = 'Quando a avaliação automática foi ativada.';
$string['privacy:metadata:plagiarism_dixeo_autograde:userid'] = 'O professor que ativou a avaliação automática.';
$string['privacy:metadata:presubmission'] = 'Armazena o comentário que um estudante recebeu sobre um rascunho antes de submeter.';
$string['privacy:metadata:presubmission:area'] = 'Área dentro do componente (por exemplo submission).';
$string['privacy:metadata:presubmission:component'] = 'Componente a que o registo se refere (por exemplo mod_assign).';
$string['privacy:metadata:presubmission:feedback'] = 'Comentário sobre a submissão em rascunho.';
$string['privacy:metadata:presubmission:itemid'] = 'Identificador do item no componente (por exemplo id da submissão).';
$string['privacy:metadata:presubmission:source_attempt'] = 'O número da tentativa da submissão descrita por este registo.';
$string['privacy:metadata:presubmission:source_timemodified'] = 'Quando a submissão descrita por este registo foi modificada pela última vez.';
$string['privacy:metadata:presubmission:timecreated'] = 'Quando o comentário foi criado.';
$string['privacy:metadata:presubmission:timemodified'] = 'Quando o comentário foi atualizado pela última vez.';
$string['privacy:metadata:presubmission:userid'] = 'O estudante a quem o comentário pertence.';
$string['privacy:path:authorship'] = 'Verificação de autoria';
$string['privacy:path:gradefeedback'] = 'Notas propostas';
$string['privacy:path:presubmission'] = 'Comentário prévio à submissão';
$string['question_locked'] = 'Pergunta bloqueada';
$string['question_locked_tooltip'] = 'Esta pergunta não pode ser editada';
$string['quiz_connection_lost'] = 'Ligação perdida. As suas respostas serão guardadas quando a ligação voltar.';
$string['quiz_expired'] = 'O tempo esgotou. As respostas dadas até agora foram enviadas.';
$string['quiz_not_available'] = 'Este questionário de verificação não está disponível.';
$string['quiz_not_started'] = 'O teste de verificação não foi iniciado. Inicie-o antes de responder.';
$string['quiz_payload_invalid'] = 'O questionário de verificação enviou dados ilegíveis ({$a}). Recarregue a página e tente novamente.';
$string['quiz_payload_too_large'] = 'O questionário de verificação enviou demasiados dados ({$a}). Encurte a sua resposta.';
$string['quiz_time_remaining'] = 'Tempo restante: {$a}';
$string['settings_assign_trigger'] = 'Analisar submissões';
$string['settings_assign_trigger_desc'] = 'Em cada rascunho carregado, ou só quando submetido para avaliação.';
$string['settings_assignment_feedback_enabled'] = 'Feedback antes da submissão';
$string['settings_assignment_feedback_enabled_desc'] = 'Os estudantes recebem orientação sobre o seu rascunho. Cada análise usa créditos.';
$string['settings_authorship_enabled'] = 'Verificação de autoria';
$string['settings_authorship_enabled_desc'] = 'Estima se o estudante escreveu o trabalho, com um pequeno quiz opcional.';
$string['settings_authorship_threshold'] = 'Limiar de confiança';
$string['settings_authorship_threshold_desc'] = 'De 0 a 100. Abaixo desta pontuação, o quiz é obrigatório.';
$string['settings_category_assignment'] = 'Trabalho';
$string['settings_category_plagiarism_dixeo'] = 'Plágio';
$string['settings_form_label'] = 'Abre as definições Dixeo deste trabalho.';
$string['settings_grading_enabled'] = 'Assistente de avaliação';
$string['settings_grading_enabled_desc'] = 'Sugere uma nota e feedback para o professor rever.';
$string['settings_show_final_score'] = 'Mostrar pontuação final';
$string['settings_show_final_score_desc'] = 'O que os estudantes veem da pontuação final de autoria.';
$string['settings_show_initial_score'] = 'Mostrar pontuação inicial';
$string['settings_show_initial_score_desc'] = 'O que os estudantes veem da pontuação obtida da sua submissão.';
$string['settings_show_test_score'] = 'Mostrar pontuação do quiz';
$string['settings_show_test_score_desc'] = 'O que os estudantes veem da nota do quiz de verificação.';
$string['settings_student_disclosure'] = 'Aviso aos estudantes';
$string['settings_student_disclosure_desc'] = 'Mostrado na página de submissão. Deixe vazio para não mostrar nada.';
$string['settings_subcategory_authorship'] = 'Verificação de autoria';
$string['settings_subcategory_feedback'] = 'Feedback';
$string['settings_subcategory_grading'] = 'Avaliação';
$string['settings_verification_test'] = 'Quiz de verificação';
$string['settings_verification_test_desc'] = 'Pedir um quiz curto quando a pontuação de confiança está abaixo do limiar.';
$string['show_final_score'] = 'Pontuação final';
$string['show_final_score_hide'] = 'Ocultar do estudante';
$string['show_final_score_score'] = 'Mostrar pontuação';
$string['show_final_score_scoreandfeedback'] = 'Mostrar pontuação e comentário';
$string['show_initial_score'] = 'Pontuação inicial';
$string['show_initial_score_hide'] = 'Ocultar do estudante';
$string['show_initial_score_score'] = 'Mostrar pontuação';
$string['show_initial_score_scoreandfeedback'] = 'Mostrar pontuação e comentário';
$string['show_test_score'] = 'Pontuação do teste';
$string['show_test_score_hide'] = 'Ocultar do estudante';
$string['show_test_score_score'] = 'Mostrar pontuação';
$string['show_test_score_scoreandfeedback'] = 'Mostrar pontuação e comentário';
$string['status_failed_badge'] = 'Análise falhada';
$string['status_pending_badge'] = 'A analisar...';
$string['student_disclosure'] = 'Informação para o estudante';
$string['student_disclosure_help'] = 'Texto mostrado aos estudantes na página de submissão de qualquer trabalho que use o feedback do trabalho, a verificação de autoria ou a avaliação. Use-o para explicar que o seu trabalho será enviado ao Dixeo para análise. Deixe vazio para não mostrar nada.';
$string['task_analyze_submission'] = 'Analisar uma submissão de trabalho com o Dixeo';
$string['task_apply_draft_grade'] = 'Aplicar uma nota Dixeo como professor';
$string['task_cleanup_orphan_records'] = 'Eliminar as análises Dixeo de submissões removidas';
$string['task_retry_pending_analysis'] = 'Tentar novamente análises Dixeo incompletas de submissões';
$string['task_stage_draft_grade'] = 'Preparar um rascunho de nota Dixeo';
$string['timer_question_tooltip'] = 'A pergunta seguinte será mostrada quando este temporizador terminar.';
$string['timer_test_tooltip'] = 'O teste será enviado automaticamente quando este temporizador terminar.';
$string['true'] = 'Verdadeiro';
$string['verification_in_progress_badge'] = 'Verificação em curso';
$string['verification_next'] = 'Seguinte';
$string['verification_previous'] = 'Anterior';
$string['verification_required_badge'] = 'Verificação necessária';
$string['verification_submit'] = 'Enviar';
$string['verification_test'] = 'Exigir um questionário de verificação';
$string['verification_test_help'] = 'Quando a pontuação de confiança inicial fica abaixo do limiar, gerar um questionário breve sobre a submissão que o estudante deve concluir. Desative isto para registar a pontuação sem fazer perguntas.';
