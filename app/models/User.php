<?php

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * User Model
 *
 * Handles all database interactions related to users:
 * registration, authentication lookups and profile updates.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find a user by email address.
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Find a user by primary key.
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Create a new user record with a hashed password.
     *
     * @return int The newly created user ID.
     */
    public function create(string $name, string $email, string $password): int
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );

        $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'password' => $hashedPassword,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Check whether an email is already registered.
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return (bool) $stmt->fetch();
    }

    /**
     * Update profile information (name and bio).
     */
    public function updateProfile(int $id, string $name, string $bio): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET name = :name, bio = :bio WHERE id = :id'
        );

        return $stmt->execute([
            'name' => $name,
            'bio'  => $bio,
            'id'   => $id,
        ]);
    }

    /**
     * Update the user's password (already-hashed value expected externally,
     * hashing performed here for safety).
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute([
            'password' => $hashed,
            'id'       => $id,
        ]);
    }
}
