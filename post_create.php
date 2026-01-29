<?php session_start() ?>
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
    include "connect.php";
    $tit = "";
    $des = "";
    $titleErr = "";
    $desErr = "";
    if (isset($_POST["post_create_btn"])) {
        $tit = $_POST["title"];
        $des = $_POST["description"];
        $query = "INSERT INTO posts (title, description) VALUES ('$tit','$des')";
        if (empty($tit)) {
            $titleErr = "Require to enter title?";
        }
        if (empty($des)) {
            $desErr = "Require to enter description";
        }
        if (!empty($tit) && !empty($des)) {
            mysqli_query($db, $query);
            $_SESSION["Message"] = "Post create is successfully!";
            header("location:index.php");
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
                                <div class="card-title">Post Create</div>
                            </div>
                            <div class="col-md-6 column">
                                <a href="index.php" class="btn btn-dark right">>BackIndex</a>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="post_create.php">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" placeholder="Enter write title" class="form-control <?php if ($titleErr != ""): ?>is-invalid<?php endif ?>" value="<?php echo $tit; ?>">
                                <span class="text-danger"><?php echo $titleErr ?></span>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control <?php if ($desErr != ""): ?>is-invalid<?php endif ?>" placeholder="Enter write description....."><?php echo $des; ?></textarea>
                                <span class="text-danger"><?php echo $desErr ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button name="post_create_btn" type="submit" class="btn btn-primary">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>