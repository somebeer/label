<?php
/**
 * Template Name: Home
 */
get_header();
?>
<meta name="google-site-verification" content="VgLt7jTgcnMpuZtwnA5S1wkjP5ArrgVu9W2FT_me3rg" />
<main class="main">
    <section class="main-hero">
        <div class="container">
            <div class="main-hero__inner">

                <div class="main-hero__left">

                    <div class="main-hero__review">
                        <div class="stars" style="color: #F79E1B;">
                            <svg width="17" height="17">
                                <use href="#review-star"></use>
                            </svg>
                            <svg width="17" height="17">
                                <use href="#review-star"></use>
                            </svg>
                            <svg width="17" height="17">
                                <use href="#review-star"></use>
                            </svg>
                            <svg width="17" height="17">
                                <use href="#review-star"></use>
                            </svg>
                            <svg width="17" height="17">
                                <use href="#review-star"></use>
                            </svg>
                        </div>
							<img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_92x30dp.png" alt="Google Logo" style="vertical-align: middle; width: 92px; height: 30px;">
   							<a href="https://share.google/YHHprq3sHFcKHQ4nu" target="_blank" rel="noopener noreferrer">
                        <p class="main-p">
                            4.8 stars from reviews
                        </p>
                    </div>
                    <h1 class="title-h1">
                        Premium Custom Woven Labels & Patches
                    </h1>

                    <a href="/catalog" class="main-btn">
                        <span>
                            Products
                            <svg width="17" height="17">
                                <use href="#btn-arrow"></use>
                            </svg>
                        </span>
                    </a>

                    <p class="main-p p-500">
                        Made for you, with help for any request, and shipped anywhere.
                    </p>

                </div>

                <div class="main-hero__right">
                    <?php if ( have_rows('hero_slider') ) : ?>
                        <div class="hero-slider">
                            <div class="hero-swiper swiper">
                                <div class="swiper-wrapper">
                                    <?php while ( have_rows('hero_slider') ) : the_row(); ?>
                                        <div class="swiper-slide">
                                            <img src="<?php the_sub_field('slide_image'); ?>" alt="">
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>

                            <div class="navigation">
                                <div class="hero-button prev hover">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/prev.svg" alt="">
                                </div>
                                <div class="swiper-pagination"></div>
                                <div class="hero-button next hover">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/next.svg" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
        </div>
    </section>

    <section class="expore section-margin">
        <div class="container">
            <div class="expore__inner inner-section">

                <div class="expore-top">
                    <div class="title">
                        <h2 class="title-h2">Explore Our Products</h2>
                        <div class="title_img">
						    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
						</div> 
                    </div>
                    <a href="<?php echo home_url(); ?>/catalog" class="main-btn main-btn--purple">
                        <div class="main-btn-overlay"></div>
                        <span>
                            Products
                            <svg width="17" height="17">
                                <use href="#btn-arrow"></use>
                            </svg>
                        </span>
                    </a>
                </div>

                <?php if ( have_rows('explore_cards') ) : ?>
                    <div class="explore-grid">
                        <?php while ( have_rows('explore_cards') ) : the_row(); ?>
                            <div class="explore-grid__card" style="
                                background-image: url('<?php the_sub_field('bg_image'); ?>');
                                width: 100%;
                                height: 100%;
                                background-repeat: no-repeat;
                                background-size: cover;
                            ">
                                <a href="<?php the_sub_field('link'); ?>" class="explore-grid__link">
                                    <span class="explore-grid__link-title"><?php the_sub_field('title'); ?></span>
                                    <i>
                                        <svg width="17" height="17">
                                            <use href="#btn-arrow"></use>
                                        </svg>
                                    </i>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>


            </div>

        </div>
    </section>

    <section class="main-services section-margin">
        <div class="container">
            <div class="main-services__inner inner-section">
                <div class="title">
                    <h2 class="title-h2">Our Services</h2>
                    <div class="title_img">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
                    </div>
                </div>
                <?php if ( have_rows('main_services') ) : ?>
                    <div class="main-services__grid">
                        <?php while ( have_rows('main_services') ) : the_row(); ?>
                            <a href="<?php the_sub_field('link'); ?>" class="main-services__item hover">
                                <strong>
                                    <?php the_sub_field('title'); ?>
                                </strong>
                                <span>Read More</span>
                                <div class="main-services__item-arr">
                                    <svg width="17" height="17">
                                        <use href="#btn-arrow"></use>
                                    </svg>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="trust-us section-margin">
        <div class="container">
            <div class="trust-us__inner inner-section">
                <div class="title">
                    <h2 class="title-h2">Why Brands Trust Us</h2>
                    <div class="title_img">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
					</div>
                </div>
                <div class="trust-us__grid">
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us1.png" alt="trust us item">
                        <p>30+ Years of Expertise</p>
                    </div>
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us2.png" alt="trust us item">
                        <p>Cutting-Edge Technology</p>
                    </div>
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us3.png" alt="trust us item">
                        <p>Tailored Solutions for Complex Projects</p>
                    </div>
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us4.png" alt="trust us item">
                        <p>Certified Quality & Sustainability</p>
                    </div>
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us5.png" alt="trust us item">
                        <p>Eco-Friendly Production</p>
                    </div>
                    <div class="trust-us__grid-item">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us6.png" alt="trust us item">
                        <p>EU based, On-Time Delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="order-path section-margin">
        <div class="container">
            <div class="order-path__inner inner-section">
                <div class="title">
                    <h2 class="title-h2">Order Your Labels Online – In 4 Simple Steps</h2>
                    <div class="title_img">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
					</div>
                </div>

                <div class="order-path__self">



                    <div class="order-path__card">
                        <div class="order-path__img">
                            <svg width="405" height="163" viewBox="0 0 405 163" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M23.9961 29.9375L404.431 50.6891L370.426 104.918L398.33 162.523L17.8959 141.771L23.9961 29.9375Z"
                                    fill="#C5C8FF" />
                                <path
                                    d="M23.8965 29.9375L404.896 29.9375L373.896 85.9375L404.896 141.938H23.8965V29.9375Z"
                                    fill="white" />
                                <rect x="39.8125" y="46.8477" width="16" height="16" rx="8" fill="#C5C8FF" />
                                <rect x="39.8965" y="45.9375" width="16" height="16" rx="8" fill="#DFF1FF" />
                                <path d="M47.8957 53.9373C67.8963 -24.5617 -41.6033 -6.06157 22.896 50.4386"
                                    stroke="#C5C8FF" stroke-width="3" stroke-dasharray="6 6" />
                            </svg>
                        </div>
                        <div class="order-path__content">
                            <span>Step 1</span>
                            <p>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/order-path1.png" alt="">
                                Upload Your Design File
                            </p>
                        </div>
                    </div>
                    <div class="order-path__card">
                        <div class="order-path__img">
                            <svg width="405" height="163" viewBox="0 0 405 163" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M23.9961 29.9375L404.431 50.6891L370.426 104.918L398.33 162.523L17.8959 141.771L23.9961 29.9375Z"
                                    fill="#C5C8FF" />
                                <path
                                    d="M23.8965 29.9375L404.896 29.9375L373.896 85.9375L404.896 141.938H23.8965V29.9375Z"
                                    fill="white" />
                                <rect x="39.8125" y="46.8477" width="16" height="16" rx="8" fill="#C5C8FF" />
                                <rect x="39.8965" y="45.9375" width="16" height="16" rx="8" fill="#DFF1FF" />
                                <path d="M47.8957 53.9373C67.8963 -24.5617 -41.6033 -6.06157 22.896 50.4386"
                                    stroke="#C5C8FF" stroke-width="3" stroke-dasharray="6 6" />
                            </svg>
                        </div>
                        <div class="order-path__content">
                            <span>Step 2</span>
                            <p>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us2.png" alt="">
                                Customize Your Product
                            </p>
                        </div>
                    </div>
                    <div class="order-path__card">
                        <div class="order-path__img">
                            <svg width="405" height="163" viewBox="0 0 405 163" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M23.9961 29.9375L404.431 50.6891L370.426 104.918L398.33 162.523L17.8959 141.771L23.9961 29.9375Z"
                                    fill="#C5C8FF" />
                                <path
                                    d="M23.8965 29.9375L404.896 29.9375L373.896 85.9375L404.896 141.938H23.8965V29.9375Z"
                                    fill="white" />
                                <rect x="39.8125" y="46.8477" width="16" height="16" rx="8" fill="#C5C8FF" />
                                <rect x="39.8965" y="45.9375" width="16" height="16" rx="8" fill="#DFF1FF" />
                                <path d="M47.8957 53.9373C67.8963 -24.5617 -41.6033 -6.06157 22.896 50.4386"
                                    stroke="#C5C8FF" stroke-width="3" stroke-dasharray="6 6" />
                            </svg>
                        </div>
                        <div class="order-path__content">
                            <span>Step 3</span>
                            <p>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/order-path3.png" alt="">
                                Select Quantity
                            </p>
                        </div>
                    </div>
                    <div class="order-path__card">
                        <div class="order-path__img">
                            <svg width="405" height="163" viewBox="0 0 405 163" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M23.9961 29.9375L404.431 50.6891L370.426 104.918L398.33 162.523L17.8959 141.771L23.9961 29.9375Z"
                                    fill="#C5C8FF" />
                                <path
                                    d="M23.8965 29.9375L404.896 29.9375L373.896 85.9375L404.896 141.938H23.8965V29.9375Z"
                                    fill="white" />
                                <rect x="39.8125" y="46.8477" width="16" height="16" rx="8" fill="#C5C8FF" />
                                <rect x="39.8965" y="45.9375" width="16" height="16" rx="8" fill="#DFF1FF" />
                                <path d="M47.8957 53.9373C67.8963 -24.5617 -41.6033 -6.06157 22.896 50.4386"
                                    stroke="#C5C8FF" stroke-width="3" stroke-dasharray="6 6" />
                            </svg>
                        </div>
                        <div class="order-path__content">
                            <span>Step 4</span>
                            <p>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/order-path4.png" alt="">
                                Review and Pay
                            </p>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </section>

    <section class="custom-made section-margin">
        <div class="container">
            <div class="custom-made__inner">

                <div class="custom-made__content">
                    <div class="custom-made__titles">
                        <span>Weaving</span>
                        <span>Embroidery</span>
                        <span>Screen printing</span>
                        <span>Flocking</span>
                    </div>
                    <div class="custom-made__mid">
                        <h2 class="title-h1">
                            <strong style="text-align:justify">Custom Made Labels & Patches</strong>
                        </h2>

                        <a href="/catalog" class="main-btn">
                            <span>
                                Get Started
                                <svg width="17" height="17">
                                    <use href="#btn-arrow"></use>
                                </svg>
                            </span>
                        </a>

                    </div>
                   

