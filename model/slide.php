<?php
    require_once('connect.php');
    error_reporting(2);
?>
<content>
    <div class="container">
        <div class="col-sm-12 col-md-12 wow zoomIn">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#myCarousel" data-slide-to="1"></li>
                    <li data-target="#myCarousel" data-slide-to="2"></li>
                    <li data-target="#myCarousel" data-slide-to="3"></li>
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <?php
                    try {
                        $sql = "SELECT image FROM slides WHERE status=1";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        
                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (count($result) > 0) {
                            $i = 0;
                            foreach ($result as $kq) {
                                $i++;
                                $image_path = $kq['image'];
                                
                                if (strpos($image_path, 'images/') === 0) {
                                    $filename = basename($image_path);
                                    $image_path = "../" . $image_path;
                                }
                    ?>
                    <div class="item <?php echo ($i === 1) ? 'active' : ''; ?>" id="a<?php echo $i; ?>">
                        <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Slideshow <?php echo $i; ?>"style="width:100%; height: 400px; object-fit: cover;">
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No slides found</p>";
                        }
                    } catch(PDOException $e) {
                        echo "<p>Error loading slides: " . $e->getMessage() . "</p>";
                    }
                    ?>
                </div>

                <!-- Left and right controls -->
                <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    <!-- <span class="fa fa-chevron-left"></span> -->
                    <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    <!-- <span class="fa fa-chevron-right"></span> -->
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div><!-- /col -->
    </div><!-- /row -->

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    // Fix hiển thị slideshow
    var carousel = document.getElementById('myCarousel');
    if (carousel) {
        // Kích hoạt carousel
        $('#myCarousel').carousel();
        
        // Đảm bảo ảnh có chiều cao
        var images = document.querySelectorAll('#myCarousel img');
        images.forEach(function(img) {
            img.style.height = '500px';
            img.style.objectFit = 'cover';
        });
    }
});
</script>

    </div><!-- /container -->
<style>
/* FIX HIỂN THỊ SLIDESHOW */
.carousel-inner {
    height: 500px !important; /* Chiều cao cố định */
}

.carousel-inner .item {
    height: 100% !important;
    position: relative;
}

.carousel-inner .item img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover; /* Quan trọng: giữ tỷ lệ ảnh */
}
</style>
</content>