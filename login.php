<?php
require 'config.php';
require 'classes/User.php';

session_start();
$user = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $loggedInUser = $user->login($email, $password);
    if ($loggedInUser) {
        $_SESSION['user_id'] = $loggedInUser['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Սխալ մուտքագրված տվյալներ։";
    }
}
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Մուտք</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6b9d;
            --secondary-color: #e6396d;
            --accent-color: #feca57;
            --light-color: #fff5f8;
            --dark-color: #3d3d3d;
            --error-color: #c9184a;
            --success-color: #8ac926;
            --warning-color: #ff9f1c;
            --gray-color: #adb5bd;
            --gray-light: #ffe0e9;
            --gray-lighter: #fff5f8;
            --gradient-primary: linear-gradient(135deg, #ff6b9d 0%, #feca57 100%);
            --gradient-secondary: linear-gradient(135deg, #feca57 0%, #ff6b9d 100%);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }
        
        body {
            background: linear-gradient(135deg, #ffe0e9 0%, #fff5f8 50%, #ffe0e9 100%);
            color: var(--dark-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            line-height: 1.6;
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
            padding: 3rem;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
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
            margin-bottom: 2rem;
            font-size: 2.2rem;
            font-weight: 700;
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
        
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .form-control {
            width: 100%;
            padding: 1rem 1rem 1rem 2.8rem;
            border: 2px solid var(--gray-light);
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--gray-lighter);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.2);
            outline: none;
            background-color: white;
        }
        
        .btn {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        .error-message {
            color: var(--error-color);
            background-color: rgba(201, 24, 74, 0.1);
            padding: 1rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-left: 4px solid var(--error-color);
        }
        
        .error-message i {
            margin-right: 0.7rem;
        }
        
        .register-link {
            display: block;
            margin-top: 2rem;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .register-link:hover {
            color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
        }
        
        .remember-me input {
            margin-right: 0.5rem;
        }
        
        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: var(--secondary-color);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 2rem 0;
            color: var(--gray-color);
        }
        
        .divider-line {
            flex-grow: 1;
            height: 1px;
            background-color: var(--gray-light);
        }
        
        .divider-text {
            padding: 0 1rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 2rem 1.5rem;
            }
            
            h2 {
                font-size: 1.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Մուտք</h2>
        
        <?php if (isset($error)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Էլ․ հասցե</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="example@mail.com" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Գաղտնաբառ</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Գաղտնաբառ" required>
                </div>
            </div>
            
            <button type="submit" class="btn">Մուտք գործել</button>
            
            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">կամ</span>
                <div class="divider-line"></div>
            </div>
            
            <a href="register.php" class="register-link">Դեռ գրանցվա՞ծ չես։ Գրանցվիր հիմա</a>
        </form>
    </div>
</body>
</html>