<section>
                    <div class="labels-section">
    <h2> <strong>Custom Woven Labels and Patches</strong></h2>
    <p>
      Custom woven labels and patches help increase brand awareness for clubs, schools, companies,
      and personal occasions. We specialize in high-quality woven labels and patches.
    </p>

    <h3> <strong>Types of Labels and Where to Use Them</strong></h3>

    <!-- Woven labels -->
    <div class="label-block";>
      <!-- <img src="http:/labelriver.com/public_html/wp-content/themes/storefront-child/assets/images/woven_label.jpg" 
           alt="Woven Labels" style="width:250px; border-radius:8px;"> -->
      <div>
        <h4> <strong>Woven Labels</strong></h4>
        <ul>
          <li>Made by interweaving threads (not printed)</li>
          <li>High wear resistance, keep color after many washes</li>
          <li>Perfect for exact brand colors</li>
        </ul>
        <p><strong>Where to use:</strong> premium clothing, outerwear, sports uniforms</p>
      </div>
    </div>

    <!-- Key tags -->
    <div class="label-block";>
      <!-- <img src="https://labelriver.com/wp-content/uploads/2025/07/Untitled-design-4-1-e1753870197276.png" 
           alt="Key Tags" style="width:250px; border-radius:8px;"> -->
      <div>
        <h4><strong>Custom Woven Key Tags</strong></h4>
        <ul>
          <li>Durable woven threads with logo or brand</li>
          <li>Convenient for keys, bags, accessories</li>
        </ul>
        <p><strong>Where to use:</strong> promotional souvenirs, accessories, corporate gifts</p>
      </div>
    </div>

    <!-- Care labels -->
    <div class="label-block";>
      <!-- <img src="images/care-labels.jpg" alt="Care Labels" style="width:250px; border-radius:8px;"> -->
      <div>
        <h4><strong>Care Labels</strong></h4>
        <ul>
          <li>Contain washing, drying, ironing instructions</li>
          <li>Often mandatory by law</li>
        </ul>
        <p><strong>Where to use:</strong> any commercial clothing</p>
      </div>
    </div>
