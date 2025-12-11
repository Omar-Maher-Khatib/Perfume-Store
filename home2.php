<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RKO Perfume Store</title>
  <script src="https://unpkg.com/scrollreveal"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="assets/css/home2.css">
  <link rel="stylesheet" href="./assets/css/base.css">
</head>

<body>
<nav class="navbar search-bar " id="top">
    <div class="container ">
      <div class="row hh w-100">
        <div class="col-lg-4 col-sm-12 text-start">
          <a class="navbar-brand fw-bold" href="index.html">RKO Perfume Store</a>
        </div>
        <div class="col-lg-4 col-sm-12">
          <div class="auth  d-flex  justify-content-end align-items-center gap-3 h-100">
            <a href="cart.html"><i class="fa-solid fa-cart-shopping" title="Cart"></i></a>
            <a href="login.html"><i class="user fa-solid fa-user" title="Login or Register"></i></a>
          </div>
        </div>
      </div>
    </div>
</nav>

  <header>
    <nav class="navbar navi navbar-expand-lg  ">
      <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mb-2 mb-lg-0 d-flex gap-2 mx-auto">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fw-bold text-light" href="index.php" role="button"
                aria-expanded="false" data-bs-toggle="dropdown">Home</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="index.php">Women's Collection</a></li>
                <li><a class="dropdown-item" href="home2.php">Special Collection</a></li>
              </ul>
            </li>

            <li class="nav-item">
              <a class="nav-link fw-bold text-light" href="shop.php">Shop</a>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fw-bold text-light" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">Pages</a>
              <div class="dropdown-menu Pages p-4">
                <div class="row">

                  <div class="col-md-6">
                    <h6 class="dropdown-header">Shop Pages</h6>
                    <a class="dropdown-item" href="cart.php">Shopping Cart</a>
                    <a class="dropdown-item" href="checkout.php">Checkout</a>
                    <a class="dropdown-item" href="contact.php">Contact us</a>
                    <a class="dropdown-item" href="login.php">Login/Register</a>
                  </div>
                </div>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link fw-bold text-light" href="about.php">About</a>
            </li>
            <li class="nav-item">
              <button class="Btn">
                <div class="sign"><svg viewBox="0 0 512 512">
                    <path
                      d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z">
                    </path>
                  </svg></div>
                <div class="text">Logout</div>
              </button>



            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

