<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndoSaga - Connection Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .test-section {
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-left: 4px solid #2196F3;
            border-radius: 4px;
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
        .error {
            color: #f44336;
            font-weight: bold;
        }
        .warning {
            color: #ff9800;
            font-weight: bold;
        }
        pre {
            background: #263238;
            color: #aed581;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        .badge-success { background: #4CAF50; color: white; }
        .badge-error { background: #f44336; color: white; }
        .badge-warning { background: #ff9800; color: white; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏡 IndoSaga Furniture - Connection Test</h1>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        $results = [];
        
        // Test 1: PHP Version
        echo "<div class='test-section'>";
        echo "<h2>1. PHP Version Check</h2>";
        $phpVersion = PHP_VERSION;
        if (version_compare($phpVersion, '7.4.0', '>=')) {
            echo "<p class='success'>✅ PHP Version: {$phpVersion} (Compatible)</p>";
            $results['php'] = true;
        } else {
            echo "<p class='error'>❌ PHP Version: {$phpVersion} (Requires 7.4+)</p>";
            $results['php'] = false;
        }
        echo "</div>";
        
        // Test 2: Required Extensions
        echo "<div class='test-section'>";
        echo "<h2>2. PHP Extensions Check</h2>";
        $required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'curl'];
        $all_extensions_ok = true;
        
        foreach ($required_extensions as $ext) {
            if (extension_loaded($ext)) {
                echo "<p class='success'>✅ {$ext} - Loaded</p>";
            } else {
                echo "<p class='error'>❌ {$ext} - Missing</p>";
                $all_extensions_ok = false;
            }
        }
        $results['extensions'] = $all_extensions_ok;
        echo "</div>";
        
        // Test 3: Environment Variables
        echo "<div class='test-section'>";
        echo "<h2>3. Environment Variables Check</h2>";
        
        // Try to load .env file
        if (file_exists(__DIR__ . '/.env')) {
            $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0 || empty(trim($line))) continue;
                $parts = explode('=', $line, 2);
                if (count($parts) === 2) {
                    $_ENV[trim($parts[0])] = trim($parts[1]);
                    putenv(trim($parts[0]) . '=' . trim($parts[1]));
                }
            }
            echo "<p class='success'>✅ .env file loaded</p>";
        } else {
            echo "<p class='warning'>⚠️ .env file not found - using environment variables</p>";
        }
        
        $env_vars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
        $all_env_ok = true;
        
        foreach ($env_vars as $var) {
            $value = getenv($var) ?: ($_ENV[$var] ?? null);
            if ($value) {
                $masked = $var === 'DB_PASSWORD' ? str_repeat('*', strlen($value)) : $value;
                echo "<p class='success'>✅ {$var}: {$masked}</p>";
            } else {
                echo "<p class='error'>❌ {$var}: Not set</p>";
                $all_env_ok = false;
            }
        }
        $results['env'] = $all_env_ok;
        echo "</div>";
        
        // Test 4: Database Connection
        echo "<div class='test-section'>";
        echo "<h2>4. Database Connection Test</h2>";
        
        try {
            require_once __DIR__ . '/api/database/mysql_connection.php';
            $db = MySQLConnection::getInstance();
            echo "<p class='success'>✅ Database connection successful!</p>";
            
            // Test query
            $tables = $db->fetchAll("SHOW TABLES");
            echo "<p class='success'>✅ Found " . count($tables) . " tables in database</p>";
            
            if (count($tables) > 0) {
                echo "<details><summary>View Tables</summary><pre>";
                foreach ($tables as $table) {
                    echo "  - " . current($table) . "\n";
                }
                echo "</pre></details>";
            }
            
            // Test data
            $products = $db->fetchAll("SELECT COUNT(*) as count FROM products");
            $categories = $db->fetchAll("SELECT COUNT(*) as count FROM categories");
            
            echo "<p class='success'>✅ Products: " . $products[0]['count'] . "</p>";
            echo "<p class='success'>✅ Categories: " . $categories[0]['count'] . "</p>";
            
            $results['database'] = true;
            
        } catch (Exception $e) {
            echo "<p class='error'>❌ Database connection failed!</p>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
            $results['database'] = false;
        }
        echo "</div>";
        
        // Test 5: API Endpoints
        echo "<div class='test-section'>";
        echo "<h2>5. API Endpoints Test</h2>";
        $api_endpoints = [
            '/api/categories' => 'Categories',
            '/api/products' => 'Products',
            '/api/products/featured' => 'Featured Products'
        ];
        
        foreach ($api_endpoints as $endpoint => $name) {
            $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                   '://' . $_SERVER['HTTP_HOST'] . $endpoint;
            echo "<p><a href='{$url}' target='_blank'>{$name}</a>: {$url}</p>";
        }
        echo "</div>";
        
        // Test 6: File Permissions
        echo "<div class='test-section'>";
        echo "<h2>6. File Permissions Check</h2>";
        
        $paths_to_check = [
            'api/storage/uploads' => true,
            'api/storage/logs' => true,
            'api/storage/data' => true,
            'public/uploads' => true
        ];
        
        $all_permissions_ok = true;
        foreach ($paths_to_check as $path => $should_be_writable) {
            $full_path = __DIR__ . '/' . $path;
            if (file_exists($full_path)) {
                $is_writable = is_writable($full_path);
                $perms = substr(sprintf('%o', fileperms($full_path)), -4);
                
                if ($should_be_writable && $is_writable) {
                    echo "<p class='success'>✅ {$path} - Writable (Permissions: {$perms})</p>";
                } elseif ($should_be_writable && !$is_writable) {
                    echo "<p class='error'>❌ {$path} - Not writable (Permissions: {$perms})</p>";
                    $all_permissions_ok = false;
                } else {
                    echo "<p class='success'>✅ {$path} - Exists (Permissions: {$perms})</p>";
                }
            } else {
                echo "<p class='warning'>⚠️ {$path} - Directory not found</p>";
                $all_permissions_ok = false;
            }
        }
        $results['permissions'] = $all_permissions_ok;
        echo "</div>";
        
        // Summary
        echo "<div class='test-section'>";
        echo "<h2>📊 Test Summary</h2>";
        
        $total_tests = count($results);
        $passed_tests = count(array_filter($results));
        $percentage = round(($passed_tests / $total_tests) * 100);
        
        echo "<p><strong>Tests Passed:</strong> {$passed_tests} / {$total_tests} ({$percentage}%)</p>";
        
        if ($percentage == 100) {
            echo "<p class='success'>🎉 All tests passed! Your deployment is ready.</p>";
            echo "<a href='/' class='btn'>Go to Homepage →</a>";
        } elseif ($percentage >= 75) {
            echo "<p class='warning'>⚠️ Most tests passed. Check warnings above.</p>";
        } else {
            echo "<p class='error'>❌ Several tests failed. Please fix the issues above.</p>";
        }
        
        echo "</div>";
        
        // System Info
        echo "<div class='test-section'>";
        echo "<h2>📋 System Information</h2>";
        echo "<pre>";
        echo "PHP Version: " . PHP_VERSION . "\n";
        echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "\n";
        echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
        echo "Current Directory: " . __DIR__ . "\n";
        echo "Server Name: " . ($_SERVER['SERVER_NAME'] ?? 'Unknown') . "\n";
        echo "</pre>";
        echo "</div>";
        ?>
        
        <p style="text-align: center; margin-top: 30px; color: #999;">
            <small>⚠️ Delete this file (test-connection.php) after testing for security</small>
        </p>
    </div>
</body>
</html>
