<main class="container" style="margin:auto">
    <div class="brand-wrapper">
        <div class="brand">
            <h3 class="brand-title">
                Các thương hiệu phân phối
            </h3>
            <div class="brand-card">
                <?php
                if(isset($brands)):
                     $d = $brands->fetch_all(MYSQLI_ASSOC);
                    for($i = 0; $i<$brands->num_rows; $i++):
                ?>
                <div class="brand-card__item">
                    <a href="?url=products-brand&id=<?=$d[$i]['id']?>"><img src="./public/uploads/brands/<?=$d[$i]['image']?>" alt="anh brand" class="brand-card__image"></a>
                </div>
            <?php
                if($i >= 20):
                    break;
                endif;
                endfor;
            endif;
            ?>
            </div>
        </div>
    </div>
</main>