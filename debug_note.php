<?php
// debug_note_detailed.php

require_once 'config.php';
require_once 'database.php';
require_once 'Response.php';
require_once 'Validator.php';

echo "<h1>Detailed Note Creation Debug</h1>";

// Test 1: Check constants
echo "<h2>1. Configuration Check</h2>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "CURRENT_USER_ID: " . CURRENT_USER_ID . "<br>";

// Test 2: Database connection
echo "<h2>2. Database Connection Test</h2>";
try {
    $db = connectToDatabase();
    echo "Database connection: <span style='color:green'>SUCCESS</span><br>";

    // Test if we can query the notes table
    echo "<h3>2a. Test query on notes table</h3>";
    $testQuery = $db->query("SELECT COUNT(*) as count FROM notes");
    $count = $db->fetchColumn("SELECT COUNT(*) FROM notes");
    echo "Total notes in table: " . $count . "<br>";

    // Test 3: Try a direct INSERT query
    echo "<h2>3. Direct INSERT Test</h2>";
    $testBody = "Direct test note at " . date('Y-m-d H:i:s');

    echo "Test body: '" . htmlspecialchars($testBody) . "'<br>";
    echo "Test body length: " . strlen($testBody) . "<br>";
    echo "Test user ID: " . CURRENT_USER_ID . "<br>";

    try {
        // Try direct query first
        $result = $db->query(
            'INSERT INTO `notes` (body, user_id, created_at) VALUES (?, ?, NOW())',
            [$testBody, CURRENT_USER_ID]
        );

        $lastId = $db->lastInsertId();
        echo "Direct INSERT: <span style='color:green'>SUCCESS</span> (ID: $lastId)<br>";

        // Verify it was inserted
        $verify = $db->fetch("SELECT * FROM notes WHERE id = ?", [$lastId]);
        if ($verify) {
            echo "Verification: <span style='color:green'>SUCCESS</span><br>";
            echo "Retrieved user_id: " . $verify['user_id'] . "<br>";

            // Clean up
            $db->query("DELETE FROM notes WHERE id = ?", [$lastId]);
            echo "Test note cleaned up<br>";
        } else {
            echo "Verification: <span style='color:red'>FAILED</span><br>";
        }

    } catch (Exception $e) {
        echo "Direct INSERT: <span style='color:red'>FAILED - " . htmlspecialchars($e->getMessage()) . "</span><br>";
        echo "Error Code: " . $e->getCode() . "<br>";
    }

    // Test 4: Test the createNote function
    echo "<h2>4. Test createNote Function</h2>";
    $testBody2 = "Function test note at " . date('Y-m-d H:i:s');
    $noteId = createNote($db, $testBody2, CURRENT_USER_ID);

    if ($noteId) {
        echo "createNote: <span style='color:green'>SUCCESS</span> (ID: $noteId)<br>";

        // Clean up
        $db->query("DELETE FROM notes WHERE id = ?", [$noteId]);
        echo "Test note cleaned up<br>";
    } else {
        echo "createNote: <span style='color:red'>FAILED</span><br>";
    }

    // Test 5: Check table constraints
    echo "<h2>5. Table Constraints Check</h2>";
    $constraints = $db->fetchAll("
        SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'notes'
        ORDER BY ORDINAL_POSITION
    ");

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Column</th><th>Type</th><th>Nullable</th><th>Default</th><th>Extra</th></tr>";
    foreach ($constraints as $col) {
        echo "<tr>";
        echo "<td>" . $col['COLUMN_NAME'] . "</td>";
        echo "<td>" . $col['COLUMN_TYPE'] . "</td>";
        echo "<td>" . $col['IS_NULLABLE'] . "</td>";
        echo "<td>" . ($col['COLUMN_DEFAULT'] ?? 'NULL') . "</td>";
        echo "<td>" . $col['EXTRA'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Test 6: Check foreign keys if any
    echo "<h2>6. Foreign Key Constraints</h2>";
    try {
        $fks = $db->fetchAll("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                CONSTRAINT_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'notes'
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        if ($fks) {
            echo "<ul>";
            foreach ($fks as $fk) {
                echo "<li>" . $fk['CONSTRAINT_NAME'] . ": " .
                    $fk['COLUMN_NAME'] . " → " .
                    $fk['REFERENCED_TABLE_NAME'] . "." .
                    $fk['REFERENCED_COLUMN_NAME'] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "No foreign key constraints found<br>";
        }
    } catch (Exception $e) {
        echo "Could not check foreign keys: " . htmlspecialchars($e->getMessage()) . "<br>";
    }

} catch (Exception $e) {
    echo "Database connection: <span style='color:red'>FAILED - " . htmlspecialchars($e->getMessage()) . "</span><br>";
}

// Check PHP error log location
echo "<h2>7. PHP Error Log Info</h2>";
echo "error_log() default: " . ini_get('error_log') . "<br>";
echo "display_errors: " . ini_get('display_errors') . "<br>";
echo "log_errors: " . ini_get('log_errors') . "<br>";

// Create a simple test note via the web interface simulation
echo "<h2>8. Simulating Web Form Submission</h2>";
echo "<form method='POST' action='' style='background:#f0f0f0; padding:10px;'>";
echo "<h3>Test Form (will not actually submit)</h3>";
echo "Body: <textarea name='body' rows='3' cols='50'>Test note from debug script</textarea><br>";
echo "<input type='submit' value='Test Submit'>";
echo "</form>";