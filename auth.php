<?php

include 'dbcon.php';
session_start();

// ================================
// 🔧 Logging Function (ADDED)
// ================================
function log_entry($userId, $role, $action, $details = '') {
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];
    $logLine = "[$timestamp] User:$userId Role:$role Action:$action Details:$details IP:$ip" . PHP_EOL;
    file_put_contents(__DIR__ . '/system.log', $logLine, FILE_APPEND);
}

// ⚙️ Error Handling: Prevent direct or invalid requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action'])) {
    echo "<script>alert('Invalid request.'); window.location.href='index.php';</script>";
    exit;
}

switch ($_POST['action']) {
	case "login":
		login();
		break;
	case "register":
		register();
		break;
	default:
		echo "<script>alert('No function found!'); window.location.href='index.php';</script>";
}

// =========================================================
// 🔐 LOGIN FUNCTION
// =========================================================
function login()
{
	global $conn;
	$pass = $_POST['password'];
	$role = $_POST['role'];

	if (empty($role) || empty($pass)) {
        handleError("All fields are required.", $role);
    }

	if ($role === 'student') {
        $student_id = trim($_POST['student_id'] ?? '');
        if (empty($student_id)) {
            handleError("Student ID is required.", $role);
        }
        $stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
        $stmt->bind_param("s", $student_id);
        $userId = $student_id;
    } elseif ($role === 'admin') {
        $email = trim($_POST['email'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            handleError("Valid email is required for admin login.", $role);
        }
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $userId = $email;
    } else {
        handleError("Invalid role specified.", $role);
    }

    try {
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            log_entry($userId ?? 'unknown', $role, 'LOGIN_FAILED', 'User not found');
            handleError("Invalid credentials. Please try again.", $role);
        }

        $row = $result->fetch_assoc();
        $storedPassword = $row['password'];

        // ✅ Different handling for student vs admin
        if ($role === 'admin') {
            // Plain text comparison for admin
            if ($pass !== $storedPassword) {
                log_entry($userId, $role, 'LOGIN_FAILED', 'Incorrect password');
                handleError("Incorrect password.", $role);
            }
        } else {
            // Students use secure hash
            if (!password_verify($pass, $storedPassword)) {
                log_entry($userId, $role, 'LOGIN_FAILED', 'Incorrect password');
                handleError("Incorrect password.", $role);
            }
        }

        // ✅ Success
        $_SESSION['uid'] = ($role === 'student') ? $row['student_id'] : $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $role;

        log_entry($userId, $role, 'LOGIN_SUCCESS', 'Successful login');
        echo '<script>alert("Welcome back!"); window.location.href="dashboard.php";</script>';

    } catch (Exception $e) {
        error_log("Login Error: " . $e->getMessage(), 3, "error_log.txt");
        log_entry($userId ?? 'unknown', $role, 'LOGIN_ERROR', $e->getMessage());
        handleError("An unexpected error occurred. Please try again later.", $role);
    } finally {
        $stmt->close();
    }
}

// =========================================================
// 📝 REGISTER FUNCTION
// =========================================================
function register()
{
	global $conn;
	$name = mysqli_real_escape_string($conn, $_POST['name']);
	$email = mysqli_real_escape_string($conn, $_POST['email']);
	$phone = mysqli_real_escape_string($conn, $_POST['phone']);
	$student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
	$password = mysqli_real_escape_string($conn, $_POST['password']);

	if (empty($name) || empty($email) || empty($phone) || empty($student_id) || empty($password)) {
        handleError("All fields are required.", 'student', 'register.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        handleError("Invalid email format.", 'student', 'register.php');
    }

    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        handleError("Invalid phone number format.", 'student', 'register.php');
    }

    if (strlen($password) < 6) {
        handleError("Password must be at least 8 characters long.", 'student', 'register.php');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $check = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
        $check->bind_param("s", $student_id);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            log_entry($student_id, 'student', 'REGISTER_FAILED', 'Student ID already exists');
            handleError("This student ID already exists.", 'student', 'register.php');
        }

        $stmt = $conn->prepare("INSERT INTO student (email, name, phone, password, student_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $email, $name, $phone, $hashedPassword, $student_id);

        if ($stmt->execute()) {
            log_entry($student_id, 'student', 'REGISTER_SUCCESS', 'Account created');
            setMessage("Account created successfully! Please log in.", "success");
            header('Location: index.php');
            exit;
        } else {
            log_entry($student_id, 'student', 'REGISTER_FAILED', 'Insert failed');
            handleError("Failed to create account. Please try again.", 'student', 'register.php');
        }

    } catch (Exception $e) {
        error_log("Registration Error: " . $e->getMessage(), 3, "error_log.txt");
        log_entry($student_id, 'student', 'REGISTER_ERROR', $e->getMessage());
        handleError("An error occurred during registration.", 'student', 'register.php');
    } finally {
        $stmt->close();
    }
}

// =========================================================
// 🧰 HELPER FUNCTIONS
// =========================================================
function setMessage($msg, $status)
{
    $_SESSION['msg'] = $msg;
    $_SESSION['msg_status'] = $status;
}

function handleError($msg, $role = 'student', $redirect = '')
{
    setMessage($msg, "danger");
    if (empty($redirect)) {
        $redirect = ($role === 'student') ? 'index.php' : 'admin-login.php';
    }
    echo "<script>alert('" . addslashes($msg) . "'); window.location.href='" . $redirect . "';</script>";
    exit;
}
?>
