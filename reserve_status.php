<?php 
    include_once "connect.php";
    session_start();

	if (!isset($_SESSION['username'])) {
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
	<script src="https://kit.fontawesome.com/69faae9203.js" crossorigin="anonymous"></script>

	<script defer src="record.js"></script>
	<link rel="stylesheet" href="style.css">
	<title>Reserve Status</title>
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
							<a class="nav-link" href="home.php">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link active" href="reserve_status.php">Reserve Status</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#">About</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#">Contact</a>
						</li>
					</ul>
					<button class="btn btn-success py-1 px-2 mx-3">Username: <span class="text-warning fw-bold"><?php echo $_SESSION['username']?></span> </button>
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
	
	<div class="table-responsive m-3">
		<table class="table table-hover table-bordered">
			<tr>
				<th>History ID</th>
				<th>Book ID</th>
				<th>Title</th>
				<th>Author</th>
				<th>ISBN</th>
				<th>Genre</th>
				<th>Reserve Date</th>
				<th>Return Date</th>
				<th>Status</th>
			</tr>
			<?php 
				include "connect.php";

                $user_id =$_SESSION['id'];
	
				$sql = "SELECT
							h.id AS history_id,
							b.id AS book_id,
							b.title,
							b.author,
							b.isbn, 				
							b.genre,
							h.reserve_date,
							h.return_date,
							h.status
						FROM
							history h
						JOIN
							users u ON h.user_id = u.id
						JOIN
							books b ON h.book_id = b.id
                        WHERE
                            u.id = $user_id
						ORDER BY
							h.id ASC";
				$result = $con->query($sql);

				if ($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {
					//
						switch ($row['status']) {
							case 'DENIED': $statusClass = "btn-danger"; break;
							case 'PENDING': $statusClass = "btn-warning"; break;
							case 'APPROVED': $statusClass = "btn-success"; break;
						}
			
						echo "<tr>";
							echo "<td>".$row['history_id']."</td>";
							echo "<td>".$row['book_id']."</td>";
							echo "<td>".$row['title']."</td>";
							echo "<td>".$row['author']."</td>";
							echo "<td>".$row['isbn']."</td>";
							echo "<td>".$row['genre']."</td>";
							echo "<td>".$row['reserve_date']."</td>";
							echo "<td>".$row['return_date']."</td>";
							echo "<td>";
								echo "<button type='button' class='btn btn-sm $statusClass'>".$row['status']."</button>"; 
							echo "</td>";
						echo "</tr>";   
					}
				}                  		
			?> 
		</table>
	</div>
</body>

<footer>
	<div id="visit-us-block">
		<h6>VISIT US</h6>
		<div>
			<a href="#"><i class="fa-brands fa-facebook"></i></a>
			<a href="#"><i class="fa-brands fa-instagram"></i></a>
			<a href="#"><i class="fa-brands fa-tiktok"></i></a>
			<a href="#"><i class="fa-brands fa-x-twitter"></i></a>
			<a href="#"><i class="fa-brands fa-telegram"></i></a>
			<a href="#"><i class="fa-brands fa-youtube"></i></a>
		</div>
	</div>        
	
	<div id="copyright-block">
		<p>© 2024 TravelWonders.PH. All rights reserved</p>
	</div>
	
	<div id="contact-us-block">
		<h6>CONTACT US</h6>
		<div>
			<a href="#"><i class="fa-solid fa-phone"></i><b>Phone: </b>(+63) 912-345-6789</a>
			<a href="mailto:ispsclibrary@gmail.com"><i class="fa-solid fa-envelope"></i><b>Email: </b>ispsclibrary@gmail.com</a>
			<a href="#"><i class="fa-solid fa-location-dot"></i><b>Address: </b>Poblacion Sur, Sta Maria, Ilocos Sur</a>             
		</div>
	</div>
	
	<div id="legal-block">
		<h6>LEGAL</h6>
		<div>
			<a href="#">Privacy Policy</a>
			<a href="#">Terms of Use</a>
		</div>
	</div>
</footer>  

</html>
<?php
	$con->close();
?>