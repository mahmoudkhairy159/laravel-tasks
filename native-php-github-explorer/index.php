<!DOCTYPE html>
<html>
<head>
    <title>GitHub Repositories</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/myStyle.css" rel="stylesheet">
</head>
<body>

    <?php include 'includes/html/header.php'?>

    <div class="main">
    <?php include 'includes/html/filterForm.php'?>
    <?php include 'includes/html/repositoriesTable.php'?>
    </div>

    <?php include 'includes/html/footer.php'?>


<script src="js/fetchPopularRepositories.js"></script>

</body>