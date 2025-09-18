 <?php 
session_start(); 
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db.php';

// ---- Add Candidate ----
if (isset($_POST['add_candidate'])) {
    $name = $_POST['name'];
    $party = $_POST['party'];
    $election_id = $_POST['election_id'];

    $stmt = $pdo->prepare("INSERT INTO candidates (name, party, election_id) VALUES (?, ?, ?)");
    $stmt->execute([$name, $party, $election_id]);

    $_SESSION['message'] = "✅ Candidate added successfully!";
    header("Location: admin_candidates.php");
    exit();
}

// ---- Delete Candidate ----
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM candidates WHERE id=?");
    $stmt->execute([$id]);

    $_SESSION['message'] = "🗑 Candidate deleted!";
    header("Location: admin_candidates.php");
    exit();
}

// ---- Fetch All Candidates ----
$stmt = $pdo->query("SELECT candidates.*, elections.title AS election_title
                     FROM candidates
                     LEFT JOIN elections ON candidates.election_id = elections.id
                     ORDER BY candidates.created_at DESC");
$candidates = $stmt->fetchAll();

// ---- Fetch All Elections (for dropdown) ----
$stmt = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC");
$elections = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Candidates</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #b8e3c1ff; }
    .container { margin-top: 40px; }
    .card { border-radius: 10px; }
  </style>
</head>
<body>
<div class="container">
<div class="d-flex justify-content-between align-items-center mb-4">
     <img src="image/bec_logo.png" alt="BEC Logo" style="width:40px; margin-right:10px;">
      <h1 class="mb-4">👤 Manage Candidates</h1>
    <a href="admin_panel.php" class="btn btn-secondary">⬅ Back to dashbord</a>
  </div>

  
   

   

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <!-- Add Candidate Form -->
  <div class="card mb-4">
    <div class="card-header">➕ Add New Candidate</div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Candidate Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Party</label>
          <input type="text" name="party" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Election</label>
          <select name="election_id" class="form-control" required>
            <option value="">-- Select Election --</option>
            <?php foreach ($elections as $election): ?>
              <option value="<?= $election['id']; ?>"><?= htmlspecialchars($election['title']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" name="add_candidate" class="btn btn-primary">Save Candidate</button>
      </form>
    </div>
  </div>

  <!-- Candidate List -->
  <div class="card">
    <div class="card-header">📋 All Candidates</div>
    <div class="card-body">
      <table class="table table-bordered">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Party</th>
          <th>Election</th>
          <th>Action</th>
        </tr>
        <?php foreach ($candidates as $candidate): ?>
          <tr>
            <td><?= $candidate['id']; ?></td>
            <td><?= htmlspecialchars($candidate['name']); ?></td>
            <td><?= htmlspecialchars($candidate['party']); ?></td>
            <td><?= htmlspecialchars($candidate['election_title']); ?></td>
            <td>
              <a href="admin_candidates.php?delete=<?= $candidate['id']; ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
</body>
</html>
