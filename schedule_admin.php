<?php
// schedule_admin.php
session_start();

$teams = json_decode(file_get_contents("standings.json"), true);
$scheduleFile = "schedule.json";
$schedule = json_decode(file_get_contents($scheduleFile), true);

// Login check
if (!isset($_SESSION['logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['password'] === 'pisba2025') {
        $_SESSION['logged_in'] = true;
        header("Location: schedule_admin.php");
        exit;
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Schedule Admin - PISBA</title>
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

    <main class="login-form">
      <h1>Admin Login</h1>
      <form method="post">
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
      </form>
    </main>
    </body>
    </html>
    <?php
    exit;
}

// Save changes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $newSchedule = [];
    foreach ($_POST['date'] as $i => $date) {
        if (empty($date) && empty($_POST['time'][$i]) && empty($_POST['location'][$i])) continue; // skip empty rows
        $newSchedule[] = [
            "date" => $_POST['date'][$i],
            "time" => $_POST['time'][$i],
            "home" => $_POST['home'][$i],
            "away" => $_POST['away'][$i],
            "location" => $_POST['location'][$i]
        ];
    }
    file_put_contents($scheduleFile, json_encode($newSchedule, JSON_PRETTY_PRINT));
    header("Location: schedule_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Schedule Admin - PISBA</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="assets/schedule.css">
  <script>
    // Add new row function
    function addRow() {
      const table = document.getElementById("schedule-body");
      const row = document.createElement("tr");

      row.innerHTML = `
        <td><input type="date" name="date[]" value=""></td>
        <td><input type="time" name="time[]" value=""></td>
        <td>
          <select name="home[]">
            <?php foreach ($teams as $team): ?>
              <option value="<?= htmlspecialchars($team['name']) ?>"><?= htmlspecialchars($team['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td>
          <select name="away[]">
            <?php foreach ($teams as $team): ?>
              <option value="<?= htmlspecialchars($team['name']) ?>"><?= htmlspecialchars($team['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><input type="text" name="location[]" value=""></td>
      `;

      table.appendChild(row);
    }
  </script>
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
  <h1 class="page-title">Edit Schedule</h1>
  <form method="post">
    <table class="schedule-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Time</th>
          <th>Home</th>
          <th>Away</th>
          <th>Location</th>
        </tr>
      </thead>
      <tbody id="schedule-body">
        <?php foreach ($schedule as $i => $game): ?>
        <tr>
          <td><input type="date" name="date[]" value="<?= htmlspecialchars($game['date']) ?>"></td>
          <td><input type="time" name="time[]" value="<?= htmlspecialchars($game['time']) ?>"></td>
          <td>
            <select name="home[]">
              <?php foreach ($teams as $team): ?>
              <option value="<?= htmlspecialchars($team['name']) ?>" <?= $team['name'] === $game['home'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($team['name']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td>
            <select name="away[]">
              <?php foreach ($teams as $team): ?>
              <option value="<?= htmlspecialchars($team['name']) ?>" <?= $team['name'] === $game['away'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($team['name']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><input type="text" name="location[]" value="<?= htmlspecialchars($game['location']) ?>"></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="button" onclick="addRow()">Add New Game</button>
    <button type="submit" name="save">Save Schedule</button>
  </form>
</main>
</body>
</html>
