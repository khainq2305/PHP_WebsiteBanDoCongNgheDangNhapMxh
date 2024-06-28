<?php
include "./src/views/client/include/header.php";
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<section class="account">
    <div class="container-fluid">
        <div class="row g-0">
            <?php
            include './src/views/client/profile/account-sidebar.php';
            ?>
            <div class="col-lg-9">
                <div class="order-info">
                    <div class="order-info-add">
                        <div class="order-info-add-title">
                            <p>Đơn Hàng</p>
                        </div>
                        <div class="container-fluid">
                            <ul class="nav nav-tabs fs">
                                <li class="active fw-bold "><a data-toggle="tab" href="#in-progess">ĐANG XỬ LÍ</a></li>
                                <li class="fw-bold"><a data-toggle="tab" href="#complete">ĐÃ HOÀN TẤT</a></li>
                            </ul>

                            <div class="tab-content">
                                <div class="list-order-page">
                                    <div class="items-orders-list">
                                        <div class="wrap-head-order">
                                            <div class="code-order-list">
                                                <h4 class="col-6"><a href="./order-detail.php"
                                                        aria-label="Đơn hàng ECO672454N01"
                                                        title="Đơn hàng ECO672454N01">Đơn hàng
                                                        <b>ECO672454N01</b></a></h4>
                                                <div class="status-order col-6"><span>ĐÃ HUỶ</span><img
                                                        src="https://file.hstatic.net/1000284478/file/chevron-right_570ce8b9119e4acf84d88cb705b42a64.svg"
                                                        alt="icon"></div>
                                            </div>
                                            <div class="title-prod-orders">Rubik MSO Limited (Hàng tặng không
                                                bán)</div>
                                        </div>
                                        <div class="content-order">
                                            <div class="items-prod-in-orders">
                                                <div class="media-prod"><img
                                                        src="https://product.hstatic.net/1000284478/product/rubik_6828613575ec41109e554a15797295d9.jpg"
                                                        alt="Rubik MSO Limited (Hàng tặng không bán)"></div>
                                                <div class="info-prod">
                                                    <div class="vendor-prod">Khác</div>
                                                    <div class="title-prod">Rubik MSO Limited (Hàng tặng không
                                                        bán)</div>
                                                    <div class="wrap-price-quantity">
                                                        <div class="price-prod "><span>0₫</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-order-page">
                                    <div class="items-orders-list">
                                        <div class="wrap-head-order">
                                            <div class="code-order-list">
                                                <h4 class="col-6"><a href="./order-detail.php"
                                                        aria-label="Đơn hàng ECO672454N01"
                                                        title="Đơn hàng ECO672454N01">Đơn hàng
                                                        <b>ECO672454N01</b></a></h4>
                                                <div class="status-order col-6"><span>ĐÃ HUỶ</span><img
                                                        src="https://file.hstatic.net/1000284478/file/chevron-right_570ce8b9119e4acf84d88cb705b42a64.svg"
                                                        alt="icon"></div>
                                            </div>
                                            <div class="title-prod-orders">Rubik MSO Limited (Hàng tặng không
                                                bán)</div>
                                        </div>
                                        <div class="content-order">
                                            <div class="items-prod-in-orders">
                                                <div class="media-prod"><img
                                                        src="https://product.hstatic.net/1000284478/product/rubik_6828613575ec41109e554a15797295d9.jpg"
                                                        alt="Rubik MSO Limited (Hàng tặng không bán)"></div>
                                                <div class="info-prod">
                                                    <div class="vendor-prod">Khác</div>
                                                    <div class="title-prod">Rubik MSO Limited (Hàng tặng không
                                                        bán)</div>
                                                    <div class="wrap-price-quantity">
                                                        <div class="price-prod "><span>0₫</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="in-progess" class="tab-pane fade in active">
                                    <div class="order-info-add-modal">
                                        <div class="order-info-add-modal-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                            </svg>


                                        </div>
                                        <div class="order-info-add-modal-show">
                                            <span>Không có đơn hàng nào!</span>
                                            <p>Hãy mua sắm ngay lúc này để tận hưởng các ưu đãi hấp dẫn chỉ dành riêng
                                                cho bạn.</p>
                                            <button type="button">
                                                <a href="../home/index.php">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 4.5v15m7.5-7.5h-15" />
                                                    </svg>
                                                    DẠO MỘT VÒNG XEM NÀO
                                                </a>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div id="complete" class="tab-pane fade">
                                    <div class="order-info-add-modal-2">
                                        <div class="order-info-add-modal-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                            </svg>



                                        </div>
                                        <div class="order-info-add-modal-show">
                                            <span>Không có đơn hàng nào!</span>
                                            <p>Hãy mua sắm ngay lúc này để tận hưởng các ưu đãi hấp dẫn chỉ dành riêng
                                                cho bạn.</p>
                                            <button type="button">
                                                <a href="../home/index.php">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 4.5v15m7.5-7.5h-15" />
                                                    </svg>
                                                    DẠO MỘT VÒNG XEM NÀO
                                                </a>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="tab-content">
                                        <div class="list-order-page">
                                            <div class="items-orders-list">
                                                <div class="wrap-head-order">
                                                    <div class="code-order-list">
                                                        <h4 class="col-6"><a href="./order-detail.php"
                                                                aria-label="Đơn hàng ECO672454N01"
                                                                title="Đơn hàng ECO672454N01">Đơn hàng
                                                                <b>ECO672454N01</b></a></h4>
                                                        <div class="status-order col-6"><span>ĐÃ HUỶ</span><img
                                                                src="https://file.hstatic.net/1000284478/file/chevron-right_570ce8b9119e4acf84d88cb705b42a64.svg"
                                                                alt="icon"></div>
                                                    </div>
                                                    <div class="title-prod-orders">Rubik MSO Limited (Hàng tặng không
                                                        bán)</div>
                                                </div>
                                                <div class="content-order">
                                                    <div class="items-prod-in-orders">
                                                        <div class="media-prod"><img
                                                                src="https://product.hstatic.net/1000284478/product/rubik_6828613575ec41109e554a15797295d9.jpg"
                                                                alt="Rubik MSO Limited (Hàng tặng không bán)"></div>
                                                        <div class="info-prod">
                                                            <div class="vendor-prod">Khác</div>
                                                            <div class="title-prod">Rubik MSO Limited (Hàng tặng không
                                                                bán)</div>
                                                            <div class="wrap-price-quantity">
                                                                <div class="price-prod "><span>0₫</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-order-page">
                                            <div class="items-orders-list">
                                                <div class="wrap-head-order">
                                                    <div class="code-order-list">
                                                        <h4 class="col-6"><a href="./order-detail.php"
                                                                aria-label="Đơn hàng ECO672454N01"
                                                                title="Đơn hàng ECO672454N01">Đơn hàng
                                                                <b>ECO672454N01</b></a></h4>
                                                        <div class="status-order col-6"><span>ĐÃ HUỶ</span><img
                                                                src="https://file.hstatic.net/1000284478/file/chevron-right_570ce8b9119e4acf84d88cb705b42a64.svg"
                                                                alt="icon"></div>
                                                    </div>
                                                    <div class="title-prod-orders">Rubik MSO Limited (Hàng tặng không
                                                        bán)</div>
                                                </div>
                                                <div class="content-order">
                                                    <div class="items-prod-in-orders">
                                                        <div class="media-prod"><img
                                                                src="https://product.hstatic.net/1000284478/product/rubik_6828613575ec41109e554a15797295d9.jpg"
                                                                alt="Rubik MSO Limited (Hàng tặng không bán)"></div>
                                                        <div class="info-prod">
                                                            <div class="vendor-prod">Khác</div>
                                                            <div class="title-prod">Rubik MSO Limited (Hàng tặng không
                                                                bán)</div>
                                                            <div class="wrap-price-quantity">
                                                                <div class="price-prod "><span>0₫</span></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="paginate-list-order d-none"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
</section>
<script src="../../../../public/assets/js/order-tab.js"></script>
<?php
include "./src/views/client/include/footer.php";
?>