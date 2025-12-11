<?php
session_start();

// Check if the user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://unpkg.com/scrollreveal"></script>
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./assets/css/main.css">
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
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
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
                            <a class="nav-link dropdown-toggle fw-bold text-light" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">Pages</a>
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
                            <form action="logout.php" method="post" style="display:inline;">
                                <button type="submit" class="Btn">
                                    <div class="sign">
                                        <svg viewBox="0 0 512 512">
                                            <path
                                                d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="text">Logout</div>
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class=" ">
        <section class="intro mt-5 mb-5 ">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6  left ">
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide slide-1">
                                    <div class="content-wrapper shop-btn">
                                        <h5>Sale Up To 40% off!</h5>
                                        <h3>Spring Summer Collection</h3>
                                        <p>New Price: <span class="sp-price">$270.00</span></p>
                                        <button>
                                            <a href="shop.html" class="shop-now">Shop Now</a>
                                        </button>
                                    </div>
                                </div>
                                <div class="swiper-slide slide-2">
                                    <div class="content-wrapper shop-btn">
                                        <h5> RKO Best Collection</h5>
                                        <h3> A Range Of Perfume</h3>
                                        <p>New Price: <span class="sp-price">$250.00</span></p>
                                        <button>
                                            <a href="shop.html" class="shop-now">Shop Now</a>
                                        </button>
                                    </div>
                                </div>
                                <div class="swiper-slide slide-3">
                                    <div class="content-wrapper shop-btn">
                                        <h5>Take A Perfume</h5>
                                        <h3>Up To 25% Off Order Now </h3>
                                        <p>New Price: <span class="sp-price">$170.00</span></p>
                                        <button>
                                            <a href="shop.html" class="shop-now">Shop Now</a>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    <div class="col-xl-6 right">

                        <div class="right-up ">
                            <div class="content shop-btn">
                                <h3>Pick Your Items</h3>
                                <p>Carolina Herrera Good Girl Legere Women`s Eau de Parfum</p>
                                <button>
                                    <a id="bot" href="shop.html" class="shop-now">Shop Now</a>
                                </button>
                            </div>
                        </div>

                        <div class="right-down">
                            <div class="content">
                                <h3>Best Of Products</h3>
                                <p>Vetiver DHaiti Au The Vert by Chopard for Women - 3.3 oz EDP Spray</p>
                                <span class="sp-price">$379.00</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="deal mt-5 mb-5 " id="deal">
            <div class="container">
                <div class="deal-header d-flex">
                    <h1 class="deal-head">DEAL OF THE DAY</h1>
                    <div class="horizental"></div>
                </div>
                <div class="swiper mySwiper mt-5">
                    <div class="swiper-wrapper">
                        <div data-hash="slide1" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-17.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days1">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours1">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes1">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds1">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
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
                        <div data-hash="slide2" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-18.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days2">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours2">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes2">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds2">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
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
                        <div data-hash="slide3" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-19.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days3">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours3">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes3">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds3">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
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
                        <div data-hash="slide4" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-20.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days4">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours4">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes4">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds4">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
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
                        <div data-hash="slide5" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-21.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days5">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours5">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes5">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds5">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
                                        <p class="card-head fw-bold">Glorious Eau</p>
                                        <div class="rating">
                                            <input type="radio" name="star4" id="14" />
                                            <label for="14">★</label>
                                            <input type="radio" name="star4" id="24" />
                                            <label for="24">★</label>
                                            <input type="radio" name="sta4r" id="34" />
                                            <label for="34">★</label>
                                            <input type="radio" name="star" 4 id="44" />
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
                        <div data-hash="slide6" class="swiper-slide">
                            <div class="deals">
                                <div class="card" style="width: 18rem;">
                                    <span class="new-badge">New</span>
                                    <img src="./assets/img/Web-Proj-Imgs/Home01/Deal-Section/product-item-22.jpg"
                                        class="card-img-top" alt="">
                                    <div class="icons">
                                        <i class="fas fa-heart"></i>
                                        <i class="fas fa-search"></i>
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="card-body">
                                        <div class="time">
                                            <div class="time-box">
                                                <p class="fw-bold" id="days6">00</p>
                                                <span class="fw-bold">DAYS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="hours6">00</p>
                                                <span class="fw-bold">HRS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="minutes6">00</p>
                                                <span class="fw-bold">MINS</span>
                                            </div>
                                            <div class="time-box">
                                                <p class="fw-bold" id="seconds6">00</p>
                                                <span class=" fw-bold">SECS</span>
                                            </div>
                                        </div>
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
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </section>

        <section class="about mt-5 mb-5">
            <div class="container d-flex flex-column align-items-center justify-content-center gap-4">
                <div class="row about-part">
                    <div class="col-md-6 about-left">
                        <span class="fw-bold">TOP STAFF PICK</span>
                        <h2 class="fw-bold">Best Collection</h2>
                        <p class="left-p fw-bold w-50">Proin interdum magna primis id consequat</p>
                        <a class="fancy " href="shop.html">
                            <span class="top-key"></span>
                            <span class="text">SHOP NOW</span>
                            <span class="bottom-key-1"></span>
                            <span class="bottom-key-2"></span>
                        </a>

                    </div>
                    <div class="col-md-6 about-right">
                        <h2 class="fw-bold w-50">Maybe You've Earned It</h2>
                        <p class="right-p fw-bold">Use code: <span class="fw-bold">RKO</span> Get 25% Off for all items!
                        </p>
                        <a class="fancy " href="shop.html">
                            <span class="top-key"></span>
                            <span class="text">SHOP NOW</span>
                            <span class="bottom-key-1"></span>
                            <span class="bottom-key-2"></span>
                        </a>
                    </div>
                </div>

                <div class="about-arrive">
                    <h2 class="fw-bold">Collection Arrived</h2>
                    <p class="fw-bold ">You have no items & Are you ready to use? come & shop with us!</p>
                    <p class="fw-bold">Price from: <span class="fw-bold">$45.00</span></p>
                    <div class="fancy-w">
                        <a class="fancy " href="shop.html">
                            <span class="top-key"></span>
                            <span class="text">SHOP NOW</span>
                            <span class="bottom-key-1"></span>
                            <span class="bottom-key-2"></span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <section class="items mt-5 mb-5" id="new">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill" id="pills-home-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                        aria-selected="true">Bestseller</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill" id="pills-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                        aria-selected="false">New Arrivals</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill" id="pills-contact-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
                        aria-selected="false">Top Rated</button>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                    tabindex="0">
                    <div class="container">
                        <div class="row gy-3">
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="item-content">
                                    <div class="card" style="width: 18rem;">
                                        <span class="new-badge">New</span>
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-1.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>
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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-2.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>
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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-3.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-4.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-5.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-6.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-7.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-8.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                    tabindex="0">
                    <div class="container">
                        <div class="row gy-3">
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="item-content">
                                    <div class="card" style="width: 18rem;">
                                        <span class="new-badge">New</span>
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-9.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-10.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-11.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-12.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-13.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-14.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-15.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-16.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab"
                    tabindex="0">
                    <div class="container">
                        <div class="row gy-3">
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="item-content">
                                    <div class="card" style="width: 18rem;">
                                        <span class="new-badge">New</span>
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-10.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-12.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-8.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-4.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-9.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-13.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-16.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/Items-Section/product-item-15.jpg"
                                            class="card-img-top" alt="">
                                        <div class="icons">
                                            <i class="fas fa-heart"></i>
                                            <i class="fas fa-search"></i>
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-head fw-bold">Glorious Eau</p>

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
            </div>
        </section>

        <section class="advantage py-4 mt-5 mb-5">
            <div class="container">
                <div class="row adv-m text-center">
                    <!-- EU Free Delivery -->
                    <div class="col-md-4 mb-4 d-flex align-items-center">
                        <div class="adv-icon">
                            <i class="fas fa-rocket fa-2x"></i>
                        </div>
                        <div class="adv-content d-flex flex-column align-items-center">
                            <h5 class="mt-2">EU FREE DELIVERY</h5>
                            <p class="content-p">Free Delivery on all orders from EU with price more than $90.00</p>
                        </div>

                    </div>

                    <!-- Money Guarantee -->
                    <div class="col-md-4 mb-4 d-flex align-items-center">
                        <div class="adv-icon">
                            <i class="fas fa-undo fa-2x"></i>
                        </div>
                        <div class="adv-content d-flex flex-column align-items-center">
                            <h5 class="mt-2">MONEY GUARANTEE</h5>
                            <p class="content-p">30 Days money-back guarantee, no questions asked!</p>
                        </div>
                    </div>

                    <!-- Online Support 24/7 -->
                    <div class="col-md-4 mb-4 d-flex align-items-center">
                        <div class="adv-icon">
                            <i class="fas fa-lock fa-2x"></i>
                        </div>
                        <div class="adv-content d-flex flex-column align-items-center">
                            <h5 class="mt-2">ONLINE SUPPORT 24/7</h5>
                            <p class="content-p">We're here to support you. Let’s shop now!</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="news mt-5 mb-5" id="last">
            <div class="container">
                <div class="news-header d-flex">
                    <h1 class="news-head">OUR LATEST NEWS</h1>
                    <div class="horizental"></div>
                </div>
                <div id="videoModal" class="video-modal" onclick="closeVideo(event);">
                    <div class="video-content">
                        <iframe id="videoFrame" src="https://www.youtube.com/embed/Cs-7dLsjG9Q?si=gWkzkmBWVEn8Yo8x"
                            allowfullscreen></iframe>
                        <button class="close-btn" onclick="closeVideoDirect();">Close</button>
                    </div>
                </div>
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="news-content">
                                <div class="card  m-5" style="width: 25rem; height: 30rem;">
                                    <div class="img-container">
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/News-Section/slider-blog-thumb-1.jpg"
                                            class="card-img-top" alt="...">
                                    </div>
                                    <div class="card-body ">
                                        <span class="card-span">AUGUST 17, 09:14 AM</span>
                                        <h5 class="card-title">We bring the best</h5>
                                        <p class="card-text">Phasellus condimentum nulla a arcu lacinia, a venenatis ex
                                            congue. Mauris nec
                                            ante
                                            magna.</p>
                                        <button class="read-btn">Read me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="news-content">
                                <div class="card  m-5" style="width: 25rem; height: 30rem;">
                                    <div class="img-container">
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/News-Section/slider-blog-thumb-2.jpg"
                                            class="card-img-top" alt="...">
                                        <div class="img-overlay">
                                            <i class="fa fa-play-circle play-icon" onclick="openVideo();"></i>
                                        </div>
                                    </div>

                                    <div class="card-body ">
                                        <span class="card-span">AUGUST 17, 09:14 AM</span>
                                        <h5 class="card-title">We bring the best</h5>
                                        <p class="card-text">Phasellus condimentum nulla a arcu lacinia, a venenatis ex
                                            congue. Mauris nec
                                            ante
                                            magna.</p>
                                        <button class="read-btn">Read me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="news-content">
                                <div class="card  m-5" style="width: 25rem; height: 30rem;">
                                    <div class="img-container">
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/News-Section/slider-blog-thumb-3.jpg"
                                            class="card-img-top" alt="...">
                                    </div>


                                    <div class="card-body ">
                                        <span class="card-span">AUGUST 17, 09:14 AM</span>
                                        <h5 class="card-title">We bring the best</h5>
                                        <p class="card-text">Phasellus condimentum nulla a arcu lacinia, a venenatis ex
                                            congue. Mauris nec
                                            ante
                                            magna.</p>
                                        <button class="read-btn">Read me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="news-content">
                                <div class="card  m-5" style="width: 25rem; height: 30rem;">
                                    <div class="img-container">
                                        <img src="./assets/img/Web-Proj-Imgs/Home01/News-Section/slider-blog-thumb-4.jpg"
                                            class="card-img-top" alt="...">
                                    </div>

                                    <div class="card-body ">
                                        <span class="card-span">AUGUST 17, 09:14 AM</span>
                                        <h5 class="card-title">We bring the best</h5>
                                        <p class="card-text">Phasellus condimentum nulla a arcu lacinia, a venenatis ex
                                            congue. Mauris nec
                                            ante
                                            magna.</p>
                                        <button class="read-btn">Read me</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>




        </section>

        <div class="horizental2"></div>

        <section class="instagram d-flex flex-column gap-5 mt-5">
            <div class="container">
                <div class="insta-header d-flex">
                    <i class="insta-icon fa-brands fa-instagram"></i>
                    <h1 class="insta-h">INSTAGRAM FEED</h1>
                    <div class="horizental"></div>
                </div>

            </div>
            <div class="insta-img">
                <div class="row">
                    <!-- Image 1 -->
                    <div class="col insta-item">
                        <img src="./assets/img/Web-Proj-Imgs/Home01/Instagram-Section/item-instagram-1.jpg"
                            alt="Instagram Image 1">
                        <div class="overlay">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                    <!-- Image 2 -->
                    <div class="col insta-item">
                        <img src="./assets/img/Web-Proj-Imgs/Home01/Instagram-Section/item-instagram-2.jpg"
                            alt="Instagram Image 2">
                        <div class="overlay">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                    <!-- Image 3 -->
                    <div class="col insta-item">
                        <img src="./assets/img/Web-Proj-Imgs/Home01/Instagram-Section/item-instagram-3.jpg"
                            alt="Instagram Image 3">
                        <div class="overlay">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col insta-item">
                        <img src="./assets/img/Web-Proj-Imgs/Home01/Instagram-Section/item-instagram-4.jpg"
                            alt="Instagram Image 3">
                        <div class="overlay">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col insta-item">
                        <img src="./assets/img/Web-Proj-Imgs/Home01/Instagram-Section/item-instagram-5.jpg"
                            alt="Instagram Image 3">
                        <div class="overlay">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>

                </div>

            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container M">
            <div class="row footer-all">
                <div class="col-md-6 col-sm-12 footer-left">
                    <h4>Quick Menu</h4>
                    <ul class="left-list">
                        <li><a href="#new">New arrivals</a></li>
                        <li><a href="#deal">Deal of the day</a></li>
                        <li><a href="#last">Our Latest News</a></li>
                    </ul>
                </div>
                <div class="col-md-6 col-sm-12 footer-mid">
                    <h4>Newsletter</h4>
                    <p>Sign up for our free video course and urban garden inspiration</p>
                    <form>
                        <input type="email" class="form-control rounded-pill text-center"
                            placeholder="Your email address...">
                        <button type="submit" class="btn btn-primary rounded-pill">Subscribe</button>
                    </form>
                </div>
                <div class="col-md-6 col-sm-12 footer-right">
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

    <div class="return-top rounded-pill d-none d-none-btn  ">
        <a href="#top"><i class="fa-solid fa-angles-up "></i></a>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="./assets/js/top.js"></script>
    <script src="./assets/js/main.js"></script>
</body>

</html>