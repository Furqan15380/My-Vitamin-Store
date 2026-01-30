<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Vitamin Store - Online Health & Wellness Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="media.css" />
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- Hero CSS Slider Section -->
    <section class="hero-carousel-container">
        <input type="radio" name="hero-nav" id="hero-1" class="d-none hero-radio" checked>
        <input type="radio" name="hero-nav" id="hero-2" class="d-none hero-radio">
        <input type="radio" name="hero-nav" id="hero-3" class="d-none hero-radio">

        <div class="hero-viewport">
            <div class="hero-track">
                <div class="hero-item p1">
                    <img src="Images/Applied_Nutrition_Web_Banner.webp" alt="Applied Nutrition Banner">
                </div>
                <div class="hero-item p2">
                    <img src="Images/Dextop_banner.webp" alt="Gumvits Banner">
                </div>
                <div class="hero-item p3">
                    <img src="Images/NeoCell_Desktop.webp" alt="NeoCell Banner">
                </div>
            </div>

            <!-- Hero Controls -->
            <div class="hero-controls">
                <label for="hero-3" class="hero-arrow prev p1"><i class="bi bi-chevron-left"></i></label>
                <label for="hero-1" class="hero-arrow prev p2"><i class="bi bi-chevron-left"></i></label>
                <label for="hero-2" class="hero-arrow prev p3"><i class="bi bi-chevron-left"></i></label>

                <label for="hero-2" class="hero-arrow next p1"><i class="bi bi-chevron-right"></i></label>
                <label for="hero-3" class="hero-arrow next p2"><i class="bi bi-chevron-right"></i></label>
                <label for="hero-1" class="hero-arrow next p3"><i class="bi bi-chevron-right"></i></label>
            </div>

            <!-- Hero Indicators -->
            <div class="hero-indicators">
                <label for="hero-1" class="indicator i1"></label>
                <label for="hero-2" class="indicator i2"></label>
                <label for="hero-3" class="indicator i3"></label>
            </div>
        </div>
    </section>

    <style>
        .hero-carousel-container {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .hero-viewport {
            width: 100%;
            aspect-ratio: 1920 / 600;
            overflow: hidden;
            position: relative;
        }

        .hero-track {
            display: flex;
            width: 300%;
            height: 100%;
            transition: transform 0.8s ease;
        }

        .hero-item {
            width: 33.333%;
            height: 100%;
        }

        .hero-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Nav Logic */
        #hero-1:checked~.hero-viewport .hero-track {
            transform: translateX(0);
        }

        #hero-2:checked~.hero-viewport .hero-track {
            transform: translateX(-33.333%);
        }

        #hero-3:checked~.hero-viewport .hero-track {
            transform: translateX(-66.666%);
        }

        /* Indicators Logic */
        #hero-1:checked~.hero-viewport .indicator.i1,
        #hero-2:checked~.hero-viewport .indicator.i2,
        #hero-3:checked~.hero-viewport .indicator.i3 {
            background-color: #fff;
            opacity: 1;
            width: 30px;
        }

        .hero-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 5;
        }

        .indicator {
            width: 10px;
            height: 10px;
            background: #fff;
            opacity: 0.5;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        /* Arrows Logic */
        .hero-controls {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 4;
        }

        .hero-arrow {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            pointer-events: auto;
            transition: 0.3s;
        }

        .hero-arrow:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        #hero-1:checked~.hero-viewport .prev.p1,
        #hero-1:checked~.hero-viewport .next.p1,
        #hero-2:checked~.hero-viewport .prev.p2,
        #hero-2:checked~.hero-viewport .next.p2,
        #hero-3:checked~.hero-viewport .prev.p3,
        #hero-3:checked~.hero-viewport .next.p3 {
            display: flex;
        }
    </style>

    <?php include 'quickshop.php'; ?>
    <?php include 'grid.php'; ?>
    <?php include 'category_products.php'; ?>
    <?php include 'brands.php'; ?>
    <?php include 'footer.php'; ?>

</body>

</html>