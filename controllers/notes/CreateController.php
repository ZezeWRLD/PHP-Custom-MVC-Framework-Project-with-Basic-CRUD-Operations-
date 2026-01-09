<?php
// controllers/CreateController.php
Namespace controllers\notes;
require_once __DIR__ . '/../../database.php';
use core\Response;
use core\Validator;

class CreateController{
public function create(){
    $errors = [];
    $title = 'Create Note';

// Debug: Log when controller loads
    error_log("=== CreateController.php LOADED ===");
    error_log("CURRENT_USER_ID: " . CURRENT_USER_ID);
    error_log("REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? 'NOT SET'));

// Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        error_log("=== FORM SUBMISSION DETECTED ===");
        error_log("POST data: " . print_r($_POST, true));
        error_log("Body received: '" . ($_POST['body'] ?? 'EMPTY') . "'");
        error_log("Body length: " . strlen($_POST['body'] ?? ''));

        // Validate input
        $body = $_POST['body'] ?? '';
        if (!Validator::string($body, 1, 1000)) {
            $errors['body'] = 'A note body of 1 to 1000 characters is required.';
            error_log("VALIDATION FAILED: " . $errors['body']);
            error_log("Body after trim: '" . trim($body) . "'");
            error_log("Trimmed length: " . strlen(trim($body)));
        } else {
            error_log("VALIDATION PASSED");
        }

        if (empty($errors)) {
            error_log("No validation errors, attempting to save...");

            try {
                $db = connectToDatabase();
                error_log("Database connected successfully");

                // Use the constant from config.php
                $noteId = createNote($db, $body, CURRENT_USER_ID);
                error_log("createNote returned: " . ($noteId ? "ID $noteId" : "FALSE"));

                if ($noteId) {
                    error_log("SUCCESS: Note created with ID: $noteId");
                    error_log("Redirecting to: " . url('note?id=' . $noteId));

                    // Redirect to the newly created note
                    header('Location: ' . url('note?id=' . $noteId));
                    exit;
                } else {
                    $errors['body'] = 'Failed to save note. Please try again.';
                    error_log("FAILED: createNote returned false");
                }
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                $errors['body'] = 'Database error: ' . htmlspecialchars($errorMessage);
                error_log("EXCEPTION: " . $errorMessage);
            }
        } else {
            error_log("Validation errors present, not saving");
        }
    } else {
        error_log("GET request, showing form");
    }

// Display the form
    try {
        view('notes/create', [
            'title' => $title,
            'errors' => $errors,
            'old' => $_POST
        ]);
    } catch (\Exception $e) {
        error_log("EXCEPTION: " . $e->getMessage());
    }

    error_log("=== CreateController.php COMPLETE ===");
 }
}


