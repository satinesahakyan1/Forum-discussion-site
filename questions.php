<?php 
require 'config.php'; 
require 'classes/User.php'; 
require 'classes/Question.php'; 
require 'classes/Comment.php';  

session_start();  

$userObj     = new User($pdo); 
$questionObj = new Question($pdo); 
$commentObj  = new Comment($pdo);  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {     
    $question_id = $_POST['question_id'] ?? null;     
    $body        = $_POST['body']        ?? null;     
    $user_id     = $_SESSION['user_id']  ?? null;      
    
    if ($question_id && $body && $user_id && !empty(trim($body))) {         
        $commentObj->add($question_id, $user_id, trim($body));         
        header('Location: questions.php');         
        exit;     
    } 
}  

$questions = $questionObj->getAll(); 
?>  
<!DOCTYPE html> 
<html lang="hy"> 
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Բոլոր Հարցերը</title>     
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
            color: var(--dark-color);
            padding: 20px;
            min-height: 100vh;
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
            max-width: 900px;
            margin: auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(255, 107, 157, 0.15);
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
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 32px;
            position: relative;
            display: inline-block;
            text-shadow: 0 2px 4px rgba(255, 107, 157, 0.2);
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 70px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 30px;
            background: var(--gradient-primary);
            margin-bottom: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }
        
        .back-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        .back-link i {
            margin-right: 10px;
        }
        
        .login-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 30px;
            background: var(--gradient-primary);
            margin-bottom: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }
        
        .login-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        .login-link i {
            margin-right: 10px;
        }
        
        .login-message {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .login-message span {
            margin-left: 10px;
            color: var(--gray-color);
        }
        
        .question {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.1);
            border-left: 5px solid var(--primary-color);
            animation: slideUp 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }
        
        .question::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .question:hover {
            box-shadow: 0 15px 30px rgba(255, 107, 157, 0.15);
            transform: translateY(-5px);
        }
        
        .question h3 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .question-body {
            margin-bottom: 20px;
            line-height: 1.7;
            color: #4a4a4a;
        }
        
        .question-meta {
            display: flex;
            align-items: center;
            color: var(--gray-color);
            font-size: 14px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .question-meta i {
            margin-right: 8px;
            color: var(--primary-color);
        }
        
        .question-meta span {
            display: flex;
            align-items: center;
            margin-right: 25px;
        }
        
        .comments-section {
            margin-left: 20px;
            padding-left: 20px;
            border-left: 3px dashed var(--gray-light);
        }
        
        .comments-section h4 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            font-size: 18px;
        }
        
        .comments-section h4 i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .comment {
            background-color: var(--gray-lighter);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            border-left: 4px solid var(--accent-color);
        }
        
        .comment:hover {
            background-color: #fff0f5;
            transform: translateX(5px);
        }
        
        .comment:last-child {
            margin-bottom: 25px;
        }
        
        .comment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .comment-author {
            font-weight: 600;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            font-size: 16px;
        }
        
        .comment-author i {
            margin-right: 8px;
            color: var(--accent-color);
        }
        
        .comment-time {
            color: var(--gray-color);
            font-size: 13px;
        }
        
        .comment-body {
            line-height: 1.6;
            color: var(--dark-color);
        }
        
        .no-comments {
            padding: 20px;
            color: var(--gray-color);
            text-align: center;
            border: 1px dashed var(--gray-light);
            border-radius: 15px;
            margin-bottom: 20px;
            background-color: rgba(255, 245, 248, 0.5);
        }
        
        .no-comments i {
            margin-right: 8px;
            color: var(--primary-color);
        }
        
        .comment-form {
            margin-top: 20px;
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
            border: 1px solid var(--gray-light);
        }
        
        textarea {
            width: 100%;
            padding: 18px;
            border-radius: 15px;
            border: 2px solid var(--gray-light);
            resize: vertical;
            font-family: 'Noto Sans Armenian', sans-serif;
            font-size: 15px;
            min-height: 100px;
            color: var(--dark-color);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            background-color: var(--gray-lighter);
        }
        
        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.2);
            background-color: white;
        }
        
        .submit-button {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
            transition: all 0.3s ease;
            font-family: 'Noto Sans Armenian', sans-serif;
        }
        
        .submit-button i {
            margin-right: 10px;
        }
        
        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 0;
            color: var(--gray-color);
        }
        
        .empty-state i {
            font-size: 60px;
            margin-bottom: 20px;
            color: var(--primary-color);
            opacity: 0.6;
        }
        
        .empty-state p {
            font-size: 18px;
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
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
            }
            
            .question {
                padding: 25px;
            }
            
            .comments-section {
                margin-left: 10px;
                padding-left: 15px;
            }
            
            h2 {
                font-size: 28px;
            }
        }
    </style>
