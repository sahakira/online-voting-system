<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --dark: #0a0f1e;
            --card: #111827;
            --border: rgba(255,255,255,0.07);
            --green: #00e676;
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
            background: radial-gradient(ellipse at 30% 20%, rgba(0,230,118,0.06) 0%, transparent 50%);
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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logged-in {
            font-size: 13px;
            color: var(--gray);
        }

        .logged-in strong { color: var(--green); }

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

        .logout-btn {
            background: rgba(255,82,82,0.1) !important;
            color: #ff5252 !important;
        }

        /* CONTAINER */
        .container {
            max-width: 900px;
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
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .page-header p { color: var(--gray); font-size: 15px; }

        /* WARNING */
        .warning {
            background: rgba(255,214,0,0.08);
            border: 1px solid rgba(255,214,0,0.2);
            border-radius: 12px;
            padding: 14px 20px;
            font-size: 14px;
            color: #ffd600;
            margin-bottom: 36px;
            text-align: center;
        }

        /* CANDIDATES GRID */
        .candidates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 36px;
        }

        .candidate-card {
            background: var(--card);
            border: 2px solid var(--border);
            border-radius: 20px;
            padding: 28px 24px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .candidate-card:hover {
            border-color: rgba(0,230,118,0.3);
            background: rgba(0,230,118,0.03);
            transform: translateY(-4px);
        }

        .candidate-card.selected {
            border-color: var(--green);
            background: rgba(0,230,118,0.06);
        }

        .candidate-card.selected::after {
            content: '✓';
            position: absolute;
            top: 16px;
            right: 16px;
            width: 28px;
            height: 28px;
            background: var(--green);
            color: var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        /* Hidden radio */
        .candidate-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .candidate-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 16px;
        }

        .candidate-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .candidate-position {
            font-size: 13px;
            color: var(--gray);
        }

        .candidate-party {
            font-size: 12px;
            color: var(--green);
            margin-top: 4px;
        }

        /* COLORS for avatars */
        .color-0 { background: linear-gradient(135deg, #00e676, #00c853); }
        .color-1 { background: linear-gradient(135deg, #40c4ff, #0091ea); }
        .color-2 { background: linear-gradient(135deg, #ff6d00, #ff9100); }
        .color-3 { background: linear-gradient(135deg, #ea80fc, #aa00ff); }
        .color-4 { background: linear-gradient(135deg, #ffd600, #ffab00); }
        .color-5 { background: linear-gradient(135deg, #ff5252, #d50000); }

        /* VOTE BUTTON */
        .vote-section {
            text-align: center;
        }

        .vote-btn {
            background: var(--green);
            color: var(--dark);
            border: none;
            padding: 18px 60px;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'DM Sans', sans-serif;
        }

        .vote-btn:hover {
            background: #00c853;
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,230,118,0.3);
        }

        .vote-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .bottom-links {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 24px;
        }

        .btn-link {
            color: var(--gray);
            text-decoration: none;
            font-size: 14px;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid var(--border);
            transition: all 0.3s;
        }

        .btn-link:hover { color: var(--white); border-color: rgba(255,255,255,0.2); }

        /* SUCCESS MESSAGE */
        .success-msg {
            background: rgba(0,230,118,0.1);
            border: 1px solid rgba(0,230,118,0.3);
            border-radius: 12px;
            padding: 16px 24px;
            color: var(--green);
            text-align: center;
            margin-bottom: 24px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">E-<span>Vote</span></a>
    <div class="nav-right">
        <span class="logged-in">Logged in as <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong></span>
        <div class="nav-links">
            <a href="result.php">Results</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</nav>

<!-- MAIN -->
<div class="container">

    <!-- HEADER -->
    <div class="page-header">
        <div class="badge">🗳️ Digital Ballot</div>
        <h1>Cast Your Vote</h1>
        <p>Select your candidate carefully. Once submitted, your vote cannot be changed.</p>
    </div>

    <div class="warning">
        ⚠️ Select one candidate carefully. Your vote is final and cannot be changed after submission.
    </div>

    <?php
    // Show success message
    if(isset($_POST['vote']) && isset($_POST['candidate'])) {
        $candidate_id = $_POST['candidate'];
        $query = "UPDATE candidates SET votes = votes + 1 WHERE candidate_id = '$candidate_id'";
        $result = mysqli_query($conn, $query);

        $email = $_SESSION['user'];
        $query2 = "UPDATE voters SET status = 1 WHERE email = '$email'";
        mysqli_query($conn, $query2);

        echo '<div class="success-msg">✅ Your vote has been cast successfully! Thank you for participating.</div>';
    }
    ?>

    <!-- CANDIDATES -->
    <form method="POST" id="voteForm">
        <div class="candidates-grid">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM candidates");
            $i = 0;
            while($row = mysqli_fetch_assoc($result)):
                $initial = strtoupper(substr($row['name'], 0, 1));
                $color = 'color-' . ($i % 6);
            ?>
            <label class="candidate-card" onclick="selectCard(this)">
                <input type="radio" name="candidate" value="<?php echo $row['candidate_id']; ?>">
                <div class="candidate-avatar <?php echo $color; ?>"><?php echo $initial; ?></div>
                <div class="candidate-name"><?php echo htmlspecialchars($row['name']); ?></div>
                <div class="candidate-position"><?php echo htmlspecialchars($row['position'] ?? ''); ?></div>
                <?php if(!empty($row['party'])): ?>
                <div class="candidate-party"><?php echo htmlspecialchars($row['party']); ?></div>
                <?php endif; ?>
            </label>
            <?php $i++; endwhile; ?>
        </div>

        <div class="vote-section">
            <button type="submit" name="vote" class="vote-btn" id="voteBtn" disabled>
                🗳️ Cast My Vote
            </button>
        </div>
    </form>

    <div class="bottom-links">
        <a href="result.php" class="btn-link">📊 View Results</a>
        <a href="logout.php" class="btn-link">Logout</a>
    </div>

</div>

<script>
function selectCard(card) {
    // Remove selected from all
    document.querySelectorAll('.candidate-card').forEach(c => c.classList.remove('selected'));
    // Add selected to clicked
    card.classList.add('selected');
    // Enable vote button
    document.getElementById('voteBtn').disabled = false;
}
</script>

</body>
</html>