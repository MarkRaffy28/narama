<?php 
	include_once "connect.php";

    $otp_key = 000000;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $otp = $_POST['otp'];
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];

        $result = $con->query("SELECT password FROM users WHERE username = '$username'");

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stored_password = $row['password'];

            if ($otp == $otp_key && $old_password === $stored_password) {
                if ($con->query("UPDATE users SET password = '$new_password' WHERE username = '$username'")) {
                    echo "Password updated successfully.";
                } else {
                    echo "Error updating password.";
                }
            } else {
                echo "Invalid OTP or old password.";
            }
        } else {
            echo "Username does not exist.";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Forgot Password</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script defer src="record.js?v=<?php echo time(); ?>"></script>
</head>
<body>
	<?php
		if (isset($_SESSION['msg'])) {
		echo "<div class='row m-2'>
			<div class='alert alert-danger alert-dismissible fade show' role='alert'>"
			. $_SESSION['msg'] .
			"<button type='button' class='btn-close' data-bs-dismiss='alert'></button>
			</div>
		</div>";
		unset($_SESSION['msg']);
		}
 	?>

	<!-- The Modal -->
	<div class="modal" id="myModal" style="display: block !important">
    	<div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">RESET PASSWORD</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="" novalidate>
                        <div class="row m-2">
                            <div class="col-sm form-floating">
                                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                                <label for="username" class="ps-4">Username</label>
                            </div>
                            <div class="col-sm form-floating">
                                <input type="otp" class="form-control" id="otp" name="otp" placeholder="Otp" required>
                                <label for="otp" class="ps-4">OTP</label>
                            </div>       
                        </div>
						<div class="row m-2">
                            <div class="col-sm form-floating">
                                <input type="text" class="form-control" id="old_password" name="old_password" placeholder="Old Password" required>
                                <label for="old_password" class="ps-4">Old Password</label>
                            </div>
                            <div class="col-sm form-floating">
                                <input type="text" class="form-control" id="new_password" name="new_password" placeholder="New Password" required>
                                <label for="new_password" class="ps-4">New Password</label>
                            </div>
						</div>
						
						<div class="row m-2">
							<input class="btn btn-success" type="submit">
						</div>
					</form>

					<!-- Modal footer -->
					<div class="modal-footer">
						<a href="index.php" class="btn btn-danger">Go Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	$con->close();
?>