php<?php
// db_setup.php - Run this once to set up the database tables
session_start();

$servername = "localhost"; // Assuming localhost, change if needed
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default.jpg',
    bio TEXT,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create posts table
$sql_posts = "CREATE TABLE IF NOT EXISTS posts (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_posts) === TRUE) {
    echo "Posts table created successfully<br>";
} else {
    echo "Error creating posts table: " . $conn->error . "<br>";
}

// Create comments table
$sql_comments = "CREATE TABLE IF NOT EXISTS comments (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT(6) UNSIGNED NOT NULL,
    user_id INT(6) UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_comments) === TRUE) {
    echo "Comments table created successfully<br>";
} else {
    echo "Error creating comments table: " . $conn->error . "<br>";
}

// Create follows table
$sql_follows = "CREATE TABLE IF NOT EXISTS follows (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    follower_id INT(6) UNSIGNED NOT NULL,
    followed_id INT(6) UNSIGNED NOT NULL,
    UNIQUE KEY unique_follow (follower_id, followed_id),
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (followed_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_follows) === TRUE) {
    echo "Follows table created successfully<br>";
} else {
    echo "Error creating follows table: " . $conn->error . "<br>";
}

$conn->close();
?>
php<?php
// register.php
session_start();

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $user, $email, $pass);

    if ($stmt->execute()) {
        $msg = "Registration successful! Redirecting to login...";
        echo "<script>setTimeout(() => { location.href = 'login.php'; }, 2000);</script>";
    } else {
        $msg = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #f5f7fa, #c3cfe2); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 400px; animation: fadeIn 1s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        h2 { text-align: center; color: #333; margin-bottom: 30px; font-size: 28px; }
        form { display: flex; flex-direction: column; }
        input { margin: 10px 0; padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; transition: border 0.3s; }
        input:focus { border-color: #007bff; outline: none; }
        button { background: #007bff; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; transition: background 0.3s, transform 0.2s; }
        button:hover { background: #0056b3; transform: scale(1.05); }
        p { text-align: center; margin-top: 20px; color: #666; }
        a { color: #007bff; text-decoration: none; transition: color 0.3s; }
        a:hover { color: #0056b3; }
        .msg { color: green; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register for TheretoWhere</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <p class="msg"><?php echo $msg; ?></p>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
    <script>
        // No additional JS needed beyond redirection in PHP echo
    </script>
</body>
</html>
php<?php
// login.php
session_start();

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT id, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $user;
            $msg = "Login successful! Redirecting...";
            echo "<script>setTimeout(() => { location.href = 'index.php'; }, 2000);</script>";
        } else {
            $msg = "Invalid password.";
        }
    } else {
        $msg = "No user found.";
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #f5f7fa, #c3cfe2); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 400px; animation: fadeIn 1s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        h2 { text-align: center; color: #333; margin-bottom: 30px; font-size: 28px; }
        form { display: flex; flex-direction: column; }
        input { margin: 10px 0; padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; transition: border 0.3s; }
        input:focus { border-color: #007bff; outline: none; }
        button { background: #007bff; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; transition: background 0.3s, transform 0.2s; }
        button:hover { background: #0056b3; transform: scale(1.05); }
        p { text-align: center; margin-top: 20px; color: #666; }
        a { color: #007bff; text-decoration: none; transition: color 0.3s; }
        a:hover { color: #0056b3; }
        .msg { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login to TheretoWhere</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p class="msg"><?php echo $msg; ?></p>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
    <script>
        // No additional JS needed
    </script>
</body>
</html>
php<?php
// index.php - Home feed
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit();
}

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get posts from followed users and own
$user_id = $_SESSION['user_id'];
$sql = "SELECT p.*, u.username FROM posts p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.user_id = ? OR p.user_id IN (SELECT followed_id FROM follows WHERE follower_id = ?)
        ORDER BY p.timestamp DESC LIMIT 50";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        nav { display: flex; justify-content: space-around; margin: 20px 0; }
        nav a { color: white; text-decoration: none; font-size: 18px; transition: color 0.3s; }
        nav a:hover { color: #ddd; }
        .feed { max-width: 800px; margin: 0 auto; padding: 20px; }
        .post { background: white; padding: 20px; margin-bottom: 20px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); animation: slideIn 0.5s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        .post h3 { margin: 0; color: #333; }
        .post p { color: #666; }
        .post .time { font-size: 12px; color: #999; }
        form { margin-top: 20px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; resize: vertical; transition: border 0.3s; }
        textarea:focus { border-color: #007bff; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <header>
        <h1>TheretoWhere</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="profile.php">Profile</a>
            <a href="create_post.php">Create Post</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <div class="feed">
        <h2>Your Feed</h2>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <h3><?php echo htmlspecialchars($post['username']); ?></h3>
                <p><?php echo htmlspecialchars($post['content']); ?></p>
                <span class="time"><?php echo $post['timestamp']; ?></span>
                <a href="comment.php?post_id=<?php echo $post['id']; ?>">Comment</a>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        // Smooth scroll or other animations if needed
        document.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', e => {
                if (!a.href.includes('logout.php') && !a.href.includes('comment.php')) return;
                e.preventDefault();
                location.href = a.href;
            });
        });
    </script>
</body>
</html>
php<?php
// create_post.php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit();
}

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (user_id, content) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $content);

    if ($stmt->execute()) {
        $msg = "Post created! Redirecting to home...";
        echo "<script>setTimeout(() => { location.href = 'index.php'; }, 2000);</script>";
    } else {
        $msg = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #f5f7fa, #c3cfe2); margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); width: 600px; animation: fadeIn 1s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        form { display: flex; flex-direction: column; }
        textarea { padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; min-height: 150px; transition: border 0.3s; }
        textarea:focus { border-color: #007bff; outline: none; }
        button { background: #007bff; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; margin-top: 20px; transition: background 0.3s, transform 0.2s; }
        button:hover { background: #0056b3; transform: scale(1.05); }
        .msg { text-align: center; color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create a New Post</h2>
        <form method="POST">
            <textarea name="content" placeholder="What's on your mind?" required></textarea>
            <button type="submit">Post</button>
        </form>
        <p class="msg"><?php echo $msg; ?></p>
    </div>
    <script>
        // No additional JS
    </script>
</body>
</html>
php<?php
// comment.php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit();
}

$post_id = $_GET['post_id'] ?? 0;
if ($post_id == 0) {
    echo "<script>location.href = 'index.php';</script>";
    exit();
}

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get post
$sql_post = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
$stmt_post = $conn->prepare($sql_post);
$stmt_post->bind_param("i", $post_id);
$stmt_post->execute();
$post_result = $stmt_post->get_result();
$post = $post_result->fetch_assoc();
$stmt_post->close();

// Get comments
$sql_comments = "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.timestamp ASC";
$stmt_comments = $conn->prepare($sql_comments);
$stmt_comments->bind_param("i", $post_id);
$stmt_comments->execute();
$comments_result = $stmt_comments->get_result();

$comments = [];
while ($row = $comments_result->fetch_assoc()) {
    $comments[] = $row;
}
$stmt_comments->close();

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $post_id, $user_id, $content);

    if ($stmt->execute()) {
        $msg = "Comment added! Refreshing...";
        echo "<script>setTimeout(() => { location.reload(); }, 2000);</script>";
    } else {
        $msg = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
        .post { border-bottom: 1px solid #ddd; padding-bottom: 20px; margin-bottom: 20px; }
        .comment { padding: 10px; border-bottom: 1px solid #eee; }
        form { margin-top: 20px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .msg { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <div class="post">
            <h3><?php echo htmlspecialchars($post['username']); ?></h3>
            <p><?php echo htmlspecialchars($post['content']); ?></p>
            <span><?php echo $post['timestamp']; ?></span>
        </div>
        <h4>Comments</h4>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                <p><?php echo htmlspecialchars($comment['content']); ?></p>
                <span><?php echo $comment['timestamp']; ?></span>
            </div>
        <?php endforeach; ?>
        <form method="POST">
            <textarea name="content" placeholder="Add a comment..." required></textarea>
            <button type="submit">Comment</button>
        </form>
        <p class="msg"><?php echo $msg; ?></p>
        <a href="index.php">Back to Home</a>
    </div>
    <script>
        // No additional JS
    </script>
</body>
</html>
php<?php
// profile.php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$view_user_id = $_GET['user_id'] ?? $user_id; // View own or others

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user info
$sql_user = "SELECT * FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $view_user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
$user = $user_result->fetch_assoc();
$stmt_user->close();

// Get posts
$sql_posts = "SELECT * FROM posts WHERE user_id = ? ORDER BY timestamp DESC";
$stmt_posts = $conn->prepare($sql_posts);
$stmt_posts->bind_param("i", $view_user_id);
$stmt_posts->execute();
$posts_result = $stmt_posts->get_result();

$posts = [];
while ($row = $posts_result->fetch_assoc()) {
    $posts[] = $row;
}
$stmt_posts->close();

// Check if following
$is_following = false;
if ($view_user_id != $user_id) {
    $sql_follow = "SELECT * FROM follows WHERE follower_id = ? AND followed_id = ?";
    $stmt_follow = $conn->prepare($sql_follow);
    $stmt_follow->bind_param("ii", $user_id, $view_user_id);
    $stmt_follow->execute();
    $follow_result = $stmt_follow->get_result();
    if ($follow_result->num_rows > 0) {
        $is_following = true;
    }
    $stmt_follow->close();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['follow'])) {
    if (!$is_following) {
        $sql = "INSERT INTO follows (follower_id, followed_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $view_user_id);
        if ($stmt->execute()) {
            $msg = "Followed! Refreshing...";
            echo "<script>setTimeout(() => { location.reload(); }, 2000);</script>";
        }
        $stmt->close();
    } else {
        $sql = "DELETE FROM follows WHERE follower_id = ? AND followed_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $view_user_id);
        if ($stmt->execute()) {
            $msg = "Unfollowed! Refreshing...";
            echo "<script>setTimeout(() => { location.reload(); }, 2000);</script>";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); animation: fadeIn 1s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .profile-header { text-align: center; margin-bottom: 30px; }
        .profile-pic { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #007bff; transition: transform 0.3s; }
        .profile-pic:hover { transform: scale(1.1); }
        h1 { color: #333; }
        .bio { color: #666; }
        form { text-align: center; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        .posts { margin-top: 40px; }
        .post { padding: 15px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Pic" class="profile-pic">
            <h1><?php echo htmlspecialchars($user['username']); ?></h1>
            <p class="bio"><?php echo htmlspecialchars($user['bio'] ?? 'No bio yet.'); ?></p>
            <?php if ($view_user_id != $user_id): ?>
                <form method="POST">
                    <button type="submit" name="follow"><?php echo $is_following ? 'Unfollow' : 'Follow'; ?></button>
                </form>
            <?php endif; ?>
            <p class="msg"><?php echo $msg; ?></p>
        </div>
        <div class="posts">
            <h2>Posts</h2>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <p><?php echo htmlspecialchars($post['content']); ?></p>
                    <span><?php echo $post['timestamp']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="index.php">Back to Home</a>
    </div>
    <script>
        // No additional JS
    </script>
</body>
</html>
php<?php
// logout.php
session_start();
session_destroy();
echo "<script>location.href = 'login.php';</script>";
?>
php<?php
// search_users.php - For finding users to follow
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit();
}

$servername = "localhost";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$dbname = "dbl1bc7zv8ixro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = $_GET['q'] ?? '';
$users = [];

if ($search) {
    $sql = "SELECT id, username FROM users WHERE username LIKE ? LIMIT 20";
    $stmt = $conn->prepare($sql);
    $like = '%' . $search . '%';
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Users - TheretoWhere</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
        form { margin-bottom: 20px; }
        input { padding: 10px; width: 80%; border: 1px solid #ddd; border-radius: 5px; }
        button { padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .user { padding: 10px; border-bottom: 1px solid #ddd; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Users</h2>
        <form method="GET">
            <input type="text" name="q" placeholder="Search username..." value="<?php echo htmlspecialchars($search); ?>" required>
            <button type="submit">Search</button>
        </form>
        <?php foreach ($users as $user): ?>
            <div class="user">
                <a href="profile.php?user_id=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></a>
            </div>
        <?php endforeach; ?>
        <a href="index.php">Back to Home</a>
    </div>
    <script>
        // Add to nav if needed, but since separate, ok
    </script>
</body>
</html>
