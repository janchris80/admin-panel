<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= \App\Helpers\CSRF::generateToken() ?>">
    <title><?php echo $title ?? 'Admin Panel'; ?></title>
    
    <!-- Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#f8fafc',
                        foreground: '#1e293b',
                        primary: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            foreground: '#ffffff'
                        },
                        destructive: {
                            50: '#fef2f2',
                            90: '#dc2626',
                            500: '#ef4444',
                            600: '#dc2626'
                        },
                        muted: {
                            foreground: '#64748b'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- FontAwesome from CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- jQuery from CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css" />
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    
    <!-- Custom API Helper -->
    <script src="/assets/js/api.js"></script>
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
