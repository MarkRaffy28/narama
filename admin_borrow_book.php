<?php 
    include_once "connect.php";
    session_start();

    if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
		$_SESSION['msg'] = "Access Denied!";

        header('Location: index.php');
        exit();
    }
	$user_id = $_GET['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<script src="https://kit.fontawesome.com/69faae9203.js" crossorigin="anonymous"></script>

	<script defer src="record.js?v=<?php echo time(); ?>"></script>
	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
	<title>Admin Borrow Book</title>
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
	
	<div class="borrow-book-grid m-4">
	    <?php
			$sql = "SELECT * FROM books WHERE availability= 'AVAILABLE' ORDER BY title ASC";
			$result = $con->query($sql);
	    
			if ($result->num_rows > 0) {
				while ($row = $result->fetch_assoc()) {
					$image = str_replace(' ', '_', $row['title']);   
		?>

					<div class="book-item d-flex flex-column justify-content-center align-items-center">
						<div class="book-image">
							<img src="Book%20Images/<?php echo $image; ?>.jpg" alt="<?php echo $row['title']; ?>">
						</div>
						<div class="book-title mt-1">
							<a href="book_information.php?book_id=<?php echo $row['id']; ?>&user_id=<?php echo $user_id; ?>" 	class="text-decoration-none">
							<h6 class="text-center fw-bold">
									<?php echo $row['title']; ?>
								<i class="fa-solid fa-info-circle"></i>
								</h6>	 
							</a>     
						</div>
						<div class="book-action">
							<a href="borrow_book.php?book_id=<?php echo $row['id']; ?>&user_id=<?php echo $user_id; ?>" class="btn btn-sm btn-success py-1 px-5">Borrow</a>
						</div>
					</div>

	    <?php
				}
	   		}
	    ?>	  
	</div>

	<footer class="footer">
		yaaaaaa
    </footer>

</body>
</html>
<?php 
	$con->close();
?>