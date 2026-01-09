<?php

namespace controllers\notes;
require_once __DIR__ . '/../../database.php';

use core\Response;
use core\Validator;
class DeleteController
{
    public function delete() {
        // Check if this is a DELETE request (via POST method override)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'DELETE') {
            abort(Response::METHOD_NOT_ALLOWED, 'Invalid request method');
        }

        $id = $_POST['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            abort(Response::NOT_FOUND, 'Invalid note ID');
        }

        // Get the note first to check authorization
        $db = connectToDatabase();
        $note = fetchNoteById($db, $id);

        // Check authorization - user must own the note
        authorize($note['user_id'] == CURRENT_USER_ID, 'You are not authorized to delete this note');

        // Delete the note
        deleteNote($db, $id, CURRENT_USER_ID);

        // Redirect to notes list with success message
        header('Location: ' . url('notes') . '?success=Note+deleted+successfully');
        exit();
    }
}