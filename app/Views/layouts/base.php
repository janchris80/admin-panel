<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Panel'; ?></title>
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="/assets/css/tw.min.css">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="/assets/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="/assets/fontawesome/css/solid.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    
    <!-- jQuery -->
    <script src="/assets/js/jquery.min.js"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css" />
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
</head>

<body class="bg-background text-foreground font-sans antialiased">
    <?php include_once __DIR__ . '/sidebar.php' ?>
    <?php include_once __DIR__ . '/header.php'; ?>

    <div class="flex h-full">
        <div class="h-full w-64 min-w-64"></div>

        <main class="sm:px-6 px-4 py-4 my-4 mx-auto container md:max-w-[1648px]">
            <?php echo $content; ?>
        </main>
    </div>

    <!-- Notifications -->
    <?php echo \App\Helpers\Notification::render(); ?>
</body>

</html>
