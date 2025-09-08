<?php
// standings.php

// Load teams from JSON
$teams = json_decode(file_get_contents("standings.json"), true);

// Sort teams by wins (desc), then losses (asc)
usort($teams, function($a, $b) {
    if ($b['wins'] === $a['wins']) {
        return $a['losses'] <=> $b['losses'];
    }
    return $b['wins'] <=> $a['wins'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Standings - PISBA</title>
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
  <h1 class="page-title">League Standings</h1>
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
        <td><?= $team['wins'] ?></td>
        <td><?= $team['losses'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>

<!-- Admin Button -->
<a href="admin.php" class="admin-button">Admin</a>

<footer>
  <p>&copy; 2025 Pisba. All rights reserved.</p>
  <p>
    <a href="https://www.facebook.com/profile.php?id=61576292564874" target="_blank" class="footer-link">Facebook Page</a> | 
    Contact: <a href="tel:09090909" class="footer-link">09090909</a>
  </p>
</footer>

</body>
</html>
