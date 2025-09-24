<?php
// dashboard.php

session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit;
}

include 'dbconnect.php';
include 'admin_sidebar.php';

$stats = [
    'totalParticipants' => 0,
    'totalTeams' => 0,
    'merchandiseRegistrations' => 0,
    'totalUsers' => 0,
    'totalKills' => 0,
    'totalDeaths' => 0,
];

try {
    $dsn = "mysql:host=$servername;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Total participants
    $stmt = $conn->query("SELECT COUNT(*) FROM participant");
    $stats['totalParticipants'] = (int)$stmt->fetchColumn();

    // Total teams
    $stmt = $conn->query("SELECT COUNT(*) FROM team");
    $stats['totalTeams'] = (int)$stmt->fetchColumn();

    // Merchandise registrations
    $stmt = $conn->query("SELECT COUNT(*) FROM merchandise");
    $stats['merchandiseRegistrations'] = (int)$stmt->fetchColumn();

    // Total users
    $stmt = $conn->query("SELECT COUNT(*) FROM user");
    $stats['totalUsers'] = (int)$stmt->fetchColumn();

    // Total kills
    $stmt = $conn->query("SELECT SUM(kills) FROM participant");
    $kills = $stmt->fetchColumn();
    $stats['totalKills'] = $kills !== null ? (float)$kills : 0;

    // Total deaths
    $stmt = $conn->query("SELECT SUM(deaths) FROM participant");
    $deaths = $stmt->fetchColumn();
    $stats['totalDeaths'] = $deaths !== null ? (float)$deaths : 0;

} catch (PDOException $e) {
    // Optionally log $e->getMessage()
    // Leaving stats default (all zeros) on error
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Overview</title>
    <link href="style/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php
    // If your sidebar echoes part of <body> etc, this is okay as long as it's consistent.
    // Already included above: include 'admin_sidebar.php';
?>

<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h1>
    </div>

    <div class="grid grid-3">
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['totalParticipants']); ?></div>
            <div class="stat-label">Total Participants</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['totalTeams']); ?></div>
            <div class="stat-label">Teams</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['merchandiseRegistrations']); ?></div>
            <div class="stat-label">Merchandise Signups</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['totalUsers']); ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['totalKills']); ?></div>
            <div class="stat-label">Total Kills</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo htmlspecialchars($stats['totalDeaths']); ?></div>
            <div class="stat-label">Total Deaths</div>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-users"></i> Participant Management</h2>
            </div>
            <div class="card-body">
                <a href="view_participants_edit_delete.php" class="btn btn-primary mb-3 w-100 justify-content-center">View All Participants</a>
                <p class="text-muted">View, edit, or delete participant records and update their scores.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-search"></i> Search & Analytics</h2>
            </div>
            <div class="card-body">
                <a href="search_form.php" class="btn btn-secondary mb-3 w-100 justify-content-center">Search Participants &amp; Teams</a>
                <p class="text-muted">Search for individual participants or teams and view their statistics.</p>
            </div>
        </div>
    </div>
</main>

</body>
</html>
