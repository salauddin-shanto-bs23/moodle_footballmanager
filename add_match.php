<?php

require_once(__DIR__ . '/../../config.php');
require_login();
$context = context_system::instance();
require_capability('local/footballmanager:manage', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/footballmanager/add_match.php'));
$PAGE->set_title(get_string('addmatch', 'local_footballmanager'));
$PAGE->set_heading(get_string('pluginname', 'local_footballmanager'));

echo $OUTPUT->header();

$toprow = array();
$toprow[] = new tabobject('view', new moodle_url('/local/footballmanager/index.php'), 'View Matches');
$toprow[] = new tabobject('add', new moodle_url('/local/footballmanager/add_match.php'), 'Add Match');

$currenttab = 'add'; // or 'add' depending on current page

print_tabs(array($toprow), $currenttab);
echo $OUTPUT->render_from_template('local_footballmanager/add_match', [
    'team_a'=>get_string('team_a', 'local_footballmanager'),
    'team_b'=>get_string('team_b', 'local_footballmanager'),
    'score_a'=>get_string('score_a', 'local_footballmanager'),
    'score_b'=>get_string('score_b', 'local_footballmanager'),
    'match_date'=>get_string('match_date', 'local_footballmanager'),
    'submit'=>get_string('submit', 'local_footballmanager')
]);

$PAGE->requires->js_call_amd('local_footballmanager/football', 'init');
echo $OUTPUT->footer();
  