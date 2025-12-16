<?php
include 'header.php';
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
    $sql = "SELECT * FROM products WHERE id = " . $idProduct;
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        if ($result) {
                            foreach ($result as $row) {
                                $thumImage = "../" . $row['image'];
                    ?>
                                <form action="productedit-back.php?idProduct=<?php echo $row['id']; ?>" method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label> Tên sản phẩm </label>
                                        <input type="text" class="form-control" name="txtName" value="<?php echo $row['name'] ?>" required>
                                    </div>
                                    <!-- //Tên sản phẩm -->

                                    <div class="form-group">
                                        <label> Danh mục sản phẩm </label>
                                        <select class="form-control" name="category">
                                            <?php
                                                $idCategory = $row['category_id'];
                                                $sqlCategory = "SELECT * FROM categories WHERE id = $idCategory";
                                                $stmtCategory = $conn->prepare($sqlCategory);
                                                $stmtCategory->execute();
                                                $resCategory = $stmtCategory->fetchAll(PDO::FETCH_ASSOC);
                                                
                                                foreach ($resCategory as $rowCa) {
                                            ?>
                                                    <option value= "<?php echo $rowCa['id']; ?>"><?php echo $rowCa['name']; ?></option>

                                            <?php
                                                }

                                                $sqlCate = "SELECT * FROM categories";
                                                $stmtCate = $conn->prepare($sqlCate);
                                                $stmtCate->execute();
                                                $resCate = $stmtCate->fetchAll(PDO::FETCH_ASSOC);
                                                
                                                foreach ($resCate as $rowCate) {
                                            ?>
                                                    <option value= "<?php echo $rowCate['id']; ?>"><?php echo $rowCate['name']; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- //Danh mục sản phẩm -->

                                     <div class="form-group">
                                        <label> Chọn hình ảnh sản phẩm </label>
                                        <input type="file" name="FileImage">
                                        <img src ="<?php echo $thumImage ?>" width="150px" height ="150px">
                                        <!-- <input type="hidden" name="image" value="<?php echo $row['image']; ?>"> -->
                                    </div>
                                    <!-- //Hình ảnh sản phẩm -->

                                    <div class="form-group">
                                        <label> Mô tả sản phẩm </label>
                                        <textarea class="form-control" rows="3" name="txtDescript"><?php echo $row['description']; ?></textarea>
                                    </div>
                                    <!-- //Mô tả sản phẩm -->

                                    <div class="row">
                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label> Giá sản phẩm </label>
                                                <input type ="number"  class="form-control" name="txtPrice" value="<?php echo $row['price']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label> Phần trăm giảm (nếu có) </label>
                                                <input type = "number" class="form-control" name="txtSalePrice" value="<?php echo $row['saleprice']; ?>" min="0" max="50">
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
                                        <input class="form-control" name="txtKeyword" value="<?php echo $row['keyword']; ?>">
                                    </div>
                                    <!-- //keyword search sản phẩm -->

                                    <div class ="form-group">
                                        <label> Tình trạng sản phẩm </label>
                                        <?php
                                            // status = 0 còn hàng, 1 hết hàng
                                            if ($row['status'] == 0)
                                            { 
                                        ?>
                                                <label class="radio-inline">
                                                    <input name="status" value="0" type="radio" checked=""> Còn hàng
                                                </label>
                                                <label class="radio-inline">
                                                    <input name="status" value="1" id ="hide" type="radio"> Hết hàng
                                                </label>
                                    <?php 
                                            } else
                                            {
                                    ?>
                                                <label class="radio-inline">
                                                    <input name="status" value="0" type="radio"> Còn hàng
                                                </label>
                                                <label class="radio-inline">
                                                    <input name="status" value="1" id ="hide" type="radio" checked=""> Hết hàng
                                                </label>
                                    <?php
                                            }
                                    ?>
                                    </div>
                                    <!-- //Tình trạng đơn hàng -->
                            <?php
                            }
                        }
                    ?>
                    		<button type="submit" name="editProduct" class="btn btn-warning btn-lg">Chỉnh sửa sản phẩm</button>
                		</form>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /#page-wrapper -->

<?php
    } catch (Exception $e) {
        echo "Lỗi: " . $e->getMessage();
    }
}
?>

<meta charset="utf-8">
<?php
    error_reporting(E_ALL ^ E_DEPRECATED);
    require_once '../model/connect.php';
    error_reporting(2);

    $target_file =  "../" . basename($_FILES["FileImage"]["name"]);
    $uploadOk = 1;

    if (isset($_GET['idProduct'])) {
        $idProduct = $_GET['idProduct'];
    }

    // lấy name của button edit
    if (isset($_POST['editProduct'])) {
        $keywordPr = '';
        $descriptPr = '';
        $status = 0;

        // Ảnh sản phẩm
        $image = basename($_FILES["FileImage"]["name"]);
        if ($image == null || $image = '') {
            $image = $_POST['image'];
            $uploadOk = 0;
        } else {
            $check = getimagesize($_FILES["FileImage"]["tmp_name"]);
            if ($check !== false) {
                $image = basename($_FILES["FileImage"]["name"]);
                $uploadOk = 1;
            } else {
                $image = $_POST['image'];
                header("location:product-edit.php?notimage=notimage");
                exit();
                $uploadOk = 0;
            }
        }

        // Upload image
        if (file_exists($target_file)) {
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            echo "Image chưa có!";
        } else {
            if (move_uploaded_file($_FILES["FileImage"]["tmp_name"], $target_file)) {
                echo "The file " . basename($_FILES["FileImage"]["name"]) . " has been uploaded.";
            } else {
               // echo "Sorry, there was an error uploading your file.";
            }
        }

        if (isset($_POST['txtName'])) {
            $namePr = $_POST['txtName'];
        }

        if (isset($_POST['category'])) {
            $categoryPr = $_POST['category'];
        }

        if (isset($_POST['txtPrice'])) {
            $pricePr = $_POST['txtPrice'];
        }

        if (isset($_POST['txtSalePrice'])) {
            $salePricePr = $_POST['txtSalePrice'];
        } else {
            $salePricePr = 0;
        }

        if (isset($_POST['txtNumber'])) {
            $quantityPr = $_POST['txtNumber'];
        }

        if (isset($_POST['txtKeyword'])) {
            $keywordPr = $_POST['txtKeyword'];
        }

        if (isset($_POST['txtDescript'])) {
            $descriptPr = $_POST['txtDescript'];
        }

        if (isset($_POST['status'])) {
            $status = $_POST['status'];
        }

        // Truy vấn update bằng PDO
        $sql = "UPDATE products SET name = :namePr, category_id = :categoryPr, image = :image, description = :descriptPr, price = :pricePr, saleprice = :salePricePr, quantity = :quantityPr, keyword = :keywordPr, status = :status WHERE id = :idProduct";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':namePr' => $namePr,
                ':categoryPr' => $categoryPr,
                ':image' => $image,
                ':descriptPr' => $descriptPr,
                ':pricePr' => $pricePr,
                ':salePricePr' => $salePricePr,
                ':quantityPr' => $quantityPr,
                ':keywordPr' => $keywordPr,
                ':status' => $status,
                ':idProduct' => $idProduct
            ]);
?>
            <script type="text/javascript">
                window.location = 'product-edit.php?idProduct= <?php echo $idProduct; ?>&es=editsuccess';
            </script>
<?php
        } catch (Exception $e) {
?>
            <script type="text/javascript">
                window.location = 'product-edit.php?idProduct= <?php echo $idProduct; ?>&ef=editfail';
            </script>
<?php
        }
    } else {
        echo 'error';
    }
?>