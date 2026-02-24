<!doctype html>
<html lang="en">
<?php $company = companyInfo(); ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? ($company['company_name'] ?? 'KEELSON Technical Services')) ?></title>
    <meta name="description" content="<?= e((string) ($company['short_description'] ?? 'KEELSON Technical Services - Engineering excellence in Dubai since 2017.')) ?>">
        <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml" sizes="any">
    <link rel="shortcut icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= asset('images/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= asset('css/tailwind.css') ?>">
</head>
<body>
<header class="navbar">
    <div class="container nav-wrap">
        <a class="brand-link" href="<?= url('/') ?>">
            <span class="brand-logo-chip">
                <img class="brand-logo" src="<?= asset('images/logo.svg') ?>" alt="<?= e((string) ($company['company_name'] ?? 'KEELSON Technical Services')) ?>">
            </span>
            <span class="brand-name"><?= e((string) ($company['company_name'] ?? 'KEELSON Technical Services')) ?></span>
        </a>
        <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" data-nav-toggle aria-label="Toggle navigation">
            <span class="nav-toggle-icon" aria-hidden="true"></span>
        </button>
        <nav class="nav-links" id="site-nav">
            <a href="<?= url('/about') ?>">About</a>
            <a href="<?= url('/services') ?>">Services</a>
            <a href="<?= url('/industries') ?>">Industries</a>
            <a href="<?= url('/team') ?>">Team</a>
            <a href="<?= url('/projects') ?>">Projects</a>
            <a href="<?= url('/events') ?>">Events</a>
            <a href="<?= url('/contact') ?>">Contact</a>
        </nav>
    </div>
</header>
<main>
    <?php $successMsg = flash('success'); ?>
    <?php $errorMsg = flash('error'); ?>
    <?php if ($successMsg || $errorMsg): ?>
        <div class="container pt-md">
            <?php if ($successMsg): ?>
                <div class="alert" data-alert>
                    <?= e($successMsg) ?>
                    <button type="button" data-dismiss class="alert-dismiss">x</button>
                </div>
            <?php endif; ?>
            <?php if ($errorMsg): ?>
                <div class="alert alert-error" data-alert>
                    <?= e($errorMsg) ?>
                    <button type="button" data-dismiss class="alert-dismiss">x</button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>


