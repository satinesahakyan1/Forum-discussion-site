<?php
require 'config.php';
require 'classes/User.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userObj = new User($pdo);
$user = $userObj->getById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Իմ Վահանակը</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Armenian:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        :root {
            --primary-color: #ff6b9d;
            --secondary-color: #e6396d;
            --accent-color: #feca57;
            --light-color: #fff5f8;
            --dark-color: #3d3d3d;
            --danger-color: #c9184a;
            --success-color: #8ac926;
            --warning-color: #ff9f1c;
            --gray-color: #adb5bd;
            --gray-light: #ffe0e9;
            --gray-lighter: #fff5f8;
            --gradient-primary: linear-gradient(135deg, #ff6b9d 0%, #feca57 100%);
            --gradient-secondary: linear-gradient(135deg, #feca57 0%, #ff6b9d 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Noto Sans Armenian', sans-serif;
            background: linear-gradient(135deg, #ffe0e9 0%, #fff5f8 50%, #ffe0e9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-color);
            padding: 20px;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 107, 157, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(254, 202, 87, 0.1) 0%, transparent 50%);
            z-index: -1;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: var(--gradient-primary);
        }
        
        .container::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.1) 0%, transparent 70%);
            z-index: -1;
        }
        
        h2 {
            color: var(--primary-color);
            margin-bottom: 35px;
            font-weight: 700;
            font-size: 28px;
            position: relative;
            display: inline-block;
            text-shadow: 0 2px 4px rgba(255, 107, 157, 0.2);
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }
        
        .avatar-container {
            margin-bottom: 35px;
            position: relative;
            display: inline-block;
        }
        
        .avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.2);
            transition: transform 0.3s ease;
        }
        
        .avatar:hover {
            transform: scale(1.05);
        }
        
        .avatar-container::after {
            content: '';
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 35px;
            height: 35px;
            background: var(--gradient-primary);
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }
        
        .menu-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 350px;
            margin: auto;
        }
        
        .btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: white;
            color: var(--dark-color);
            text-decoration: none;
            padding: 18px 25px;
            border-radius: 15px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
            border-left: 5px solid var(--primary-color);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background: var(--gradient-primary);
            z-index: -1;
            transition: width 0.4s ease;
        }
        
        .btn:hover {
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.25);
        }
        
        .btn:hover::before {
            width: 100%;
        }
        
        .btn i {
            margin-right: 18px;
            font-size: 20px;
            transition: transform 0.3s ease;
        }
        
        .btn:hover i {
            transform: scale(1.2);
        }
        
        .btn-logout {
            border-left: 5px solid var(--danger-color);
        }
        
        .btn-logout::before {
            background: linear-gradient(90deg, var(--danger-color) 0%, #ff758f 100%);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 30px 20px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .avatar {
                width: 120px;
                height: 120px;
            }
            
            .btn {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Բարի գալուստ, <?= htmlspecialchars($user['name']) ?>!</h2>

        <?php if ($user['avatar']): ?>
            <div class="avatar-container">
                <img src="uploads/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="avatar">
            </div>
        <?php endif; ?>

        <div class="menu-container">
            <a href="profile.php" class="btn">
                <i class="fas fa-user"></i> Իմ Պրոֆիլը
            </a>
            <a href="add_question.php" class="btn">
                <i class="fas fa-plus-circle"></i> Ավելացնել Հարց
            </a>
            <a href="questions.php" class="btn">
                <i class="fas fa-book"></i> Տեսնել Բոլոր Հարցերը
            </a>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i> Ելք
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn');
            
            buttons.forEach((btn, index) => {
                btn.style.opacity = '0';
                btn.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    btn.style.opacity = '1';
                    btn.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });
        });
    </script>
</body>
</html>