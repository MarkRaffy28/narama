<?php
    include_once 'connect.php';
    session_start();

    $adminUsername = "admin";
    $adminPassword = "1";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_REQUEST['username'];
        $password = $_REQUEST['password'];

        if ($username === $adminUsername) {
            if ($password === $adminPassword) {
                $_SESSION['username'] = "admin";

                header("Location: admin_history.php");
                exit();
            } else {
                $_SESSION['msg'] = "Incorrect Password!";

                header("Location: index.php");
                exit();
            }
        } else {
            $sql = "SELECT id, username, password FROM users WHERE username='$username'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {  
                $row = $result->fetch_assoc();
                if ($password === $row['password']) {
                    $_SESSION['id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];

                    header("Location: home.php");
                    exit();
                } else {
                    $_SESSION['msg'] = "Invalid password.";

                    header("Location: index.php"); 
                    exit();
                }
            } else {
                $_SESSION['msg'] = "No user found with that username.";

                header("Location: index.php");
                exit();
            }
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script defer src="https://kit.fontawesome.com/69faae9203.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script defer src="record.js?v=<?php echo time(); ?>"></script>

    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">

</head>
<body>
    <?php
        if (isset($_SESSION['msg'])) {
            echo '<div class="row m-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">'
                . $_SESSION['msg'] .
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>';
            unset($_SESSION['msg']);
        }
    ?>
    <div class="d-flex justify-content-center align-items-center vh-100 flex-column text-white">
        <h2 class="mb-4 text-white btn-success p-1" style="font-family: 'Press Start 2P', cursive;">Library Management System</h2>
        <button class="btn btn-danger px-5 py-2 fs-3" data-bs-toggle="modal" data-bs-target="#myModal">Login</button>
    </div>

    <!-- Carousel -->
    <div id="backgroundCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image1.webp" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="image2.webp" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="image3.webp" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal fade" id="myModal" >
		<div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
            <div class="modal-content">
				<!--Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title w-100 text-center fw-bold">LOG IN</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
				
				
                <!-- Modal body -->
                <div class="modal-body">
                    <form method="post" action="index.php" novalidate>
					    <div class="row m-2">
					    	<div class="col-sm form-floating">
					    		<input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
					    		<label for="username" class="ps-4">Username</label>
					    	</div>
                        </div>
                        <div class="row m-2">
                            <div class="col-sm form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password" class="ps-4">Password</label>
                                <i class="bi bi-eye fs-4 eye"></i>
                            </div>                    
                        </div>
                        <div class="row m-2">
                            <a href="forgot_password.php" class="link-primary">Forgot password?</a>
                        </div>
                        <div class="row m-2">
                            <input type="submit" class="btn btn-success" value="Login">
                        </div>
                        <div class="row m-2">
                            <span class="text-end">No account?<a href="signup_1.php" class="link-primary"> Sign Up</a></span>
                        </div>
                    </form>

                    <!-- Modal footer -->
                    <div class="modal-footer">
						<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
    $con->close()
?>