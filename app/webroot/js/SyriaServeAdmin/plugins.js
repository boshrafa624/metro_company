$(function(){
    
    $("html").niceScroll({
        cursorwidth: "10px",
        background: "rgba(255,255,255,.1)"
    });
    
    $('.carousel').carousel({
    interval: 3000
    })
    
    $('.gear-check').on('click',function(){
        $('.color-option').fadeToggle();
    });
    
    // change theme color on click
    
    $(".color-option ul li")
    .eq(0).css("background","#7881DA").end()
    .eq(1).css("background","#DA78CA").end()
    .eq(2).css("background","#EF3131");
    
    $(".color-option ul li").on("click",function(){
        $("link[href*='theme']").attr("href",$(this).attr("data-value"));
    })

    var scrollBotton = $('.scroll-top');
    
    $(window).scroll(function(){
        $(this).scrollTop() >= 700 ? scrollBotton.show() : scrollBotton.hide();
    });
    
    scrollBotton.click(function(){
        $('html, body').animate({scrollTop:0},600);
    });
    
});
    

$(window).load(function(){

        $(".loading-overlay .loader").fadeOut(1000,function(){
            
            $('body').css("overflow","auto");
            
            $(this).parent().fadeOut(1000,function(){
                $(this).remove();                
            });
        });
});


$(function(){
    $('[data-toggle="tooltip"]').tooltip();
    $('[data-toggle="modal"]').tooltip(); 
    var swiperV = new Swiper('.swiper-container-v', {
        pagination: '.swiper-pagination',
        direction: 'vertical',
        slidesPerView: 1,
        paginationClickable: true,
        spaceBetween: 5,
        parallax: true,
        mousewheelControl: true
    });
    var swiperH = new Swiper('.swiper-container-h', {
        direction: 'horizontal',
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',
        loop: true,
        autoplay: 2500,
        spaceBetween: 50
    });
    var swiperN = new Swiper('.swiper-container-n', {
        grabCursor: true,
        slidesPerView: 'auto',
        centeredSlides: true,
        spaceBetween: 40,
        loop: true,
        autoplay: 3500,
        autoplayDisableOnInteraction: false,
        effect: 'coverflow',
        coverflow: {
            rotate: 15,
            stretch: 0,
            depth: 5,
            modifier: 1,
            slideShadows : true
        }
    });
    $("#mnu-btn").click(function(){
        $("#main-nav").show(300);
        $("#mnu-btn").hide(300);
    });
    $("#close").click(function(){
        $("#main-nav").hide(300);
        $("#mnu-btn").show(300);
    });
    $("#myModal").on('hidden.bs.modal', function(e){
        $("#myVideo").get(0).pause();
    });
    $("#myModal").on('shown.bs.modal', function(e){
        $("#myVideo").get(0).play();
    });
    $("#myModal1").on('hidden.bs.modal', function(e){
        $("#myVideo1").get(0).pause();
    });
    $("#myModal1").on('shown.bs.modal', function(e){
        $("#myVideo1").get(0).play();
    });
});
