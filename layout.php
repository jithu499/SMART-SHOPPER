<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartShopper - <?php echo $pageTitle ?? 'Price Comparison Tool'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .flipkart-bg { background-color: #0077ed; }
        .amazon-bg { background-color: #232f3e; }
        .snapdeal-bg { background-color: #e40046; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-gray-800 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold">SmartShopper</a>
            <div class="space-x-4">
                <a href="index.php" class="hover:text-blue-300 transition">Home</a>
                <a href="about.php" class="hover:text-blue-300 transition">About</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-4">
        <?php include $content; ?>
    </main>

    <footer class="bg-gray-800 text-white p-6 mt-8">
        <div class="container mx-auto text-center">
            <p>© <?php echo date('Y'); ?> SmartShopper - Price Comparison Tool</p>
            <div class="mt-2 space-x-4">
                <a href="#" class="hover:text-blue-300"><i class="fab fa-github"></i></a>
                <a href="#" class="hover:text-blue-300"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>