<!-- Custom woven ribbons  -->
  <div class="label-block">
    <!-- <img src="https://labelriver.com/wp-content/uploads/2025/06/Group-1000002502.png" alt="Custom Woven Ribbons" style="width:250px; border-radius:8px;"> -->
    <div>
      <h4> <strong>Custom Woven Ribbons</strong></h4>
      <ul>
        <li>High-quality woven logo/inscription</li>
        <li>Durable, colorfast design</li>
      </ul>
      <p><strong>Where to use:</strong> premium packaging, gift sets, accessories, clothing</p>
    </div>
  </div>

  <!-- Individual Labels -->
<div class="label-block">
  <!-- <img src="images/individual-labels.jpg" alt="Individual Labels" style="width:250px; border-radius:8px;"> -->
  <div>
    <h4> <strong>Individual Labels</strong></h4>
    <ul>
      <li>Custom brand identification</li>
      <li>Available in various materials (woven, leather, silicone)</li>
    </ul>
    <p><strong>Where to use:</strong> brands emphasizing unique style</p>
  </div>
</div>

<!-- Textile Labels -->
<div class="label-block">
  <!-- <img src="images/textile-labels.jpg" alt="Textile Labels" style="width:250px; border-radius:8px;"> -->
  <div>
    <h4> <strong>Textile Labels</strong></h4>
    <ul>
      <li>Flexible in size, color and texture</li>
      <li>Can be sewn into seams or surface-applied</li>
    </ul>
    <p><strong>Where to use:</strong> clothing, hats, scarves, bags, home textiles</p>
  </div>