</head> 
<body>   
    <div class="container">     
        <h2><i class="fas fa-book"></i> Բոլոր Հարցերը</h2>      
        
        <?php if (isset($_SESSION['user_id'])): ?>       
            <a href="dashboard.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Վերադառնալ վահանակ
            </a>     
        <?php else: ?>       
            <div class="login-message">
                <a href="login.php" class="login-link">
                    <i class="fas fa-sign-in-alt"></i> Մուտք գործել
                </a>
                <span>՝ մեկնաբանելու համար</span>
            </div>     
        <?php endif; ?>      
        
        <?php if (empty($questions)): ?>
            <div class="empty-state">
                <i class="fas fa-question-circle"></i>
                <p>Հարցեր դեռ չկան։</p>
            </div>
        <?php endif; ?>
        
        <?php foreach ($questions as $q): ?>       
            <div class="question">         
                <h3><?= htmlspecialchars($q['title']) ?></h3>         
                <p class="question-body"><?= nl2br(htmlspecialchars($q['body'])) ?></p>         
                <div class="question-meta">
                    <span>
                        <i class="fas fa-user"></i> <?= htmlspecialchars($q['name']) ?>
                    </span>
                    <span>
                        <i class="far fa-clock"></i> <?= $q['created_at'] ?>
                    </span>
                </div>              
                <div class="comments-section">           
                    <h4><i class="fas fa-comments"></i> Մեկնաբանություններ</h4>           
                    <?php             
                        $comments = $commentObj->getByQuestionId($q['id']);             
                        if ($comments):               
                            foreach ($comments as $c):           
                    ?>             
                    <div class="comment">               
                        <div class="comment-header">
                            <div class="comment-author">
                                <i class="fas fa-user-circle"></i>
                                <?= htmlspecialchars($c['name']) ?>
                            </div>
                            <div class="comment-time">
                                <i class="far fa-clock"></i>
                                <?= $c['created_at'] ?>
                            </div>
                        </div>
                        <div class="comment-body">
                            <?= nl2br(htmlspecialchars($c['content'])) ?>
                        </div>
                    </div>           
                    <?php               
                            endforeach;             
                        else:               
                    ?>
                    <div class="no-comments">
                        <i class="far fa-comment-alt"></i> Դեռ մեկնաբանություն չկա։
                    </div>
                    <?php             
                        endif;           
                    ?>            
                        
                    <?php if (isset($_SESSION['user_id'])): ?>             
                        <form method="POST" class="comment-form">               
                            <input type="hidden" name="question_id" value="<?= $q['id'] ?>">               
                            <textarea name="body" placeholder="Գրեք մեկնաբանություն..." required></textarea>               
                            <button type="submit" class="submit-button">
                                <i class="fas fa-paper-plane"></i> Մեկնաբանել
                            </button>             
                        </form>           
                    <?php endif; ?>         
                </div>       
            </div>     
        <?php endforeach; ?>   
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const questions = document.querySelectorAll('.question');
            
            questions.forEach((question, index) => {
                question.style.opacity = '0';
                question.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    question.style.opacity = '1';
                    question.style.transform = 'translateY(0)';
                }, 100 + (index * 150));
            });
            
            const textareas = document.querySelectorAll('textarea');
            
            textareas.forEach(textarea => {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
            });
        });
    </script>
</body> 
</html>