<?php
session_start();

// Password check
if (!isset($_SESSION['is_admin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        if ($password === 'pisba2025') {
            $_SESSION['is_admin'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Login - PISBA</title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body class="standings-body">

    <header>
      <div class="container">
          <img src="images/header-bg.jpg" alt="background header image" class="my_cover">
          <nav class="navbar">
              <a href="index.php">Home</a>
              <a href="teams.php">Teams</a>
              <a href="schedule.php">Schedule</a>
              <a href="standings.php">Standings</a>
          </nav>
      </div>
    </header>

    <main>
        <h1 class="page-title">Admin Login</h1>
        <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST" class="login-form">
            <input type="password" name="password" placeholder="Enter Password">
            <button type="submit">Login</button>
        </form>
    </main>

    </body>
    </html>
    <?php
    exit;
}

// Load teams
$file = "standings.json";
$teams = json_decode(file_get_contents($file), true);

// Save updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['teams'])) {
    $updated = [];
    foreach ($_POST['teams'] as $i => $data) {
        $updated[] = [
            "name" => $teams[$i]['name'],
            "logo" => $teams[$i]['logo'],
            "wins" => (int)$data['wins'],
            "losses" => (int)$data['losses'],
        ];
    }
    file_put_contents($file, json_encode($updated, JSON_PRETTY_PRINT));
    header("Location: admin.php");
    exit;
}

// Sort before displaying
usort($teams, function($a, $b) {
    if ($b['wins'] === $a['wins']) {
        return $a['losses'] <=> $b['losses'];
    }
    return $b['wins'] <=> $a['wins'];
});
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - PISBA</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="standings-body">

<header>
  <div class="container">
      <img src="images/header-bg.jpg" alt="background header image" class="my_cover">
      <nav class="navbar">
          <a href="index.php">Home</a>
          <a href="teams.php">Teams</a>
          <a href="schedule.php">Schedule</a>
          <a href="standings.php">Standings</a>
      </nav>
  </div>
</header>

<main>
  <h1 class="page-title">Edit Standings</h1>
  <form method="POST">
    <table class="standings-table">
      <thead>
        <tr>
          <th>Rank</th>
          <th>Logo</th>
          <th>Team</th>
          <th>Wins</th>
          <th>Losses</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($teams as $i => $team): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><img src="images/<?= htmlspecialchars($team['logo']) ?>" alt="<?= htmlspecialchars($team['name']) ?>" class="team-logo"></td>
          <td><?= htmlspecialchars($team['name']) ?></td>
          <td><input type="number" name="teams[<?= $i ?>][wins]" value="<?= $team['wins'] ?>" min="0"></td>
          <td><input type="number" name="teams[<?= $i ?>][losses]" value="<?= $team['losses'] ?>" min="0"></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="submit">Save Changes</button>
  </form>
</main>

</body>
</html>
