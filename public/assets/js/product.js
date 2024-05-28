const carousel = document.querySelectorAll('.product__carousel-wrapper__slide')
const ids = document.querySelectorAll('.product_id')
let slideIndex = 0

function currentSlide(index) {
    slideIndex = index
    slideShow(slideIndex)
    resetTimer()
}

function slideShow(index) {
    let i
    for (i = 0; i < carousel.length; i++) {
        carousel[i].style.display = 'none'
    }
    for (i = 0; i < ids.length; i++) {
        ids[i].classList.remove('active')
    }
    if (index > carousel.length) {
        slideIndex = 1
    }
    if (index < 1) {
        slideIndex = carousel.length
    }
    carousel[slideIndex - 1].style.display = 'block'
    ids[slideIndex - 1].classList.add('active')
}
