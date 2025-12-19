<?php
require 'config.php';
require 'classes/User.php';
require 'classes/Question.php';
require 'classes/Comment.php';

session_start();
$user = new User($pdo);
$question = new Question($pdo);
$comment = new Comment($pdo);

$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = null;

if ($isLoggedIn) {
    $currentUser = $user->getUserById($_SESSION['user_id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_question']) && $isLoggedIn) {
    $title = $_POST['title'];
    $body = $_POST['body'];
    
    if ($question->add($_SESSION['user_id'], $title, $body)) {
        $successMessage = "Հարցը հաջողությամբ հրապարակվեց։";
        header('Location: ' . $_SERVER['PHP_SELF'] . '?success=' . urlencode($successMessage));
        exit;
    } else {
        $error = "Հարցը չի հաջողվել հրապարակել։";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment']) && $isLoggedIn) {
    $content = $_POST['content'];
    $questionId = $_POST['question_id'];
    $parentId = isset($_POST['parent_id']) ? $_POST['parent_id'] : null;
    
    if ($comment->add($questionId, $_SESSION['user_id'], $content, $parentId)) {
        $successMessage = "Մեկնաբանությունը հաջողությամբ հրապարակվեց։";
        header('Location: ' . $_SERVER['PHP_SELF'] . '?question=' . $questionId . '&success=' . urlencode($successMessage));
        exit;
    } else {
        $error = "Մեկնաբանությունը չի հաջողվել։";
    }
}

$questions = $question->getAll();

$currentQuestion = null;
$questionComments = [];
if (isset($_GET['question']) && is_numeric($_GET['question'])) {
    foreach ($questions as $q) {
        if ($q['id'] == $_GET['question']) {
            $currentQuestion = $q;
            break;
        }
    }
    
    if ($currentQuestion) {
        $questionComments = $comment->getByQuestionId($_GET['question']);
    }
}

$successMessage = isset($_GET['success']) ? $_GET['success'] : null;
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Հարցեր և մեկնաբանություններ</title>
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
            line-height: 1.6;
            padding-bottom: 2rem;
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
        
        header {
            background: var(--gradient-primary);
            color: white;
            padding: 1.2rem 0;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.2);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .logo {
            font-size: 1.7rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #e0e0e0;
            border: 2px solid white;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .page-title {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            font-size: 2.2rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 70px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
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
        
        .success-message {
            color: var(--success-color);
            background-color: rgba(138, 201, 38, 0.1);
            padding: 1rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-left: 4px solid var(--success-color);
        }
        
        .success-message i {
            margin-right: 0.7rem;
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.85);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.1);
            margin-bottom: 2rem;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 107, 157, 0.1);
        }
        
        .form {
            display: flex;
            flex-direction: column;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .form-control {
            width: 100%;
            padding: 1rem 1rem;
            border: 2px solid var(--gray-light);
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--gray-lighter);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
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
            transition: all 0.3s ease;
            align-self: flex-start;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .login-message {
            text-align: center;
            padding: 1.5rem;
            background-color: rgba(255, 107, 157, 0.1);
            border-radius: 20px;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 107, 157, 0.2);
        }
        
        .login-message a {
            color: var(--primary-color);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .login-message a:hover {
            color: var(--secondary-color);
        }
        
        .tab-container {
            margin-bottom: 2rem;
        }
        
        .tabs {
            display: flex;
            border-bottom: 2px solid var(--gray-light);
            margin-bottom: 1.5rem;
        }
        
        .tab {
            padding: 1rem 2rem;
            cursor: pointer;
            font-weight: 700;
            color: var(--gray-color);
            border-bottom: 4px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s ease;
            border-radius: 15px 15px 0 0;
        }
        
        .tab.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
            background-color: rgba(255, 107, 157, 0.05);
        }
        
        .tab:hover {
            color: var(--primary-color);
            background-color: rgba(255, 107, 157, 0.05);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .questions-list {
            list-style: none;
        }
        
        .question-item {
            background: rgba(255, 255, 255, 0.85);
            padding: 1.5rem;
            border-radius: 20px;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 5px solid var(--primary-color);
            backdrop-filter: blur(5px);
        }
        
        .question-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.15);
        }
        
        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .question-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #e0e0e0;
            border: 3px solid white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .author-info {
            display: flex;
            flex-direction: column;
        }
        
        .author-name {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.1rem;
        }
        
        .question-date {
            font-size: 0.85rem;
            color: var(--gray-color);
        }
        
        .question-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }
        
        .question-body {
            margin-bottom: 1.2rem;
            overflow-wrap: break-word;
            word-wrap: break-word;
            hyphens: auto;
            line-height: 1.7;
        }
        
        .question-actions {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .question-action {
            font-size: 0.9rem;
            color: var(--gray-color);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background-color: var(--gray-lighter);
        }
        
        .question-action:hover {
            color: white;
            background-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .question-detail {
            background: rgba(255, 255, 255, 0.85);
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.15);
            backdrop-filter: blur(5px);
            border-left: 5px solid var(--primary-color);
        }
        
        .comments-container {
            margin-top: 2rem;
        }
        
        .comments-list {
            list-style: none;
        }
        
        .comment {
            background: rgba(255, 255, 255, 0.85);
            padding: 1.5rem;
            border-radius: 20px;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
            border-left: 4px solid var(--accent-color);
            backdrop-filter: blur(5px);
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .comment-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .comment-date {
            font-size: 0.85rem;
            color: var(--gray-color);
        }
        
        .comment-content {
            margin-bottom: 1.2rem;
            overflow-wrap: break-word;
            word-wrap: break-word;
            hyphens: auto;
            line-height: 1.7;
        }
        
        .comment-actions {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .comment-action {
            font-size: 0.9rem;
            color: var(--gray-color);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background-color: var(--gray-lighter);
        }
        
        .comment-action:hover {
            color: white;
            background-color: var(--accent-color);
            transform: translateY(-2px);
        }
        
        .reply-form {
            margin-top: 1.5rem;
            margin-left: 3rem;
            display: none;
            background: rgba(255, 255, 255, 0.9);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
        }
        
        .reply-textarea {
            min-height: 100px;
        }
        
        .replies {
            margin-top: 1.5rem;
            margin-left: 3rem;
        }
        
        .reply {
            background: rgba(255, 255, 255, 0.9);
            padding: 1.2rem;
            border-radius: 15px;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        
        .no-content {
            text-align: center;
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            color: var(--gray-color);
            font-style: italic;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.1);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding: 0.7rem 1.2rem;
            border-radius: 20px;
            background-color: var(--gray-lighter);
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: white;
            background-color: var(--primary-color);
            transform: translateX(-5px);
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .replies {
                margin-left: 1rem;
            }
            
            .reply-form {
                margin-left: 1rem;
            }
            
            .question-item, .comment, .question-detail {
                padding: 1.2rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">Հարցեր և մեկնաբանություններ</div>
            <nav class="nav-links">
                <a href="index.php">Գլխավոր</a>
                <?php if ($isLoggedIn): ?>
                    <a href="profile.php">Իմ էջը</a>
                    <a href="logout.php">Դուրս գալ</a>
                <?php else: ?>
                    <a href="login.php">Մուտք</a>
                    <a href="register.php">Գրանցվել</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php if (isset($successMessage)): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($currentQuestion): ?>
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="back-link">
                <i class="fas fa-arrow-left"></i> Բոլոր հարցերը
            </a>
            
            <div class="question-detail">
                <div class="question-header">
                    <div class="question-author">
                        <?php if (!empty($currentQuestion['avatar'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($currentQuestion['avatar']); ?>" alt="Avatar" class="author-avatar">
                        <?php else: ?>
                            <i class="fas fa-user-circle fa-3x" style="color: var(--gray-color);"></i>
                        <?php endif; ?>
                        
                        <div class="author-info">
                            <span class="author-name"><?php echo htmlspecialchars($currentQuestion['name']); ?></span>
                            <span class="question-date"><?php echo date('d.m.Y H:i', strtotime($currentQuestion['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
                
                <h2 class="question-title"><?php echo htmlspecialchars($currentQuestion['title']); ?></h2>
                
                <div class="question-body">
                    <?php echo nl2br(htmlspecialchars($currentQuestion['body'])); ?>
                </div>
            </div>
            
            <?php if ($isLoggedIn): ?>
                <div class="form-container">
                    <h3>Ձեր պատասխանը</h3>
                    <form method="POST" class="form">
                        <input type="hidden" name="question_id" value="<?php echo $currentQuestion['id']; ?>">
                        <div class="form-group">
                            <textarea name="content" class="form-control" placeholder="Գրեք ձեր պատասխանը այստեղ..." required></textarea>
                        </div>
                        <button type="submit" name="submit_comment" class="btn">
                            <i class="fas fa-paper-plane"></i> Հրապարակել պատասխանը
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="login-message">
                    <p>Պատասխանելու համար անհրաժեշտ է <a href="login.php">մուտք գործել</a> կամ <a href="register.php">գրանցվել</a>։</p>
                </div>
            <?php endif; ?>
            
            <div class="comments-container">
                <h3>Պատասխաններ (<?php echo count($questionComments); ?>)</h3>
                
                <?php if (empty($questionComments)): ?>
                    <div class="no-content">
                        <p>Այս հարցին դեռևս պատասխաններ չկան։ Եղեք առաջինը, ով կպատասխանի։</p>
                    </div>
                <?php else: ?>
                    <ul class="comments-list">
                        <?php foreach ($questionComments as $commentItem): ?>
                            <?php if ($commentItem['parent_id'] === null):  ?>
                                <li class="comment">
                                    <div class="comment-header">
                                        <div class="comment-author">
                                            <?php if (!empty($commentItem['avatar'])): ?>
                                                <img src="uploads/<?php echo htmlspecialchars($commentItem['avatar']); ?>" alt="Avatar" class="author-avatar">
                                            <?php else: ?>
                                                <i class="fas fa-user-circle fa-3x" style="color: var(--gray-color);"></i>
                                            <?php endif; ?>
                                            
                                            <div class="author-info">
                                                <span class="author-name"><?php echo htmlspecialchars($commentItem['name']); ?></span>
                                                <span class="comment-date"><?php echo date('d.m.Y H:i', strtotime($commentItem['created_at'])); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="comment-content">
                                        <?php echo nl2br(htmlspecialchars($commentItem['content'])); ?>
                                    </div>
                                    
                                    <div class="comment-actions">
                                        <?php if ($isLoggedIn): ?>
                                            <a href="#" class="comment-action reply-toggle" data-comment-id="<?php echo $commentItem['id']; ?>">
                                                <i class="fas fa-reply"></i> Պատասխանել
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($isLoggedIn): ?>
                                        <div id="reply-form-<?php echo $commentItem['id']; ?>" class="reply-form">
                                            <form method="POST">
                                                <input type="hidden" name="question_id" value="<?php echo $currentQuestion['id']; ?>">
                                                <input type="hidden" name="parent_id" value="<?php echo $commentItem['id']; ?>">
                                                <div class="form-group">
                                                    <textarea name="content" class="form-control reply-textarea" placeholder="Ձեր պատասխանը..." required></textarea>
                                                </div>
                                                <div style="display: flex; gap: 10px;">
                                                    <button type="submit" name="submit_comment" class="btn">
                                                        <i class="fas fa-paper-plane"></i> Ուղարկել
                                                    </button>
                                                    <button type="button" class="btn btn-secondary cancel-reply" data-comment-id="<?php echo $commentItem['id']; ?>">Չեղարկել</button>
                                                </div>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php
                                    $replies = array_filter($questionComments, function($reply) use ($commentItem) {
                                        return $reply['parent_id'] === $commentItem['id'];
                                    });
                                    
                                    if (!empty($replies)):
                                    ?>
                                    <div class="replies">
                                        <?php foreach ($replies as $reply): ?>
                                            <div class="reply">
                                                <div class="comment-header">
                                                    <div class="comment-author">
                                                        <?php if (!empty($reply['avatar'])): ?>
                                                            <img src="uploads/<?php echo htmlspecialchars($reply['avatar']); ?>" alt="Avatar" class="author-avatar">
                                                        <?php else: ?>
                                                            <i class="fas fa-user-circle fa-2x" style="color: var(--gray-color);"></i>
                                                        <?php endif; ?>
                                                        
                                                        <div class="author-info">
                                                            <span class="author-name"><?php echo htmlspecialchars($reply['name']); ?></span>
                                                            <span class="comment-date"><?php echo date('d.m.Y H:i', strtotime($reply['created_at'])); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="comment-content">
                                                    <?php echo nl2br(htmlspecialchars($reply['content'])); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            
        <?php else: ?>
            <h1 class="page-title">Հարցեր և մեկնաբանություններ</h1>
            
            <div class="tab-container">
                <div class="tabs">
                    <div class="tab active" data-tab="questions">Հարցեր</div>
                    <div class="tab" data-tab="ask-question">Հարց տալ</div>
                </div>
                
                <div id="questions" class="tab-content active">
                    <?php if (empty($questions)): ?>
                        <div class="no-content">
                            <p>Դեռևս հարցեր չկան։ Եղեք առաջինը, ով կտա հարց։</p>
                        </div>
                    <?php else: ?>
                        <ul class="questions-list">
                            <?php foreach ($questions as $questionItem): ?>
                                <li class="question-item" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'] . '?question=' . $questionItem['id']; ?>'">
                                    <div class="question-header">
                                        <div class="question-author">
                                            <?php if (!empty($questionItem['avatar'])): ?>
                                                <img src="uploads/<?php echo htmlspecialchars($questionItem['avatar']); ?>" alt="Avatar" class="author-avatar">
                                            <?php else: ?>
                                                <i class="fas fa-user-circle fa-3x" style="color: var(--gray-color);"></i>
                                            <?php endif; ?>
                                            
                                            <div class="author-info">
                                                <span class="author-name"><?php echo htmlspecialchars($questionItem['name']); ?></span>
                                                <span class="question-date"><?php echo date('d.m.Y H:i', strtotime($questionItem['created_at'])); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <h3 class="question-title"><?php echo htmlspecialchars($questionItem['title']); ?></h3>
                                    
                                    <div class="question-body">
                                        <?php 
                                        $bodyPreview = strlen($questionItem['body']) > 200 ? 
                                            substr($questionItem['body'], 0, 200) . '...' : 
                                            $questionItem['body'];
                                        echo nl2br(htmlspecialchars($bodyPreview)); 
                                        ?>
                                    </div>
                                    
                                    <div class="question-actions">
                                        <a href="<?php echo $_SERVER['PHP_SELF'] . '?question=' . $questionItem['id']; ?>" class="question-action">
                                            <i class="fas fa-comments"></i> Պատասխանել
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <div id="ask-question" class="tab-content">
                    <?php if ($isLoggedIn): ?>
                        <div class="form-container">
                            <form method="POST" class="form">
                                <div class="form-group">
                                    <label for="title">Հարցի վերնագիրը</label>
                                    <input type="text" id="title" name="title" class="form-control" placeholder="Հարցի վերնագիրը..." required>
                                </div>
                                <div class="form-group">
                                    <label for="body">Հարցի մանրամասները</label>
                                    <textarea id="body" name="body" class="form-control" placeholder="Նկարագրեք ձեր հարցը մանրամասն..." required></textarea>
                                </div>
                                <button type="submit" name="submit_question" class="btn">
                                    <i class="fas fa-paper-plane"></i> Հրապարակել հարցը
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="login-message">
                            <p>Հարց տալու համար անհրաժեշտ է <a href="login.php">մուտք գործել</a> կամ <a href="register.php">գրանցվել</a>։</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    this.classList.add('active');
                    const tabContent = document.getElementById(this.dataset.tab);
                    if (tabContent) {
                        tabContent.classList.add('active');
                    }
                });
            });
            
            const replyToggles = document.querySelectorAll('.reply-toggle');
            const cancelButtons = document.querySelectorAll('.cancel-reply');
            
            replyToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const commentId = this.dataset.commentId;
                    const replyForm = document.getElementById(`reply-form-${commentId}`);
                    
            
                    document.querySelectorAll('.reply-form').forEach(form => {
                        if (form !== replyForm) {
                            form.style.display = 'none';
                        }
                    });
                    
                    replyForm.style.display = replyForm.style.display === 'block' ? 'none' : 'block';
                    
                    if (replyForm.style.display === 'block') {
                        replyForm.querySelector('textarea').focus();
                    }
                });
            });
            
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const commentId = this.dataset.commentId;
                    const replyForm = document.getElementById(`reply-form-${commentId}`);
                    replyForm.style.display = 'none';
                });
            });
        });
    </script>
</body>
</html>