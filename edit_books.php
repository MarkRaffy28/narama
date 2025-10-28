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

        header('Location: admin_books.php');
        exit();
    }
	
    $id = $_GET['id'];

    $sql = "SELECT * FROM books WHERE id = $id LIMIT 1";
	$result = $con->query($sql);
	$row = $result->fetch_assoc();

	if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET['id'])) {
		$title = $_REQUEST['title'];
		$author = $_REQUEST['author'];
		$publisher = $_REQUEST['publisher'];
		$publication_year = $_REQUEST['publication_year'];
		$isbn = $_REQUEST['isbn'];
		$genre = $_REQUEST['genre'];
		$language = $_REQUEST['language'];
		$availability = $_REQUEST['availability'];

		$sql = "UPDATE books SET
				title = '$title',
				author = '$author',
				publisher = '$publisher',
				publication_year = '$publication_year',
				isbn = '$isbn',
				genre = '$genre',
				language = '$language',
				availability = '$availability'
			WHERE id = $id";

		if ($con->query($sql) === TRUE) {
			$_SESSION['msg'] = "Record updated successfully!";

			header('location: admin_books.php');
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
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<script src="record.js"></script>
	<link rel="stylesheet" href="style.css">
	<title>Edit Books</title>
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
	
	<div class="modal" id="myModal" style="display: block !important">
    	<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title w-100 text-center fw-bold">EDIT BOOK</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="">
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="title" name="title" value="<?php echo $row['title'];?>" required>
								<label for="title" class="ps-4">Title</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="author" name="author" value="<?php echo $row['author'];?>" required>
								<label for="author" class="ps-4">Author</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="publisher" name="publisher" value="<?php echo $row['publisher'];?>" required>
								<label for="publisher" class="ps-4">Publisher</label>
							</div>
							<div class="col-sm form-floating">
								<input type="number" class="form-control" id="publication_year" name="publication_year" value="<?php echo $row['publication_year'];?>" required>
								<label for="publication_year" class="ps-4">Publication Year</label>
							</div>
						</div>
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo $row['isbn'];?>" required>
								<label for="isbn" class="ps-4">ISBN</label>
							</div>
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="genre" name="genre" value="<?php echo $row['genre'];?>" required>
								<label for="genre" class="ps-4">Genre</label>
							</div>
						</div>	
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="text" class="form-control" id="language" name="language" value="<?php echo $row['language'];?>" required>
								<label for="language" class="ps-4">Enter Language</label>
							</div>
							<div class="col-sm">
								<label for="availability_dropdown" class="form-label">Availability: </label>
								<select name="availability" id="availability_dropdown" class="form-select">
									<option value="AVAILABLE" <?php echo ($row['availability'] === 'AVAILABLE') ? 'selected' : ''; ?>>AVAILABLE</option>
									<option value="NOT AVAILABLE" <?php echo ($row['availability'] === 'NOT AVAILABLE') ? 'selected' : ''; ?>>NOT AVAILABLE</option>
								</select>
							</div>
						</div>

						<div class="row m-2">
							<input class="btn btn-success" type="submit" value="Update">
						</div>
					</form>
				</div>

				<!-- Modal footer -->
				<div class="modal-footer">
					<a href="admin_books.php" class="btn btn-danger">Go Back</a>
                </div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
	$con->close();
?>