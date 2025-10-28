<?php 
    include_once "connect.php";
    session_start();

    if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
		$_SESSION['msg'] = "Access Denied!";
		
        header('Location: index.php');
        exit();
    }

	if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

		$sql_check_username = "SELECT * FROM users WHERE username = '$username'";
		$result_username = $con->query($sql_check_username);
    
		$sql_check_student_id = "SELECT * FROM users WHERE student_id = '$student_id'";
		$result_student_id = $con->query($sql_check_student_id);

		if ($result_username->num_rows > 0) {
			$msg = "Username already exists!";
		} else if ($result_student_id->num_rows > 0) {
            $msg = "Student ID already exists!";
        } else {
            $sql = "INSERT INTO users VALUES ('', '$username', '$password', '$first_name', '$middle_name', '$last_name',
			'$student_id', '$gender', '$course', '$major', '$strand', '$address', '$year_section', '$contact_number',
			 '$email_address')";

            if ($con->query($sql) === TRUE) {
                $msg = "Data Inserted Successfully!";
            } else {
                echo "Error inserting into users: " . $con->error;
            }
        } 
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>View Users</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script defer src="record.js?v=<?php echo time(); ?>"></script>
</head>
<body>
	<header>
		<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
			<div class="container-fluid">
				<a class="navbar-brand pe-4" href="#">
					<img src="Images/logo.png" alt="logo">
					<span id="logo-text">LIBRARY MANAGEMENT</span>
				</a>
				<button class="fa-solid fa-burger fa-2x navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-content"></button>
				<div class="collapse navbar-collapse" id="navbar-content">
					<ul class="navbar-nav me-auto mb-2 mb-lg-0">
						<li class="nav-item">
							<a class="nav-link" href="admin_history.php">History</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="view_history.php">View History</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="admin_books.php">Books</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="view_books.php">View Books</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="admin_users.php">Users</a>
						</li>
						<li class="nav-item">
							<a class="nav-link active" href="view_users.php">View Users</a>
						</li>
					</ul>
					<form action="logout.php" method="post" class="p-0">
						<button type="submit" class="btn btn-danger py-1 px-2">Logout</button>
					</form>
				</div>
			</div>
		</nav>
	</header>	

	<?php
        if (isset($msg)) {
            echo '<div class="row m-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">'
                . $msg .
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>';
        }
    ?>
	
	<div class="container-fluid mt-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#myModal">Add User</button>
	</div>
	
	<div class="table-responsive m-3">
		<table class="table table-hover table-bordered">
			<tr>
				<th>ID</th>
				<th>Username</th>
				<th>First Name</th>
				<th>Middle Name</th>
				<th>Last Name</th>
				<th>Student ID</th>
				<th>Gender</th>
				<th>Course</th>
				<th>Major</th>
				<th>Strand</th>
				<th>Address</th>
				<th>Year & Section</th>
				<th>Contact Number</th>
				<th>Email Address</th>
				<th>Borrow</th>
				<th>Actions</th>
			</tr>
			<?php 
				$sql = "SELECT * FROM users";
				$result = $con->query($sql);

				if ($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {		
						echo "<tr>";
							echo "<td>".$row['id']."</td>";
							echo "<td>".$row['username']."</td>";
							echo "<td>".$row['first_name']."</td>";
							echo "<td>".$row['middle_name']."</td>";
							echo "<td>".$row['last_name']."</td>";
							echo "<td>".$row['student_id']."</td>";
							echo "<td>".$row['gender']."</td>";
							echo "<td>".$row['course']."</td>";
							echo "<td>".$row['major']."</td>";
							echo "<td>".$row['strand']."</td>";
							echo "<td>".$row['address']."</td>";
							echo "<td>".$row['year_section']."</td>";
							echo "<td>".$row['contact_number']."</td>";
							echo "<td>".$row['email_address']."</td>";
							echo "<td>";
							echo "<a href='admin_borrow_book.php?user_id=".$row['id']." 'class='btn btn-sm btn-warning'>Borrow for this user</a>";
							echo "</td>";
							echo "<td>";
								echo "<div style='display: flex; gap: 5px;'>";
									echo "<a href='edit_users.php?id=".$row['id']."'class='btn btn-sm btn-warning'>Edit</a>";
									echo "<a href='delete_user.php?id=".$row['id']."'class='btn btn-sm btn-danger'>Delete</a>";
								echo "</div>";
							echo "</td>";
						echo "</tr>";
					}
				}                  		
			?> 
		</table>
	</div>
	
	<div class="modal" id="myModal">
    	<div class="modal-dialog modal-lg modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">ADD USER</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="view_users.php" novalidate>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="username" name="username" required>
								<label for="username" class="ps-4">Username</label>
							</div>
							<div class="col-sm form-floating">
								<input type="password" class="form-control" id="password" name="password" required>
								<label for="password" class="ps-4">Password</label>
								<i class="bi bi-eye fs-4 eye"></i>
							</div>					
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="first_name" name="first_name" required>
								<label for="first_name" class="ps-4">First Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="middle_name" name="middle_name" required>
								<label for="middle_name" class="ps-4">Middle Name</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="last_name" name="last_name" required>
								<label for="last_name" class="ps-4">Last Name</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="student_id" name="student_id" required>
								<label for="student_id" class="ps-4">Student ID</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm">
								<label for="gender_dropdown" class="form-label">Gender: </label>
								<select name="gender" id="gender_dropdown" class="form-select">
									<option value="Male">Male</option>
									<option value="Female">Female</option>
									<option value="Non Binary">Non Binary</option>
								</select>
							</div>
							<div class="col-sm">
								<label for="course_dropdown" class="form-label">Course: </label>
								<select name="course" id="course_dropdown" class="form-select">							
									<option disabled>HIGH SCHOOL</option>
                                    <option value="High School">High School</option>
							   
							        <option disabled>UNDERGRADUATE</option>
									<option value="BSED">BSED</option>
									<option value="BEED">BEED</option>
									<option value="BTLED">BTLED</option>
									<option value="BSABE">BSABE</option>
									<option value="BSA">BSA</option>
									<option value="BS Forestry">BS Forestry</option>
									<option value="BSDC">BSDC</option>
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
								<input type="text" class="form-control" id="major" name="major">
								<label for="major" class="ps-4">Enter Major</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="strand" name="strand">
								<label for="strand" class="ps-4">Enter Strand</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="address" name="address" required>
								<label for="address" class="ps-4">Enter Student Address</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="year_section" name="year_section" required>
								<label for="year_section" class="ps-4">Enter Year & Section</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="tel" class="form-control" id="contact_number" name="contact_number" required>
								<label for="contact_number" class="ps-4">Enter Contact Number</label>
							</div>
							<div class="col-sm form-floating">
								<input type="email" class="form-control" id="email_address" name="email_address" required>
								<label for="email_address" class="ps-4">Enter Email Address</label>
							</div>
						</div>

						<div class="row m-2">
							<input class="btn btn-success" type="submit">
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
	<footer class="footer">
		yaaaaaa
    </footer>
</body>
</html>
<?php
	$con->close();
?>