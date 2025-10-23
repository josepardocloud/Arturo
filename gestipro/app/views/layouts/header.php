<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>GESTIPRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/gestipro/public/assets/css/style.css" rel="stylesheet">
    <link href="/gestipro/public/assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <?php include APP_PATH . '/views/layouts/navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include APP_PATH . '/views/layouts/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?php echo $page_title ?? 'Dashboard'; ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <?php if (isset($page_actions)): ?>
                            <?php foreach ($page_actions as $action): ?>
                                <a href="<?php echo $action['url']; ?>" class="btn btn-sm btn-<?php echo $action['type'] ?? 'primary'; ?>">
                                    <i class="<?php echo $action['icon'] ?? ''; ?>"></i>
                                    <?php echo $action['text']; ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>