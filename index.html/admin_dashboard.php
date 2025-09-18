<?php
require 'db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }

// create election
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['create_election'])) {
  $title = $_POST['title']; 
  $desc = $_POST['description']; 
  $s = $_POST['start_date']; 
  $e = $_POST['end_date'];
  $ins = $pdo->prepare("INSERT INTO elections (title,description,start_date,end_date) VALUES (?,?,?,?)");
  $ins->execute([$title,$desc,$s,$e]);
}

// add candidate
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_candidate'])) {
  $election_id = intval($_POST['election_id']); 
  $name = $_POST['name']; 
  $details = $_POST['details'];
  $ins = $pdo->prepare("INSERT INTO candidates (election_id,name,details) VALUES (?,?,?)");
  $ins->execute([$election_id,$name,$details]);
}

$elections = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard - Online Voting</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #2b5876, #4e4376);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      color: white;
    }
    .navbar {
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(12px);
    }
    .navbar-brand img {
      height: 50px;
      margin-right: 10px;
    }
    .card {
      background: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 15px;
      backdrop-filter: blur(10px);
      color: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      margin-bottom: 20px;
    }
    .card h4 {
      color: #fff;
      font-weight: 600;
    }
    .form-control, .form-select {
      border-radius: 10px;
      border: none;
      padding: 12px;
      box-shadow: inset 0 2px 5px rgba(0,0,0,0.3);
    }
    .btn {
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 20px;
      transition: all 0.2s ease-in-out;
    }
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    footer {
      margin-top: 30px;
      text-align: center;
      color: #ddd;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="image/bec_logo.png" alt="BEC Logo"> 
      <span>Bangladesh Election Commission</span>
    </a>
    <div class="ms-auto">
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </nav>

  <!-- Main Container -->
  <div class="container py-5">
    <h2 class="text-center mb-4">🗳 Admin Dashboard</h2>

    <!-- Create Election -->
    <div class="card p-4">
      <h4>Create Election</h4>
      <form method="post" class="mt-3">
        <input type="hidden" name="create_election" value="1">
        <div class="mb-3">
          <input name="title" class="form-control" placeholder="Election Title" required>
        </div>
        <div class="mb-3">
          <textarea name="description" class="form-control" placeholder="Election Description"></textarea>
        </div>
        <div class="row g-3">
          <div class="col">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="col">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>
        </div>
        <button class="btn btn-primary mt-3">➕ Create Election</button>
      </form>
    </div>

    <!-- Add Candidate -->
    <div class="card p-4">
      <h4>Add Candidate</h4>
      <form method="post" class="mt-3">
        <input type="hidden" name="add_candidate" value="1">
        <div class="mb-3">
          <select name="election_id" class="form-select" required>
            <option value="">Select Election</option>
            <?php foreach($elections as $el): ?>
              <option value="<?= $el['id'] ?>"><?= htmlspecialchars($el['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <input name="name" class="form-control" placeholder="Candidate Name" required>
        </div>
        <div class="mb-3">
          <textarea name="details" class="form-control" placeholder="Candidate Details"></textarea>
        </div>
        <button class="btn btn-success">➕ Add Candidate</button>
      </form>
    </div>

    <div class="text-center">
      <a class="btn btn-info" href="admin_elections.php">📋 View Elections & Candidates</a>
    </div>
  </div>

  <footer>
    © 2025 Bangladesh Election Commission | Online Voting System
  </footer>

</body>
</html>
