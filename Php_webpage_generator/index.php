<?php
// index.php - PHP Webpage Generator

// Start session for storing generated pages
session_start();

// Initialize generated pages array
if (!isset($_SESSION['pages'])) {
    $_SESSION['pages'] = [];
}

// Handle form submission
$generated_code = '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'generate') {
            $prompt = trim($_POST['prompt'] ?? '');
            
            if (empty($prompt)) {
                $error = 'Please enter a prompt';
            } else {
                // Generate PHP code based on prompt
                $generated_code = generatePHPCode($prompt);
                
                // Store in session
                $page_id = uniqid();
                $_SESSION['pages'][$page_id] = [
                    'prompt' => $prompt,
                    'code' => $generated_code,
                    'created' => date('Y-m-d H:i:s')
                ];
                
                $success = 'Code generated successfully!';
            }
        } elseif ($action === 'save') {
            $filename = trim($_POST['filename'] ?? '');
            $code = $_POST['code'] ?? '';
            
            if (empty($filename)) {
                $error = 'Please enter a filename';
            } else {
                // Ensure .php extension
                if (!str_ends_with($filename, '.php')) {
                    $filename .= '.php';
                }
                
                // Save to generated_pages directory
                $dir = __DIR__ . '/generated_pages';
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                
                $filepath = $dir . '/' . basename($filename);
                if (file_put_contents($filepath, $code)) {
                    $success = "File saved as: generated_pages/{$filename}";
                } else {
                    $error = 'Failed to save file';
                }
            }
        } elseif ($action === 'delete') {
            $page_id = $_POST['page_id'] ?? '';
            if (isset($_SESSION['pages'][$page_id])) {
                unset($_SESSION['pages'][$page_id]);
                $success = 'Page deleted successfully';
            }
        }
    }
}

// Function to generate PHP code based on prompt
function generatePHPCode($prompt) {
    $prompt_lower = strtolower($prompt);
    
    // Simple pattern matching for common requests
    if (strpos($prompt_lower, 'contact form') !== false) {
        return generateContactForm();
    } elseif (strpos($prompt_lower, 'login') !== false || strpos($prompt_lower, 'sign in') !== false) {
        return generateLoginForm();
    } elseif (strpos($prompt_lower, 'registration') !== false || strpos($prompt_lower, 'sign up') !== false) {
        return generateRegistrationForm();
    } elseif (strpos($prompt_lower, 'calculator') !== false) {
        return generateCalculator();
    } elseif (strpos($prompt_lower, 'todo') !== false || strpos($prompt_lower, 'task') !== false) {
        return generateTodoList();
    } elseif (strpos($prompt_lower, 'blog') !== false) {
        return generateBlogPage();
    } elseif (strpos($prompt_lower, 'profile') !== false) {
        return generateProfilePage();
    } elseif (strpos($prompt_lower, 'dashboard') !== false) {
        return generateDashboard();
    } else {
        return generateBasicTemplate($prompt);
    }
}

