<?php

namespace controllers\notes;
require_once __DIR__ . '/../../database.php';

use core\Response;
use core\Validator;
class UpdateController
{
    public function update() {
        // Check if this is a PUT request (via POST method override)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'PUT') {
            abort(Response::METHOD_NOT_ALLOWED, 'Invalid request method');
        }

        $id = $_POST['id'] ?? null;
        $body = $_POST['body'] ?? '';

        if (!$id || !is_numeric($id)) {
            abort(Response::NOT_FOUND, 'Invalid note ID');
        }

        // Get the note first to check authorization
        $db = connectToDatabase();
        $note = fetchNoteById($db, $id);

        // Check authorization - user must own the note
        authorize($note['user_id'] == CURRENT_USER_ID, 'You are not authorized to update this note');

        // Validate input
        $errors = [];

        if (!Validator::string($body, 1, 1000)) {
            $errors['body'] = 'Note body is required and must be between 1 and 1000 characters';
        }

        // If validation errors, show edit form again
        if (!empty($errors)) {
            view('notes/edit', [
                'title' => 'Edit Note',
                'note' => $note,
                'errors' => $errors,
                'body' => $body // Preserve user input
            ]);
            return;
        }

        // Update the note
        updateNote($db, $id, $body, CURRENT_USER_ID);

        // Redirect to the note show page with success message
        header('Location: ' . url('note') . '?id=' . $id . '&success=Note+updated+successfully');
        exit();
    }
}