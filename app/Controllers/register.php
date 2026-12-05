<?php
// Load the database connection and session functions.
require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/Core/view.php';
require_once dirname(__DIR__) . '/Models/User.php';
require_once dirname(__DIR__) . '/Services/EmailService.php';
if (currentUser()) { header('Location: /index.php'); exit; }
require_once dirname(__DIR__) . '/farm-location.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the security token before creating a new account.
    checkCsrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $role = (string)($_POST['role'] ?? 'buyer');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Enter a name between 2 and 100 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
    if (strlen($phone) > 20) $errors[] = 'Phone number is too long.';
    if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) $errors[] = 'Password must contain 8–72 bytes.';
    if ($password !== (string)($_POST['confirm_password'] ?? '')) $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['farmer', 'buyer'], true)) $errors[] = 'Choose a valid account type.';
    $location = farmLocation($role, $phone, $errors);
    if (!$errors) {
        try {
            // Hash the password before saving the account to MySQL.
            UserModel::create($name, $email, password_hash($password, PASSWORD_DEFAULT), $phone ?: null, $role, $location);
            // Send the appropriate email notifications.
            if ($role === 'farmer') {
            // Notify the farmer that the application was received.
                EmailService::sendFarmerConfirmation($name, $email);

            // Notify all active administrators about the new application.
                EmailService::notifyAdministrators($name, $email);
            } else {
            // Send the buyer's account confirmation.
                EmailService::sendBuyerConfirmation($name, $email);
            }

            flash(
                $role === 'farmer'
                    ? 'Application submitted. Log in to check approval status.'
                    : 'Account created successfully. Please log in.'
            );
            header('Location: /login.php');
            exit;

        } catch (PDOException $exception) {
            // Show a friendly error if the email address is already registered.
            if ($exception->getCode() === '23000') $errors[] = 'An account with this email already exists.';
            else { error_log('Registration error: ' . $exception->getMessage()); $errors[] = 'Could not create your account right now.'; }
        }
    }
}
$pageTitle = 'Create Account'; 


// Render the Bootstrap view after processing this request.
renderView('auth/register', get_defined_vars());
