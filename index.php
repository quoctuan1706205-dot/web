<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>nvc</title>

        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />

        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">
  
        <nav class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top">Dịch vụ vận chuyển nhanh 24h</a>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item mx-0 mx-lg-1">
                            <a class="nav-link py-3 px-0 px-lg-3 rounded" href="#portfolio">Dịch vụ</a>
                        </li>

                        <li class="nav-item mx-0 mx-lg-1">
                            <a class="nav-link py-3 px-0 px-lg-3 rounded" href="#about">Về chúng tôi</a>
                        </li>

                        <li class="nav-item mx-0 mx-lg-1">
                            <a class="nav-link py-3 px-0 px-lg-3 rounded" href="#contact">Liên hệ</a>
                        </li>

                        <?php if (isset($_SESSION["user_id"])) { ?>
                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded" href="dashboard.php">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded" href="shipments/list.php">
                                    Đơn hàng
                                </a>
                            </li>

                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded" href="auth/logout.php">
                                    Đăng xuất
                                </a>
                            </li>
                        <?php } else { ?>
                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded" href="auth/login.php">
                                    Đăng nhập
                                </a>
                            </li>

                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded" href="auth/register.php">
                                    Đăng ký
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="masthead bg-primary text-white text-center">
            <div class="container d-flex align-items-center flex-column">

                <img class="masthead-avatar mb-5" src="assets/img/avataaars.svg" alt="..." />

                <h1 class="masthead-heading text-uppercase mb-0">Dịch vụ vận chuyển nhanh 24h</h1>

                <div class="divider-custom divider-light">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>

                <p class="masthead-subheading font-weight-light mb-0">Tốc độ tạo nên niềm tin</p>
                <div class="mt-4">
                    <?php if (isset($_SESSION["user_id"])) { ?>
                        <a href="shipments/create.php" class="btn btn-light btn-xl">
                            Tạo đơn hàng ngay
                        </a>
                    <?php } else { ?>
                        <a href="auth/login.php" class="btn btn-light btn-xl">
                            Đăng nhập để tạo đơn
                        </a>
                    <?php } ?>
                </div>
            </div>
        </header>
        <!-- Section-->
        <section class="page-section portfolio" id="portfolio">
            <div class="container">
                <!-- Portfolio Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Các dịch vụ của chúng tôi</h2>
                <!-- Icon Divider-->
                <div class="divider-custom">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- Portfolio Grid Items-->
                <div class="row justify-content-center">
                    <!-- Portfolio Item 1-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal1">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/cabin.png" alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 2-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal2">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/cake.png" alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 3-->
                    <div class="col-md-6 col-lg-4 mb-5">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal3">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/circus.png" alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 4-->
                    <div class="col-md-6 col-lg-4 mb-5 mb-lg-0">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal4">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/game.png" alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 5-->
                    <div class="col-md-6 col-lg-4 mb-5 mb-md-0">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal5">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/safe.png" alt="..." />
                        </div>
                    </div>
                    <!-- Portfolio Item 6-->
                    <div class="col-md-6 col-lg-4">
                        <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal6">
                            <div class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                                <div class="portfolio-item-caption-content text-center text-white"><i class="fas fa-plus fa-3x"></i></div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio/submarine.png" alt="..." />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section-->
        <section class="page-section bg-primary text-white mb-0" id="about">
            <div class="container">
                <!-- About Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase text-white">Về chúng tôi</h2>
                <!-- Icon Divider-->
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- About Section Content-->
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <p class="lead">"Được thành lập với sứ mệnh xóa bỏ mọi khoảng cách địa lý, <strong>Dịch vụ vận chuyển của chúng tôi</strong> tự hào là đối tác vận chuyển tin cậy của hơn 10,000 khách hàng và doanh nghiệp. Với đội ngũ shipper tận tâm, hệ thống quản lý logistics ứng dụng công nghệ AI hiện đại, chúng tôi cam kết mang đến những giải pháp giao hàng Nhanh Chóng – An Toàn – Tiết Kiệm nhất. Hàng hóa của bạn là trách nhiệm của chúng tôi."</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Contact Section-->
        <section class="page-section" id="contact">
            <div class="container">
                <!-- Contact Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Liên hệ</h2>
                <!-- Icon Divider-->
                <div class="divider-custom">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>

                <!-- Contact Section Form-->
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <form id="contactForm" data-sb-form-api-token="API_TOKEN">
                            <!-- Name input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="name" type="text" placeholder="Enter your name..." data-sb-validations="required" />
                                <label for="name">Họ và tên</label>
                                <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                            </div>
                            <!-- Email address input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="email" type="email" placeholder="name@example.com" data-sb-validations="required,email" />
                                <label for="email">Email</label>
                                <div class="invalid-feedback" data-sb-feedback="email:required">An email is required.</div>
                                <div class="invalid-feedback" data-sb-feedback="email:email">Email is not valid.</div>
                            </div>
                            <!-- Phone number input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890" data-sb-validations="required" />
                                <label for="phone">Số điện thoại</label>
                                <div class="invalid-feedback" data-sb-feedback="phone:required">A phone number is required.</div>
                            </div>
                            <!-- Message input-->
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="message" type="text" placeholder="Enter your message here..." style="height: 10rem" data-sb-validations="required"></textarea>
                                <label for="message">Tin nhắn</label>
                                <div class="invalid-feedback" data-sb-feedback="message:required">A message is required.</div>
                            </div>
                            <div class="d-none" id="submitSuccessMessage">
                                <div class="text-center mb-3">
                                    <div class="fw-bolder">Gửi tin nhắn thành công!</div>
                                </div>
                            </div> 
                            <div class="d-none" id="submitErrorMessage"><div class="text-center text-danger mb-3">Error sending message!</div></div>
                            <!-- Submit Button-->
                            <button class="btn btn-primary btn-xl disabled" id="submitButton" type="submit">Gửi</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="footer text-center">
            <div class="container">
                <div class="row">
                    <!-- Footer Location-->
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <h4 class="text-uppercase mb-4">Địa chỉ</h4>
                        <p class="lead mb-0">
                            Học viện công nghệ bưu chính viễn thông
                            <br />
                            Hà Nội
                        </p>
                    </div>
                    <!-- Footer Social Icons-->
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <h4 class="text-uppercase mb-4">Mạng xã hội</h4>
                        <a class="btn btn-outline-light btn-social mx-1" href="#!"><i class="fab fa-fw fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social mx-1" href="#!"><i class="fab fa-fw fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social mx-1" href="#!"><i class="fab fa-fw fa-linkedin-in"></i></a>
                        <a class="btn btn-outline-light btn-social mx-1" href="#!"><i class="fab fa-fw fa-dribbble"></i></a>
                    </div>
                    <!-- Footer About Text-->
                    <div class="col-lg-4">
                        <h4 class="text-uppercase mb-4">về dịch vụ</h4>
                        <p class="lead mb-0">
                            Tốc độ tạo nên niềm tin
                            .
                        </p>
                    </div>
                </div>
            </div>
        </footer>
                        <!-- Google Map -->
<section class="page-section bg-light">
    <div class="container">
        <h2 class="text-center text-uppercase text-secondary mb-4">Bản đồ</h2>

        <div class="ratio ratio-16x9 rounded shadow">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3725.292276418128!2d105.78484157596884!3d20.98091798941862!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135accdd8a1ad71%3A0xa2f9b16036648187!2zSOG7jWMgdmnhu4duIEPDtG5nIG5naOG7hyBCxrB1IGNow61uaCB2aeG7hW4gdGjDtG5n!5e0!3m2!1svi!2s!4v1776918525206!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>
        <!-- Copyright Section-->
        <div class="copyright py-4 text-center text-white">
            <div class="container"><small>Bản quyền &copy; Minh Thắng 2026. </small></div>
        </div>
        <!--Modals-->
<div class="portfolio-modal modal fade" id="portfolioModal1" tabindex="-1" aria-labelledby="portfolioModal1" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Giao hàng nội thành hỏa tốc (Siêu tốc 2H)</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/cabin.png" alt="..." />
                                    <p class="mb-4 text-start">Dịch vụ dành riêng cho những đơn hàng cần sự ưu tiên tuyệt đối về thời gian trong khu vực nội thành.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Giấy tờ, tài liệu quan trọng, thực phẩm tươi sống, hoặc hàng hóa cần gấp trong ngày.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Nhân viên bưu tá sẽ đến lấy hàng tận nơi và giao trực tiếp đến tay người nhận chỉ trong vòng 1 đến 2 tiếng.<br>
                                    <strong>✔️ Cam kết:</strong> Đúng giờ, an toàn, hỗ trợ thay đổi địa chỉ giao hàng linh hoạt trong bán kính cho phép.</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-modal modal fade" id="portfolioModal2" tabindex="-1" aria-labelledby="portfolioModal2" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Chuyển phát nhanh toàn quốc (63 Tỉnh thành)</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/cake.png" alt="..." />
                                    <p class="mb-4 text-start">Giải pháp giao thương kết nối mọi miền đất nước bằng hệ thống đường bộ và đường hàng không.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Các shop kinh doanh online, doanh nghiệp phân phối hàng hóa đến các đại lý trên 63 tỉnh thành.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Cung cấp nhiều gói tốc độ (Giao qua ngày, Giao tiêu chuẩn 2-3 ngày, Giao tiết kiệm). Lấy hàng tận nhà và giao hàng tận cửa.<br>
                                    <strong>✔️ Cam kết:</strong> Hệ thống tra cứu đơn hàng (Tracking) theo thời gian thực. Đền bù 100% giá trị nếu xảy ra mất mát, hư hỏng (khi có khai giá).</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-modal modal fade" id="portfolioModal3" tabindex="-1" aria-labelledby="portfolioModal3" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Vận chuyển hàng hóa quốc tế</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/circus.png" alt="..." />
                                    <p class="mb-4 text-start">Đưa sản phẩm của bạn vươn tầm toàn cầu với mạng lưới đối tác logistics ở hơn 200 quốc gia và vùng lãnh thổ.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Cá nhân gửi quà tặng cho người thân ở nước ngoài, doanh nghiệp xuất nhập khẩu.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Hỗ trợ từ A-Z các thủ tục hải quan, thông quan phức tạp. Vận chuyển qua đường hàng không (Air) hoặc đường biển (Sea) tùy theo khối lượng hàng.<br>
                                    <strong>✔️ Cam kết:</strong> Lộ trình minh bạch, chi phí tối ưu, không phát sinh phụ phí ẩn.</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-modal modal fade" id="portfolioModal4" tabindex="-1" aria-labelledby="portfolioModal4" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Dịch vụ Giao hàng thu tiền hộ (Ship COD)</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/game.png" alt="..." />
                                    <p class="mb-4 text-start">Giải pháp đồng hành cùng các nền tảng thương mại điện tử và người bán hàng trực tuyến.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Các cửa hàng, cá nhân bán hàng trên Facebook, TikTok, Shopee, website riêng.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Chúng tôi thay mặt người bán giao hàng và thu đúng số tiền từ người mua. Hỗ trợ mang một phần hàng đi để khách thử (đối với thời trang).<br>
                                    <strong>✔️ Cam kết:</strong> Thời gian hoàn tiền COD siêu nhanh (đối soát và chuyển khoản mỗi ngày), báo cáo dòng tiền chi tiết trên hệ thống quản lý.</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-modal modal fade" id="portfolioModal5" tabindex="-1" aria-labelledby="portfolioModal5" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Vận chuyển hàng cồng kềnh, siêu trường</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/safe.png" alt="..." />
                                    <p class="mb-4 text-start">Dịch vụ vận tải chuyên biệt dành cho những kiện hàng có kích thước và trọng lượng vượt mức thông thường.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Các xưởng sản xuất, cửa hàng nội thất, công trình xây dựng, showroom xe máy/ô tô.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Cung cấp đội xe tải đa dạng tải trọng (từ 1.5 tấn đến container 40 feet). Có dịch vụ đóng thùng gỗ, bọc màng co cẩn thận trước khi vận chuyển.<br>
                                    <strong>✔️ Cam kết:</strong> Có đội ngũ bốc xếp chuyên nghiệp, trang thiết bị nâng hạ hiện đại, đảm bảo hàng hóa nguyên vẹn 100%.</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-modal modal fade" id="portfolioModal6" tabindex="-1" aria-labelledby="portfolioModal6" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header border-0"><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body text-center pb-5">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <h2 class="portfolio-modal-title text-secondary text-uppercase mb-0" style="line-height: 1.5;">Dịch vụ Lưu kho và Xử lý đơn hàng (Fulfillment)</h2>
                                    <div class="divider-custom">
                                        <div class="divider-custom-line"></div>
                                        <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                                        <div class="divider-custom-line"></div>
                                    </div>
                                    <img class="img-fluid rounded mb-5" src="assets/img/portfolio/submarine.png" alt="..." />
                                    <p class="mb-4 text-start">Giải pháp toàn diện giúp doanh nghiệp tối ưu hóa chuỗi cung ứng mà không cần phải đầu tư mặt bằng kho bãi.<br><br>
                                    <strong>✔️ Đối tượng phù hợp:</strong> Doanh nghiệp vừa và nhỏ, người bán hàng TMĐT có số lượng đơn lớn.<br>
                                    <strong>✔️ Chi tiết dịch vụ:</strong> Chúng tôi nhận hàng từ nhà cung cấp của bạn, lưu trữ an toàn tại kho. Khi phát sinh đơn hàng, nhân viên sẽ tự động nhặt hàng, đóng gói, in mã vận đơn và tiến hành giao luôn.<br>
                                    <strong>✔️ Cam kết:</strong> Kiểm soát hàng tồn kho chính xác bằng phần mềm. Kho bãi đạt chuẩn (có camera an ninh 24/7, hệ thống PCCC, kho mát nếu cần).</p>
                                    <?php if (isset($_SESSION["user_id"])) { ?>
                                        <a href="shipments/create.php" class="btn btn-success">
                                            Tạo đơn với dịch vụ này
                                        </a>
                                    <?php } else { ?>
                                        <a href="auth/login.php" class="btn btn-success">
                                            Đăng nhập để tạo đơn
                                        </a>
                                    <?php } ?>
                                    <button class="btn btn-primary" data-bs-dismiss="modal">
                                        <i class="fas fa-xmark fa-fw"></i>
                                        Đóng
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/69e9a4412016bf1c3d6f5d3f/1jmsaj90q';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
    

    
</html>
