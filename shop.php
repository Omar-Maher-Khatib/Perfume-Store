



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
    <link rel="stylesheet" href="./assets/css/shop.css">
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
                <h1 class="product-head">OUR PRODUCTS</h1>
                <div class="horizental"></div>
            </div>
        </section>

        <section class="products mt-5">
            <div class="container" id="product-container">
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-1.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-2.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-3.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-4.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-5.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-6.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-17.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-18.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-19.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-20.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-21.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-22.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-7.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-9.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-12.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-13.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-15.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                <div class="product">
                    <div class="product-image">
                        <img src="./assets/img/Web-Proj-Imgs/Shop/product-item-16.jpg" alt="Bibliotheque">
                        <span class="new">New</span>
                    </div>
                    <div class="product-details">
                        <h2>Bibliotheque</h2>
                        <div class="ratings">
                            <span>★★★☆☆</span>
                        </div>
                        <p><span class="fw-bold text-black">Color:</span> Black, White, Brown</p>
                        <p><span class="fw-bold text-black">Material:</span> Plastic Woody</p>
                        <p><span class="fw-bold text-black">Pot Size:</span> XS, S, M, L, XL</p>
                        <div class="price">
                            <i class="fa-solid fa-truck text-black"></i>
                            <span>$45</span>
                            <p>UK Free Delivery</p>
                        </div>
                        <a href="#"><button class="add-to-cart">ADD TO CART</button></a>
                    </div>
                </div>
                
            </div>
        </section>
        
        <div class="pagination" id="pagination-container"></div>

        
    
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
    <script src="./assets/js/shop.js"></script>
</body>

</html>