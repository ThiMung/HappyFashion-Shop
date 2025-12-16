<?php
    require_once('../model/connect.php');
    error_reporting(1);

    if (isset($_GET['notimage'])) {
        $noimage = 'Vui lòng chọn hình ảnh hợp lệ!';
    } else {
        $noimage = '';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add product</title>
    <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</head>
<body>
    <!-- Page Content -->
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"> Thêm sản phẩm </h1>
                </div><!-- /.col-lg-12 -->
    
                <div class="col-lg-7" style="padding-bottom:120px">
                    <form action="productadd-back.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label> Tên sản phẩm </label>
                            <input type="text" class="form-control" name="txtName" placeholder="Nhập tên sản phẩm"
                                required />
                        </div>
                        <!-- //Tên sản phẩm -->
    
                        <div class="form-group">
                            <label> Danh mục sản phẩm </label>
                            <select class="form-control" name="category">
                                <?php
                                try {
                                    $sql = "SELECT * FROM categories";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    if($categories) {
                                        foreach($categories as $row) {
                                ?>
                                <option value="<?php echo htmlspecialchars($row['id']); ?>">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </option>
                                <?php
                                        }
                                    }
                                } catch (PDOException $e) {
                                    echo "<option value=''>Lỗi tải danh mục</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <!-- //Danh mục sản phẩm -->
    
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label> Giá sản phẩm </label>
                                    <input type="number" class="form-control" name="txtPrice"
                                        placeholder="Nhập giá sản phẩm" min="20000" required />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label> Phần trăm giảm (nếu có) </label>
                                    <input type="number" class="form-control" name="txtSalePrice"
                                        placeholder="Nhập phần trăm giá giảm" value="0" min="0" max="50" />
                                </div>
                            </div>
                        </div>
                        <!-- //Giá sản phẩm -->
    
                        <div class="form-group">
                            <label> Số lượng sản phẩm </label>
                            <input type="number" class="form-control" name="txtNumber" placeholder="Nhập số lượng sản phẩm"
                                required />
                        </div>
                        <!-- //Số lượng sản phẩm -->
    
                        <div class="form-group">
                            <label> Chọn hình ảnh sản phẩm </label>
                            <input type="file" name="FileImage" required>
                            <span style="color: red"><?php echo $noimage; ?></span>
                        </div>
                        <!-- //Chọn hình ảnh sản phẩm -->
    
                        <div class="form-group">
                            <label> Nhập từ cho khách hàng tìm kiếm </label>
                            <input class="form-control" name="txtKeyword" placeholder="Nhập từ khóa tìm kiếm" />
                        </div>
                        <!-- //Nhập từ cho khách hàng tìm kiếm -->
    
                        <div class="form-group">
                            <label> Mô tả sản phẩm </label>
                            <textarea class="form-control" rows="3" name="txtDescript"></textarea>
                        </div>
                        <!-- //Mô tả sản phẩm -->
    
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <button type="submit" name="addProduct" class="btn btn-warning btn-block btn-lg"> 
                                    Thêm
                                </button>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <button type="reset" class="btn btn-default btn-block btn-lg"
                                    style="background: gray; color:white;"> 
                                    Thiết lập lại 
                                </button>
                            </div>
                            <!-- //Button Reset -->
                        </div>
                        <!-- /.row -->
                    </form>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /#page-wrapper -->
</body>
</html>
