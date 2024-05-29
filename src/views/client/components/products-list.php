<?php
include './../include/header.php'
?>

<div class="container" style="margin: auto;">
    <div class="filter__products">
        <div class="filter__products__byStock">
            <span>Còn hàng</span>
            <label class="switch">
                <input type="checkbox">
                <span class="slider-btn"></span>
            </label>
        </div>
        <div class="filter__products__byDetail">
            <div class="filter__products__byDetail__brand">
                <span>Thương hiệu</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
            <div class="filter__products__byDetail__category">
                <span>Loại sản phẩm</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
            <div class="filter__products__byDetail__price">
                <span>Giá</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="filter__products__orderBy">
            <span>Sắp xếp</span>
            <button class="chervon-down-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="product__card">
                <figure class="product__card__img" onmouseover="imageHoverChange(this);"
                    onmouseleave="imageDefaultChange(this)">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478256373.jpg?v=1716367472&width=1200"
                        alt="" class="product__card__img__product fade-animation">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/files/pre-order-chu-t-khong-day-sieu-nh-vancer-groove-di-kem-dongle-lcd-4khz-polling-rate-40842478354677.jpg?v=1716367462&width=1200"
                        alt="" class="product__card__img__product__hover" style="display: none;">
                </figure>
                <div class="product__card__quickbuy">
                    <button class="btn btn-quickbuy btn__quickbuy-position">+ Thêm nhanh</button>
                </div>
                <div class="product__card__info">
                    <span class="product__card__info__title">Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD
                        4KHz Polling Rate</span>
                    <span class="product__card__info__price">
                        3.190.000₫
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>
<script src="./../../../../public/assets/js/products-list.js"></script>