<?php
    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $navItems = [
        [
            'title'  => 'Home',
            'url'    => '/',
            'active' => ($currentUri === '/' || $currentUri === '/index.php'),
        ],
        [
            'title'  => 'Statuses',
            'url'    => '/statuses.php',
            'active' => str_contains($currentUri, 'statuses'),
        ],
    ];

    $baseClass = 'inline-block text-sm px-2 py-4 duration-200 hover:bg-gray-200';
    $activeClass = 'bg-gray-200';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Leads Test Project</title>
    <link rel="stylesheet" href="./src/output.css">
</head>
<body>
<div id="app" class="w-full h-screen flex flex-wrap content-between justify-center bg-gray-300">
    <header class="w-full bg-white shadow px-6 flex items-center justify-between">
        <h1 class="text-lg font-bold">
            Leads Test Project
        </h1>
        <nav class="inline">
            <ul class="inline-flex items-center">
                <?php foreach ($navItems as $item): ?>
                    <li>
                        <a href="<?php echo $item['url']; ?>" class="<?php echo $baseClass; ?> <?php echo $item['active'] ? $activeClass : ''; ?>">
                            <?php echo $item['title']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>