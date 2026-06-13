<?php
/**
 * Shared header partial.
 * Included by Controller::view() for all authenticated pages.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - Task Manager' : 'Task Manager' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="/dashboard" class="navbar__brand">📋 Task Manager</a>

            <nav class="navbar__nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/tasks">My Tasks</a>
                <a href="/profile">Profile</a>
                <form action="/logout" method="POST" class="navbar__logout-form">
                    <button type="submit" class="link-button">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="container main-content">
