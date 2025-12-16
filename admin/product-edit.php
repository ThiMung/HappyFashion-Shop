<?php
// include 'header.php';
require_once("../model/connect.php");
error_reporting(2);

// Chỉnh sửa sản phẩm
if (isset($_GET['idProduct'])) {
    if (isset($_GET['es'])) {
        echo "<script type=\"text/javascript\">alert(\"Bạn đã sửa sản phẩm thành công!\");</script>";
    }
    if (isset($_GET['ef'])) {
        echo "<script type=\"text/javascript\">alert(\"Sửa sản phẩm thất bại!\");</script>";
    }
}

if (isset($_GET['idProduct'])) {
    $idProduct = $_GET['idProduct'];
    
    try {
        // Lấy thông tin sản phẩm bằng PDO
        $sql = "SELECT * FROM products WHERE id = :idProduct";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idProduct' => $idProduct]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"> Chỉnh sửa sản phẩm </h1>
            </div>
            <!-- /.col-lg-12 -->

            <div class="col-lg-7" style="padding-bottom:120px">
                <?php
                if ($row) {
                    $thumImage = "../" . $row['image'];
                ?>
                <form action="productedit-back.php?idProduct=<?php echo $row['id']; ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label> Tên sản phẩm </label>
                        <input type="text" class="form-control" name="txtName" value="<?php echo htmlspecialchars($row['name']) ?>" required>
                    </div>
                    <!-- //Tên sản phẩm -->

                    <div class="form-group">
                        <label> Danh mục sản phẩm </label>
                        <select class="form-control" name="category">
                            <?php
                            $idCategory = $row['category_id'];
                            
                            // Lấy danh mục hiện tại của sản phẩm
                            $sqlCategory = "SELECT * FROM categories WHERE id = :idCategory";
                            $stmtCategory = $conn->prepare($sqlCategory);
                            $stmtCategory->execute([':idCategory' => $idCategory]);
                            $rowCa = $stmtCategory->fetch(PDO::FETCH_ASSOC);
                            
                            if ($rowCa) {
                            ?>
                            <option value="<?php echo $rowCa['id']; ?>"><?php echo htmlspecialchars($rowCa['name']); ?></option>
                            <?php
                            }

                            // Lấy tất cả danh mục
                            $sqlCate = "SELECT * FROM categories";
                            $stmtCate = $conn->prepare($sqlCate);
                            $stmtCate->execute();
                            $categories = $stmtCate->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($categories as $rowCate) {
                                // Hiển thị các danh mục khác (trừ danh mục đã chọn ở trên)
                                if ($rowCate['id'] != $idCategory) {
                            ?>
                            <option value="<?php echo $rowCate['id']; ?>"><?php echo htmlspecialchars($rowCate['name']); ?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <!-- //Danh mục sản phẩm -->

                    <div class="form-group">
                        <label> Chọn hình ảnh sản phẩm </label>
                        <input type="file" name="FileImage">
                        <img src="<?php echo htmlspecialchars($thumImage) ?>" width="150px" height="150px">
                    </div>
                    <!-- //Hình ảnh sản phẩm -->

                    <div class="form-group">
                        <label> Mô tả sản phẩm </label>
                        <textarea class="form-control" rows="3" name="txtDescript"><?php echo htmlspecialchars($row['description']); ?></textarea>
                    </div>
                    <!-- //Mô tả sản phẩm -->

                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Giá sản phẩm </label>
                                <input type="number" class="form-control" name="txtPrice" value="<?php echo $row['price']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Phần trăm giảm (nếu có) </label>
                                <input type="number" class="form-control" name="txtSalePrice" value="<?php echo $row['saleprice']; ?>" min="0" max="50">
                            </div>
                        </div>
                    </div>
                    <!-- //Giá sản phẩm -->

                    <div class="form-group">
                        <label> Số lượng sản phẩm </label>
                        <input type="number" class="form-control" name="txtNumber" value="<?php echo $row['quantity']; ?>">
                    </div>
                    <!-- //Số lượng sản phẩm -->

                    <div class="form-group">
                        <label> Nhập từ cho khách hàng tìm kiếm </label>
                        <input class="form-control" name="txtKeyword" value="<?php echo htmlspecialchars($row['keyword']); ?>">
                    </div>
                    <!-- //keyword search sản phẩm -->

                    <div class="form-group">
                        <label> Tình trạng sản phẩm </label>
                        <?php
                        // status = 0 còn hàng, 1 hết hàng
                        if ($row['status'] == 0) { 
                        ?>
                        <label class="radio-inline">
                            <input name="status" value="0" type="radio" checked=""> Còn hàng
                        </label>
                        <label class="radio-inline">
                            <input name="status" value="1" id="hide" type="radio"> Hết hàng
                        </label>
                        <?php 
                        } else {
                        ?>
                        <label class="radio-inline">
                            <input name="status" value="0" type="radio"> Còn hàng
                        </label>
                        <label class="radio-inline">
                            <input name="status" value="1" id="hide" type="radio" checked=""> Hết hàng
                        </label>
                        <?php
                        }
                        ?>
                    </div>
                    <!-- //Tình trạng đơn hàng -->
                    
                    <button type="submit" name="editProduct" class="btn btn-warning btn-lg">Chỉnh sửa sản phẩm</button>
                </form>
                <?php
                } else {
                    echo "<div class='alert alert-danger'>Không tìm thấy sản phẩm!</div>";
                }
                ?>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div><!-- /#page-wrapper -->

<?php
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}
?>