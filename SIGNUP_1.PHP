<?php 
    include_once "connect.php";
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_REQUEST['username'];
        $password = $_REQUEST['password'];

        $sql_check_username = "SELECT * FROM users WHERE username = '$username'";
        $result = $con->query($sql_check_username);

        if ($username === "admin" || $result->num_rows > 0) {
            $_SESSION['error'] = "Username already exists. Please use a different username.";
            header("Location: signup_1.php");
			exit();
        } else {
			$_SESSION['username'] = $username;
			$_SESSION['password'] = $password;

			header('location:signup_2.php');
			exit();
        }
        $con->close();
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign Up Page 1</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
	<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script defer src="record.js?v=<?php echo time(); ?>"></script>
</head>
<body>
	<!-- The Modal -->
	<div class="modal" id="myModal" style="display: block !important">
    	<div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">REGISTER</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="signup_1.php" novalidate>
						<?php
							if (isset($_SESSION['error'])) {
								echo '<div class="row m-2">
									<div class="alert alert-danger alert-dismissible fade show" role="alert">'
									. $_SESSION['error'] .
									'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
									</div>
								</div>';
								unset($_SESSION['error']);
							}
						?>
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
							<input class="btn btn-success" type="submit">
						</div>
					</form>
				</div>

				<!-- Modal footer -->
				<div class="modal-footer">
					<a href="index.php" class="btn btn-danger">Go Back</a>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	$con->close();
?>
