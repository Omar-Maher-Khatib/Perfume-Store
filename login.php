Copy
<?php
session_start();
require_once 'connection.php';

$errorMessages = [];
$successMessage = "";
$loginErrorMessages = [];
$loginSuccessMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Submit'])) {
    // Registration Logic
    $fullName = $conn->real_escape_string($_POST['FullName']);
    $userName = $conn->real_escape_string($_POST['UserName']);
    $email = $conn->real_escape_string($_POST['Email']);
    $password = $_POST['Password'];
    $confPassword = $_POST['ConfPassword'];
    $passwordMatch = true;

    $userCheck = "SELECT username FROM users WHERE username = '$userName'";
    $result = $conn->query($userCheck);
    if ($result->num_rows > 0) {
        $errorMessages[] = "<strong>The UserName is already used</strong>";
    }

    // Validate email uniqueness
    $emailCheck = "SELECT email FROM users WHERE email = '$email'";
    $result = $conn->query($emailCheck);
    if ($result->num_rows > 0) {
        $errorMessages[] = "<strong>The Email is already used</strong>";
    }

    // Validate password confirmation
    if ($password !== $confPassword) {
        $errorMessages[] = "<strong>The Password is not match</strong>";
        $passwordMatch = false;
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    }

    if (empty($errorMessages)) {
        $sql = "INSERT INTO users (name, username, email, password) 
                VALUES ('$fullName', '$userName', '$email', '$hashedPassword')";
        if ($conn->query($sql) === TRUE) {
            $successMessage = "<strong>You have been Signed up</strong>";
            // Clear form values
            $_POST = [];
        } else {
            $errorMessages[] = "Error: " . $conn->error;
        }
    }
}

// Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['LoginSubmit'])) {
    $userNameLog = $conn->real_escape_string($_POST['UserNameLog']);
    $passwordLog = $_POST['PasswordLog'];

    // Query the database for the username
    $userCheckQuery = "SELECT id, username, password FROM users WHERE username = '$userNameLog'";
    $result = $conn->query($userCheckQuery);

    if ($result->num_rows > 0) {
        // User exists
        $row = $result->fetch_assoc();
        $hashedPassword = $row['password'];

        // Verify the password
        if (password_verify($passwordLog, $hashedPassword)) {
            $_SESSION['user_id'] = $row['id']; // Store the user ID in the session
            $loginSuccessMessage = "<strong>Login successful. Welcome back!</strong>";
        } else {
            $loginErrorMessages[] = "<strong>Incorrect password</strong>";
        }
    } else {
        // User not found
        $loginErrorMessages[] = "<strong>Username does not exist</strong>";
    }
}

$conn->close(); // Close the connection at the end of the script

// Step 3: Add JavaScript for logout alert and redirect
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    echo '<script type="text/javascript">';
    echo 'alert("You have been logged out successfully.");';
    echo 'window.location.href = "login.php";'; // Redirect to login page after alert
    echo '</script>';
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
    <link rel="stylesheet" href="./assets/css/login.css">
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
        <section class="auth-head d-flex flex-column justify-content-center align-items-center mt-5">
            <h1>Authentication</h1>
            <div class="horizental"></div>
        </section>

        <section class="login-reg">
            <div class="container">
                <div class="row">
                    <div class="both-login left col-lg-6">
                        <h2 class="login-h">Login your Account</h2>
                        <div class="login">
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                <div class="mb-4 mt-3">
                                    <label for="username-log" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username-log" name="UserNameLog"
                                        placeholder="Enter your username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pas-log" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="pas-log" name="PasswordLog"
                                        placeholder="Enter your password" required>
                                </div>

                                <!-- Display success or error messages -->
                                <?php if (!empty($loginErrorMessages)) : ?>
                                <ul style="color: red;">
                                    <?php foreach ($loginErrorMessages as $error) : ?>
                                    <li><?php echo htmlspecialchars_decode($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>

                                <?php if (!empty($loginSuccessMessage)) : ?>
                                <p style="color: green;"><?php echo htmlspecialchars_decode($loginSuccessMessage); ?>
                                </p>
                                <?php endif; ?>

                                <button type="submit" class="btn mt-3" name="LoginSubmit">Submit</button>
                            </form>
                        </div>
                    </div>


                    <div class="both-login right col-lg-6">
                        <h2 class="login-h">Register now</h2>
                        <div class="login">
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                <div class="mb-4 mt-3">
                                    <label for="fullname" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullname" name="FullName"
                                        placeholder="Enter your full name"
                                        value="<?php echo isset($_POST['FullName']) ? htmlspecialchars($_POST['FullName']) : ''; ?>"
                                        required>
                                </div>
                                <div class="mb-4 mt-3">
                                    <label for="username" class="form-label">User Name</label>
                                    <input type="text" class="form-control" id="username" name="UserName"
                                        placeholder="Enter your user name"
                                        value="<?php echo isset($_POST['UserName']) ? htmlspecialchars($_POST['UserName']) : ''; ?>"
                                        required>
                                </div>
                                <div class="mb-4 mt-3">
                                    <label for="email" class="form-label">Your Email</label>
                                    <input type="email" class="form-control" id="email" name="Email"
                                        placeholder="Enter your email"
                                        value="<?php echo isset($_POST['Email']) ? htmlspecialchars($_POST['Email']) : ''; ?>"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="Password"
                                        placeholder="Enter your password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confpassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confpassword" name="ConfPassword"
                                        placeholder="Confirm your password" required>
                                </div>

                                <!-- Display success message -->
                                <?php if (!empty($successMessage)) : ?>
                                <p style="color: green;"><?php echo htmlspecialchars_decode($successMessage); ?></p>
                                <?php endif; ?>

                                <!-- Display error messages -->
                                <?php if (!empty($errorMessages)) : ?>
                                <ul style="color: red;">
                                    <?php foreach ($errorMessages as $error) : ?>
                                    <li><?php echo htmlspecialchars_decode($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>

                                <button type="submit" class="btn " name="Submit">Submit</button>
                            </form>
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