 <?php

    include './src/views/client/include/header.php';
    ?>

 <body>
     <?php if (count($results) > 0) :
        ?>
         <h1 style="padding: 20px;">Có <?= count($results) ?> kết quả được tìm thấy cho '<?= $keyword ?>'</h1>
     <?php
        else :
        ?>
         <h1 style="padding: 20px;">Không có kết quả được tìm thấy cho '<?= $keyword ?>'</h1>

     <?php
        endif;
        ?>

     <div class="search_results">
         <div class="related-cards">


             <?php
                if (isset($results) && !empty($results)) :
                    foreach ($results as $r) :
                ?>

                     <div class="related-card related-card_fix">
                         <div class="related-card__items">
                             <?php
                                if ($r['reducedPrice'] > 0) :
                                ?> <div class="related-card__economize">
                                     <span class="related-card__economize-title">
                                         Tiết kiệm <?= number_format($r['reducedPrice']) ?>đ
                                     </span>
                                 </div>
                             <?php
                                endif;
                                ?>


                             <div class="related-card__img" onclick="window.location.href='/product-detail/<?=$r['id']?>';" class="product__slide__image">
                                 <img src="/public/uploads/<?= $r['image']; ?>" alt="<?= $r['name']; ?>" class="related-card__img-item" id="slide">

                             </div>
                             <div class="related-card__button">
                                     <button class="btn btn-quickbuy btn__quickbuy-position" onclick="window.location.href='/product-detail/<?=$r['id']?>';">
                                         + Xem chi tiết
                                     </button>
                             </div>
                         </div>
                         <div class="related-card__sub-fix">
                             <div class="related-card__sub">
                                 <div class="related-card__sub-title">
                                     <h3 class="related-card__sub-title__item">
                                         <?= $r['name'] ?>
                                     </h3>
                                 </div>
                                 <div class="related-card__sub-evaluate">
                                     <span class="related-card__sub-evaluat-item">
                                         5.0
                                     </span>
                                 </div>
                                 <div class="related-card__sub-price">
                                     <span class="related-card__sub-price__item">
                                         <?= number_format($r['priceAfterSale']) ?>
                                     </span>
                                     <span class="related-card__sub-price__delete">
                                         <?= number_format($r['price']) ?>
                                     </span>
                                 </div>
                             </div>
                             <div class="related-card__subImgs">
                                 <div class="related-card__subImg">
                                     <img src="/public/uploads/<?= $r['image']; ?>" alt="<?= $r['name']; ?>" name="img1" id="slide-img" class="related-card__subImg-item">
                                 </div>

                             </div>
                         </div>
                     </div>

             <?php
                    endforeach;
                endif;
                ?>

         </div>

     </div>
 </body>

 <?php
    include './src/views/client/include/footer.php';

    ?>