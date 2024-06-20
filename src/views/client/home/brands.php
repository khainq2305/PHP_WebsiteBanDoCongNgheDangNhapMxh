<main class="container" style="margin:auto">
    <div class="brand-wrapper">
        <div class="brand">
            <h3 class="brand-title">
                Các thương hiệu phân phối
            </h3>
            <div class="brand-card">
                <?php
                    foreach($data as $d):
                ?>
                <div class="brand-card__item">
                    <img src="./public/uploads/brands/<?=$d['image']?>" alt="anh brand" class="brand-card__image">
                </div>
            <?php
                endforeach;
            ?>
            </div>
        </div>
    </div>
</main>