

function imageHoverChange(element) {
    const imageDefault = element.querySelector('.product__card__img__product');
    const imageHover = element.querySelector('.product__card__img__product__hover');
    imageDefault.style.display = "none";
    imageHover.style.display = "block";
}

function imageDefaultChange(element) {
    const imageDefault = element.querySelector('.product__card__img__product');
    const imageHover = element.querySelector('.product__card__img__product__hover');

    imageDefault.style.display = "block";
    imageHover.style.display = "none";

}