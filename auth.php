<?php
session_start();

// Database configuration
$host = 'localhost';
$db   = 'user_auth';
$user = 'root';
$pass = '';

// Create a new PDO instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// CSRF Token for security
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token!");
    }

    if (isset($_POST['signup'])) {
        $name     = trim($_POST['name']);
        $email    = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            echo "<script>alert('Email pehle se registered hai.');</script>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $password])) {
                echo "<script>alert('Signup successful. Ab login karein.');</script>";
            } else {
                echo "<script>alert('Signup failed. Dobara koshish karein.');</script>";
            }
        }
    } elseif (isset($_POST['login'])) {
        $email    = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['name'];
            echo "<script>localStorage.setItem('isLoggedIn', 'true');</script>";
            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Invalid email ya password.');</script>";
        }
    }
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    echo "<script>localStorage.removeItem('isLoggedIn');</script>";
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login aur Signup</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Disable clicks when user is not logged in */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 350px;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #218838;
        }

        .toggle-link {
            margin-top: 15px;
            display: inline-block;
            color: blue;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- Website Content -->
    <div class="website-content">
       
    </div>

    <!-- Login/Signup Modal (Only show if user is not logged in) -->
    <?php if (!isset($_SESSION['user'])): ?>
        <div class="overlay" id="loginOverlay">
            <div class="form-container">
                <h2 id="formTitle">Login</h2>
                <form id="loginForm" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login">Login</button>
                </form>

                <form id="signupForm" method="POST" style="display: none;">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="signup">Signup</button>
                </form>

                <p class="toggle-link" id="toggleForm">singup</p>
            </div>
        </div>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleFormButton = document.getElementById('toggleForm');
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');
            const formTitle = document.getElementById('formTitle');
            const loginOverlay = document.getElementById('loginOverlay');

            // Toggle Login & Signup Forms
            toggleFormButton.addEventListener('click', () => {
                if (loginForm.style.display === "none") {
                    loginForm.style.display = "block";
                    signupForm.style.display = "none";
                    formTitle.textContent = "Login";
                    toggleFormButton.textContent = "Signup";
                } else {
                    loginForm.style.display = "none";
                    signupForm.style.display = "block";
                    formTitle.textContent = "Signup";
                    toggleFormButton.textContent = "Login";
                }
            });

            // Hide overlay when logged in
            if (localStorage.getItem('isLoggedIn') === 'true') {
                loginOverlay.style.display = 'none';
            }
        });
    </script>

</body>
</html>
