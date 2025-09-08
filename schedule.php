<?php
// schedule.php

// Load teams & schedule
$teams = json_decode(file_get_contents("standings.json"), true);
$schedule = json_decode(file_get_contents("schedule.json"), true);

// Helper: find team by name
function findTeam($teams, $name) {
    foreach ($teams as $team) {
        if ($team['name'] === $name) return $team;
    }
    return null;
}

// Sort by date+time
usort($schedule, function($a, $b) {
    return strcmp($a['date'].$a['time'], $b['date'].$b['time']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Schedule - PISBA</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="assets/schedule.css">
</head>
<body>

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
  <h1 class="page-title">Game Schedule</h1>
  <table class="schedule-table">
    <thead>
      <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Home</th>
        <th></th>
        <th>Away</th>
        <th>Location</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($schedule as $game): 
        $home = findTeam($teams, $game['home']);
        $away = findTeam($teams, $game['away']);
      ?>
      <tr>
        <td><?= htmlspecialchars($game['date']) ?></td>
        <td><?= htmlspecialchars($game['time']) ?></td>
        <td><img src="images/<?= $home['logo'] ?>" class="team-logo"> <?= htmlspecialchars($home['name']) ?></td>
        <td>vs</td>
        <td><img src="images/<?= $away['logo'] ?>" class="team-logo"> <?= htmlspecialchars($away['name']) ?></td>
        <td><?= htmlspecialchars($game['location']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>

<a href="schedule_admin.php" class="admin-button">Admin</a>

<footer>
  <p>&copy; 2025 Pisba. All rights reserved.</p>
  <p>
    <a href="https://www.facebook.com/profile.php?id=61576292564874" target="_blank" class="footer-link">Facebook Page</a> | 
    Contact: <a href="tel:09090909" class="footer-link">09090909</a>
  </p>
</footer>
</body>
</html>
