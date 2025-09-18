 <?php
require 'db.php';

// admin
$adminUser = 'sanjit';
$adminPass = '1234';
$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->execute([$adminUser]);
if (!$stmt->fetch()) {
    $hash = password_hash($adminPass, PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)")->execute([$adminUser, $hash]);
}

// demo voters (ensure age >= 18)
$demo = [
  ['Voter One','voter1@example.com','1998-05-10','NID1000001','voter123'],
  ['Voter Two','voter2@example.com','1995-02-20','NID1000002','voter123']
];

$ins = $pdo->prepare("INSERT IGNORE INTO users (name,email,nid,dob,password) VALUES (?,?,?,?,?)");
foreach ($demo as $d) {
    $ins->execute([$d[0], $d[1], $d[3], $d[2], password_hash($d[4], PASSWORD_DEFAULT)]);
}

echo "Admin and demo voters created. Admin: $adminUser / $adminPass. PLEASE DELETE admin_seed.php";
