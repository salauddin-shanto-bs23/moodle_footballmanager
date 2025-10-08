<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../../../config.php');
require_login();

$context = context_system::instance();
$PAGE->set_context($context);

header('Content-Type: application/json');

$id = required_param('id', PARAM_INT);

if (!has_capability('local/footballmanager:manage', $context)) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete matches']);
    die();
}

try {
    global $DB;

    $record = $DB->get_record('local_football_matches', ['id' => $id], '*', IGNORE_MISSING);
    if (!$record) {
        echo json_encode(['success' => false, 'message' => 'Match not found']);
        die();
    }

    $DB->delete_records('local_football_matches', ['id' => $id]);

    echo json_encode(['success' => true, 'message' => 'Match deleted successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
