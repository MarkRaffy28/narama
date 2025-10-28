<?php
    include_once "connect.php";

    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
        $id = $_GET['id'];

        if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
            $sql = "DELETE FROM books WHERE id = $id";

            if ($con->query($sql)) {
                $_SESSION['msg'] = "Record deleted successfully";

                header("Location: admin_books.php");
                exit();
            } else {
                echo "Error deleting record: " . $con->error;
            }
            exit();
        }
    } else {
        $_SESSION['msg'] = "Missing Parameters!";

        header("Location: admin_books.php");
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
    <script src="record.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>Delete Book</title>
</head>
<body>
    <div class="container mt-5">
        <h3>Are you sure you want to delete this record?</h3>
        <div class="mt-3">
            <a href="delete_book.php?id=<?php echo $id; ?>&confirm=yes" class="btn btn-danger">Yes, Delete</a>
            <a href="admin_books.php" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</body>
</html>
<?php
    $con->close();
?>