</div>

<!-- Iron-on Patches -->
<div class="label-block">
  <!-- <img src="images/iron-on-patches.jpg" alt="Iron-on Patches" style="width:250px; border-radius:8px;"> -->
  <div>
    <h4> <strong>Iron-on Patches & Thermal Stickers</strong></h4>
    <ul>
      <li>Attach with heat and pressure</li>
      <li>No sewing required - ideal for mass production</li>
    </ul>
    <p><strong>Where to use:</strong> work uniforms, school clothes, sports gear, promotional items</p>
  </div>
</div>

<!-- Patches -->
<div class="label-block">
  <!-- <img src="images/patches.jpg" alt="Patches" style="width:250px; border-radius:8px;"> -->
  <div>
    <h4> <strong>Patches</strong></h4>
    <ul>
      <li>Fabric or embroidered decorative elements</li>
      <li>Feature brand logos/symbols</li>
      <li>Sewn or thermal application</li>
    </ul>
    <p><strong>Where to use:</strong> jackets, caps, backpacks, uniforms, promotional items</p>
  </div>
</div>

<!-- Sewn-in Labels vs Tags -->
<div class="label-block">
  <!-- <img src="images/labels-vs-tags.jpg" alt="Labels vs Tags" style="width:250px; border-radius:8px;"> -->
  <div>
    <h4> <strong>Sewn-in Labels vs Clothing Tags</strong></h4>
    <ul>
      <li><strong>Sewn-in Labels:</strong> Permanent with brand/technical info</li>
      <li><strong>Clothing Tags:</strong> Removable elements for sales</li>
    </ul>
    <p><strong>Where to use:</strong> labels for permanent identification; tags for commercial presentation</p>
  </div>
