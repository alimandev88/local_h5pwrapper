<?php
defined('MOODLE_INTERNAL') || die();

function local_h5pwrapper_extend_navigation(\navigation_node $nav) {
    global $PAGE, $USER, $CFG, $OUTPUT;

    $html = $OUTPUT->render_from_template('local_h5pwrapper/h5pwrapper', [
        'target_url' => get_config('local_h5pwrapper', 'target_url'),
    ]);
    echo $html;
}
