<?php
session_start();
include "connect.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    $titleErr = "";
    $desErr = "";
    $postId = "";
    $postTitle = "";
    $des = "";
    if (isset($_GET["postId"])) {
        $updateId = $_GET["postId"];
        $query = "SELECT * FROM posts WHERE id=$updateId";
        $post = mysqli_query($db, $query);
        if (mysqli_num_rows($post) == 1) {
            foreach ($post as $row) {
                $postId = $row["id"];
                $postTitle = $row["title"];
                $des = $row["description"];
            }
        }
    }
    //Update Post
    if (isset($_POST["post_update_btn"])) {
        $id = $_POST["postId"];
        $title = $_POST["title"];
        $desc = $_POST["description"];

        $titleErr = "";
        $desErr = "";
        if (empty($title)) {
            $titleErr = "Update required to enter title?";
        }
        if (empty($decs)) {
            $desErr = "Update required to enter description";
        }
        if (!empty($title) && !empty($desc)) {
            $query = "UPDATE posts SET title='$title', description='$desc' WHERE id=$id";
            mysqli_query($db, $query);
            $_SESSION["Message"] = "Post updated is successfully!";
            header("location:index.php");
            exit;
        }
    }
    ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card-title">Post Edit</div>
                            </div>
                            <div class="col-md-6 column">
                                <a href="index.php" class="btn btn-primary right">+Newpage</a>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="post_edit.php">
                        <div class="card-body">
                            <input type="hidden" name="postId" , value="<?php echo $postId; ?>">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" placeholder="Edit write title" class="form-control <?php if ($titleErr != ""): ?>is-invalid<?php endif ?>" value="<?php echo $postTitle; ?>">
                                <span class="text-danger"><?php echo $titleErr ?></span>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control <?php if ($desErr != ""): ?>is-invalid<?php endif ?>" placeholder="Edit write description....."><?php echo $des; ?></textarea>
                                <span class="text-danger"><?php echo $desErr ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button name="post_update_btn" type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>