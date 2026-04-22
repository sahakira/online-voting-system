<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Voters</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --dark: #0a0f1e;
            --card: #111827;
            --border: rgba(255,255,255,0.07);
            --green: #00e676;
            --red: #ff5252;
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
            background: radial-gradient(ellipse at 20% 20%, rgba(0,230,118,0.05) 0%, transparent 50%);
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
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--white);
            text-decoration: none;
        }

        .logo span { color: var(--green); }

        .nav-links { display: flex; gap: 20px; }

        .nav-links a {
            color: var(--gray);
            text-decoration: none;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            color: var(--white);
            background: rgba(255,255,255,0.05);
        }

        .nav-links a.active {
            color: var(--green);
            background: rgba(0,230,118,0.1);
        }

        /* MAIN */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        /* HEADER */
        .page-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .page-header .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,230,118,0.1);
            border: 1px solid rgba(0,230,118,0.2);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 12px;
            color: var(--green);
            margin-bottom: 16px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-header p {
            color: var(--gray);
            font-size: 15px;
        }

        /* TABLE CARD */
        .table-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        .table-toolbar {
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-toolbar span {
            font-size: 14px;
            color: var(--gray);
        }

        .total-badge {
            background: rgba(0,230,118,0.1);
            color: var(--green);
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: rgba(255,255,255,0.03);
            padding: 16px 24px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray);
            letter-spacing: 1px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }

        tbody tr:last-child { border-bottom: none; }

        tbody tr:hover { background: rgba(255,255,255,0.02); }

        tbody td {
            padding: 18px 24px;
            font-size: 14px;
            color: var(--white);
        }

        .voter-id {
            color: var(--gray);
            font-size: 13px;
        }

        .voter-name {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--green), #00c853);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: #0a0f1e;
            flex-shrink: 0;
        }

        .status-voted {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,230,118,0.1);
            color: var(--green);
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-not-voted {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,82,82,0.1);
            color: var(--red);
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
        }

        /* BACK BUTTON */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gray);
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 32px;
            transition: color 0.3s;
        }

        .back-btn:hover { color: var(--white); }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">E-<span>Vote</span></a>
    <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="view_voters.php" class="active">Voters</a>
        <a href="result.php">Results</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<!-- MAIN -->
<div class="container">

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <!-- HEADER -->
    <div class="page-header">
        <div class="badge">👥 Admin Panel</div>
        <h1>Registered Voters</h1>
        <p>All voters registered in the system</p>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        <div class="table-toolbar">
            <span>Voter Records</span>
            <?php
            $count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM voters");
            $count_row = mysqli_fetch_assoc($count_result);
            echo '<span class="total-badge">' . $count_row['total'] . ' Total</span>';
            ?>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Voter</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM voters";
                $result = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($result)) {
                    $initial = strtoupper(substr($row['name'], 0, 1));
                    $status = isset($row['status']) && $row['status'] == 1 ? 'voted' : 'not_voted';
                ?>
                <tr>
                    <td class="voter-id">#<?php echo $row['id']; ?></td>
                    <td>
                        <div class="voter-name">
                            <div class="avatar"><?php echo $initial; ?></div>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </div>
                    </td>
                    <td style="color: var(--gray);"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <?php if($status == 'voted'): ?>
                            <span class="status-voted">✓ Voted</span>
                        <?php else: ?>
                            <span class="status-not-voted">○ Not Voted</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>