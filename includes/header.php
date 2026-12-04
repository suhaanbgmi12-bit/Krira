<?php
/**
 * Common Header Include
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/cart.php';

$cart = new Cart();
$cartCount = $cart->getTotalCount();
$pageTitle = $pageTitle ?? (APP_NAME . ' | ' . APP_TAGLINE);
?>
<!DOCTYPE html>
<html lang="en" class="overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Shop handcrafted Luxury Bridal Lehengas, Festive Lehengas, Designer Gowns, Reception Gowns & Indo-Western Couture at Krira.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        beige: {
                            50:  '#FAF8F5',
                            100: '#F4EFE6',
                            200: '#E9DFCF',
                            300: '#D9C8B0',
                            400: '#C5AE8E',
                            500: '#AD9270',
                            600: '#8F7453',
                            700: '#725A3E',
                            800: '#56422D',
                            900: '#3D2E1E',
                            950: '#261C12'
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans:  ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-beige-50 text-beige-950 flex flex-col min-h-screen antialiased overflow-x-clip selection:bg-beige-900 selection:text-beige-50">
