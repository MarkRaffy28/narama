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
	
	<script defer src="record.js?v=<?php echo time(); ?>"></script>
	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
	<title>Admin Books</title>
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
							<a class="nav-link active" href="admin_books.php">Books</a>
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
		<table class="table table-hover table-bordered table-striped">
			<tr>
				<th>ID</th>
				<th>Book Title</th>
				<th>Book Author</th>
				<th>Book Publisher</th>
				<th>Publication Year</th>
				<th>ISBN</th>
				<th>Genre</th>
				<th>Availabilty</th>
				<th>Actions</th>
			</tr>
			<?php 
				$sql = "SELECT * FROM books";
				$result = $con->query($sql);

				if ($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {
						switch ($row['availability']) {
							case 'NOT AVAILABLE': $availabilityClass = "btn-danger"; break;
							case 'AVAILABLE': $availabilityClass = "btn-success"; break;
						}

                        echo "<tr>";
                            echo "<td>".$row['id']."</td>";
                            echo "<td>".$row['title']."</td>";
                            echo "<td>".$row['author']."</td>";
                            echo "<td>".$row['publisher']."</td>";
                            echo "<td>".$row['publication_year']."</td>";
                            echo "<td>".$row['isbn']."</td>";
                            echo "<td>".$row['genre']."</td>";
							echo "<td>";
								echo "<button type='button' class='btn btn-sm $availabilityClass'>".$row['availability']."</button>"; 
							echo "</td>";
							echo "<td>";
                                echo "<div style='display: flex; gap: 5px;'>";
                                    echo "<a href='edit_books.php?id=".$row['id']."'class='btn btn-sm btn-warning'>Edit</a>";
                                    echo "<a href='delete_book.php?id=".$row['id']."'class='btn btn-sm btn-danger'>Delete</a>";
                                echo "</div>";
                            echo "</td>";
                        echo "</tr>";
					}
				}                  		
			?> 
		</table>
	</div>

	<footer class="footer">
		yaaa
    </footer>

</body>
</html>
<?php 
	$con->close();
?>