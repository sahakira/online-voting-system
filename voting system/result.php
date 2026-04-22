<?php
session_start();
include 'db.php';

// Get total votes
$total_query = mysqli_query($conn, "SELECT SUM(votes) as total FROM candidates");
$total_row = mysqli_fetch_assoc($total_query);
$total_votes = $total_row['total'] ?? 0;

// Get all candidates ordered by votes
$query = mysqli_query($conn, "SELECT * FROM candidates ORDER BY votes DESC");
$candidates = mysqli_fetch_all($query, MYSQLI_ASSOC);

// Get winner
$winner = $candidates[0] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --dark: #0a0f1e;
            --card: #111827;
            --border: rgba(255,255,255,0.07);
            --green: #00e676;
            --gold: #ffd600;
            --white: #f0f4ff;
            --gray: #8892a4;
        }

        body {
            background: var(--dark);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: 
                radial-gradient(ellipse at 20% 20%, rgba(0,230,118,0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(255,214,0,0.04) 0%, transparent 50%);
            pointer-events: none;
        }

        /* NAVBAR */
        nav {
            background: rgba(6,10,20,0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--white);
            text-decoration: none;
        }

        .logo span { color: var(--green); }

        .nav-links { display: flex; gap: 8px; }

        .nav-links a {
            color: var(--gray);
            text-decoration: none;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .nav-links a:hover { color: var(--white); background: rgba(255,255,255,0.05); }
        .nav-links a.active { color: var(--green); background: rgba(0,230,118,0.1); }

        .logout-btn {
            background: rgba(255,82,82,0.1) !important;
            color: #ff5252 !important;
        }

        /* CONTAINER */
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        /* HEADER */
        .page-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,230,118,0.1);
            border: 1px solid rgba(0,230,118,0.2);
            border-radius: 100px;
            padding: 6px 18px;
            font-size: 12px;
            color: var(--green);
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 44px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .page-header p { color: var(--gray); font-size: 15px; }

        /* TOTAL VOTES */
        .total-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .total-card span { color: var(--gray); font-size: 14px; }

        .total-number {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--green);
        }

        /* WINNER CARD */
        .winner-card {
            background: linear-gradient(135deg, rgba(255,214,0,0.1), rgba(255,214,0,0.03));
            border: 1px solid rgba(255,214,0,0.3);
            border-radius: 20px;
            padding: 32px;
            text-align: center;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
        }

        .winner-card::before {
            content: '🏆';
            position: absolute;
            top: -20px;
            right: -10px;
            font-size: 100px;
            opacity: 0.1;
        }

        .winner-label {
            font-size: 12px;
            color: var(--gold);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .winner-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .winner-votes {
            font-size: 16px;
            color: var(--gray);
        }

        .winner-votes strong { color: var(--white); }

        /* RESULTS LIST */
        .results-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        .results-header {
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
            color: var(--gray);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .candidate-row {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }

        .candidate-row:last-child { border-bottom: none; }
        .candidate-row:hover { background: rgba(255,255,255,0.02); }

        .candidate-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .candidate-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .rank {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .rank-1 { background: var(--gold); color: #0a0f1e; }
        .rank-2 { background: #b0bec5; color: #0a0f1e; }
        .rank-3 { background: #cd7f32; color: #fff; }
        .rank-other { background: rgba(255,255,255,0.1); color: var(--gray); }

        .candidate-name {
            font-size: 16px;
            font-weight: 600;
        }

        .candidate-position {
            font-size: 13px;
            color: var(--gray);
            margin-top: 2px;
        }

        .vote-count {
            text-align: right;
        }

        .vote-number {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--green);
        }

        .vote-percent {
            font-size: 12px;
            color: var(--gray);
        }

        /* PROGRESS BAR */
        .progress-bar {
            height: 6px;
            background: rgba(255,255,255,0.05);
            border-radius: 100px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 100px;
            background: linear-gradient(90deg, var(--green), #00c853);
            transition: width 1s ease;
        }

        .progress-fill.gold {
            background: linear-gradient(90deg, var(--gold), #ffab00);
        }

        /* BACK BTN */
        .bottom-links {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: var(--gray);
        }

        .btn-outline:hover {
            border-color: rgba(255,255,255,0.3);
            color: var(--white);
        }

        .btn-green {
            background: var(--green);
            color: var(--dark);
            font-weight: 600;
        }

        .btn-green:hover { background: #00c853; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">E-<span>Vote</span></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="result.php" class="active">Results</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="vote.php">Cast Vote</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<!-- MAIN -->
<div class="container">

    <!-- HEADER -->
    <div class="page-header">
        <div class="badge">📊 Live Results</div>
        <h1>Election Results</h1>
        <p>Nepal General Election 2082</p>
    </div>

    <!-- TOTAL VOTES -->
    <div class="total-card">
        <span>🗳️ Total Votes Cast</span>
        <div class="total-number"><?php echo $total_votes; ?></div>
    </div>

    <!-- WINNER -->
    <?php if($winner && $winner['votes'] > 0): ?>
    <div class="winner-card">
        <div class="winner-label">🏆 Leading Candidate</div>
        <div class="winner-name"><?php echo htmlspecialchars($winner['name']); ?></div>
        <div class="winner-votes">
            <strong><?php echo $winner['votes']; ?></strong> votes
            <?php if($total_votes > 0): ?>
                · <strong><?php echo round(($winner['votes']/$total_votes)*100, 1); ?>%</strong>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- RESULTS LIST -->
    <div class="results-card">
        <div class="results-header">All Candidates</div>

        <?php
        $rank = 1;
        foreach($candidates as $candidate):
            $percent = $total_votes > 0 ? round(($candidate['votes']/$total_votes)*100, 1) : 0;
            $rank_class = $rank == 1 ? 'rank-1' : ($rank == 2 ? 'rank-2' : ($rank == 3 ? 'rank-3' : 'rank-other'));
            $bar_class = $rank == 1 ? 'gold' : '';
        ?>
        <div class="candidate-row">
            <div class="candidate-info">
                <div class="candidate-left">
                    <div class="rank <?php echo $rank_class; ?>"><?php echo $rank; ?></div>
                    <div>
                        <div class="candidate-name"><?php echo htmlspecialchars($candidate['name']); ?></div>
                        <div class="candidate-position"><?php echo htmlspecialchars($candidate['position'] ?? ''); ?></div>
                    </div>
                </div>
                <div class="vote-count">
                    <div class="vote-number"><?php echo $candidate['votes']; ?></div>
                    <div class="vote-percent"><?php echo $percent; ?>%</div>
                </div>
            </div>
            <div class="progress-bar">
                <div class="progress-fill <?php echo $bar_class; ?>" style="width: <?php echo $percent; ?>%"></div>
            </div>
        </div>
        <?php $rank++; endforeach; ?>
    </div>

    <!-- BOTTOM LINKS -->
    <div class="bottom-links">
        <a href="index.php" class="btn btn-outline">← Home</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="vote.php" class="btn btn-green">Cast Your Vote</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-green">Login to Vote</a>
        <?php endif; ?>
    </div>

</div>
</body>
</html>