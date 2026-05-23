$(document).ready(function(){
    var currentSlide = 0;
    var slides = $('.slide');
    slides.hide();
    slides.first().show();
    setInterval(function(){
        slides.eq(currentSlide).fadeOut();
        currentSlide = (currentSlide + 1) % slides.length;
        slides.eq(currentSlide).fadeIn();
    }, 3000);
    
    $('form').submit(function(){
        var email = $(this).find('input[type=email]').val();
        if(email && email.indexOf('@') == -1) {
            alert('Введите корректный email');
            return false;
        }
        return true;
    });
});