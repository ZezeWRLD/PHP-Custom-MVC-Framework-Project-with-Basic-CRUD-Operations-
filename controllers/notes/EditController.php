<?php

namespace controllers\notes;
require_once __DIR__ . '/../../database.php';

use core\Response;
use core\Validator;
class EditController
{
    public function edit() {
        // Get note ID from query string
        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            abort(Response::NOT_FOUND, 'Invalid note ID');
        }

        $db = connectToDatabase();
        $note = fetchNoteById($db, $id);

        // Check authorization - user must own the note
        authorize($note['user_id'] == CURRENT_USER_ID, 'You are not authorized to edit this note');

        $title = 'Edit Note - ' . htmlspecialchars(substr($note['body'], 0, 50)) . '...';

        view('notes/edit', [
            'title' => $title,
            'note' => $note,
        ]);
    }
}