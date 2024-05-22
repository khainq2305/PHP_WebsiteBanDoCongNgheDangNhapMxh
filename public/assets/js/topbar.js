document.addEventListener("DOMContentLoaded", function() {
    var marqueeContent = document.querySelector('.marquee-content');
    var marqueeList = document.getElementById('marquee-list');
    var clone = marqueeList.cloneNode(true);
    clone.id = 'marquee-list-clone';
    marqueeContent.appendChild(clone);
});