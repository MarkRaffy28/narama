<?php 
    include_once "connect.php";
    session_start();

	if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
		$_SESSION['msg'] = "Access Denied!";

        header('Location: index.php');
        exit();
    }

	if (!isset($_GET['id'])) {
		$_SESSION['msg'] = "Missing Parameter!";

        header('Location: admin_users.php');
        exit();
    }

    $id = $_GET['id'];

    $sql = "SELECT * FROM users WHERE id = $id LIMIT 1";
	$result = $con->query($sql);
	$row = $result->fetch_assoc();

	if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET['id'])) {
		$username = $_REQUEST['username'];
		$password = $_REQUEST['password'];
		$first_name = $_REQUEST['first_name'];
		$middle_name = $_REQUEST['middle_name'];
		$last_name = $_REQUEST['last_name'];
		$student_id = $_REQUEST['student_id'];
		$gender = $_REQUEST['gender'];
		$course = $_REQUEST['course'];
		$major = $_REQUEST['major'];
		$strand = $_REQUEST['strand'];
		$address = $_REQUEST['address'];
		$year_section = $_REQUEST['year_section'];
		$contact_number = $_REQUEST['contact_number'];
		$email_address = $_REQUEST['email_address'];

		$sql = "UPDATE users SET
				username = '$username',
				password = '$password',
				first_name = '$first_name',
				middle_name = '$middle_name',
				last_name = '$last_name',
				student_id = '$student_id',
				gender = '$gender',
				course = '$course',
				major = '$major',
				strand = '$strand',
				address = '$address',
				year_section = '$year_section',
				contact_number = '$contact_number',
				email_address = '$email_address'
			WHERE id = $id";
            
		if ($con->query($sql) === TRUE) {
			$_SESSION['msg'] = "Record Updated Successfully!";

			header('location:admin_users.php');
			exit();
		} else {
			echo "Error; " .  $sql . "<br>" . $con->error;
		}
	}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Users</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script defer src="record.js?v=<?php echo time(); ?>"></script>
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

	<div class="modal" id="myModal" style="display: block !important">
    	<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">EDIT USER</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="" novalidate>
                         <div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="username" name="username" value="<?php echo $row['username']?>" required>
								<label for="username" class="ps-4">Username</label>
							</div>
							<div class="col-sm form-floating">
								<input type="password" class="form-control" id="password" name="password" value="<?php echo $row['password']?>" required>
								<label for="password" class="ps-4">Password</label>
								<i class="bi bi-eye fs-4 eye"></i>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $row['first_name']?>" required>
								<label for="first_name" class="ps-4">First Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="middle_name" name="middle_name" value="<?php echo $row['middle_name']?>" required>
								<label for="middle_name" class="ps-4">Middle Name</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $row['last_name']?>" required>
								<label for="last_name" class="ps-4">Last Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="student_id" name="student_id" value="<?php echo $row['student_id']?>" required>
								<label for="student_id" class="ps-4">Student ID</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm">
								<label for="gender_dropdown" class="form-label">Gender: </label>
								<select name="gender" id="gender_dropdown" class="form-select">
									<option value="Male" <?php echo ($row['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
									<option value="Female" <?php echo ($row['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
									<option value="Non Binary" <?php echo ($row['gender'] === 'Non Binary') ? 'selected' : ''; ?>>Non Binary</option>
								</select>
							</div>
							<div class="col-sm">
								<label for="course_dropdown" class="form-label">Course: </label>
								<select name="course" id="course_dropdown" class="form-select">							
									<option disabled>HIGH SCHOOL</option>
                                    <option value="High School"  <?php echo ($row['course'] === 'High School') ? 'selected' : ''; ?>>High School</option>
							   
							        <option disabled>UNDERGRADUATE</option>
									<option value="BSED" <?php echo ($row['course'] === 'BSED') ? 'selected' : ''; ?>>BSED</option>
									<option value="BEED" <?php echo ($row['course'] === 'BEED') ? 'selected' : ''; ?>>BEED</option>
									<option value="BTLED" <?php echo ($row['course'] === 'BTLED') ? 'selected' : ''; ?>>BTLED</option>
									<option value="BSABE" <?php echo ($row['course'] === 'BSABE') ? 'selected' : ''; ?>>BSABE</option>
									<option value="BSA" <?php echo ($row['course'] === 'BSA') ? 'selected' : ''; ?>>BSA</option>
									<option value="BS Forestry" <?php echo ($row['course'] === 'BS Forestry') ? 'selected' : ''; ?>>BS Forestry</option>
									<option value="BSDC" <?php echo ($row['course'] === 'BSDC') ? 'selected' : ''; ?>>BSDC</option>
									<option value="BSIT" <?php echo ($row['course'] === 'BSIT') ? 'selected' : ''; ?>>BSIT</option>
									<option value="BSIS" <?php echo ($row['course'] === 'BSIS') ? 'selected' : ''; ?>>BSIS</option>
									<option value="BSHM" <?php echo ($row['course'] === 'BSHM') ? 'selected' : ''; ?>>BSHM</option>
									<option value="VET. MED" <?php echo ($row['course'] === 'VET. MED') ? 'selected' : ''; ?>>VET. MED</option>
									<option value="AGRO-FORESTRY" <?php echo ($row['course'] === 'AGRO-FORESTRY') ? 'selected' : ''; ?>>AGRO-FORESTRY</option>
									
									<option disabled>GRADUATE</option>
									<option value="EdD Educational Management" <?php echo ($row['course'] === 'EdD Educational Management') ? 'selected' : ''; ?>>EdD Educational Management</option>
                                    <option value="PhD English Language Education" <?php echo ($row['course'] === 'PhD English Language Education') ? 'selected' : ''; ?>>PhD English Language Education</option>
                                    <option value="PhD Agronomy" <?php echo ($row['course'] === 'PhD Agronomy') ? 'selected' : ''; ?>>PhD Agronomy</option>
                                    <option value="PhD Technology_Education Management" <?php echo ($row['course'] === 'PhD Technology Education Management') ? 'selected' : ''; ?>>PhD Technology Education Management</option>
                                    <option value="MS Education" <?php echo ($row['course'] === 'MS Education') ? 'selected' : ''; ?>>MS Education</option>
                                    <option value="MA Education" <?php echo ($row['course'] === 'MA Education') ? 'selected' : ''; ?>>MA Education</option>
                                    <option value="MS Agriculture" <?php echo ($row['course'] === 'MS Agriculture') ? 'selected' : ''; ?>>MS Agriculture</option>
								</select>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="major" name="major" value="<?php echo $row['major'];?>">
								<label for="major" class="ps-4">Major</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="strand" name="strand" value="<?php echo $row['strand'];?>">
								<label for="strand" class="ps-4">Strand</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="address" name="address" value="<?php echo $row['address'];?>" required>
								<label for="address" class="ps-4">Address</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="year_section" name="year_section" value="<?php echo $row['year_section'];?>" required>
								<label for="year_section" class="ps-4">Year & Section</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="tel" class="form-control" id="contact_number" name="contact_number" value="<?php echo $row['contact_number'];?>" required>
								<label for="contact_number" class="ps-4">Enter Contact Number</label>
							</div>
							<div class="col-sm form-floating">
								<input type="email" class="form-control" id="email_address" name="email_address" value="<?php echo $row['email_address'];?>" required>
								<label for="email" class="ps-4">Enter Email Address</label>
							</div>
						</div>

						<div class="row m-2">
							<input class="btn btn-success" type="submit" value="Update">
						</div>
					</form>
				</div>

				<!-- Modal footer -->
				<div class="modal-footer">
					<a href="admin_users.php" class="btn btn-danger">Go Back</a>
                </div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	$con->close();
?>