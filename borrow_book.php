<?php 
    include_once "connect.php";
    session_start();
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset(($_GET['user_id']), $_GET['book_id'])) {
            $user_id = $_GET['user_id'];
            $book_id = $_GET['book_id'];
            $reserve_date = $_REQUEST['reserve_date'];
            $return_date = $_REQUEST['return_date'];
    
            $sql_borrow_book = "INSERT INTO history VALUES ('', $user_id, $book_id, '$reserve_date', '$return_date', 'PENDING')";
			$sql_update_book_availability = "UPDATE books SET availability = 'NOT AVAILABLE' WHERE id = $book_id";

            if ($con->query($sql_borrow_book) === TRUE && $con->query($sql_update_book_availability) === TRUE) {
                $_SESSION['msg'] = "Book reserved sucessfully";

				if ($_SESSION['username'] === 'admin') {
					header('location: admin_history.php');
					exit();
				} else {
					header('location: home.php');
					exit();
				}
            } else {
                $_SESSION['msg'] = "Error inserting into users: " . $con->error;
            }

        } else {
            $_SESSION['msg'] =  "Missing parameters";

			if ($_SESSION['username'] === 'admin') {
				header('location: admin_history.php');
				exit();
			} else {
				header('location: home.php');
				exit();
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
	
	<script defer src="record.js?v=<?php echo time(); ?>"></script>
	<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
	<title>Borrow Book</title>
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
    	<div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down">
        	<div class="modal-content">
				<!--Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title">Borrow Book</h4>
				</div>

				<!-- Modal body -->
				<div class="modal-body">
					<form method="post" action="">
						<div class="row m-2">
							<div class="col-sm form-floating">
								<input type="datetime-local" class="form-control" id="rereserve_date" name="reserve_date" required>
								<label for="reserve_date" class="ps-4">Enter Book Resserve Date</label>
							</div>
						</div>
                        <div class="row m-2">
                            <div class="col-sm form-floating">
                                <input type="datetime-local" class="form-control" id="return_date" name="return_date" required>
                                <label for="return_date" class="ps-4">Enter Book Return Date</label>
                            </div>                  
                        </div>

						<div class="row m-2">
							<input class="btn btn-success" type="submit">
						</div>
					</form>

					<!-- Modal footer -->
					<div class="modal-footer">
                        <a href="home.php" type="button" class="btn btn-danger">Go Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
<?php
    $con->close();
?>