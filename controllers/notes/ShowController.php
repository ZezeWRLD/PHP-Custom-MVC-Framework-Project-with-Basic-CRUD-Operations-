<?php
// controllers/ShowController.php (corrected from controllers/ContactController.php)
Namespace controllers\notes;
require_once __DIR__ . '/../../database.php';
use core\Response;
use core\Validator;

class ShowController {
    public function show() {
        // Get note ID from query string
    $id = $_GET['id'] ?? null;

    if (!$id || !is_numeric($id)) {
        abort(Response::NOT_FOUND, 'Invalid note ID');
    }

    $db = connectToDatabase();
    $note = fetchNoteById($db, $id); // This function now handles abort internally

    $title = 'Note - ' . htmlspecialchars(substr($note['body'], 0, 50)) . '...';
    try{
        view('notes/show', [
            'title' => $title,
            'note' => $note,
        ]);
    }catch (\Exception $e){
        error_log("EXCEPTION: " . $e->getMessage());
    }

    }
}

