<?php
// diagnose_form.php
use core\Validator;

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

echo "<h1>Form Submission Diagnostic</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Script: " . $_SERVER['PHP_SELF'] ?? basename(__FILE__) . "</p>";

// Test 1: Check URL generation
echo "<h2>1. URL Generation Test</h2>";
echo "url('notes/create'): " . url('notes/create') . "<br>";
echo "Expected: /Pagelinksphp/notes/create<br>";

// Test 2: Check all SERVER variables
echo "<h2>2. SERVER Variables</h2>";
echo "<pre>";
echo "REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? 'NOT SET') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'NOT SET') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NOT SET') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NOT SET') . "\n";
echo "</pre>";

// Test 3: Check if this is a POST request
$isPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
echo "<h2>3. Request Method Check</h2>";
echo "Is POST request: " . ($isPost ? 'YES' : 'NO') . "<br>";

// Test 4: Show form
echo "<h2>4. Test Form</h2>";
echo "<form action='' method='POST'>";
echo "<textarea name='body' rows='4' cols='50'>Test content here</textarea><br>";
echo "<input type='submit' name='test_submit' value='Submit Test Form'>";
echo "</form>";

// Test 5: Handle form submission
if ($isPost) {
    echo "<h2>5. Form Submission Results</h2>";
    echo "<pre>POST data: ";
    print_r($_POST);
    echo "</pre>";

    if (isset($_POST['body'])) {
        require_once 'database.php';
        require_once 'Response.php';
        require_once 'Validator.php';

        echo "<h3>Creating Note...</h3>";

        try {
            $db = connectToDatabase();
            echo "Database connected: YES<br>";

            $body = $_POST['body'];
            echo "Body to save: '" . htmlspecialchars($body) . "'<br>";
            echo "Body length: " . strlen($body) . "<br>";
            echo "User ID: " . CURRENT_USER_ID . "<br>";

            // Validate
            if (Validator::string($body, 1, 1000)) {
                echo "Validation: PASSED<br>";

                $noteId = createNote($db, $body, CURRENT_USER_ID);

                if ($noteId) {
                    echo "<p style='color:green; font-weight:bold;'>SUCCESS! Note created with ID: $noteId</p>";

                    // Show the note
                    $note = $db->fetch("SELECT * FROM notes WHERE id = ?", [$noteId]);
                    echo "<pre>Created note: ";
                    print_r($note);
                    echo "</pre>";

                    // Clean up
                    $db->query("DELETE FROM notes WHERE id = ?", [$noteId]);
                    echo "<p>Test note cleaned up</p>";
                } else {
                    echo "<p style='color:red; font-weight:bold;'>FAILED: createNote returned false</p>";
                }
            } else {
                echo "<p style='color:red;'>Validation FAILED</p>";
                echo "Trimmed body: '" . trim($body) . "'<br>";
                echo "Trimmed length: " . strlen(trim($body)) . "<br>";
            }
        } catch (Exception $e) {
            echo "<p style='color:red; font-weight:bold;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p style='color:orange;'>No 'body' field in POST data</p>";
    }
}

// Test 6: Check file paths
echo "<h2>6. File Paths Check</h2>";
echo "ROOT_PATH: " . ROOT_PATH . "<br>";
echo "VIEWS_PATH: " . VIEWS_PATH . "<br>";
echo "PARTIALS_PATH: " . PARTIALS_PATH . "<br>";

// Test 7: Check if we can load the actual noteCreate controller
echo "<h2>7. Test Loading CreateController.php Controller</h2>";
$controllerPath = ROOT_PATH . 'controllers/CreateController.php';
if (file_exists($controllerPath)) {
    echo "Controller exists at: $controllerPath<br>";

    // Try to simulate what the router does
    echo "<h3>Simulating Router...</h3>";

    // Capture output
    ob_start();
    require_once $controllerPath;
    $output = ob_get_clean();

    echo "<pre>Controller output (first 500 chars):\n" .
        htmlspecialchars(substr($output, 0, 500)) . "...</pre>";
} else {
    echo "<span style='color:red;'>Controller NOT FOUND at: $controllerPath</span><br>";
}