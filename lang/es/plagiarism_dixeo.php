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
 * Spanish language strings for the Dixeo plagiarism plugin.
 *
 * @package    plagiarism_dixeo
 * @copyright  2026 Dixeo (contact@dixeo.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['activity_not_enabled'] = 'Esta función de Dixeo no está habilitada para esta tarea.';
$string['analysis_aria_label'] = 'Análisis de IA';
$string['analyze'] = 'Analizar';
$string['analyzing'] = 'Analizando...';
$string['assign_trigger'] = 'Cuándo analizar las entregas de la tarea';
$string['assign_trigger_help'] = 'Analizar cada borrador que suba el estudiante o esperar a que entregue para calificar. Analizar al subir da una respuesta más rápida, pero consume más créditos y cuenta para el límite horario de Dixeo de cada estudiante en la tarea.';
$string['assign_trigger_submit'] = 'Solo en la entrega final';
$string['assign_trigger_upload'] = 'En cada subida (borrador)';
$string['assignment_feedback_enabled'] = 'Comentarios de la tarea';
$string['assignment_feedback_enabled_help'] = 'Ofrecer a los estudiantes comentarios de orientación sobre su trabajo antes de entregarlo y analizar las entregas automáticamente. Cada tarea conserva su propia copia de este interruptor.';
$string['authorship_confirm_statement'] = 'Confirmo que este texto es de mi autoría';
$string['authorship_enabled'] = 'Activar la verificación de autoría';
$string['authorship_enabled_desc'] = 'Si está activado, el texto de la entrega puede evaluarse con una puntuación de confianza de autoría. Por debajo del umbral, puede exigirse un cuestionario de verificación.';
$string['authorship_error_missing_record'] = 'Faltan los datos de verificación. Cancele e inténtelo de nuevo.';
$string['authorship_quiz_load_error'] = 'No se ha podido cargar el contenido de verificación.';
$string['authorship_quiz_modal_title'] = 'Verificación requerida';
$string['authorship_submit_quiz'] = 'Enviar verificación';
$string['authorship_threshold'] = 'Umbral de confianza';
$string['authorship_threshold_help'] = 'Puntuación 0–100. Se exige un cuestionario de verificación cuando la confianza inicial es inferior a este valor. 0 nunca lo exige; 100 lo exige salvo que la puntuación sea 100. Valor predeterminado: 75.';
$string['authorship_verifying'] = 'Verificando...';
$string['automation_authorship_failed'] = 'No se ha podido completar la comprobación de autoría: {$a}';
$string['automation_authorship_incomplete'] = 'La comprobación de autoría no ha terminado a tiempo (paso: {$a}).';
$string['automation_grade_failed'] = 'No se ha podido preparar la calificación borrador: {$a}';
$string['automation_grade_incomplete'] = 'La calificación borrador no ha terminado a tiempo.';
$string['automation_review_failed'] = 'No se ha podido completar el análisis de la entrega: {$a}';
$string['automation_review_incomplete'] = 'El análisis de la entrega no ha terminado a tiempo.';
$string['close'] = 'Cerrar';
$string['display_final_score'] = 'Puntuación final: {$a} %';
$string['display_final_score_visibility_help'] = 'Mostrar al estudiante la puntuación final de autoría. Con «Mostrar puntuación y comentario» también se muestra cómo se combinaron la puntuación inicial y la prueba de verificación. Es la única puntuación que se muestra cuando no se ha generado una prueba de verificación.';
$string['display_initial_score'] = 'Puntuación inicial: {$a} %';
$string['display_initial_score_visibility_help'] = 'Mostrar la puntuación inicial de autoría, obtenida al leer el contenido entregado. Con «Mostrar puntuación y comentario» también se muestra la explicación. Solo se aplica cuando se ha generado una prueba de verificación.';
$string['display_test_score'] = 'Puntuación de la prueba: {$a} %';
$string['display_test_score_visibility_help'] = 'Mostrar al estudiante la nota de la prueba de verificación. Con «Mostrar puntuación y comentario» también se muestra cómo se calificó la prueba. Solo se aplica cuando se ha completado una prueba de verificación.';
$string['dixeo:configure'] = 'Configurar las funciones de Dixeo de una tarea';
$string['dixeo:mod_assign_grade_submission'] = 'Calificar la tarea con IA';
$string['dixeo:mod_assign_pre_submission'] = 'Obtener comentarios sobre la tarea antes de entregar';
$string['enable_auto_grading'] = 'Aplicar las calificaciones automáticamente';
$string['enable_auto_grading_help'] = 'Si está activado, Dixeo califica cada entrega en segundo plano poco después de que el estudiante la envíe y registra la calificación a nombre del profesor que activó esta opción. Después puede cambiar la calificación. Si ese profesor ya no puede calificar esta tarea, la propuesta se conserva como borrador para que la revise un profesor. Si está desactivado, no se califica nada hasta que use el botón Calificar en la vista de evaluación. Requiere Calificación.';
$string['error_connection'] = 'Se perdió la conexión con el servidor. Comprueba tu red e inténtalo de nuevo.';
$string['error_unexpected'] = 'Algo salió mal. Inténtelo de nuevo o contacte con el administrador.';
$string['event_analysis_requested'] = 'Entrega enviada para análisis';
$string['event_authorship_checked'] = 'Evaluación de autoría registrada';
$string['event_grade_draft_applied'] = 'Calificación borrador aplicada';
$string['event_grade_draft_created'] = 'Calificación borrador preparada';
$string['event_verification_started'] = 'Verificación de autoría iniciada';
$string['event_verification_submitted'] = 'Verificación de autoría enviada';
$string['false'] = 'Falso';
$string['grade_draft_notice'] = 'Dixeo ha rellenado abajo una calificación y un comentario sugeridos. No se ha guardado nada: revise la sugerencia, cambie lo que no le convenza y guarde el formulario usted mismo.';
$string['grading_ai_disclaimer'] = 'Este comentario se ha generado con IA.';
$string['grading_enabled'] = 'Calificación';
$string['grading_enabled_help'] = 'Permitir la calificación asistida y las calificaciones automáticas en las tareas. Cada tarea conserva su propia copia de este interruptor.';
$string['grading_not_enabled'] = 'La calificación está desactivada para esta tarea.';
$string['job_poll_timeout'] = 'El análisis está tardando demasiado. Inténtelo de nuevo.';
$string['panel_maximize'] = 'Maximizar';
$string['panel_minimize'] = 'Minimizar';
$string['pluginname'] = 'Dixeo';
$string['privacy:metadata:authorship'] = 'Almacena comprobaciones de confianza de autoría y datos opcionales del cuestionario de verificación de las entregas de tareas.';
$string['privacy:metadata:authorship:area'] = 'Área dentro del componente (por ejemplo submission).';
$string['privacy:metadata:authorship:component'] = 'Componente al que se refiere el registro (por ejemplo mod_assign).';
$string['privacy:metadata:authorship:final_confidence'] = 'Puntuación final de confianza de autoría tras evaluar el cuestionario, si la hay.';
$string['privacy:metadata:authorship:final_explanation'] = 'Explicación de la puntuación final de confianza de autoría.';
$string['privacy:metadata:authorship:initial_confidence'] = 'Puntuación inicial de confianza de autoría de la IA (0–100).';
$string['privacy:metadata:authorship:initial_explanation'] = 'Explicación de la puntuación inicial de confianza de autoría.';
$string['privacy:metadata:authorship:itemid'] = 'Identificador del elemento en el componente (por ejemplo id de entrega).';
$string['privacy:metadata:authorship:quiz_data'] = 'Preguntas generadas del cuestionario de verificación, almacenadas como JSON.';
$string['privacy:metadata:authorship:quiz_explanation'] = 'Conclusión global a partir de las respuestas del cuestionario de verificación.';
$string['privacy:metadata:authorship:quiz_grade'] = 'Nota objetiva del cuestionario derivada de las respuestas correctas, si la hay.';
$string['privacy:metadata:authorship:quiz_question_feedbacks'] = 'Comentarios por pregunta sobre las respuestas del cuestionario de verificación, almacenados como JSON.';
$string['privacy:metadata:authorship:quiz_responses'] = 'Respuestas del estudiante al cuestionario de verificación, almacenadas como JSON.';
$string['privacy:metadata:authorship:response_timings'] = 'Cuándo se inició el cuestionario de verificación y cuánto duró cada respuesta.';
$string['privacy:metadata:authorship:source_attempt'] = 'El número de intento de la entrega que describe este registro.';
$string['privacy:metadata:authorship:source_timemodified'] = 'Cuándo se modificó por última vez la entrega que describe este registro.';
$string['privacy:metadata:authorship:status'] = 'Etapa alcanzada por la evaluación de autoría.';
$string['privacy:metadata:authorship:timecreated'] = 'Cuándo se creó el registro de autoría.';
$string['privacy:metadata:authorship:timemodified'] = 'Cuándo se actualizó por última vez el registro de autoría.';
$string['privacy:metadata:authorship:userid'] = 'El estudiante al que pertenece el registro de autoría.';
$string['privacy:metadata:dixeo'] = 'El contenido de la entrega se envía al servicio Dixeo a través del plugin local_dixeo para producir comentarios, puntuaciones de confianza de autoría y calificaciones propuestas. local_dixeo registra cada solicitud como un trabajo a nombre del usuario que la inició. El servicio no almacena resultados más allá de la duración de la solicitud.';
$string['privacy:metadata:dixeo:activity_context'] = 'El nombre de la actividad, las instrucciones y los criterios de calificación con los que se evalúa la entrega.';
$string['privacy:metadata:dixeo:grading_criteria'] = 'El método de calificación y los criterios de la guía de evaluación o rúbrica con los que se califica la entrega.';
$string['privacy:metadata:dixeo:initial_confidence'] = 'La puntuación inicial de confianza de autoría del estudiante, reenviada para la evaluación final.';
$string['privacy:metadata:dixeo:quiz_questions'] = 'Las preguntas de la prueba de verificación generadas para el estudiante, reenviadas para la evaluación final.';
$string['privacy:metadata:dixeo:quiz_responses'] = 'Las respuestas del estudiante al cuestionario de verificación de autoría.';
$string['privacy:metadata:dixeo:submission_content'] = 'El texto y los archivos adjuntos que entregó el estudiante.';
$string['privacy:metadata:dixeo:submission_files'] = 'Los archivos adjuntos a la entrega (PDF o texto, como máximo cinco), enviados junto con su texto.';
$string['privacy:metadata:gradefeedback'] = 'Almacena calificaciones y comentarios propuestos para una entrega, pendientes de confirmación del profesorado.';
$string['privacy:metadata:gradefeedback:analysis'] = 'Evaluación de la entrega visible solo para el profesorado.';
$string['privacy:metadata:gradefeedback:area'] = 'Área dentro del componente (por ejemplo submission).';
$string['privacy:metadata:gradefeedback:component'] = 'Componente al que se refiere el registro (por ejemplo mod_assign).';
$string['privacy:metadata:gradefeedback:criteria'] = 'Puntuaciones y observaciones propuestas de la guía de evaluación o rúbrica, almacenadas como JSON.';
$string['privacy:metadata:gradefeedback:feedback'] = 'Comentario propuesto para el estudiante.';
$string['privacy:metadata:gradefeedback:grade'] = 'Calificación numérica propuesta, para calificación directa simple.';
$string['privacy:metadata:gradefeedback:gradingmethod'] = 'Método de calificación para el que se produjo la propuesta.';
$string['privacy:metadata:gradefeedback:itemid'] = 'Identificador del elemento en el componente (por ejemplo id de entrega).';
$string['privacy:metadata:gradefeedback:source_attempt'] = 'El número de intento de la entrega que describe este registro.';
$string['privacy:metadata:gradefeedback:source_timemodified'] = 'Cuándo se modificó por última vez la entrega que describe este registro.';
$string['privacy:metadata:gradefeedback:status'] = 'Si un profesor ha confirmado la propuesta.';
$string['privacy:metadata:gradefeedback:timecreated'] = 'Cuándo se creó la propuesta.';
$string['privacy:metadata:gradefeedback:timemodified'] = 'Cuándo se actualizó por última vez la propuesta.';
$string['privacy:metadata:gradefeedback:userid'] = 'El estudiante para el que se propone la calificación.';
$string['privacy:metadata:plagiarism_dixeo_autograde'] = 'El profesor que activó la calificación automática en una tarea. Las calificaciones automáticas de esa tarea se registran a nombre de este profesor.';
$string['privacy:metadata:plagiarism_dixeo_autograde:cmid'] = 'La tarea en la que se activó la calificación automática.';
$string['privacy:metadata:plagiarism_dixeo_autograde:timemodified'] = 'Cuándo se activó la calificación automática.';
$string['privacy:metadata:plagiarism_dixeo_autograde:userid'] = 'El profesor que activó la calificación automática.';
$string['privacy:metadata:presubmission'] = 'Almacena el comentario que un estudiante recibió sobre un borrador antes de entregar.';
$string['privacy:metadata:presubmission:area'] = 'Área dentro del componente (por ejemplo submission).';
$string['privacy:metadata:presubmission:component'] = 'Componente al que se refiere el registro (por ejemplo mod_assign).';
$string['privacy:metadata:presubmission:feedback'] = 'Comentario sobre la entrega en borrador.';
$string['privacy:metadata:presubmission:itemid'] = 'Identificador del elemento en el componente (por ejemplo id de entrega).';
$string['privacy:metadata:presubmission:source_attempt'] = 'El número de intento de la entrega que describe este registro.';
$string['privacy:metadata:presubmission:source_timemodified'] = 'Cuándo se modificó por última vez la entrega que describe este registro.';
$string['privacy:metadata:presubmission:timecreated'] = 'Cuándo se creó el comentario.';
$string['privacy:metadata:presubmission:timemodified'] = 'Cuándo se actualizó por última vez el comentario.';
$string['privacy:metadata:presubmission:userid'] = 'El estudiante al que pertenece el comentario.';
$string['privacy:path:authorship'] = 'Verificación de autoría';
$string['privacy:path:gradefeedback'] = 'Calificaciones propuestas';
$string['privacy:path:presubmission'] = 'Comentario previo a la entrega';
$string['question_locked'] = 'Pregunta bloqueada';
$string['question_locked_tooltip'] = 'Esta pregunta no se puede editar';
$string['quiz_connection_lost'] = 'Se perdió la conexión. Tus respuestas se guardarán cuando vuelva la conexión.';
$string['quiz_expired'] = 'Se ha agotado el tiempo. Se han enviado las respuestas hasta ahora.';
$string['quiz_not_available'] = 'Este cuestionario de verificación no está disponible.';
$string['quiz_not_started'] = 'La prueba de verificación no se ha iniciado. Iníciela antes de responder.';
$string['quiz_payload_invalid'] = 'El cuestionario de verificación ha enviado datos ilegibles ({$a}). Recargue la página e inténtelo de nuevo.';
$string['quiz_payload_too_large'] = 'El cuestionario de verificación ha enviado demasiados datos ({$a}). Acorte su respuesta.';
$string['quiz_time_remaining'] = 'Tiempo restante: {$a}';
$string['settings_assign_trigger'] = 'Analizar entregas';
$string['settings_assign_trigger_desc'] = 'En cada borrador subido, o solo al enviarlo para calificar.';
$string['settings_assignment_feedback_enabled'] = 'Comentarios antes de entregar';
$string['settings_assignment_feedback_enabled_desc'] = 'Los estudiantes reciben orientación sobre su borrador. Cada análisis usa créditos.';
$string['settings_authorship_enabled'] = 'Comprobación de autoría';
$string['settings_authorship_enabled_desc'] = 'Estima si el estudiante escribió el trabajo, con un breve cuestionario opcional.';
$string['settings_authorship_threshold'] = 'Umbral de confianza';
$string['settings_authorship_threshold_desc'] = 'De 0 a 100. Por debajo de esta puntuación, el cuestionario es obligatorio.';
$string['settings_category_assignment'] = 'Tarea';
$string['settings_category_plagiarism_dixeo'] = 'Plagio';
$string['settings_form_label'] = 'Abre los ajustes de Dixeo de esta tarea.';
$string['settings_grading_enabled'] = 'Asistente de calificación';
$string['settings_grading_enabled_desc'] = 'Sugiere una calificación y comentarios para que el profesor los revise.';
$string['settings_show_final_score'] = 'Mostrar puntuación final';
$string['settings_show_final_score_desc'] = 'Qué ven los estudiantes de la puntuación final de autoría.';
$string['settings_show_initial_score'] = 'Mostrar puntuación inicial';
$string['settings_show_initial_score_desc'] = 'Qué ven los estudiantes de la puntuación obtenida de su entrega.';
$string['settings_show_test_score'] = 'Mostrar puntuación del cuestionario';
$string['settings_show_test_score_desc'] = 'Qué ven los estudiantes de la nota del cuestionario de verificación.';
$string['settings_student_disclosure'] = 'Aviso a los estudiantes';
$string['settings_student_disclosure_desc'] = 'Se muestra en la página de entrega. Déjalo vacío para no mostrar nada.';
$string['settings_subcategory_authorship'] = 'Verificación de autoría';
$string['settings_subcategory_feedback'] = 'Comentarios';
$string['settings_subcategory_grading'] = 'Calificación';
$string['settings_verification_test'] = 'Cuestionario de verificación';
$string['settings_verification_test_desc'] = 'Pedir un breve cuestionario cuando la puntuación de confianza está por debajo del umbral.';
$string['show_final_score'] = 'Puntuación final';
$string['show_final_score_hide'] = 'Ocultar al estudiante';
$string['show_final_score_score'] = 'Mostrar puntuación';
$string['show_final_score_scoreandfeedback'] = 'Mostrar puntuación y comentario';
$string['show_initial_score'] = 'Puntuación inicial';
$string['show_initial_score_hide'] = 'Ocultar al estudiante';
$string['show_initial_score_score'] = 'Mostrar puntuación';
$string['show_initial_score_scoreandfeedback'] = 'Mostrar puntuación y comentario';
$string['show_test_score'] = 'Puntuación de la prueba';
$string['show_test_score_hide'] = 'Ocultar al estudiante';
$string['show_test_score_score'] = 'Mostrar puntuación';
$string['show_test_score_scoreandfeedback'] = 'Mostrar puntuación y comentario';
$string['status_failed_badge'] = 'Análisis fallido';
$string['status_pending_badge'] = 'Analizando...';
$string['student_disclosure'] = 'Información para el estudiante';
$string['student_disclosure_help'] = 'Texto mostrado a los estudiantes en la página de entrega de cualquier tarea que use comentarios de la tarea, verificación de autoría o calificación. Úselo para explicar que su trabajo se enviará a Dixeo para su análisis. Déjelo vacío para no mostrar nada.';
$string['task_analyze_submission'] = 'Analizar una entrega de tarea con Dixeo';
$string['task_apply_draft_grade'] = 'Aplicar una calificación Dixeo como profesor';
$string['task_cleanup_orphan_records'] = 'Eliminar los análisis Dixeo de entregas eliminadas';
$string['task_retry_pending_analysis'] = 'Reintentar análisis de entregas Dixeo incompletos';
$string['task_stage_draft_grade'] = 'Preparar un borrador de calificación Dixeo';
$string['timer_question_tooltip'] = 'La siguiente pregunta se mostrará cuando termine este temporizador.';
$string['timer_test_tooltip'] = 'La prueba se enviará automáticamente cuando termine este temporizador.';
$string['true'] = 'Verdadero';
$string['verification_in_progress_badge'] = 'Verificación en curso';
$string['verification_next'] = 'Siguiente';
$string['verification_previous'] = 'Anterior';
$string['verification_required_badge'] = 'Verificación requerida';
$string['verification_submit'] = 'Enviar';
$string['verification_test'] = 'Exigir un cuestionario de verificación';
$string['verification_test_help'] = 'Cuando la puntuación de confianza inicial queda por debajo del umbral, generar un cuestionario breve sobre la entrega que el estudiante debe completar. Desactive esto para registrar la puntuación sin hacer preguntas.';