</div>

</div>
</section>

</div>

        <!-- </div> -->

                <div class="custom-made__images"> 
               
                    <div class="custom-made__image">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/1-min-1.jpg" alt="Custom made" style="margin-top: 10px;">
                        <img src="http://localhost/LR/wp-content/themes/storefront-child/assets/images/woven_label.jpg" >
                        <img src="https://labelriver.com/wp-content/uploads/2025/07/Untitled-design-4-1-e1753870197276.png"> 
                        <img src="https://labelriver.com/wp-content/uploads/2025/06/Group-1000002502.png" alt="Custom Woven Ribbons">
                    </div>
                    <div class="custom-made__image-sm">
                    <div class="custom-made__image"> 
                        <!-- <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/custom-made2.webp" alt="Custom made" style="max-width:500px; width:100%; height:auto; display:block; margin:0 auto;"> -->
                    </div>
                
            </div>
        </div>
    </section>

    <section class="how-works section-margin">
        <div class="container">
            <div class="how-works__inner">

                <div class="how-works__img">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/how-works.webp" alt="">
                </div>

                <div class="how-works__content">
                    <div class="title">
                        <h2 class="title-h2">How It Works</h2>
                        <div class="title_img">
						    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
						</div>
                    </div>
                    <ul class="how-works__list">
                        <div class="how-works__bg-line">
                        </div>
                        <li class="how-works__item">
                            <i class="how-works__item-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/order-path1.png" alt="">
                            </i>
                            <div class="how-works__item-content">
                                <h3 class="title-h3">From Idea to Delivery – Fast & Easy</h3>
                                <p class="main-p">
                                    Set up your order with file upload
                                </p>
                            </div>
                        </li>
                        <li class="how-works__item">
                            <i class="how-works__item-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/trust-us2.png" alt="">
                            </i>
                            <div class="how-works__item-content">
                                <h3 class="title-h3">Configure your product online</h3>
                                <p class="main-p">
                                    We review and confirm your uploaded design
                                </p>
                            </div>
                        </li>
                        <li class="how-works__item">
                            <i class="how-works__item-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/how-works3.png" alt="">
                            </i>
                            <div class="how-works__item-content">
                                <h3 class="title-h3">Approve your digital proof</h3>
                                <p class="main-p">
                                    Production begins after approval
                                </p>
                            </div>
                        </li>
                        <li class="how-works__item">
                            <i class="how-works__item-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/how-works4.png" alt="">
                            </i>
                            <div class="how-works__item-content">
                                <h3 class="title-h3">We start production</h3>
                                <p class="main-p">
                                    Production begins after approval
                                </p>
                            </div>
                        </li>
                        <li class="how-works__item">
                            <i class="how-works__item-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/how-works5.png" alt="">
                            </i>
                            <div class="how-works__item-content">
                                <h3 class="title-h3">Production in 10-15 business days</h3>
                                <p class="main-p">
                                    Standard: 15 days, Express: 10 days
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section class="labels-slider section-margin">
        <div class="container">
            <div class="labels-slider__inner inner-section">
                <div class="labels-slider__top">
                    <div class="title">
                        <h2 class="title-h2">What We Make</h2>
                        <div class="title_img">
						    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
						</div>
                    </div>
                    <div class="labels-slider-nav">
                        <div class="common-slide-btn slide-btn-prev">
                            <svg width="20" height="20">
                                <use href="#slider-arrow"></use>
                            </svg>
                        </div>
                        <div class="common-slide-btn slide-btn-next">
                            <svg width="20" height="20">
                                <use href="#slider-arrow"></use>
                            </svg>
                        </div>
                    </div>
                </div>
                <?php if (have_rows('labels_slider')) : ?>
                    <div class="labelsSlider-wrap">
                        <div class="swiper labelsSlider">
                            <div class="swiper-wrapper">
                                <?php while (have_rows('labels_slider')) : the_row(); ?>
                                    <div class="swiper-slide labels-slide">
                                        <img src="<?php the_sub_field('image'); ?>" alt="">
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        <div class="labels-slider-pagin"></div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <section class="reviews section-margin">
        <div class="container">
            <div class="reviews__inner">
                <div class="reviews-content inner-section">
                    <div class="reviews-content--top">
                        <div class="title">
                            <h2 class="title-h2">What Our Clients Say</h2>
                            <div class="title_img">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
                            </div>
                        </div>
                        <div class="main-hero__review">
                            <div class="stars" style="color: #FFDA12;">
                                <svg width="17" height="17">
                                    <use href="#review-star"></use>
                                </svg>
                                <svg width="17" height="17">
                                    <use href="#review-star"></use>
                                </svg>
                                <svg width="17" height="17">
                                    <use href="#review-star"></use>
                                </svg>
                                <svg width="17" height="17">
                                    <use href="#review-star"></use>
                                </svg>
                                <svg width="17" height="17">
                                    <use href="#review-star"></use>
                                </svg>
                            </div>
                            <p class="main-p">
                                4.8 stars from reviews
                            </p>
                        </div>
                    </div>

                    <div class="reviews-content--slider">

                        <?php if (have_rows('reviews_slider', 139)) : ?>
                            <div class="swiper reviewsSwiper">
                                <div class="swiper-wrapper">
                                    <?php while (have_rows('reviews_slider', 139)) : the_row(); ?>
                                        <div class="swiper-slide">
                                            <div class="review-slide-content">
                                                <div class="review-slide--logo">
                                                    <img src="<?php the_sub_field('image'); ?>" alt="">
                                                </div>
                                                <div class="review-slide--head">
                                                    <div>
                                                        <span class="review-slide--name">
                                                            <?php the_sub_field('name'); ?>
                                                        </span>
                                                        <div class="review-slide--stars">
                                                            <?php if (have_rows('stars')) : ?>
                                                                <?php while (have_rows('stars')) : the_row(); ?>
                                                                    <svg width="17" height="17" style="color: <?php the_sub_field('color'); ?>;">
                                                                        <use href="#review-star"></use>
                                                                    </svg>
                                                                <?php endwhile; ?>
                                                            <?php else : ?>
                                                                <?php for ($i = 0; $i < 5; $i++) : ?>
                                                                    <svg width="17" height="17" style="color: #FFDA12;">
                                                                        <use href="#review-star"></use>
                                                                    </svg>
                                                                <?php endfor; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <svg width="32" height="32">
                                                        <use href="#quote-icon"></use>
                                                    </svg>
                                                </div>
                                                <p class="review-slide--text">
                                                    <?php the_sub_field('text'); ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        <?php endif; ?>


                        <div class="reviews-slider-nav">
                            <div class="common-slide-btn slide-btn-prev">
                                <svg width="20" height="20">
                                    <use href="#slider-arrow"></use>
                                </svg>
                            </div>
                            <div class="common-slide-btn slide-btn-next">
                                <svg width="20" height="20">
                                    <use href="#slider-arrow"></use>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="reviews-img">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/review-img.png" alt="">
                </div>
            </div>
    </section>  

    <section class="question section-margin">
        <div class="container">
            <div class="question__inner">
                <div class="question__img">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/question-img.png" alt="">
                </div>
                <div class="question__content">
                    <div class="question__content-l">
                        <h2 class="question__heading">
                            Got questions about <span>Production</span>
                            or need help with your order?
                        </h2>
                        <p class="main-p question__text">
                            Our experienced product team at <span>Label River</span> is here to guide you every step
                            of the way.
                        </p>
                    </div>

                    <a href="<?php echo home_url(); ?>/contact" class="main-btn">
                        <span>
                            Get Started
                            <svg width="17" height="17">
                                <use href="#btn-arrow"></use>
                            </svg>
                        </span>
                    </a>

                </div>

            </div>
        </div>
    </section>

    <section class="partners section-margin inner-section">

        <div class="container">
            <div class="partners__top">
                <div class="title">
                    <h2 class="title-h2">Our Partners</h2>
                    <div class="title_img">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
                    </div>
                </div>



