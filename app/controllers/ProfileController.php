<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * ProfileController
 *
 * Handles viewing and updating the authenticated user's profile,
 * including optional password change.
 */
class ProfileController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Display the profile page.
     */
    public function show(): void
    {
        $this->requireAuth();

        $user = $this->userModel->findById($this->currentUserId());

        $this->view('profile/show', [
            'user'      => $user,
            'errors'    => $_SESSION['errors'] ?? [],
            'success'   => $_SESSION['success'] ?? null,
            'csrf'      => $this->csrfToken(),
            'pageTitle' => 'My Profile',
        ]);

        unset($_SESSION['errors'], $_SESSION['success']);
    }

    /**
     * Handle profile update (name, bio, optional password change).
     */
    public function update(): void
    {
        $this->requireAuth();
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $userId = $this->currentUserId();

        $name = trim($_POST['name'] ?? '');
        $bio  = trim($_POST['bio'] ?? '');

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = [];

        if ($name === '' || mb_strlen($name) < 2) {
            $errors['name'] = 'Name must be at least 2 characters long.';
        }

        if (mb_strlen($bio) > 1000) {
            $errors['bio'] = 'Bio must not exceed 1000 characters.';
        }

        // Password change is optional
        if ($newPassword !== '' || $confirmPassword !== '') {
            if (mb_strlen($newPassword) < 6) {
                $errors['new_password'] = 'New password must be at least 6 characters long.';
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/profile');
        }

        $this->userModel->updateProfile($userId, $name, $bio);

        if ($newPassword !== '') {
            $this->userModel->updatePassword($userId, $newPassword);
        }

        $_SESSION['user_name'] = $name;
        $_SESSION['success'] = 'Profile updated successfully.';
        $this->redirect('/profile');
    }
}
