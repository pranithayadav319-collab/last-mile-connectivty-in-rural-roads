<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- CSS Files with correct paths -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/responsive.css">
    
    <!-- Fallback if SITE_URL is not defined -->
    <link rel="stylesheet" href="/rural-road-project/css/style.css">
    <link rel="stylesheet" href="/rural-road-project/css/responsive.css">
    
    <style>
        /* Emergency fallback styles in case CSS doesn't load */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .navbar { background: #2c3e50; color: white; padding: 10px; }
    </style>
</head>
<body>