<div class="label-river-content">
    
    <p style="text-align: justify; text-indent: 30px;">We have extensive experience working with clients from a variety of industries – from publishing and advertising to fashion and the public sector. We are trusted not only by Lithuania's most famous designers but also by state organizations and renowned private companies both in Lithuania and abroad.</p>

    <h3>👕 How to Design Clothing Labels and Patches That Boost Your Brand</h3>
    <p style="text-align: justify; text-indent: 30px;">Choosing the right look and style for your labels you make the first step to creating a memorable brand. The label is first caught in the eyes of buyers on clothes or accessories. Quality made, bright and stylish embroidery will show the style and personality of the brand. Whether you need custom fabric labels for clothing or Iron-on patches – Label River can handle any order and design.</p>
    <p style="text-align: justify; text-indent: 30px;">Choosing the right look and style for your labels you make the first step to creating a memorable brand. The label is first caught in the eyes of buyers on clothes or accessories. Quality made, bright and stylish embroidery will show the style and personality of the brand. Whether you need custom fabric labels for clothing or Iron-on patches – Label River can handle any order and design. The better you read the image on the label, the more people will be interested in the clothes from afar. For embroidered items, this means that the details must be clear and vivid. For printed labels or labels with care instructions, the sharp contrast between background and text helps the buyer to single out clothing among hundreds of other offers. Color, in addition to the aesthetic effect, has an important practical purpose. Strong contrasts highlight the brand name or logo, and soft tones create a soft and refined image. Producing tags for clothing, the main thing is to correctly choose a color palette according to individual fabric labels, so that everything looks harmonious when placed in the store.</p>

    <div class="design-section">
        <h3>🎨 What advice can we give on designing?</h3>
        <ul>
            <li>🔹 Use bright details and clear fonts for embroidered overlays. They should have high contrast for readability. </li>
            <li>🔹 Tags, labels and packaging should be in the same color with clothing for a common appearance. In addition to color, good materials are required for high-quality embroidery or weaving. </li>
        </ul>
    </div>

    <div class="materials-section">
        <h3>🧵 Premium Materials</h3>
        <ul>
            <li>🔸 Use of high-density polyester threads that resist abrasion and fading</li>
            <li>🔸 Premium cotton threads for natural texture and good breathability</li>
            <li>🔸 Polyurethane-coated threads for extra strength and elasticity of embroidery</li>
            <li>🔸 Technical threads with UV stabilizers to maintain color saturation under prolonged exposure to sunlight</li>
            <li>🔸 High-density polyester or cotton satin or twill warps for durability and pattern clarity</li>
            <li>🔸 Specialized weaving tapes with added nylon for increased wear resistance and resistance to deformation</li>
        </ul>
    </div>

    <div class="application-section">
        <h3>📏 What size to choose and how to place the ready-made patches?</h3>
        <ul>
            <li>🔹 <strong>Small (5-7cm):</strong> are great for subtle branding on sleeves, collars, or pockets</li>
            <li>🔹 <strong>Medium (7-12cm):</strong> are highly visible on chests, hats, or backpacks</li>
            <li>🔹 <strong>Large (12cm+):</strong> create a bold accent on the back of jackets or large surfaces</li>
        </ul>
        <p>📍 <strong>Placement Tips:</strong> Place patches on natural areas of the garment, such as the upper chest, sleeves, shoulders, or collar.
