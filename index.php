<?php
require_once(__DIR__. '/../../config.php');
require_login();
$context = context_system::instance();
require_capability('local/footballmanager:manage', $context);
$PAGE->set_context($context);

$PAGE->set_url(new moodle_url('/local/footballmanager/index.php'));
$PAGE->set_title(get_string('pluginname', 'local_footballmanager'));
$PAGE->set_heading(get_string('pluginname', 'local_footballmanager'));

echo $OUTPUT->header();

$toprow = array();
$toprow[] = new tabobject('view', new moodle_url('/local/footballmanager/index.php'), 'View Matches');
$toprow[] = new tabobject('add', new moodle_url('/local/footballmanager/add_match.php'), 'Add Match');

$currenttab = 'view'; // or 'add' depending on current page

print_tabs(array($toprow), $currenttab);

$matches = [];
$allmatches = $DB->get_records('local_football_matches', null, 'match_date DESC');
foreach ($allmatches as $match) {
    $matches[] = [
        'id' => $match->id,
        'team_a' => $match->team_a,
        'team_b' => $match->team_b,
        'score_a' => $match->score_a,
        'score_b' => $match->score_b,
        'date' => userdate($match->match_date)
    ];
}

echo $OUTPUT->render_from_template('local_footballmanager/list_matches', [
    'matches' => $matches,
    'can_delete' => true,
    'addmatchurl' => (new moodle_url('/local/footballmanager/add_match.php'))->out(false),
    'addbuttontext' => get_string('addmatch', 'local_footballmanager')
]);

$PAGE->requires->js_call_amd('local_footballmanager/football', 'init');
echo $OUTPUT->footer();
