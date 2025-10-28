<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] != "harib") {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Level Akses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

  <div class="card shadow p-4" style="width: 350px;">
    <h4 class="text-center mb-3">Halo, <?php echo $_SESSION['username']; ?> 👋</h4>
    <p class="text-center">Silakan pilih level akses:</p>
    <form action="set_level.php" method="post">
      <div class="d-grid gap-2">
        <button type="submit" name="level" value="admin" class="btn btn-danger">Admin</button>
        <button type="submit" name="level" value="operator" class="btn btn-warning text-white">Operator</button>
        <button type="submit" name="level" value="guest" class="btn btn-primary">Guest</button>
      </div>
    </form>
  </div>

</body>
</html>
