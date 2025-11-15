<?php

include 'dbcon.php';
session_start();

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
// 🧩 Input Validation: Clean and validate required fields
	$pass = $_POST['password'];
	$role = $_POST['role'];

  if (empty($role) || empty($pass)) {
        handleError("All fields are required.", $role);
    }

		 // 🧩 Validate based on user role
    if ($role === 'student') {
        $student_id = trim($_POST['student_id'] ?? '');
        if (empty($student_id)) {
            handleError("Student ID is required.", $role);
        }

        // ⚙️ Prepared Statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
        $stmt->bind_param("s", $student_id);

    } elseif ($role === 'admin') {
        $email = trim($_POST['email'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            handleError("Valid email is required for admin login.", $role);
        }

        // ⚙️ Prepared Statement for secure DB query
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);

    } else {
        handleError("Invalid role specified.", $role);
    }

    try {
        // ⚙️ Execute SQL safely inside try-catch
        $stmt->execute();
        $result = $stmt->get_result();

        // 🧩 Validation: Check if user exists
        if ($result->num_rows === 0) {
            handleError("Invalid credentials. Please try again.", $role);
        }

		// use the original password to login but not hash password
        $row = $result->fetch_assoc();
        $hashedPassword = $row['password'];

        // 🧩 Secure password verification
        if (!password_verify($pass, $hashedPassword)) {
            handleError("Incorrect password.", $role);
        }

        // ✅ Success: Set session and redirect
        $_SESSION['uid'] = ($role === 'student') ? $row['student_id'] : $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $role;

        echo '<script>alert("Welcome back!"); window.location.href="dashboard.php";</script>';

    } catch (Exception $e) {
        // ⚙️ Error Handling: Log technical details, show safe message
        error_log("Login Error: " . $e->getMessage(), 3, "error_log.txt");
        handleError("An unexpected error occurred. Please try again later.", $role);
    } finally {
        $stmt->close();
    }
}



function register()
{

	global $conn;
         // 🧩 Input Sanitization
	$name = mysqli_real_escape_string($conn, $_POST['name']);
	$email = mysqli_real_escape_string($conn, $_POST['email']);
	$phone = mysqli_real_escape_string($conn, $_POST['phone']); // ADD THIS LINE
	$student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
	$password = mysqli_real_escape_string($conn, $_POST['password']);

	// 🧩 Validation: Ensure all fields filled
    if (empty($name) || empty($email) || empty($phone) || empty($student_id) || empty($password)) {
        handleError("All fields are required.", 'student', 'register.php');
    }

    // 🧩 Email format validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        handleError("Invalid email format.", 'student', 'register.php');
    }

    // 🧩 Phone number validation (only digits, 10–15 characters)
    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        handleError("Invalid phone number format.", 'student', 'register.php');
    }

    // 🧩 Password strength validation
    if (strlen($password) < 6) {
        handleError("Password must be at least 8 characters long.", 'student', 'register.php');
    }

    // 🔒 Hash password before storing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
  

    try {
        // 🧩 Check if student already exists
        $check = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
        $check->bind_param("s", $student_id);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            handleError("This student ID already exists.", 'student', 'register.php');
        }

        // ⚙️ Safe Insert using prepared statement
        $stmt = $conn->prepare("INSERT INTO student (email, name, phone, password, student_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $email, $name, $phone, $hashedPassword, $student_id);

        if ($stmt->execute()) {
            // ✅ Registration success message
            setMessage("Account created successfully! Please log in.", "success");
            header('Location: index.php');
            exit;
        } else {
            handleError("Failed to create account. Please try again.", 'student', 'register.php');
        }

    } catch (Exception $e) {
        // ⚙️ Error Handling: Log and show user-friendly error
        error_log("Registration Error: " . $e->getMessage(), 3, "error_log.txt");
        handleError("An error occurred during registration.", 'student', 'register.php');
    } finally {
        $stmt->close();
    }
}

// =========================================================
// 🧰 HELPER FUNCTIONS
// =========================================================

// Sets a message in the session for display
function setMessage($msg, $status)
{
    $_SESSION['msg'] = $msg;
    $_SESSION['msg_status'] = $status;
}

// ⚙️ Centralized error handling: shows alert, logs, and redirects safely
function handleError($msg, $role = 'student', $redirect = '')
{
    setMessage($msg, "danger");

    if (empty($redirect)) {
        $redirect = ($role === 'student') ? 'index.php' : 'admin-login.php';
    }

    // Alert user and redirect
    echo "<script>alert('" . addslashes($msg) . "'); window.location.href='" . $redirect . "';</script>";
    exit;
}
?>



?>
