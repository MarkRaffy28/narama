<?php 
    include_once "connect.php";
    session_start();

    if (!isset($_SESSION['username']) || !isset($_SESSION['password'])) {
		$_SESSION['msg'] = "Access Denied!";
		
        header('Location: signup_1.php');
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_SESSION['id'];
        $username = $_SESSION['username'];
        $password = $_SESSION['password'];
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

        $sql_check_student_id = "SELECT * FROM users WHERE student_id = '$student_id'";
        $result = $con->query($sql_check_student_id);

        if ($result->num_rows > 0) {
            $_SESSION['error'] = "Student ID already exists";
            header("Location: signup_2.php");
            exit();
        } else {
            $sql = "INSERT INTO users VALUES ('', '$username', '$password', '$first_name', '$middle_name', '$last_name',
                '$student_id', '$gender', '$course', '$major', '$strand', '$address','$year_section', '$contact_number', 
                '$email_address')";
            if ($con->query($sql) === TRUE) {
                session_unset();

                header('location:index.php');
                exit();
            } else {
                echo "Error; " . $sql . "<br>" . $con->error;
            }
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign Up Page 2</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

	<link rel="stylesheet" href="style.css">
	<script defer src="record.js"></script>
</head>
<body>
	<!-- The Modal -->
	<div class="modal" id="myModal" style="display: block !important">
    	<div class="modal-dialog modal-lg modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">FINISH REGISTRATION</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="signup_2.php">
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
								<input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
								<label for="first_name" class="ps-4">First Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Middle Name" required>
								<label for="middle_name" class="ps-4">Middle Name</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required>
								<label for="last_name" class="ps-4">Last Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="student_id" name="student_id" placeholder="Enter Student ID" required>
								<label for="student_id" class="ps-4">Enter Student ID</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm">
								<label for="gender_dropdown" class="form-label">Select gender: </label>
								<select name="gender" id="gender_dropdown" class="form-select">
									<option value="Male" selected>Male</option>
									<option value="Female">Female</option>
									<option value="Non Binary">Non Binary</option>
								</select>
							</div>
							<div class="col-sm">
								<label for="course_dropdown" class="form-label">Select Course: </label>
								<select name="course" id="course_dropdown" class="form-select">
									<option disabled>HIGH SCHOOL</option>
									<option value="High School">High School</option>
							
									<option disabled>UNDERGRADUATE</option>
									<option value="BSED">BSED</option>
									<option value="BEED">BEED</option>
									<option value="BTLED">BTLED</option>
									<option value="BSABE">BSABE</option>
									<option value="BSA">BSA</option>
									<option value="bs Forestry">BS Forestry</option>
									<option value="BS Forestry">BSDC</option>
									<option value="BSIT" selected>BSIT</option>
									<option value="BSIS">BSIS</option>
									<option value="BSHM">BSHM</option>
									<option value="VET. MED">VET. MED</option>
									<option value="AGRO-FORESTRY">AGRO-FORESTRY</option>
									
									<option disabled>GRADUATE</option>
									<option value="EdD Educational Management">EdD Educational Management</option>
									<option value="PhD English Language Education">PhD English Language Education</option>
									<option value="PhD Agronomy">PhD Agronomy</option>
									<option value="PhD Technology_Education Management">PhD Technology Education Management</option>
									<option value="MS Education">MS Education</option>
									<option value="MA Education">MA Education</option>
									<option value="MS Agriculture">MS Agriculture</option>
								</select>
							</div>
						</div>
						<div class="row m-2">
						<div class="col-sm form-floating">
							<input type="text" class="form-control" id="major" name="major" placeholder="Enter Student Major">
							<label for="major" class="ps-4">Enter Student Major</label>
						</div>
						<div class="col-sm form-floating">
							<input type="text" class="form-control" id="strand" name="strand" placeholder="Enter Student Strand">    
							<label for="strand" class="ps-4">Enter Student Strand</label>
						</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="address" name="address" placeholder="Enter Student Address" required>
								<label for="address" class="ps-4">Enter Student Address</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="year_section" name="year_section" placeholder="Enter Student Year & Section" required>
								<label for="year_section" class="ps-4">Enter Student Year & Section</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="tel" class="form-control" id="contact_number" name="contact_number" placeholder="Enter StContact Number" required>
								<label for="contact_number" class="ps-4">Enter Contact Number</label>
							</div>
							<div class="col-sm form-floating">
								<input type="email" class="form-control" id="email_address" name="email_address" placeholder="Enter Email Address Address" required>
								<label for="email_address" class="ps-4">Enter Email Address</label>
							</div>
						</div>
						
						<div class="row m-2">
							<input class="btn btn-success" type="submit">
						</div>
					</form>
				</div>

				<!-- Modal footer -->
				<div class="modal-footer">
					<a href="signup_1.php" class="btn btn-danger">Go Back</a>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	$con->close();
?>