Avoid seams and flexible areas to prevent peeling or damage. Secure patches by sewing or ironing on smooth, flat surfaces.
</p>
    </div>

    <div class="durability-section">
        <h3>⏳ Balance branding with function. </h3>
        <p style="text-align: justify; text-indent: 30px;">
            Customers appreciate when a label looks good but also expect it to hold up over time. Stitching quality, edge finishes and heat seal strength all play a role in how long a label or patch lasts. If you are using iron on patches, follow correct application temperatures to avoid peeling. For custom fabric labels, tight weaving improves durability and keeps colors bright.
        </p>
    </div>

    <div class="testing-section">
        <h3>🔬 Test your design before full production</h3>
        <p style="text-align: justify; text-indent: 30px;">Order a small run and attach labels or patches to actual products. This helps you see how they handle wear, washing and handling. You might find that certain colors look different under store lighting or that small text is harder to read than expected. Making adjustments early saves time and keeps quality high.</p>

    </div>

    <div class="branding-section">
        <h3>📖 Finally, keep your brand story in mind. </h3>
        <p style="text-align: justify; text-indent: 30px;">Every label whether it is a simple care label or a large embroidered patch is a touchpoint with your customer. When they see and feel it they get an impression of your values and style. A well designed hang tag can tell them about your production methods or inspire them with a short brand message. A set of matching custom patches and iron on labels can tie a whole product line together.</p>
    </div>

    <p style="text-align: justify; text-indent: 30px;">
        By taking the time to refine each detail you can turn labels and patches from simple identifiers into powerful brand assets. Whether you choose labels for precision or iron on labels for speed, you have the chance to create something that works for your brand every time it is seen.</p>
