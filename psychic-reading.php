<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Psychic Reading Services in Canada</title>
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
            background: #e74c3c;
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

    <!-- Main Content Section -->
    <section style="padding: 40px 0; background: #f7f7f7;">
        <div class="container">
            <h2>Psychic Reading Services in Canada</h2>
            <p style="color: black;">
                Are you seeking clarity in your life or guidance for your future? Psychic readings offer powerful insights into your past, present, and future. Our experienced psychics in Canada use their intuitive abilities to help you navigate challenges, uncover opportunities, and connect with your higher self.
            </p>
            <p style="color: black;">
                Whether you're searching for answers about relationships, career, or personal growth, our psychic reading sessions provide a safe and empowering space to explore your life's path and discover the answers you seek.
            </p>
            <a href="contact-us.php" class="btn">Book Your Reading Today</a>
        </div>
    </section>

    <!-- Key Features Section -->
    <section style="padding: 40px 0; background: #fff;">
        <div class="container">
            <h2>How We Help</h2>
            <div class="how-we-help">
                <div class="help-box">
				<i class="icon fas fa-brain"></i>
                    <h4>Intuitive Thinking </h4>
                    <p style="color: black;">Gain clarity and insight into your life's challenges and opportunities through expert psychic readings.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-user-clock"></i>
                    <h4>Future Insights</h4>
                    <p style="color: black;">Discover what lies ahead and make informed decisions with the help of accurate predictions.</p>
                </div>
                <div class="help-box">
                    <i class="icon fas fa-compass"></i>
                    <h4>Spiritual Connection</h4>
                    <p style="color: black;">Connect with your higher self and the spiritual realm for deeper understanding and peace of mind.</p>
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
