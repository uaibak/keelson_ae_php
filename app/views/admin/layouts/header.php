<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> | KEELSON CMS</title>
        <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml" sizes="any">
    <link rel="shortcut icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= asset('images/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= asset('css/tailwind.css') ?>">
</head>
<body>
<?php $hasAdminSession = Auth::check(); ?>
<?php if ($hasAdminSession): ?>
<div class="admin-layout">
    <aside class="sidebar" id="admin-sidebar">
        <div class="sidebar-head">
            <h3 class="sidebar-brand">
                <span class="sidebar-logo-chip">
                    <img class="sidebar-logo" src="<?= asset('images/logo.svg') ?>" alt="KEELSON">
                </span>
                <span>KEELSON CMS</span>
            </h3>
            <button class="admin-nav-toggle" type="button" data-admin-nav-toggle aria-controls="admin-sidebar-links" aria-expanded="false" aria-label="Toggle admin menu">
                <span class="admin-nav-icon" aria-hidden="true"></span>
            </button>
        </div>
        <div class="sidebar-links" id="admin-sidebar-links">
            <a href="<?= url('/admin') ?>">Dashboard</a>
            <a href="<?= url('/admin/company') ?>">Company Info</a>
            <a href="<?= url('/admin/projects') ?>">Projects</a>
            <a href="<?= url('/admin/events') ?>">Events</a>
            <a href="<?= url('/admin/services') ?>">Services</a>
            <a href="<?= url('/admin/team-roles') ?>">Team Roles</a>
            <a href="<?= url('/admin/industries') ?>">Industries</a>
            <a href="<?= url('/admin/clients') ?>">Clients</a>
            <a href="<?= url('/admin/contacts') ?>">Contacts</a>
            <form method="POST" action="<?= url('/admin/logout') ?>" class="mt-sm">
                <?= Csrf::input() ?>
                <button class="btn btn-outline" type="submit">Logout</button>
            </form>
        </div>
    </aside>
    <main class="main">
        <?php if ($msg = flash('success')): ?><div class="alert" data-alert><?= e($msg) ?> <button type="button" data-dismiss class="alert-dismiss">x</button></div><?php endif; ?>
        <?php if ($msg = flash('error')): ?><div class="alert alert-error" data-alert><?= e($msg) ?> <button type="button" data-dismiss class="alert-dismiss">x</button></div><?php endif; ?>
<?php else: ?>
<main class="main auth-main">
    <?php if ($msg = flash('success')): ?><div class="alert" data-alert><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-error" data-alert><?= e($msg) ?></div><?php endif; ?>
<?php endif; ?>


