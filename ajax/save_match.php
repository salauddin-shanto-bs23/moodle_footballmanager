<?php
require_once(__DIR__ . '/../../../config.php');

require_login();
$context = context_system::instance();
$PAGE->set_context($context);
require_capability('local/footballmanager:manage', $context);
header('Content-Type: application/json');


$team_a = required_param('team_a', PARAM_TEXT);
$team_b = required_param('team_b', PARAM_TEXT);
$score_a = required_param('score_a', PARAM_INT);
$score_b = required_param('score_b', PARAM_INT);
$match_date = required_param('match_date', PARAM_TEXT);

if (empty($team_a) || empty($team_b) || $score_a < 0 || $score_b < 0 || !strtotime($match_date)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$record = new stdClass();
$record->team_a = $team_a;
$record->team_b = $team_b;
$record->score_a = $score_a;
$record->score_b = $score_b;
$record->match_date = strtotime($match_date);

$DB->insert_record('local_football_matches', $record);

$matches = [];
$allmatches = $DB->get_records('local_football_matches', [], 'match_date DESC');
foreach ($allmatches as $match) {
    $matches[] = [
        'id' => $match->id,
        'team_a' => $match->team_a,
        'team_b' => $match->team_b,
        'score_a' => $match->score_a,
        'score_b' => $match->score_b,
        'date' => $match->match_date
    ];
}

echo json_encode(['success' => true, 'message'=>'Match added successfully', 'matches'=>$matches]);