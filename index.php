<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* รวมข้อความและปุ่มให้อยู่ในกรอบเดียวกัน */
        .card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.75rem;
        }

        .greeting-text {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.5;
        }

        .username {
            display: block;
            margin-top: 0.35rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0.75rem 1.5rem;
            background-color: #0f172a;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.12);
        }

        .logout-btn:hover {
            background-color: #1e293b;
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -2px rgba(15, 23, 42, 0.2);
        }

        .logout-btn:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <?php
        session_start();

        if(!isset($_SESSION["username"])){
            header("Location: login.php");
            exit;
        }
    ?>

    <main class="card">
        <p class="greeting-text">
            สวัสดี คุณ
            <span class="username"><?= htmlspecialchars($_SESSION["username"]); ?></span>
        </p>

        <a href="logout.php" class="logout-btn">Logout</a>
    </main>

</body>
</html>