</div>


    <div class="main-p-our-partner">
     </div>        

     </div>


        <div class="partners_marquee">
            <div class="partners_content marquee">
                <?php if ( have_rows('partners') ) : ?>
                    <?php while ( have_rows('partners') ) : the_row(); ?>
                        <div class="partners_item"><img src="<?php the_sub_field("images") ?>" alt=""></div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="partners_content marquee">
                <?php if ( have_rows('partners') ) : ?>
                    <?php while ( have_rows('partners') ) : the_row(); ?>
                        <div class="partners_item"><img src="<?php the_sub_field("images") ?>" alt=""></div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div aria-hidden="true" class="partners_content marquee">
                <?php if ( have_rows('partners') ) : ?>
                    <?php while ( have_rows('partners') ) : the_row(); ?>
                        <div class="partners_item"><img src="<?php the_sub_field("images") ?>" alt=""></div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="contact section-margin">
        <div class="container">
            <div class="contact__inner">
                <div class="contact__top">
                    <div class="title">
                        <h2 class="title-h2">Custom request</h2>
                        <div class="title_img">
						    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/vector-5.webp" alt="">
						</div>
                    </div>
                    <p class="main-p">
                        Send us your request — we’ll respond within 1 business day.
                    </p>
                </div>
                <div class="contact__form-wrap">
                <?php echo do_shortcode('[contact-form-7 id="afb1df5" title="contact-form"]'); ?>
                </div>
            </div>
        </div>
    </section>    
</main>

<?php get_footer(); ?>


