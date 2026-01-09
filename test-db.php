<?php

use core\Database;

require_once 'config.php';
require_once 'Database.php';

try {
    echo "<h2>🔍 Database Connection Test</h2>";

    // First, let's connect without specifying a database to see what's available
    $tempConfig = $databaseConfig;
    unset($tempConfig['database']); // Remove database name temporarily

    $tempDb = new Database($tempConfig, $databaseUsername, $databasePassword, $pdoOptions);

    // List all available databases
    echo "<h3>📊 Available Databases:</h3>";
    $databases = $tempDb->fetchAll("SHOW DATABASES");

    if (!empty($databases)) {
        echo "<ul>";
        foreach ($databases as $db) {
            $dbName = reset($db);
            $isCurrent = ($dbName === $databaseConfig['database']) ? " 🟢 (Current)" : "";
            echo "<li>" . htmlspecialchars($dbName) . $isCurrent . "</li>";
        }
        echo "</ul>";
    }

    // Now try to connect to the specified database
    echo "<h3>🔗 Connecting to database: '" . htmlspecialchars($databaseConfig['database']) . "'</h3>";

    $db = new Database($databaseConfig, $databaseUsername, $databasePassword, $pdoOptions);
    echo "<p style='color: green;'>✅ Connected to database successfully!</p>";

    // Show DSN string
    $dsn = 'mysql:' . str_replace('&', ';', http_build_query($databaseConfig, '', ';'));
    echo "<p><strong>DSN:</strong> " . htmlspecialchars($dsn) . "</p>";

    // List tables in the selected database
    echo "<h3>📋 Tables in database:</h3>";
    $tables = $db->fetchAll("SHOW TABLES");

    if (!empty($tables)) {
        echo "<ul>";
        foreach ($tables as $table) {
            $tableName = reset($table);
            echo "<li>" . htmlspecialchars($tableName) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ No tables found</p>";
    }

    // Try to query the posts table
    echo "<h3>📝 Testing posts table:</h3>";
    try {
        $posts = $db->fetchAll('SELECT * FROM posts ORDER BY id DESC');
        echo "<p>Number of posts found: " . count($posts) . "</p>";

        if (!empty($posts)) {
            echo "<h4>Sample Posts:</h4>";
            echo "<ul>";
            foreach ($posts as $post) {
                echo "<li>";
                echo "<strong>" . htmlspecialchars($post['title'] ?? 'No title') . "</strong><br>";
                echo "ID: " . htmlspecialchars($post['id'] ?? 'N/A') . "<br>";
                if (isset($post['content'])) {
                    echo "Content: " . htmlspecialchars(substr($post['content'], 0, 100)) . "...";
                }
                echo "</li>";
            }
            echo "</ul>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";

        // Try alternative table names
        echo "<h4>🔄 Trying alternative table names:</h4>";
        $possibleTables = ['posts', 'Posts', 'POSTS', 'post', 'Post', 'POST'];
        $found = false;

        foreach ($possibleTables as $table) {
            try {
                $test = $db->fetchAll("SELECT COUNT(*) as cnt FROM `$table`");
                echo "<p>Table '$table': " . $test[0]['cnt'] . " rows</p>";
                $found = true;

                // Show data from this table
                $data = $db->fetchAll("SELECT * FROM `$table` LIMIT 3");
                if (!empty($data)) {
                    echo "<p>Columns in '$table': " . implode(', ', array_keys($data[0])) . "</p>";
                }
            } catch (Exception $e2) {
                // Table doesn't exist, continue
            }
        }

        if (!$found) {
            echo "<p style='color: red;'>No posts table found with any name variation</p>";
        }
    }

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Database error:</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";

    echo "<h3>What to check:</h3>";
    echo "<ol>";
    echo "<li>Is MySQL server running?</li>";
    echo "<li>Does database '" . htmlspecialchars($databaseConfig['database']) . "' exist?</li>";
    echo "<li>Are username/password correct?</li>";
    echo "</ol>";

    // Show all available databases to help debug
    try {
        $tempConfig = $databaseConfig;
        unset($tempConfig['database']);
        $tempDb = new Database($tempConfig, $databaseUsername, $databasePassword, $pdoOptions);
        $databases = $tempDb->fetchAll("SHOW DATABASES");

        echo "<h3>Available databases:</h3>";
        echo "<ul>";
        foreach ($databases as $db) {
            echo "<li>" . htmlspecialchars(reset($db)) . "</li>";
        }
        echo "</ul>";
    } catch (Exception $e2) {
        echo "<p>Cannot list databases: " . htmlspecialchars($e2->getMessage()) . "</p>";
    }
}