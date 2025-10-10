<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_h5pwrapper', get_string('pluginname', 'local_h5pwrapper'));

    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_configtext(
        'local_h5pwrapper/target_url',
        get_string('target_url', 'local_h5pwrapper'),
        get_string('target_url_desc', 'local_h5pwrapper'),
        'https://lms.....'
    ));
}
