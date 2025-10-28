<?php 
    include_once "connect.php";
    session_start();

    if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
		$_SESSION['msg'] = "Access Denied!";
		
        header('Location: index.php');
        exit();
    }

    if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];
    } else {
        $msg = null;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $title = $_REQUEST['title'];
        $author = $_REQUEST['author'];
        $publisher = $_REQUEST['publisher'];
        $publication_year = $_REQUEST['publication_year'];
        $isbn = $_REQUEST['isbn'];
        $genre = $_REQUEST['genre'];
        $language = $_REQUEST['language'];
        $availability = $_REQUEST['availability'];

        $sql_check_isbn = "SELECT * FROM books WHERE isbn = '$isbn'";
        $result = $con->query($sql_check_isbn);

        if ($result->num_rows > 0) {
            $msg = "ISBN already exists!";
        } else {
            $sql = "INSERT INTO books VALUES ('', '$title', '$author', '$publisher', '$publication_year', 
            '$isbn', '$genre', '$language', '$availability', '', '')";
    
            if ($con->query($sql) === TRUE) {
                $msg = "Data Inserted Successfully!";
            } else {
                echo "Error inserting into books: " . $con->error;
            }
        } 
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
	<title>View Books</title>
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
							<a class="nav-link active" href="view_books.php">View Books</a>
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
        if (isset($msg)) {
            echo '<div class="row m-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">'
                . $msg .
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>';
        }
    ?>

	<div class="container-fluid mt-3 ms-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#myModal">Add Book</button>
	</div>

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
				<th>Language</th>
				<th>Availability</th>
				<th>Created At</th>
				<th>Updated At</th>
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
                            echo "<td>".$row['language']."</td>";
							echo "<td>";
								echo "<button type='button' class='btn btn-sm $availabilityClass'>".$row['availability']."</button>"; 
							echo "</td>";
                            echo "<td>".$row['created_at']."</td>";
                            echo "<td>".$row['updated_at']."</td>";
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
	
	<div class="modal" id="myModal">
    	<div class="modal-dialog modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">ADD BOOK</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="view_books.php">
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="title" name="title" required>
								<label for="title" class="ps-4">Enter Book Title</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="author" name="author" required>
								<label for="author" class="ps-4">Enter Book Author</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="publisher" name="publisher" required>
								<label for="publisher" class="ps-4">Enter Book Publisher</label>
							</div>
							<div class="col-sm form-floating">
								<input type="number" class="form-control" id="publication_year" name="publication_year" required>
								<label for="publication_year" class="ps-4">Enter Publication Year</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="isbn" name="isbn" required>
								<label for="isbn" class="ps-4">Enter ISBN</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="genre" name="genre" required>
								<label for="genre" class="ps-4">Enter Book Genre</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="language" name="language" required>
								<label for="language" class="ps-4">Enter Language</label>
							</div>
							<div class="col-sm">
								<label for="availability_dropdown" class="form-label">Availability: </label>
								<select name="availability" id="availability_dropdown" class="form-select">
									<option value="AVAILABLE">AVAILABLE</option>
									<option value="NOT AVAILABLE">NOT AVAILABLE</option>
								</select>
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