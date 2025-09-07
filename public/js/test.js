const ulInput = document.querySelector('input');
// console.log(ul)
ulInput.addEventListener('click', function(){
    const ul = document.querySelector('ul');
    const muncul = ul.classList.toggle('slide');
    if(muncul){
        // ul.classList.add('slide');
        ul.style.marginRight = '0px';
        ul.style.transition = "1s";
    }else{
        // ul.classList.remove('slide');
        ul.style.marginRight = '0px';
    }
})


let currentIndex = 0;
const slides = document.querySelector('.slider');
const dots = document.querySelectorAll('.dot');
const totalSlides = dots.length;

function showSlide(index) {
    slides.style.transform = 'translateX(' + (-index * 100) + '%)';
    dots.forEach(dot => dot.classList.remove('active'));
    dots[index].classList.add('active');
    currentIndex = index;
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
}

function currentSlide(index) {
    showSlide(index);
}

setInterval(nextSlide, 5000);

