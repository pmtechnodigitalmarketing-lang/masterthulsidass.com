<!DOCTYPE HTML>
<!--[if lt IE 7]> <html class="no-js ie6 oldie" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js ie7 oldie" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js ie8 oldie" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="de">  <!--<![endif]-->
<head>
<!-- Event snippet for Submit lead form conversion page -->


	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
 <title style="font-family: Georgia, serif;">Astrologer in Florida</title>
    
<?php
	include('header.php');
	?>

<!-- Include Swiper Styles -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<!-- Swiper Container -->
<div class="swiper-container">
    <div class="swiper-wrapper">
        <div class="swiper-slide">
            <img src="./images/b21.jpg" alt="Health Problem" class="swiper-image">
        </div>
        <div class="swiper-slide">
            <img src="./images/b22.jpg" alt="Love Problem" class="swiper-image">
        </div>
        <div class="swiper-slide">
            <img src="./images/b23.jpg" alt="Love Magic Removal" class="swiper-image">
        </div>
        <div class="swiper-slide">
            <img src="./images/b24.jpg" alt="Black Magic Removal" class="swiper-image">
        </div>
        <div class="swiper-slide">
            <img src="./images/b25.jpg" alt="Business Problem" class="swiper-image">
        </div>
        <div class="swiper-slide">
            <img src="./images/b26.jpg" alt="Extra Problem" class="swiper-image">
        </div>
    </div>

    <!-- Swiper Pagination (optional) -->
    <div class="swiper-pagination"></div>

    <!-- Swiper Navigation (optional) -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper('.swiper-container', {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            1024: {
                slidesPerView: 1,
                spaceBetween: 30
            }
        }
    });
</script>

<!-- CSS for responsive image scaling -->
<style>
    /* Ensure Swiper container takes the full width */
    .swiper-container {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 650px; /* Increased max-height for larger images */
    }

    /* Set the images to be responsive */
    .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100%;
    }

    .swiper-image {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Ensures the image covers the entire area */
        max-height: 650px; /* Increased height to make the images taller */
    }
</style>




	<!-- about section start -->
	<?php
	include('index-in.php');
	?>
	
	
	<!-- about section end -->
	<?php
	include('services.php');
	?>
	<?php
	//include('services-in.php');
	?>
	<?php
	include('testimonials.php');
	?>
	<?php
	include('why-you-choose.php');
	?>
	<div class="clearfix"></div>
	<?php
	include('locations.php');
	?>
	
	
	
	<?php
	include('footer.php');
	?>