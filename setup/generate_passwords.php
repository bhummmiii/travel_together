<?php
/**
 * Run this script ONCE from CLI or browser to generate correct bcrypt hashes.
 * Then update the SQL file / run the UPDATE queries below.
 *
 * Usage: php generate_passwords.php
 *        OR visit http://localhost/incredible-india-tms/setup/generate_passwords.php
 */

$adminPassword = 'Admin@1234';
$userPassword  = 'User@1234';

$adminHash = password_hash($adminPassword, PASSWORD_DEFAULT);
$userHash  = password_hash($userPassword, PASSWORD_DEFAULT);

echo "<pre>";
echo "Admin Password Hash (Admin@1234):\n$adminHash\n\n";
echo "User Password Hash (User@1234):\n$userHash\n\n";
echo "Run these SQL queries to update passwords:\n\n";
echo "UPDATE \`admin\` SET Password = '$adminHash' WHERE UserName = 'admin';\n";
echo "UPDATE \`tblusers\` SET Password = '$userHash';\n";
echo "</pre>";

// Auto-apply if DB is available
require_once dirname(__DIR__) . '/includes/config.php';
try {
    $pdo->prepare("UPDATE \`admin\` SET Password=:p WHERE UserName='admin'")->execute([':p'=>$adminHash]);
    $pdo->prepare("UPDATE \`tblusers\` SET Password=:p")->execute([':p'=>$userHash]);
    echo "<p style='color:green'><strong>✓ Passwords updated in database successfully!</strong></p>";
    echo "<p><strong>Admin:</strong> username=<code>admin</code>, password=<code>Admin@1234</code><br>";
    echo "<strong>User:</strong> email=<code>rahul@example.com</code>, password=<code>User@1234</code></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Could not auto-update: " . htmlspecialchars($e->getMessage()) . "</p>";
}