function generateContactForm() {
    return <<<'PHP'
<?php
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $msg = htmlspecialchars($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($msg)) {
        $message = '<div class="alert error">Please fill all required fields</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert error">Invalid email address</div>';
    } else {
        // Here you would typically send an email or save to database
        $message = '<div class="alert success">Thank you! Your message has been sent.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        textarea { resize: vertical; min-height: 120px; }
        button { background: #007bff; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Us</h1>
        <?= $message ?>
        <form method="POST">
            <div class="form-group">
                <label>Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject">
            </div>
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </div>
</body>
</html>
PHP;
}

function generateLoginForm() {
    return <<<'PHP'
<?php
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Demo credentials (replace with database check)
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        button { width: 100%; background: #667eea; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #5568d3; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .demo-info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Login</h1>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <div class="demo-info">
            <strong>Demo:</strong> username: admin, password: password
        </div>
    </div>
</body>
</html>
PHP;
}

function generateRegistrationForm() {
    return <<<'PHP'
<?php
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    if (empty($username) || empty($email) || empty($password)) {
        $message = '<div class="alert error">All fields are required</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert error">Invalid email address</div>';
    } elseif (strlen($password) < 6) {
        $message = '<div class="alert error">Password must be at least 6 characters</div>';
    } elseif ($password !== $confirm) {
        $message = '<div class="alert error">Passwords do not match</div>';
    } else {
        // Here you would save to database
        $message = '<div class="alert success">Registration successful! You can now login.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 450px; }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        button { width: 100%; background: #667eea; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background: #5568d3; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .login-link { text-align: center; margin-top: 20px; color: #666; }
        .login-link a { color: #667eea; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="register-box">
        <h1>Create Account</h1>
        <?= $message ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit">Register</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>
PHP;
}

function generateCalculator() {
    return <<<'PHP'
<?php
$result = '';
$num1 = $_POST['num1'] ?? '';
$num2 = $_POST['num2'] ?? '';
$operation = $_POST['operation'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $num1 !== '' && $num2 !== '') {
    $num1 = floatval($num1);
    $num2 = floatval($num2);
    
    switch ($operation) {
        case 'add':
            $result = $num1 + $num2;
            break;
        case 'subtract':
            $result = $num1 - $num2;
            break;
        case 'multiply':
            $result = $num1 * $num2;
            break;
        case 'divide':
            $result = $num2 != 0 ? $num1 / $num2 : 'Error: Division by zero';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #2c3e50; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .calculator { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); width: 350px; }
        h1 { color: #333; margin-bottom: 20px; text-align: center; }
        .result { background: #ecf0f1; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: right; font-size: 24px; font-weight: bold; color: #2c3e50; min-height: 50px; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        .operations { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 15px; }
        .operations button { padding: 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 18px; font-weight: bold; color: white; }
        .op-add { background: #3498db; }
        .op-subtract { background: #e74c3c; }
        .op-multiply { background: #9b59b6; }
        .op-divide { background: #f39c12; }
        .operations button:hover { opacity: 0.9; }
        button[type="submit"] { width: 100%; background: #27ae60; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button[type="submit"]:hover { background: #229954; }
    </style>
</head>
<body>
    <div class="calculator">
        <h1>Calculator</h1>
        <div class="result"><?= $result !== '' ? $result : '0' ?></div>
        <form method="POST">
            <div class="form-group">
                <input type="number" step="any" name="num1" placeholder="Enter first number" value="<?= htmlspecialchars($num1) ?>" required>
            </div>
            <div class="form-group">
                <input type="number" step="any" name="num2" placeholder="Enter second number" value="<?= htmlspecialchars($num2) ?>" required>
            </div>
            <div class="operations">
                <button type="submit" name="operation" value="add" class="op-add">+</button>
                <button type="submit" name="operation" value="subtract" class="op-subtract">−</button>
                <button type="submit" name="operation" value="multiply" class="op-multiply">×</button>
                <button type="submit" name="operation" value="divide" class="op-divide">÷</button>
            </div>
        </form>
    </div>
</body>
</html>
PHP;
}

function generateTodoList() {
    return <<<'PHP'
<?php
session_start();

if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $task = trim($_POST['task'] ?? '');
        if (!empty($task)) {
            $_SESSION['todos'][] = [
                'id' => uniqid(),
                'task' => $task,
                'completed' => false,
                'created' => date('Y-m-d H:i:s')
            ];
        }
    } elseif ($action === 'toggle') {
        $id = $_POST['id'] ?? '';
        foreach ($_SESSION['todos'] as &$todo) {
            if ($todo['id'] === $id) {
                $todo['completed'] = !$todo['completed'];
                break;
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $_SESSION['todos'] = array_filter($_SESSION['todos'], fn($t) => $t['id'] !== $id);
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .add-form { display: flex; gap: 10px; margin-bottom: 30px; }
        .add-form input { flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 14px; }
        .add-form button { background: #667eea; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .add-form button:hover { background: #5568d3; }
        .todo-item { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
        .todo-item.completed { opacity: 0.6; }
        .todo-item.completed .task-text { text-decoration: line-through; }
        .task-text { flex: 1; font-size: 16px; }
        .todo-actions { display: flex; gap: 10px; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: bold; }
        .btn-toggle { background: #28a745; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .empty { text-align: center; color: #999; padding: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 My Todo List</h1>
        
        <form method="POST" class="add-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="task" placeholder="Add a new task..." required>
            <button type="submit">Add Task</button>
        </form>
        
        <?php if (empty($_SESSION['todos'])): ?>
            <div class="empty">No tasks yet. Add one above!</div>
        <?php else: ?>
            <?php foreach ($_SESSION['todos'] as $todo): ?>
                <div class="todo-item <?= $todo['completed'] ? 'completed' : '' ?>">
                    <div class="task-text"><?= htmlspecialchars($todo['task']) ?></div>
                    <div class="todo-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <button type="submit" class="btn btn-toggle">
                                <?= $todo['completed'] ? 'Undo' : 'Done' ?>
                            </button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
PHP;
}

function generateBlogPage() {
    return <<<'PHP'
<?php
// Sample blog posts (in real app, these would come from database)
$posts = [
    [
        'id' => 1,
        'title' => 'Getting Started with PHP',
        'excerpt' => 'Learn the basics of PHP programming and how to build dynamic websites.',
        'date' => '2024-01-15',
        'author' => 'John Doe'
    ],
    [
        'id' => 2,
        'title' => 'Modern Web Development',
        'excerpt' => 'Explore the latest trends and best practices in web development.',
        'date' => '2024-01-10',
        'author' => 'Jane Smith'
    ],
    [
        'id' => 3,
        'title' => 'Database Design Tips',
        'excerpt' => 'Essential tips for designing efficient and scalable databases.',
        'date' => '2024-01-05',
        'author' => 'Bob Johnson'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f8f9fa; }
        header { background: #2c3e50; color: white; padding: 30px 20px; text-align: center; }
        header h1 { font-size: 36px; margin-bottom: 10px; }
        header p { font-size: 16px; opacity: 0.9; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .post { background: white; padding: 30px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .post h2 { color: #2c3e50; margin-bottom: 15px; font-size: 28px; }
        .post-meta { color: #7f8c8d; font-size: 14px; margin-bottom: 15px; }
        .post-excerpt { color: #555; line-height: 1.6; margin-bottom: 15px; }
        .read-more { color: #3498db; text-decoration: none; font-weight: bold; }
        .read-more:hover { text-decoration: underline; }
        footer { background: #34495e; color: white; text-align: center; padding: 20px; margin-top: 40px; }
    </style>
</head>
<body>
    <header>
        <h1>My Awesome Blog</h1>
        <p>Thoughts, stories and ideas</p>
    </header>
    
    <div class="container">
        <?php foreach ($posts as $post): ?>
            <article class="post">
                <h2><?= htmlspecialchars($post['title']) ?></h2>
                <div class="post-meta">
                    By <?= htmlspecialchars($post['author']) ?> • 
                    <?= date('F j, Y', strtotime($post['date'])) ?>
                </div>
                <p class="post-excerpt"><?= htmlspecialchars($post['excerpt']) ?></p>
                <a href="post.php?id=<?= $post['id'] ?>" class="read-more">Read More →</a>
            </article>
        <?php endforeach; ?>
    </div>
    
    <footer>
        <p>&copy; 2024 My Blog. All rights reserved.</p>
    </footer>
</body>
</html>
PHP;
}

function generateProfilePage() {
    return <<<'PHP'
<?php
// Sample user data (would come from database in real app)
$user = [
    'name' => 'John Doe',
    'username' => 'johndoe',
    'email' => 'john@example.com',
    'bio' => 'Web developer passionate about creating amazing user experiences.',
    'location' => 'New York, USA',
    'website' => 'https://johndoe.com',
    'joined' => '2023-06-15'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .profile-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 20px 100px; text-align: center; }
        .container { max-width: 800px; margin: -50px auto 40px; padding: 0 20px; }
        .profile-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); overflow: hidden; }
        .profile-top { text-align: center; padding: 40px 30px 30px; }
        .avatar { width: 120px; height: 120px; border-radius: 50%; background: #667eea; color: white; font-size: 48px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-weight: bold; border: 5px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        h1 { color: #333; font-size: 28px; margin-bottom: 5px; }
        .username { color: #666; margin-bottom: 20px; }
        .bio { color: #555; line-height: 1.6; max-width: 600px; margin: 0 auto; }
        .profile-info { padding: 30px; border-top: 1px solid #eee; }
        .info-row { display: flex; padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
        .info-row:last-child { border-bottom: none; }
        .info-label { font-weight: bold; color: #555; width: 150px; }
        .info-value { color: #333; flex: 1; }
        .btn-edit { background: #667eea; color: white; padding: 10px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: bold; }
        .btn-edit:hover { background: #5568d3; }
    </style>
</head>
<body>
    <div class="profile-header"></div>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-top">
                <div class="avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <h1><?= htmlspecialchars($user['name']) ?></h1>
                <div class="username">@<?= htmlspecialchars($user['username']) ?></div>
                <p class="bio"><?= htmlspecialchars($user['bio']) ?></p>
            </div>
            
            <div class="profile-info">
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Location:</div>
                    <div class="info-value"><?= htmlspecialchars($user['location']) ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Website:</div>
                    <div class="info-value">
                        <a href="<?= htmlspecialchars($user['website']) ?>" target="_blank"><?= htmlspecialchars($user['website']) ?></a>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Member Since:</div>
                    <div class="info-value"><?= date('F j, Y', strtotime($user['joined'])) ?></div>
                </div>
                <div style="text-align: center; margin-top: 20px;">
                    <button class="btn-edit">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
PHP;
}