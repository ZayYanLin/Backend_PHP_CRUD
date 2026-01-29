<?php include "connect.php";
session_start();
if (isset($_GET["postDelId"])) {
    $postDelId = (int)$_GET["postDelId"];
    $query = "DELETE FROM posts WHERE id = $postDelId";
    mysqli_query($db, $query);
    $_SESSION["Message"] = "Post deleted successfully!";
    header("location:index.php");
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card-title">Post Index</div>
                                </div>
                                <div class="col-md-6 column">
                                    <a href="post_create.php" class="btn btn-danger right">+CreatePost</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if (isset($_SESSION["Message"])): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <?php echo $_SESSION["Message"]; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php
                                    unset($_SESSION["Message"]);
                                endif;
                                ?>

                                <table class="table table-bordered tal">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM posts";
                                        $posts = mysqli_query($db, $query);

                                        foreach ($posts as $post) {
                                        ?>
                                            <tr>
                                                <td><?php echo $post["id"]; ?></td>
                                                <td><?php echo $post["title"] ?></td>
                                                <td><?php echo $post["description"] ?></td>
                                                <td>
                                                    <a href="post_edit.php?postId=<?php echo $post["id"]; ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                                    <a href="index.php?postDelId=<?php echo $post["id"]; ?>" onclick="return confirm('Are you sure comfrim to delete?')"><i class="fa-solid fa-trash-can"></i></a>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>