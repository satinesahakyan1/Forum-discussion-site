<?php 
require 'config.php'; 
require 'classes/Question.php';  

session_start(); 
if (!isset($_SESSION['user_id'])) {     
    header('Location: login.php');     
    exit; 
}  

$q = new Question($pdo);  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {     
    $title = $_POST['title'];     
    $body = $_POST['body'];      
    
    if ($q->add($_SESSION['user_id'], $title, $body)) {         
        $message = "Հարցը հաջողությամբ ավելացվեց։";     
    } else {         
        $error = "Սխալ տեղի ունեցավ հարցը ավելացնելիս։";     
    } 
} 
?>  
<!DOCTYPE html> 
<html lang="hy"> 
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ավելացնել հարց</title>     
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
            max-width: 700px;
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
            top: 18px;
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .form-group.textarea-group i {
            top: 18px;
        }
        
        input[type="text"],
        textarea {
            width: 100%;
            padding: 18px 18px 18px 50px;
            border: 2px solid var(--gray-light);
            border-radius: 15px;
            font-size: 16px;
            font-family: 'Noto Sans Armenian', sans-serif;
            color: var(--dark-color);
            transition: all 0.3s ease;
            background-color: var(--gray-lighter);
            resize: vertical;
        }
        
        textarea {
            min-height: 200px;
        }
        
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.2);
            background-color: white;
        }
        
        .char-counter {
            margin-top: 8px;
            font-size: 13px;
            color: var(--gray-color);
            text-align: right;
            transition: color 0.3s ease;
            font-weight: 500;
        }
        
        .char-counter.limit-near {
            color: var(--warning-color);
        }
        
        .char-counter.limit-reached {
            color: var(--danger-color);
            font-weight: 600;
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
            margin-right: 12px;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            background-color: var(--gray-lighter);
        }
        
        .back-link:hover {
            color: white;
            background-color: var(--primary-color);
            transform: translateX(-5px);
        }
        
        .back-link i {
            margin-right: 10px;
        }
        
        .btn-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 15px;
            transition: all 0.3s ease;
            margin-top: 15px;
            background-color: var(--gray-lighter);
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
        }
        
        .btn-link:hover {
            background-color: white;
            transform: translateX(5px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.15);
        }
        
        .btn-link i {
            margin-right: 12px;
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .footer-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 25px;
            align-items: flex-start;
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
                font-size: 24px;
            }
            
            textarea {
                min-height: 180px;
            }
            
            input[type="text"],
            textarea {
                padding: 15px 15px 15px 45px;
            }
        }
    </style>
</head> 
<body>     
    <div class="container">     
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Վերադառնալ վահանակ
        </a>
    
        <h2>Ավելացնել նոր հարց</h2>
        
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
          
        <form method="POST" id="question-form">
            <div class="form-group">
                <i class="fas fa-heading"></i>
                <input type="text" name="title" id="title-input" placeholder="Վերնագիր" required>
                <div class="char-counter" id="title-counter">0/100</div>
            </div>
            
            <div class="form-group textarea-group">
                <i class="fas fa-question-circle"></i>
                <textarea name="body" id="body-input" placeholder="Հարցի նկարագրությունը" required></textarea>
                <div class="char-counter" id="body-counter">0/2000</div>
            </div>
            
            <button type="submit">
                <i class="fas fa-paper-plane"></i> Ավելացնել
            </button>
        </form>
        
        <div class="footer-actions">
            <a href="questions.php" class="btn-link">
                <i class="fas fa-book"></i> Դիտել բոլոր հարցերը
            </a>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('title-input');
            const titleCounter = document.getElementById('title-counter');
            const titleMaxLength = 100;
            
            titleInput.addEventListener('input', function() {
                const length = this.value.length;
                titleCounter.textContent = length + '/' + titleMaxLength;
                
                if (length > titleMaxLength * 0.8 && length <= titleMaxLength) {
                    titleCounter.className = 'char-counter limit-near';
                } else if (length > titleMaxLength) {
                    titleCounter.className = 'char-counter limit-reached';
                } else {
                    titleCounter.className = 'char-counter';
                }
            });
            
            const bodyInput = document.getElementById('body-input');
            const bodyCounter = document.getElementById('body-counter');
            const bodyMaxLength = 2000;
            
            bodyInput.addEventListener('input', function() {
                const length = this.value.length;
                bodyCounter.textContent = length + '/' + bodyMaxLength;
                
                if (length > bodyMaxLength * 0.8 && length <= bodyMaxLength) {
                    bodyCounter.className = 'char-counter limit-near';
                } else if (length > bodyMaxLength) {
                    bodyCounter.className = 'char-counter limit-reached';
                } else {
                    bodyCounter.className = 'char-counter';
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
            
            bodyInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            
            const form = document.getElementById('question-form');
            form.addEventListener('submit', function(e) {
                const titleLength = titleInput.value.length;
                const bodyLength = bodyInput.value.length;
                
                if (titleLength > titleMaxLength || bodyLength > bodyMaxLength) {
                    e.preventDefault();
                    
                    if (titleLength > titleMaxLength) {
                        titleCounter.className = 'char-counter limit-reached';
                        titleInput.focus();
                    }
                    
                    if (bodyLength > bodyMaxLength) {
                        bodyCounter.className = 'char-counter limit-reached';
                        if (titleLength <= titleMaxLength) {
                            bodyInput.focus();
                        }
                    }
                }
            });
        });
    </script>
</body> 
</html>