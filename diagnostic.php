<?php
/**
 * Diagnostic Tool - Remove this file after deployment is successful!
 * Access: http://yourdomain.com/diagnostic.php
 */

// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title>LavaLust Diagnostic Tool</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #014421; }
        .section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #014421; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: #666; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        td:first-child { font-weight: bold; width: 200px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 LavaLust Deployment Diagnostic</h1>
        <p class="info"><strong>Note:</strong> Delete this file (diagnostic.php) after successful deployment!</p>

        <!-- PHP Version -->
        <div class="section">
            <h2>PHP Configuration</h2>
            <table>
                <tr>
                    <td>PHP Version</td>
                    <td><?php echo PHP_VERSION; ?> <?php echo version_compare(PHP_VERSION, '7.4', '>=') ? '<span class="success">✓ OK</span>' : '<span class="error">✗ Too Old</span>'; ?></td>
                </tr>
                <tr>
                    <td>Server Software</td>
                    <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
                </tr>
                <tr>
                    <td>Document Root</td>
                    <td><?php echo $_SERVER['DOCUMENT_ROOT']; ?></td>
                </tr>
            </table>
        </div>

        <!-- URL Detection -->
        <div class="section">
            <h2>URL Configuration</h2>
            <table>
                <tr>
                    <td>Protocol</td>
                    <td><?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'HTTPS' : 'HTTP'; ?></td>
                </tr>
                <tr>
                    <td>Host</td>
                    <td><?php echo $_SERVER['HTTP_HOST']; ?></td>
                </tr>
                <tr>
                    <td>Script Name</td>
                    <td><?php echo $_SERVER['SCRIPT_NAME']; ?></td>
                </tr>
                <tr>
                    <td>Detected Base URL</td>
                    <td>
                        <?php 
                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
                        $host = $_SERVER['HTTP_HOST'];
                        $script_name = $_SERVER['SCRIPT_NAME'];
                        $base_path = str_replace('diagnostic.php', '', $script_name);
                        $detected_base_url = $protocol . $host . $base_path;
                        echo '<strong>' . $detected_base_url . '</strong>';
                        ?>
                    </td>
                </tr>
            </table>
        </div>

        <!-- File Permissions -->
        <div class="section">
            <h2>File & Directory Permissions</h2>
            <table>
                <?php
                $paths_to_check = [
                    'app/runtime/sessions/' => 'Sessions Directory',
                    'public/uploads/images/' => 'Images Upload Directory',
                    'public/uploads/videos/' => 'Videos Upload Directory',
                    '.htaccess' => '.htaccess File',
                    'index.php' => 'Index File',
                    'app/config/config.php' => 'Config File',
                    'app/config/database.php' => 'Database Config',
                ];

                foreach ($paths_to_check as $path => $label) {
                    $full_path = __DIR__ . '/' . $path;
                    $exists = file_exists($full_path);
                    $writable = is_writable($full_path);
                    $perms = $exists ? substr(sprintf('%o', fileperms($full_path)), -4) : 'N/A';
                    
                    echo '<tr>';
                    echo '<td>' . $label . '</td>';
                    echo '<td>';
                    if ($exists) {
                        echo '<span class="success">✓ Exists</span> | ';
                        echo 'Permissions: ' . $perms . ' | ';
                        if (strpos($path, 'sessions') !== false || strpos($path, 'uploads') !== false) {
                            echo $writable ? '<span class="success">✓ Writable</span>' : '<span class="error">✗ Not Writable</span>';
                        } else {
                            echo 'Readable: ' . (is_readable($full_path) ? '<span class="success">✓</span>' : '<span class="error">✗</span>');
                        }
                    } else {
                        echo '<span class="error">✗ Not Found</span>';
                    }
                    echo '</td>';
                    echo '</tr>';
                }
                ?>
            </table>
        </div>

        <!-- Database Connection Test -->
        <div class="section">
            <h2>Database Connection</h2>
            <?php
            if (file_exists('app/config/database.php')) {
                include 'app/config/database.php';
                if (isset($database['main'])) {
                    $db = $database['main'];
                    echo '<table>';
                    echo '<tr><td>Driver</td><td>' . $db['driver'] . '</td></tr>';
                    echo '<tr><td>Host</td><td>' . $db['hostname'] . '</td></tr>';
                    echo '<tr><td>Port</td><td>' . $db['port'] . '</td></tr>';
                    echo '<tr><td>Database</td><td>' . $db['database'] . '</td></tr>';
                    echo '<tr><td>Username</td><td>' . $db['username'] . '</td></tr>';
                    
                    // Try connection
                    try {
                        $dsn = $db['driver'] . ':host=' . $db['hostname'] . ';port=' . $db['port'] . ';dbname=' . $db['database'] . ';charset=' . $db['charset'];
                        $pdo = new PDO($dsn, $db['username'], $db['password']);
                        echo '<tr><td>Connection Status</td><td><span class="success">✓ Connected Successfully!</span></td></tr>';
                    } catch (PDOException $e) {
                        echo '<tr><td>Connection Status</td><td><span class="error">✗ Failed: ' . $e->getMessage() . '</span></td></tr>';
                    }
                    echo '</table>';
                }
            } else {
                echo '<p class="error">Database config file not found!</p>';
            }
            ?>
        </div>

        <!-- Required Extensions -->
        <div class="section">
            <h2>Required PHP Extensions</h2>
            <table>
                <?php
                $required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'session', 'fileinfo'];
                foreach ($required_extensions as $ext) {
                    $loaded = extension_loaded($ext);
                    echo '<tr>';
                    echo '<td>' . $ext . '</td>';
                    echo '<td>' . ($loaded ? '<span class="success">✓ Loaded</span>' : '<span class="error">✗ Not Loaded</span>') . '</td>';
                    echo '</tr>';
                }
                ?>
            </table>
        </div>

        <!-- Test Routes -->
        <div class="section">
            <h2>Quick Route Tests</h2>
            <p>Try accessing these URLs:</p>
            <ul>
                <li><a href="<?php echo $detected_base_url; ?>" target="_blank">Home/Login Page</a></li>
                <li><a href="<?php echo $detected_base_url; ?>auth/register" target="_blank">Registration Page</a></li>
                <li><a href="<?php echo $detected_base_url; ?>users/user-page" target="_blank">User Dashboard (requires login)</a></li>
            </ul>
        </div>

        <div class="section">
            <h2>✅ Next Steps</h2>
            <ol>
                <li>Verify all sections show <span class="success">✓ OK</span></li>
                <li>Fix any <span class="error">✗ errors</span> shown above</li>
                <li>Set writable directories to 777 permissions if needed</li>
                <li>Update database credentials in <code>app/config/database.php</code></li>
                <li>Test the routes listed above</li>
                <li><strong>DELETE this diagnostic.php file for security!</strong></li>
            </ol>
        </div>
    </div>
</body>
</html>
