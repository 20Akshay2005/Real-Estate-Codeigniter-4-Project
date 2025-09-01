$('#comment').owlCarousel({
    loop:true,
    margin:10,
    nav:false,
    dots:false,
    autoplay:true,
    autoplayTimeout:1500,
    autoplayHoverPause:false,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:3
        }
    }
})
// property-slide
$('#prop-slide').owlCarousel({
    loop:true,
    margin:30,
    nav:false,
    dots:false,
    autoplay:true,
    autoplayTimeout:2500,
    autoplayHoverPause:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:3
        }
    }
})

// developer marquee
$(document).ready(function() {
    var marqueeContent = $('.marquee-content');
    var items = marqueeContent.children().clone();
    marqueeContent.append(items); // Append the cloned items
});

// counter
document.addEventListener("DOMContentLoaded", function() {
        const counters = document.querySelectorAll('.icon-info');
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText.replace('+', '');

                const increment = target / 200;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment) + '+';
                    setTimeout(updateCount, 10);
                } else {
                    counter.innerText = target + '+';
                }
            };
            updateCount();
        });
    });



    Fancybox.bind("[data-fancybox]", {
        // Your custom options
    });


   new WOW().init();





   