<main class=" m-3 ">
  <section class="intro">
          <swiper-container class="mySwiper" pagination="true" pagination-clickable="true" navigation="false"
                            space-between="30" centered-slides="true" autoplay-delay="4000" autoplay-disable-on-interaction="false">
            <swiper-slide class="slide-1">
              <div class="content-wrapper shop-btn">
                <h5>Sale Up To 40% off!</h5>
                <h3>Limited Time Be Quick!</h3>
                <p>New Price: <span class="sp-price">$25.00</span></p>
                <button>
                  <a href="shop.html" class="shop-now">Shop Now</a>
                </button>
              </div>
            </swiper-slide>

            <swiper-slide class="slide-2">
              <div class="content-wrapper shop-btn">
                <h5> START WEEKEND OFF!</h5>
                <h3> Huge Sale Up To 75% Off</h3>
                <p>WHEN USE CODE: <span class="sp-price">RKO</span></p>
                <button>
                  <a href="shop.html" class="shop-now">Shop Now</a>
                </button>
              </div>
            </swiper-slide>

            <swiper-slide class="slide-3">
              <div class="content-wrapper shop-btn">
                <h5>MAKE YOUR HAND!</h5>
                <h3>New Trending Collection</h3>
                <p>Template Price: <span class="sp-price">$89.00</span></p>
                <button>
                  <a href="shop.html" class="shop-now">Shop Now</a>
                </button>
              </div>
            </swiper-slide>

            <div class="autoplay-progress" slot="container-end">
              <svg viewBox="0 0 48 48">
                <circle cx="24" cy="24" r="20"></circle>
              </svg>
              <span></span>
            </div>
          </swiper-container>
  </section>
  <section class = "second-section">
    <div class = "row">
      <div class= "left">
        <div class="ss-content shop-btn">
          <h6>Hurry up</h6>
          <h2>Big Sale To 30% Off</h2>
          <p>Use promo Code:<span class="sp-price"> RKO</span></p>
          <button>
            <a href="shop.html" class="shop-now">Shop Now</a>
          </button>
        </div>
      </div>
      <div class="right">
        <div class="ss-content shop-btn">
          <h6>Sale Up to 50% Off</h6>
          <h2>Get daily update</h2>
          <p>Use promo Code:<span class="sp-price"> RKO</span></p>
          <button>
            <a href="shop.html" class="shop-now">Shop Now</a>
          </button>
        </div>
      </div>
    </div>

  </section>
  <section class="cards-section">
    <div class="cards-container">
      <div class="cards-header d-flex">
        <h1 class="cards-h">NEW ARRIVALS</h1>
        <div class="horizental"></div>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-9.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star" id="1" />
                    <label for="1">★</label>
                    <input type="radio" name="star" id="2" />
                    <label for="2">★</label>
                    <input type="radio" name="star" id="3" />
                    <label for="3">★</label>
                    <input type="radio" name="star" id="4" />
                    <label for="4">★</label>
                    <input type="radio" name="star" id="5" />
                    <label for="5">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-10.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star1" id="11" />
                    <label for="11">★</label>
                    <input type="radio" name="star1" id="21" />
                    <label for="21">★</label>
                    <input type="radio" name="star1" id="31" />
                    <label for="31">★</label>
                    <input type="radio" name="star1" id="41" />
                    <label for="41">★</label>
                    <input type="radio" name="star1" id="51" />
                    <label for="51">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-11.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star2" id="12" />
                    <label for="12">★</label>
                    <input type="radio" name="star2" id="22" />
                    <label for="22">★</label>
                    <input type="radio" name="star2" id="32" />
                    <label for="32">★</label>
                    <input type="radio" name="star2" id="42" />
                    <label for="42">★</label>
                    <input type="radio" name="star2" id="52" />
                    <label for="52">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-12.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star3" id="13" />
                    <label for="13">★</label>
                    <input type="radio" name="star3" id="23" />
                    <label for="23">★</label>
                    <input type="radio" name="star3" id="33" />
                    <label for="33">★</label>
                    <input type="radio" name="star3" id="43" />
                    <label for="43">★</label>
                    <input type="radio" name="star3" id="53" />
                    <label for="53">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-13.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star4" id="14" />
                    <label for="14">★</label>
                    <input type="radio" name="star4" id="24" />
                    <label for="24">★</label>
                    <input type="radio" name="star4" id="34" />
                    <label for="34">★</label>
                    <input type="radio" name="star4" id="44" />
                    <label for="44">★</label>
                    <input type="radio" name="star4" id="54" />
                    <label for="54">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-14.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star5" id="15" />
                    <label for="15">★</label>
                    <input type="radio" name="star5" id="25" />
                    <label for="25">★</label>
                    <input type="radio" name="star5" id="35" />
                    <label for="35">★</label>
                    <input type="radio" name="star5" id="45" />
                    <label for="45">★</label>
                    <input type="radio" name="star5" id="55" />
                    <label for="55">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-15.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star6" id="16" />
                    <label for="16">★</label>
                    <input type="radio" name="star6" id="26" />
                    <label for="26">★</label>
                    <input type="radio" name="star6" id="36" />
                    <label for="36">★</label>
                    <input type="radio" name="star6" id="46" />
                    <label for="46">★</label>
                    <input type="radio" name="star6" id="56" />
                    <label for="56">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 col-xl-3">
            <div class="item-content">
              <div class="card" style="width: 18rem;">
                <span class="new-badge">New</span>
                <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-16.jpg" class="card-img-top"
                     alt="">
                <div class="icons">
                  <i class="fas fa-heart"></i>
                  <i class="fas fa-search"></i>
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-body">
                  <p class="card-head fw-bold">Glorious Eau</p>
                  <div class="rating">
                    <input type="radio" name="star7" id="17" />
                    <label for="17">★</label>
                    <input type="radio" name="star7" id="27" />
                    <label for="27">★</label>
                    <input type="radio" name="star7" id="37" />
                    <label for="37">★</label>
                    <input type="radio" name="star7" id="47" />
                    <label for="47">★</label>
                    <input type="radio" name="star7" id="57" />
                    <label for="57">★</label>
                  </div>
                  <div class="price">
                    <span class="delete fw-bold">$65</span>
                    <span class="available fw-bold">$45</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class = "third-section">
    <div class="collection shop-btn">
      <div class="collection-content">
        <h6>Style your chair</h6>
        <h2>Collection Sale 15% Off</h2>
        <p>Start From<span class="sp-price"> Dec 27</span> To<span class="sp-price"> Dec 29</span></p>
        <button>
          <a href="shop.html" class="shop-now">Shop Now</a>
        </button>
      </div>
    </div>
  </section>
  <section class="fourth-section">
    <div class="container">
      <div class="fs-container">
        <div class="left-top">
          <swiper-container class="fs-mySwiper" pagination="true" pagination-clickable="true" navigation="false"
                            space-between="30" centered-slides="true">
            <swiper-slide class="fs-slide-1">
              <img src="./assets/img/Omar.png">
              <div class="Names">
                <h3><b>Omar Maher Khatib</b></h3>
                <h5><b>Shop Owner</b></h5>
                <h6>Omar Maher Khatib, a fourth-year computer engineering student at An-Najah University from Jerusalem,
                  creates fragrances reflecting his city’s rich history. His brand, Jerusalem Essence, combines oud, spices, and floral notes.</h6>
              </div>
            </swiper-slide>

            <swiper-slide class="fs-slide-2">
              <img src="./assets/img/Osaid.png">
              <div class="Names">
                <h3><b>Osaid Islam Raddad</b></h3>
                <h5><b>Shop Owner</b></h5>
                <h6>Osaid Islam Raddad, a fourth-year computer engineering student at An-Najah University from Salfeet,
                  crafts unique perfumes inspired by Palestinian heritage. His brand, Salfeet Scents, blends local ingredients with cultural pride.</h6>
              </div>
            </swiper-slide>
          </swiper-container>
        </div>
        <div class="right-top">
          <div class="rb-content">
            <h2>Newsletter</h2>
            <h4></h4>
            <form>
              <input type="email" class="form-control2 rounded-pill text-center" placeholder="Your email here...">
              <button type="submit" class="btn2 btn-primary rounded-pill">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
      <div class="fs2-container">
        <div class="left-bottom shop-btn">
          <div class="lb-content">
            <h2>Products for choose</h2>
            <h5>Wheel Collections New Arrivals</h5>
            <button>
              <a href="shop.html" class="shop-now">Shop Now</a>
            </button>
          </div>
        </div>
        <div class="right-bottom shop-btn">
          <div class="rb-content">
            <h2>Summer Super Sale</h2>
            <h5>RKO style, day by day functionality!</h5>
            <button>
              <a href="shop.html" class="shop-now">Shop Now</a>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="fifth-section">
    <div class="fis-container">
      <div class="left">
        <h3>Weekly Featured</h3>
        <h6>Let’s Shop our featured item this week</h6>
        <div class="buttons">
          <div class="fis-swiper-button-prev">
            <i class="fa-solid fa-circle-arrow-left" style="color:white; font-size:50px; margin-right: 20px;"></i>
          </div>
          <div class="fis-swiper-button-next">
            <i class="fa-solid fa-circle-arrow-right" style="color:white; font-size:50px;"></i>
          </div>
        </div>
      </div>
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-1.jpg">
            <h5>Terra Rossa</h5>
            <h2>Soft, calming, and elegantly timeless</h2>
          </div>
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-2.jpg">
            <h5>Dainty Bangle</h5>
            <h2>A floral explosion with a hint of mystery</h2>
          </div>
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-3.jpg">
            <h5>The Alchemist</h5>
            <h2>Bright, zesty, and refreshingly clean</h2>
          </div>
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-4.jpg">
            <h5>Garden A Winter</h5>
            <h2>Warm, woody, and irresistibly cozy</h2>
          </div>
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-5.jpg">
            <h5>Melody Eau</h5>
            <h2>Crisp, aquatic, and breeze-kissed</h2>
          </div>
          <div class="swiper-slide">
            <span class="new-badge">New</span>
            <img src="assets/img/Web-Proj-Imgs/Home02/product-item-black-6.jpg">
            <h5>Ambre Royal</h5>
            <h2>Sweet, spicy, and sultry allure</h2>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="sixth-section">
    <div class="sis-container">
      <div class="news-header d-flex">
        <h1 class="news-h">OUR LATEST NEWS</h1>
        <div class="horizental"></div>
      </div>
      <div class="sis-slider">
        <div class="tow-in-one-slider">
          <swiper-container class="sis-mySwiper" pagination="true" pagination-clickable="true" navigation="false">
            <swiper-slide class="sis-slide-1">
              <div class="product-1">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-5.jpg">
                <div class="inner-prod">
                  <div class="inner-button">TABLES</div>
                  <h5>DEC 19, 11:22 AM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Omar.png">
                    <h6>Omar Maher Khatib</h6>
                  </div>
                </div>
              </div>
              <div class="product-2">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-6.jpg">
                <div class="inner-prod">
                  <div class="inner-button">NEW ARRIVALS</div>
                  <h5>DEC 22, 10:37 AM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Omar.png">
                    <h6>Omar Maher Khatib</h6>
                  </div>
                </div>
              </div>
            </swiper-slide>

            <swiper-slide class="sis-slide-2">
              <div class="product-3">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-7.jpg">
                <div class="inner-prod">
                  <div class="inner-button">NEW ARRIVALS</div>
                  <h5>DEC 23, 5:21 PM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Osaid.png">
                    <h6>Osaid Islam Raddad</h6>
                  </div>
                </div>
              </div>
              <div class="product-4">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-5.jpg">
                <div class="inner-prod">
                  <div class="inner-button">TABLES</div>
                  <h5>DEC 23, 7:01 PM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Omar.png">
                    <h6>Omar Maher Khatib</h6>
                  </div>
                </div>
              </div>
            </swiper-slide>

            <swiper-slide class="sis-slide-3">
              <div class="product-5">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-6.jpg">
                <div class="inner-prod">
                  <div class="inner-button">NEW ARRIVALS</div>
                  <h5>DEC 24, 06:42 AM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Osaid.png">
                    <h6>Osaid Islam Raddad</h6>
                  </div>
                </div>
              </div>
              <div class="product-6">
                <img src="./assets/img/Web-Proj-Imgs/Home02/slider-blog-thumb-7.jpg">
                <div class="inner-prod">
                  <div class="inner-button">NEW ARRIVALS</div>
                  <h5>DEC 27, 01:55 PM</h5>
                  <h3><b>Please join us as we evolve and disrupt the industry together</b></h3>
                  <div class="inner-line"></div>
                  <div class="name-owner">
                    <img src="./assets/img/Osaid.png">
                    <h6>Osaid Islam Raddad</h6>
                  </div>
                </div>
              </div>
            </swiper-slide>
          </swiper-container>
        </div>
      </div>
      </div>
  </section>
