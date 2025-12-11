<?php
session_start();
require_once('connection.php');
require 'vendor/autoload.php'; // Include the Composer autoloader

// Initialize message variable
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $name = htmlspecialchars(trim($_POST['user']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['tel']));
    $msg = htmlspecialchars(trim($_POST['msg']));

    // Check if the user is logged in
    if (!isset($_SESSION['user_id'])) {
        $message = "Error: You must be logged in to send a message.";
    } else {
        $user_id = $_SESSION['user_id'];

        // Validate user name against the database
        $query = "SELECT id FROM users WHERE id = ? AND name = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("is", $user_id, $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $message = "Error: Name does not match the logged-in user.";
        } else {
            // Insert data into the contact table
            $insert_query = "INSERT INTO contact (user_id, name, email, phone, msg) VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("issss", $user_id, $name, $email, $phone, $msg);

            if ($insert_stmt->execute()) {
                // Send email to the shop owner (you)
                $mail = new PHPMailer\PHPMailer\PHPMailer();

                // Set PHPMailer to use SMTP
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'osaidislam1@gmail.com'; // Your Gmail address
                $mail->Password = 'txme yqpe fuex udzp'; // The App Password you generated
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Sender and recipient
                $mail->setFrom($email, $name); // The user's email and name
                $mail->addAddress('osaidislam1@gmail.com'); // Your email address (shop owner)

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'New Message from Contact Form';
                $mail->Body    = "<p><strong>Name:</strong> $name</p>
                                  <p><strong>Email:</strong> $email</p>
                                  <p><strong>Phone:</strong> $phone</p>
                                  <p><strong>Message:</strong><br>$msg</p>";

                // Send email
                if ($mail->send()) {
                    $message = "Message sent successfully.";
                } else {
                    $message = "Error: Message wasn't sent. " . $mail->ErrorInfo;
                }
            } else {
                $message = "Error: Message wasn't sent. " . $conn->error;
            }
        }
    }
}
?>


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
    <link rel="stylesheet" href="./assets/css/contact.css">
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
        <section class="mt-5">
            <div class="container d-flex flex-column justify-content-center align-items-center mt-5">
                <h1>Contact Us</h1>
                <div class="horizental"></div>
            </div>

        </section>
        <Section class="mt-5">
            <div class="map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27096.698759263603!2d35.16490727431639!3d31.90422410000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151d2b24de00a39d%3A0xda09019777ebf285!2sSHAIK%20Ramallah!5e0!3m2!1sen!2s!4v1735825941830!5m2!1sen!2s"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </Section>

        <section class="mt-5 mb-5">
            <div class="container">
                <div class="row border-con">
                    <div class="col-xl-6 col-md-12 left-con">
                        <form class="form d-flex flex-column gap-3 ps-5 pe-3" action="contact.php" method="POST">
                            <div class="info mt-5">
                                <h4 class="h fw-bold text-dark">Send Us A Message</h4>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="user" class="form-control form1" id="user"
                                    placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control form1" id="email"
                                    placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="tel" class="form-control form1" id="tel" placeholder="Phone"
                                    required>
                            </div>
                            <div class="mb-3">
                                <textarea name="msg" class="form-control form1 txt" id="msg" rows="3"
                                    placeholder="Your Message" required></textarea>
                            </div>
                            <div class="mb-3">
                                <input type="submit" class="submit-btn" value="SEND MESSAGE">
                            </div>
                            <!-- Display message below the button -->
                            <div class="mb-3">
                                <p class="text-danger"><?php echo $message; ?></p>
                            </div>
                        </form>
                    </div>
                    <div class="col-xl-6  col-md-12 right-con">
                        <div class="contact-info">
                            <h4 class="">CONTACT INFORMATION</h4>
                            <div class="info-wraper">
                                <div class="content">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p>Rammallah</p>
                                </div>
                                <div class="content">
                                    <i class="fa-solid fa-phone"></i>
                                    <p>0592946277</p>
                                </div>
                                <div class="content">
                                    <i class="fa-regular fa-envelope"></i>
                                    <p>osaidislam1@gmail.com</p>
                                </div>
                            </div>
                            <div class="social-buttom">
                                <a href=""><i class="fa-brands fa-facebook"></i></a>
                                <a href=""><i class="fa-brands fa-instagram"></i></a>
                                <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="return-top rounded-pill d-none d-none-btn  ">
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
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="./assets/js/top.js"></script>
</body>

</html>