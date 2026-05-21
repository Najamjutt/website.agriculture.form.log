<?php

session_start();

require_once 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$action = $_POST['action'] ?? '';

try {

    switch ($action) {

        // ================= REGISTER =================
        case 'register':

            $name      = trim($_POST['full_name'] ?? '');
            $email     = strtolower(trim($_POST['email'] ?? ''));
            $phone     = trim($_POST['phone'] ?? '');
            $farm_name = trim($_POST['farm_name'] ?? '');
            $password  = $_POST['password'] ?? '';
            $confirm   = $_POST['confirm_password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                jsonResponse(false, 'Name, email, and password are required.');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(false, 'Invalid email address.');
            }

            if (strlen($password) < 6) {
                jsonResponse(false, 'Password must be at least 6 characters.');
            }

            if ($password !== $confirm) {
                jsonResponse(false, 'Passwords do not match.');
            }

            $db = getDB();

            // Check existing email
            $check = $db->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->fetch()) {
                jsonResponse(false, 'Email already exists.');
            }

            // Avatar initials
            $words = explode(' ', $name);

            $seed = strtoupper(
                substr($words[0], 0, 1) .
                (isset($words[1]) ? substr($words[1], 0, 1) : '')
            );

            // Hash password
            $hash = password_hash($password, PASSWORD_BCRYPT);

            // Insert user
            $stmt = $db->prepare("
                INSERT INTO users
                (
                    full_name,
                    email,
                    phone,
                    farm_name,
                    password,
                    avatar_seed
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $email,
                $phone,
                $farm_name,
                $hash,
                $seed
            ]);

            // Sessions
            $_SESSION['user_id']   = $db->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['farm_name'] = $farm_name ?: 'My Farm';
            $_SESSION['avatar']    = $seed;

            // ✅ FIXED: Path adjusted to match your project folder
            jsonResponse(true, 'Account created successfully!', [
                'redirect' => 'dashboard.php'
            ]);

        break;


        // ================= LOGIN =================
        case 'login':

            $email    = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                jsonResponse(false, 'Email and password are required.');
            }

            $db = getDB();

            $stmt = $db->prepare("
                SELECT *
                FROM users
                WHERE email = ?
            ");

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                jsonResponse(false, 'User not found.');
            }

            if (!password_verify($password, $user['password'])) {
                jsonResponse(false, 'Wrong password.');
            }

            // Update login time
            $update = $db->prepare("
                UPDATE users
                 SET last_login = NOW()
                WHERE id = ?
            ");

            $update->execute([$user['id']]);

            // Sessions
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['farm_name'] = $user['farm_name'];
            $_SESSION['avatar']    = $user['avatar_seed'];

            // ✅ FIXED: Changed from '/Agriculture_Form/dashboard.php' to 'dashboard.php' 
            // Kyunki index.php aur dashboard.php dono ek hi folder me hain.
            jsonResponse(true, 'Login successful!', [
                'redirect' => 'dashboard.php'
            ]);

        break;


        // ================= LOGOUT =================
        case 'logout':

            session_destroy();

            jsonResponse(true, 'Logged out successfully.', [
                'redirect' => 'index.php'
            ]);

        break;


        // ================= ADD TASK =================
        case 'add_task':

            requireLogin();

            $db = getDB();

            $stmt = $db->prepare("
                INSERT INTO farm_tasks
                (
                    user_id,
                    task_type,
                    field_name,
                    area,
                    crop,
                    worker,
                    equipment,
                    start_date,
                    end_date,
                    cost,
                    priority,
                    status,
                    notes
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");

            $stmt->execute([

                $_SESSION['user_id'],

                trim($_POST['task_type'] ?? ''),

                !empty($_POST['field_name'])
                    ? trim($_POST['field_name'])
                    : null,

                !empty($_POST['area'])
                    ? (float)$_POST['area']
                    : null,

                !empty($_POST['crop'])
                    ? trim($_POST['crop'])
                    : null,

                !empty($_POST['worker'])
                    ? trim($_POST['worker'])
                    : null,

                !empty($_POST['equipment'])
                    ? trim($_POST['equipment'])
                    : null,

                !empty($_POST['start_date'])
                    ? $_POST['start_date']
                    : null,

                !empty($_POST['end_date'])
                    ? $_POST['end_date']
                    : null,

                !empty($_POST['cost'])
                    ? (float)$_POST['cost']
                    : 0,

                $_POST['priority'] ?? 'Normal',

                $_POST['status'] ?? 'Planned',

                !empty($_POST['notes'])
                    ? trim($_POST['notes'])
                    : null
            ]);

            jsonResponse(true, 'Task added successfully!', [
                'id' => $db->lastInsertId()
            ]);

        break;


        // ================= DELETE TASK =================
        case 'delete_task':

            requireLogin();

            $taskId = (int)($_POST['task_id'] ?? 0);

            if ($taskId <= 0) {
                jsonResponse(false, 'Invalid Task ID.');
            }

            $db = getDB();

            $stmt = $db->prepare("
                DELETE FROM farm_tasks
                WHERE id = ? AND user_id = ?
            ");

            $stmt->execute([
                $taskId,
                $_SESSION['user_id']
            ]);

            jsonResponse(true, 'Task deleted successfully.');

        break;


        // ================= GET TASKS =================
      // ================= GET TASKS =================
case 'get_tasks':

    requireLogin();

    $db = getDB();

    $stmt = $db->prepare("
        SELECT *
        FROM farm_tasks
        WHERE user_id = ?
        ORDER BY id DESC
    ");

    $stmt->execute([
        $_SESSION['user_id']
    ]);

    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(true, 'Tasks fetched successfully.', [
        'tasks' => $tasks
    ]);

break;

        // ================= DEFAULT =================
        default:

            jsonResponse(false, 'Invalid action.');

        break;
    }

} catch (PDOException $e) {

    jsonResponse(false, 'Database Error: ' . $e->getMessage());

} catch (Exception $e) {

    jsonResponse(false, 'Server Error: ' . $e->getMessage());
}

?>