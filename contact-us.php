<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="keywords" content="">
    <title>Contact Us</title>
	<?php
	include('header.php');
	?>
	<!-- service indicator banner -->
	
        <!--	<h1>Contact us</h1>
            <ul class="page-breadcrumb">
            	<li><a href="index.php">Home</a></li>
                <li>Contact us</li>
            </ul>
            -->
        </div>
    </section>
	<section style="padding: 40px 0; background: linear-gradient(to bottom right, white, #ffffff);">
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <!-- Contact Form Section -->
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <?php include('contact-in.php'); ?>
                </div>

                <!-- Spacer -->
                <div class="col-md-3"></div>

                <!-- Contact Info Section -->
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <div class="contact-info" style="animation: fadeInUp 1s ease;">
                        <!-- Address -->
                        <div class="info-box clipped-card" style="text-align: center; margin-bottom: 30px;">
                            <div class="icon" style="font-size: 3em; color: #245e6e; margin-bottom: 15px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <p style="font-size: 1.2em; color: white; font-family: Georgia, serif"><?php echo $address; ?></p>
                        </div>

                        <!-- Phone -->
                        <div class="info-box clipped-card" style="text-align: center; margin-bottom: 30px;">
                            <div class="icon" style="font-size: 3em; color: #245e6e; margin-bottom: 15px;">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <p style="font-size: 1.2em; color: white ; font-family: Georgia, serif">
                                <a href="tel:<?php echo $linkphone; ?>" style="text-decoration: none; color: white;"><?php echo $phone; ?></a>
                            </p>
                        </div>

                        <!-- Email -->
                        <div class="info-box clipped-card" style="text-align: center;">
                            <div class="icon" style="font-size: 3em; color: #245e6e; margin-bottom: 15px;">
                                <i class="far fa-envelope-open"></i>
                            </div>
                            <p style="font-size: 1.2em; color: white; font-family: Georgia, serif"><?php echo $email; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Animation Keyframes and Custom Styles -->
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-box {
            position: relative;
            background: #BF6147;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .clipped-card {
            clip-path: polygon(0% 0%, 100% 0%, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0% 100%);
        }

        .clipped-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .icon {
            position: relative;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            .info-box {
                margin-bottom: 20px;
            }
        }
    </style>
</section>
    
	<?php
	include('footer.php');
	?>
	
	
	