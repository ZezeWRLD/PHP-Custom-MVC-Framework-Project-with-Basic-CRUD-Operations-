<?php
// database.php

use core\Database;
use core\Response;

require_once __DIR__ . '/Database.php';

function connectToDatabase() {
    global $databaseConfig, $databaseUsername, $databasePassword, $pdoOptions;

    try {
        $db = new Database($databaseConfig, $databaseUsername, $databasePassword, $pdoOptions);
        return $db;
    } catch (PDOException $e) {
        // You might want to log this error in production
        error_log("Database connection failed: " . $e->getMessage());
        abort(500, 'Database connection failed');
        die("Database connection failed: " . $e->getMessage());
    }
}

function fetchAllPosts($db) {
    try {
        return $db->fetchAll('SELECT * FROM `posts` ORDER BY id DESC');
    } catch (PDOException $e) {
        // Log error or handle appropriately
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

function fetchPostById($db, $id) {
    try {
        return $db->fetch('SELECT * FROM `posts` WHERE id = ?', [$id]);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}
function fetchAllNotes($db) {
    try {
        return $db->fetchAll('SELECT * FROM `notes` ORDER BY id DESC');
    } catch (PDOException $e) {
        // Log error or handle appropriately
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

function fetchNoteById($db, $id) {
    global $currentUserId; // Use the global variable

    try {
        $result = $db->fetch('SELECT * FROM `notes` WHERE id = ?', [$id]);

        if (!$result) {
            abort(Response::NOT_FOUND,'Note not found');
        }

        // Check authorization
        if ($result['user_id'] != $currentUserId) {
            abort(Response::FORBIDDEN,'You are not authorized to view this note');
        }

        return $result;
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        abort(Response::INTERNAL_SERVER_ERROR, 'Database error' );
        die("Database error: " . $e->getMessage());
    }
}

function createNote($db, $body, $userId) {
    error_log("DEBUG createNote called with:");
    error_log("  - Body: '" . substr($body, 0, 50) . "'...");
    error_log("  - Body length: " . strlen($body));
    error_log("  - User ID: $userId");

    try {
        // Trim the body to avoid whitespace issues
        $body = trim($body);
        error_log("  - Body after trim: '" . $body . "'");
        error_log("  - Trimmed length: " . strlen($body));

        if (empty($body)) {
            error_log("ERROR: Body is empty after trimming!");
            return false;
        }

        // Execute the query
        error_log("  - Executing INSERT query...");
        $result = $db->query(
            'INSERT INTO `notes` (body, user_id) VALUES (?, ?)',
            [$body, $userId]
        );

        $lastId = $db->lastInsertId();
        error_log("  - SUCCESS: Note created with ID: $lastId");

        return $lastId;
    } catch (PDOException $e) {
        error_log("ERROR in createNote: " . $e->getMessage());
        error_log("Error Code: " . $e->getCode());
        if (isset($e->errorInfo)) {
            error_log("Error Info: " . print_r($e->errorInfo, true));
        }
        return false;
    }
}
// Additional helper functions
function fetchPostsByUser($db, $userId, $limit = 10) {
    try {
        return $db->fetchAll(
            'SELECT * FROM `posts` WHERE user_id = ? ORDER BY created_at DESC LIMIT ?',
            [$userId, $limit]
        );
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

function createPost($db, $title, $content, $userId) {
    try {
        $db->query(
            'INSERT INTO `posts` (title, content, user_id, created_at) VALUES (?, ?, ?, NOW())',
            [$title, $content, $userId]
        );
        return $db->lastInsertId();
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}
function updateNote($db, $id, $body, $userId) {
    return $db->query(
        "UPDATE notes SET body = :body WHERE id = :id AND user_id = :user_id",
        [
            'body' => $body,
            'id' => $id,
            'user_id' => $userId
        ]
    );
}

function deleteNote($db, $id, $userId) {
    return $db->query(
        "DELETE FROM notes WHERE id = :id AND user_id = :user_id",
        [
            'id' => $id,
            'user_id' => $userId
        ]
    );
}