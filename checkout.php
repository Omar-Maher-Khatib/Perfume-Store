


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./assets/css/checkout.css">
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

    <main>

        <section>
            <div class="container d-flex flex-column justify-content-center align-items-center mt-5">
                <h1>CHECKOUT</h1>
                <div class="horizental"></div>
            </div>
        </section>

        <section class="check mt-5">
            <div class="container">
              <div class="shipping-address">
                <h2>Shipping Address</h2>
                <form>
                  <div class="form-group">
                    <label>First Name</label>
                    <input type="text" placeholder="First Name" />
                  </div>
                  <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" placeholder="Last Name" />
                  </div>
                  <div class="form-group">
                    <label>Country</label>
                    <select>
                      <option>United States</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>State</label>
                    <select>
                      <option>London</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>City</label>
                    <select>
                      <option>London</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Zip Code</label>
                    <input type="text" placeholder="Zip Code" />
                  </div>
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" placeholder="Address" />
                  </div>
                </form>
              </div>
          
              <div class="order-summary">
                <h2>Your Order</h2>
                <div class="order-item">
                  <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg "/>
                  <div>
                    <h4>3D Dining Chair</h4>
                    <p>Black, XXL</p>
                    <p>$45 x1</p>
                  </div>
                </div>
                <div class="order-item">
                  <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="3D Dining Chair" />
                  <div>
                    <h4>3D Dining Chair</h4>
                    <p>Black, XXL</p>
                    <p>$45 x1</p>
                  </div>
                </div>
                <div class="order-item">
                    <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="3D Dining Chair" />
                    <div>
                      <h4>3D Dining Chair</h4>
                      <p>Black, XXL</p>
                      <p>$45 x1</p>
                    </div>
                  </div>
                <div class="total-price">
                  <p class="fw-bold">Total Price: $95</p>
                </div>
                <a href="#pay"><button class="payment-btn">Payment</button></a>
              </div>
            </div>
          </section>
          
          <section class="payment" id="pay">
            <div class="container">
                <div class="payment-section">
                    <h2>Payment Method</h2>
                    <div class="tabs">
                        <div class="tab ">CREDIT CARD</div>
                    </div>
                    <form>
                        <div class="form-group">
                            <label for="card-number">Card Number</label>
                            <input type="text" id="card-number" placeholder="xxx - xxx - xxx - xxx">
                        </div>
                        <div class="form-group">
                            <label for="month">Month</label>
                            <select id="month">
                                <option value="01">01</option>
                                <option value="02">02</option>
                                <option value="03">03</option>
                                <!-- More months -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="year">Year</label>
                            <select id="year">
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <!-- More years -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" placeholder="CVV">
                        </div>
                    </form>
                </div>
    
                <div class="order-summary">
                    <h2>Your Order</h2>
                    <div class="order-item">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="Product Image">
                        <div>
                            <h4>3D Dining Chair</h4>
                            <p>Black, XXL</p>
                            <p>$45 x1</p>
                        </div>
                    </div>
                    <div class="order-item">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="Product Image">
                        <div>
                            <h4>3D Dining Chair</h4>
                            <p>Black, XXL</p>
                            <p>$45 x1</p>
                        </div>
                    </div>
                    <div class="order-item">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="Product Image">
                        <div>
                            <h4>3D Dining Chair</h4>
                            <p>Black, XXL</p>
                            <p>$45 x1</p>
                        </div>
                    </div>
                    <div class="total-price">
                        <p class="fw-bold">Total Price: $95</p>
                    </div>
                    <a href="#pay"><button class="payment-btn">PAY NOW</button></a>
                    <a href="shop.html"><button class="payment-btn">Back To Shipping</button></a>
                </div>
            </div>
        </section>
        
    </main>

    <div class="return-top rounded-pill d-none d-none-btn">
        <a href="#top"><i class="fa-solid fa-angles-up "></i></a>
    </div>
    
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


    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script src="./assets/js/top.js"></script> 
</body>

</html>