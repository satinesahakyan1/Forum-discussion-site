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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $avatar = $user['avatar'];
    
    if (!empty($_FILES['avatar']['name'])) {
        $avatar = time() . '_' . $_FILES['avatar']['name'];
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $avatar);
    }
    
    if (!empty($_POST['password'])) {
        if ($_POST['password'] !== $_POST['password_confirm']) {
            $error = "Գաղտնաբառերը չեն համընկնում։";
        } else {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, avatar = ?, password = ? WHERE id = ?");
            $success = $stmt->execute([$name, $email, $avatar, $password, $_SESSION['user_id']]);
        }
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, avatar = ? WHERE id = ?");
        $success = $stmt->execute([$name, $email, $avatar, $_SESSION['user_id']]);
    }
    
    if (isset($success) && $success) {
        $user = $userObj->getById($_SESSION['user_id']); 
        $message = "Տվյալները հաջողությամբ թարմացվեցին։";
    } elseif (!isset($error)) {
        $error = "Email-ը հնարավոր է արդեն օգտագործվում է։";
    }
}
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Իմ Պրոֆիլը</title>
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
            max-width: 550px;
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
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 30px;
            position: relative;
            display: inline-block;
            text-align: center;
            width: 100%;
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
        
        .message {
            padding: 15px 20px;
            border-radius: 15px;
            margin: 20px 0;
            font-weight: 500;
            text-align: center;
            animation: slideDown 0.5s ease-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .message-success {
            background-color: rgba(138, 201, 38, 0.15);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .message-error {
            background-color: rgba(201, 24, 74, 0.15);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .message i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .avatar-container {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }
        
        .avatar {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.2);
            transition: transform 0.3s ease;
        }
        
        .avatar:hover {
            transform: scale(1.05);
        }
        
        .avatar-placeholder {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: white;
            margin: 0 auto;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.2);
        }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .form-group small {
            display: block;
            margin-top: 8px;
            color: var(--gray-color);
            font-size: 13px;
            padding-left: 15px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 18px 18px 18px 50px;
            border: 2px solid var(--gray-light);
            border-radius: 15px;
            font-size: 16px;
            font-family: 'Noto Sans Armenian', sans-serif;
            color: var(--dark-color);
            transition: all 0.3s ease;
            background-color: var(--gray-lighter);
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.2);
            background-color: white;
        }
        
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
            height: 60px;
            border-radius: 15px;
            background-color: var(--gray-lighter);
            border: 2px dashed var(--gray-light);
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
            margin: 0 0 25px;
        }
        
        .file-upload:hover {
            background-color: white;
            border-color: var(--primary-color);
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .file-upload-label {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: inline-flex;
            align-items: center;
            color: var(--gray-color);
            font-size: 15px;
            text-align: center; 
            flex-direction: column;
        }
        
        .file-upload-label i {
            margin-bottom: 5px;
            font-size: 22px;
            color: var(--primary-color);
        }
        
        .file-name {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 5px;
            font-weight: 500;
        }
        
        button {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
            transition: all 0.3s ease;
            font-family: 'Noto Sans Armenian', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        button i {
            margin-right: 10px;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .links-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }
        
        .link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            padding: 15px 20px;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
        }
        
        .link:hover {
            background: var(--gray-lighter);
            transform: translateX(5px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.15);
        }
        
        .link i {
            margin-right: 12px;
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .link-logout {
            color: var(--danger-color);
        }
        
        .link-logout i {
            color: var(--danger-color);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            transform: translateX(-5px);
        }
        
        .back-link i {
            margin-right: 10px;
        }
        
        .section-divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: var(--gray-color);
        }
        
        .section-divider:before,
        .section-divider:after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: var(--gray-light);
        }
        
        .section-divider span {
            padding: 0 15px;
            font-size: 15px;
            font-weight: 600;
            background: var(--gray-lighter);
            border-radius: 20px;
            padding: 5px 15px;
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
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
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
                font-size: 26px;
            }
            
            .avatar, .avatar-placeholder {
                width: 140px;
                height: 140px;
            }
            
            input[type="text"],
            input[type="email"],
            input[type="password"] {
                padding: 15px 15px 15px 45px;
            }
            
            button {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Վերադառնալ վահանակ
        </a>
        
        <h2>Իմ Պրոֆիլը</h2>
        
        <?php if (isset($message)): ?>
            <div class="message message-success">
                <i class="fas fa-check-circle"></i> <?= $message ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message message-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="avatar-container">
            <?php if ($user['avatar']): ?>
                <img src="uploads/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="avatar">
            <?php else: ?>
                <div class="avatar-placeholder">
                    <i class="fas fa-user"></i>
                </div>
            <?php endif; ?>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" placeholder="Անուն" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Էլ. հասցե" required>
            </div>
            
            <div class="form-group">
                <label for="avatar-upload" class="file-upload">
                    <input type="file" name="avatar" id="avatar-upload" accept="image/*">
                    <span class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i> 
                        <p style="margin: 3px;">Ընտրել նկար</p>
                        <span class="file-name"></span>
                    </span>
                </label>
            </div>
            
            <div class="section-divider">
                <span>Գաղտնաբառի թարմացում</span>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Նոր գաղտնաբառ">
                <small>Թողեք դատարկ, եթե չեք ցանկանում փոխել գաղտնաբառը</small>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password_confirm" placeholder="Հաստատեք նոր գաղտնաբառը">
            </div>
            
            <button type="submit">
                <i class="fas fa-save"></i> Թարմացնել
            </button>
        </form>

        <div class="links-container">
            <a href="add_question.php" class="link">
                <i class="fas fa-plus-circle"></i> Ավելացնել հարց
            </a>
            <a href="questions.php" class="link">
                <i class="fas fa-book"></i> Բոլոր հարցերը
            </a>
            <a href="logout.php" class="link link-logout">
                <i class="fas fa-sign-out-alt"></i> Ելք
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('avatar-upload');
            const fileName = document.querySelector('.file-name');
            const form = document.querySelector('form');
            const passwordInput = document.querySelector('input[name="password"]');
            const confirmInput = document.querySelector('input[name="password_confirm"]');
            
            form.addEventListener('submit', function(e) {
                if (passwordInput.value && passwordInput.value !== confirmInput.value) {
                    e.preventDefault();
                    alert('Գաղտնաբառերը չեն համընկնում։');
                    confirmInput.focus();
                }
            });
            
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    fileName.textContent = this.files[0].name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const avatarContainer = document.querySelector('.avatar-container');
                    
                        avatarContainer.innerHTML = '';
                    
                        const newAvatar = document.createElement('img');
                        newAvatar.src = e.target.result;
                        newAvatar.className = 'avatar';
                        newAvatar.style.opacity = '0';
                        avatarContainer.appendChild(newAvatar);
                        
                        setTimeout(() => {
                            newAvatar.style.opacity = '1';
                        }, 50);
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
            
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, 200 + (index * 100));
            });
            
            const button = document.querySelector('button');
            button.style.opacity = '0';
            button.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                button.style.opacity = '1';
                button.style.transform = 'translateY(0)';
            }, 500);
            
            const links = document.querySelectorAll('.link');
            links.forEach((link, index) => {
                link.style.opacity = '0';
                link.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    link.style.opacity = '1';
                    link.style.transform = 'translateX(0)';
                }, 600 + (index * 100));
            });
        });
    </script>
</body>
</html>