<?php 
    include_once "connect.php";
    session_start();

    if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
		$_SESSION['msg'] = "Access Denied!";
		
        header('Location: index.php');
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	
	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
	<script defer src="record.js?v=<?php echo time(); ?>"></script>
	<title>View History</title>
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
							<a class="nav-link active" href="view_history.php">View History</a>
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
							<a class="nav-link" href="view_users.php">View Users</a>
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
	
	<div class="table-responsive m-4">
		<table class="table table-hover table-bordered">
			<tr>
				<th>History ID</th>
				<th>User ID</th>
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
				<th>Book ID</th>
				<th>Title</th>
				<th>Author</th>
				<th>Publisher</th>
				<th>Publication Year</th>
				<th>ISBN</th>
				<th>Genre</th>
                <th>Language</th>
                <th>Availability</th>
				<th>Created At</th>
				<th>Updated At</th>
				<th>Reserve Date</th>
				<th>Return Date</th>
				<th>Status</th>
                <th>Action</th>
			</tr>
			<?php 
				include "connect.php";
	
				$sql = "SELECT
							h.id AS history_id,
							u.id AS user_id,
							u.username,
							u.first_name,
							u.middle_name,
							u.last_name,
							u.student_id,
                            u.gender,
							u.course,
                            u.major,
                            u.strand,
                            u.address,
                            u.year_section,
                            u.contact_number,
                            u.email_address,
							b.id AS book_id,
							b.title,
							b.author,
                            b.publisher,
                            b.publication_year,
							b.isbn, 				
							b.genre,
                            b.language,
                            b.availability,
                            b.created_at,
                            b.updated_at,
							h.reserve_date,
							h.return_date,
							h.status
						FROM
							history h
						JOIN
							users u ON h.user_id = u.id
						JOIN
							books b ON h.book_id = b.id	";
				$result = $con->query($sql);

				if ($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {
					//
						switch ($row['status']) {
							case 'DENIED': $statusClass = "btn-danger"; break;
							case 'PENDING': $statusClass = "btn-warning"; break;
							case 'APPROVED': $statusClass = "btn-success"; break;
						}

						switch ($row['availability']) {
							case 'NOT AVAILABLE': $availabilityClass = "btn-danger"; break;
							case 'AVAILABLE': $availabilityClass = "btn-success"; break;
						}
			
						echo "<tr>";
							echo "<td>".$row['history_id']."</td>";
							echo "<td>".$row['user_id']."</td>";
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
							echo "<td>".$row['book_id']."</td>";
							echo "<td>".$row['title']."</td>";
							echo "<td>".$row['author']."</td>";
							echo "<td>".$row['publisher']."</td>";
							echo "<td>".$row['publication_year']."</td>";
							echo "<td>".$row['isbn']."</td>";
							echo "<td>".$row['genre']."</td>";
							echo "<td>".$row['language']."</td>";
                            echo "<td>";
								echo "<button type='button' class='btn btn-sm $availabilityClass'>".$row['availability']."</button>"; 
							echo "</td>";
							echo "<td>".$row['created_at']."</td>";
							echo "<td>".$row['updated_at']."</td>";
							echo "<td>".$row['reserve_date']."</td>";
							echo "<td>".$row['return_date']."</td>";
							echo "<td>";
								echo "<button type='button' class='btn btn-sm $statusClass'>".$row['status']."</button>"; 
							echo "</td>";
                            echo "<td>";
                                echo "<div style='display: flex; gap: 5px;'>";
									echo "<a href='edit_history.php?history_id=".$row['history_id']."&user_id=".$row['user_id']."&book_id=".$row['book_id']." 'class='btn btn-sm btn-warning'>Edit</a>";
                                    echo "<a href='delete_history.php?id=".$row['history_id']."'class='btn btn-sm btn-danger'>Delete</a>";
                                echo "</div>";
                             echo "</td>";
						echo "</tr>";
					}
				}                  		
			?> 
		</table>
	</div>
	
	<footer class="footer">
		yaaaaaa
    </footer>
</body>
</html>
<?php 
	$con->close();
?>