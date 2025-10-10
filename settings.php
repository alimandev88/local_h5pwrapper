<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_h5pwrapper', get_string('pluginname', 'local_h5pwrapper'));

    $settings->add(new admin_setting_configtext(
        'local_h5pwrapper/targeturl',
        get_string('targeturl', 'local_h5pwrapper'),
        get_string('targeturl_desc', 'local_h5pwrapper'),
        '',
        PARAM_URL
    ));

    $ADMIN->add('localplugins', $settings);
}
