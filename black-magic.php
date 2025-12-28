<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Black Magic Services in Florida</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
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
                <h2 style="font-family: Georgia, serif; color:#AE1C0C">Black Magic Services in Florida</h2>
                <p style="color: black; font-family: Georgia, serif">
                Black Magic is a powerful and mysterious force used for various purposes. Whether you're seeking to gain control, protect yourself, or seek help from a particular situation, our black magic services are designed to guide you through the process safely and effectively. We specialize in rituals, spells, and spiritual practices that harness the power of black magic.
                </p>
                <p style="color: black; font-family: Georgia, serif">
                Our experienced practitioners use ancient methods and knowledge to perform rituals and spells that serve your desires. If you're facing difficult situations and need assistance with black magic, we provide consultations and personalized solutions to help you achieve your goals.
                </p>
                <a href="contact-us.php" class="btn" style="font-family: Georgia, serif">Contact Us Today</a>
            </div>
            <div style="flex: 1; min-width: 300px; text-align: center;">
                <img src="./images/black-magic.jpeg" alt="Get Love Back" style="width: 100%; max-width: 450px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
            </div>
        </div>
    </div>
</section>

    <!-- Key Features Section -->
    <section style="padding: 40px 0; background: #fff;">
        <div class="container">
            <h2 style="font-family: Georgia, serif; color:#AE1C0C">How We Use Black Magic</h2>
            <div class="how-we-help">
                <div class="help-box">
                    <i class="icon fas fa-magic"></i>
                    <h4 style="font-family: Georgia, serif">Spiritual Spells</h4>
                    <p style="color: black; font-family: Georgia, serif">We use powerful black magic spells to fulfill your desires, whether it's love, success, or protection.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-user-secret"></i>
                    <h4 style="font-family: Georgia, serif">Protection from Enemies</h4>
                    <p style="color: black; font-family: Georgia, serif">Our protective black magic rituals help shield you from harmful energies and malicious intentions.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-hand-holding-heart"></i>
                    <h4 style="font-family: Georgia, serif">Love and Attraction</h4>
                    <p style="color: black; font-family: Georgia, serif">We cast powerful love spells to help you attract love or bring back a lost connection.</p>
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
