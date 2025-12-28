<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Guide for Love Marriage in Florida</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
    <style>
        body {
            font-family: Georgia, serif;
        }
        
        h2 {
            font-size: 3.5em;
            color: #e74c3c; /* Styled heading with a red tone */
            margin-bottom: 20px;
            text-align: center;
        }

        p {
            font-size: 1.5em;
            line-height: 1.8;
            color: #555;
            text-align: justify;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #FF6000;
            color: white;
            text-transform: uppercase;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1em;
        }

        /* Box Style for "How We Help" Section */
        .how-we-help {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 40px;
        }

        .help-box {
            flex: 1;
            min-width: 300px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .help-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .icon {
            font-size: 3em;
            color: #e74c3c;
            margin-bottom: 15px;
        }

        .help-box h4 {
            margin-top: 10px;
            font-size: 1.6em;
            color: #333;
        }

        .help-box p {
            font-size: 1.3em;
            line-height: 1.8;
            color: #555;
        }
    </style>
</head>

<body>
    <?php include('header.php'); ?>


    <section style="padding: 40px 0; background: #f7f7f7;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 300px;">
                <h2 style="font-family: Georgia, serif; color:#AE1C0C">Guide for Love Marriage in Florida</h2>
                <p style="color: black; font-family: Georgia, serif">
                Love marriage is a beautiful journey, but it often comes with challenges. If you're looking to marry for love and need guidance in Florida, we are here to assist. Our expert services are tailored to help you overcome obstacles, address family concerns, and navigate the complexities of love marriage.
                </p>
                <p style="color: black; font-family: Georgia, serif">
                We combine astrology, spiritual counseling, and personalized strategies to help you achieve a successful love marriage. With our proven methods, many couples have been able to unite with their families' blessings and build a happy life together.
                </p>
                <a href="contact-us.php" class="btn" style="font-family: Georgia, serif">Contact Us Today</a>
            </div>
            <div style="flex: 1; min-width: 300px; text-align: center;">
                <img src="./images/love-marriage.jpeg" alt="Get Love Back" style="width: 100%; max-width: 450px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
            </div>
        </div>
    </div>
</section>

    <!-- Key Features Section -->
    <section style="padding: 40px 0; background: #fff;">
        <div class="container">
            <h2 style="font-family: Georgia, serif; color:#AE1C0C">How We Help</h2>
            <div class="how-we-help">
                <div class="help-box">
                    <i class="icon fas fa-user-friends"></i>
                    <h4 style="font-family: Georgia, serif">Personalized Consultation</h4>
                    <p style="color: black; font-family: Georgia, serif">We assess your love marriage situation and provide tailored solutions for success.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-spa"></i>
                    <h4 style="font-family: Georgia, serif">Spiritual Guidance</h4>
                    <p style="color: black; font-family: Georgia, serif">Our rituals and spiritual practices help remove obstacles and attract positivity to your relationship.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-hand-holding-heart"></i>
                    <h4 style="font-family: Georgia, serif">Family Acceptance</h4>
                    <p style="color: black; font-family: Georgia, serif">We guide you through strategies to gain family support and resolve any conflicts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <?php include('testimonials.php'); ?>

    <!-- Location Section -->
    <?php include('locations.php'); ?>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Font Awesome for Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>