</main>

<footer class="footer">
  <div class="container M">
    <div class="row footer-all">
      <div class="col-lg-4 col-sm-12 footer-left">
        <h4>Quick Menu</h4>
        <ul class="left-list">
          <li><a href="#">New arrivals</a></li>
          <li><a href="#">Deal of the day</a></li>
          <li><a href="#">Our Latest News</a></li>
        </ul>
      </div>
      <div class="col-lg-4 col-sm-12 footer-mid">
        <h4>Newsletter</h4>
        <p>Sign up for our free video course and urban garden inspiration</p>
        <form>
          <input type="email" class="form-control rounded-pill text-center" placeholder="Your email address...">
          <button type="submit" class="btn btn-primary rounded-pill">Subscribe</button>
        </form>
      </div>
      <div class="col-lg-4 col-sm-12 footer-right">
        <h4>Information</h4>
        <ul class="right-list">
          <li><a href="#">FAQs</a></li>
          <li><a href="about.html">Who We Are?</a></li>
          <li><a href="contact.html">Contact Us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-icons">
      <div class="fot-icon">
        <i class="fa-brands fa-facebook-f"></i>
        <i class="fa-brands fa-instagram"></i>
        <i class="fa-brands fa-x-twitter"></i>
      </div>

      <p>Copyright © 2024 <span class="footer-rko">RKO</span> . All rights reserved</p>
    </div>
  </div>
</footer>

<div class="return-top rounded-pill d-none d-none-btn">
  <a href="#top"><i class="fa-solid fa-angles-up "></i></a>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<script src="assets/js/home2.js"></script>
<script src="./assets/js/top.js"></script>
<script src="assets/js/main.js"></script>
</body>

</html>