<?php 
	include_once "connect.php";
	session_start();

	if (!isset($_SESSION['username'])) {
		$_SESSION['msg'] = "Access Denied!";
		
		header('Location: index.php');
		exit();
	} else {
		if (!isset($_GET['book_id']) || !isset($_GET['user_id'])) {
			$_SESSION['msg'] = "Missing Parameters!";

			if ($_SESSION['username'] == "admin") {
				header('Location: admin_history.php');
				exit();
			} else {		
				header('Location: home.php');
				exit();
			}
		}
	}
  
  $book_id = $_GET['book_id'];
  $user_id = $_GET['user_id'];
?>
<!DOCTYPE html>
<html><span></span>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Book Information</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<script src="https://kit.fontawesome.com/69faae9203.js" crossorigin="anonymous"></script>
	
	<script src="record.js"></script>
	<link rel="stylesheet" href="style.css?v=<?php echo time();?>">
	<title>Home Page</title>
</head>
<body>
	<header>
		<?php
			if ($_SESSION['username'] == 'admin') {
				echo '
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
				';
			} else {
				echo '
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
										<a class="nav-link active" href="home.php">Home</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="reserve_status.php">Reserve Status</a>
									</li>
								</ul>
								<button class="btn btn-success py-1 px-2 mx-3">Username: <span class="text-warning fw-bold">'.$_SESSION['username'].'</span> </button>
								<form action="logout.php" method="post" class="p-0">
									<button type="submit" class="btn btn-danger py-1 px-2">Logout</button>
								</form>
							</div>
						</div>
					</nav>
				';
			}
		?>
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
	
	<div class="container mt-5" id="book-information">
	<?php
	    $sql = "SELECT * FROM books WHERE id = $book_id";
	    $result = $con->query($sql);
	    
	    if ($result->num_rows > 0){
	      while ($row = $result->fetch_assoc()) {
			$image = str_replace(' ', '_', $row['title']);
	  ?>
	        <table style="background-color: transparent">
	          <tr>
	            <td rowspan="7" class="d-flex flex-column justify-content-center align-items-center">
	              <div class="book-image">
				  	<img src="Book%20Images/<?php echo $image; ?>.jpg" alt="<?php echo $row['title']; ?>">
	              </div>
	              <div class="book-action my-2">
	                <a href="borrow_book.php?book_id=<?php echo $row['id']; ?>&user_id=<?php echo $user_id; ?>" class="btn btn-sm btn-success py-1 px-5">Borrow</a>	          
	              </div>	        
	            </td>
	          </tr>
	        </table>
	  
	        <table class="table table-bordered table-hover table-striped">
	          <tr>
	            <th>Title</th>
      	      <td><?php echo $row['title']; ?></td>
	          </tr>
	          <tr>
	            <th>Author</th>
	            <td><?php echo $row['author']; ?></td>
	          </tr>
	          <tr>
	            <th>Publisher</th>
	            <td><?php echo $row['publisher']; ?></td>
	          </tr>
	          <tr>
	            <th>Publication Year</th>
	            <td><?php echo $row['publication_year']; ?></td>
	          </tr>
	          <tr>
	            <th>ISBN</th>
	            <td><?php echo $row['isbn']; ?></td>
	          </tr>
	          <tr>
	            <th>Genre</th>
	            <td><?php echo $row['genre']; ?></td>
	          </tr>
	          <tr>
	            <th>Language</th>
	            <td><?php echo $row['language']; ?></td>
	          </tr>
      	  </table>
	  <?php
	      }
	    } else {
	      $_SESSION['msg'] = "Book Not Found!";

			if ($_SESSION['username'] == "admin") {
				header('Location: admin_history.php');
				exit();
			} else {		
				header('Location: home.php');
				exit();
			}
	    }
	  ?>
	</div>

	<?php
		$return_href = "";

		if ($_SESSION['username'] == 'admin') {
			$return_href = "admin_borrow_book.php?user_id=".$_GET['user_id'];
		} else {
			$return_href = "home.php";
		}
	?>

	<div class="container w-100 d-flex">
		<a href="<?php echo $return_href; ?>" class="btn btn-danger" style="margin-left: auto">Go Back</a>
	</div>
	
	<footer class="footer">
		yaaaaaa
    </footer>

</body>
</html>
<?php
	$con->close();
?>
