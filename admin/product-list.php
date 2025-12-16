<?php
require_once('../model/connect.php'); // file connect PDO
error_reporting(2);

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 0) {
    header("Location: ../user/login.php");
    exit();
}

// Xóa sản phẩm
if (isset($_GET['ps'])) {
    echo "<script type=\"text/javascript\">
alert(\"Bạn đã xóa sản phẩm thành công!\");
</script>";
}
if (isset($_GET['pf'])) {
    echo "<script type=\"text/javascript\">
alert(\"Không thể xóa sản phẩm!\");
</script>";
}

// Thêm sản phẩm
if (isset($_GET['addps'])) {
    echo "<script type=\"text/javascript\">
alert(\"Bạn đã thêm sản phẩm thành công!\");
</script>";
}
if (isset($_GET['addpf'])) {
    echo "<script type=\"text/javascript\">
alert(\"Thêm sản phẩm thất bại!\");
</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Happy Fashion Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="description" content="Fashion MyLiShop - fashion mylishop" />
    <link rel="icon" type="image/png" href="images/Logooo.png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js" charset="utf-8"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'>

    <!-- customer js -->
    <script src='js/wow.js'></script>
    <script type="text/javascript" src="js/mylishop.js"></script>
    <!-- customer css -->
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>List product</title>
        <link rel="icon" type="image/png" href="images/Logooo.png">
        <link rel="stylesheet" type="text/css" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap.css">
        <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap-theme.min.css">
        <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap-theme.css.map">
        <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap-theme.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </head>
</head>
<body>
    <?php require_once('../model/header.php'); ?>
    <!-- page content -->
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 class="page-header"> Danh sách sản phẩm </h1>
                </div><!-- /.col -->
    
                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr align-item="center">
                            <th> STT </th>
                            <th> Tên sản phẩm </th>
                            <th> Mã danh mục </th>
                            <th> Hình ảnh </th>
                            <th> Giá </th>
                            <th> Giảm giá </th>
                            <th> Chỉnh sửa </th>
                            <th> Xóa </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $sql = "SELECT * FROM products ORDER BY id DESC";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
    
                            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
                            foreach ($products as $row) {
                                $thumbImage = (!empty($row['image'])) ? "../" . $row['image'] : "";
                        ?>
                        <tr class="odd gradeX" align-item="center">
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_id']); ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($thumbImage); ?>" width="100px" height="100px">
                            </td>
                            <td><?php echo htmlspecialchars($row['price']); ?></td>
                            <td><?php echo htmlspecialchars($row['saleprice']); ?></td>
    
                            <td class="center">
                                <p><a href="product-edit.php?idProduct=<?php echo $row['id']; ?>"><i
                                            class="fa fa-pencil fa-lg" title="Chỉnh sửa"></i>Sửa</a>
                                </p>
                            </td>
    <td class="center">
                                <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>"><i
                                        class="fa fa-trash-o fa-lg" title="Xóa"></i>Xóa</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } catch (PDOException $e) {
                            echo "Lỗi: " . $e->getMessage();
                        }
                        ?>
                    </tbody>
                </table>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /#page-wrapper -->
</body>
</html>
