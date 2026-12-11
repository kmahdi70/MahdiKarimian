"use strict";


/* ====== Define JS Constants ====== */
const sidebarToggler = document.getElementById('docs-sidebar-toggler');
const sidebar = document.getElementById('docs-sidebar');



/* ===== Responsive Sidebar ====== */

window.onload=function() 
{ 
    responsiveSidebar(); 
};

window.onresize=function() 
{ 
    responsiveSidebar(); 
};


function responsiveSidebar() {
    let w = window.innerWidth;
	if(w >= 1200) {
	    // if larger 
	    console.log('larger');
		sidebar.classList.remove('sidebar-hidden');
		sidebar.classList.add('sidebar-visible');
		
	} else {
	    // if smaller
	    console.log('smaller');
	    sidebar.classList.remove('sidebar-visible');
		sidebar.classList.add('sidebar-hidden');
	}
};

sidebarToggler.addEventListener('click', () => {
	if (sidebar.classList.contains('sidebar-visible')) {
		console.log('visible');
		sidebar.classList.remove('sidebar-visible');
		sidebar.classList.add('sidebar-hidden');
		
	} else {
		console.log('hidden');
		sidebar.classList.remove('sidebar-hidden');
		sidebar.classList.add('sidebar-visible');
	}
});


/* ===== Smooth scrolling ====== */
/*  Note: You need to include smoothscroll.min.js (smooth scroll behavior polyfill) on the page to cover some browsers */
/* Ref: https://github.com/iamdustan/smoothscroll */

/* ارتفاع هدر ثابت؛ همان مقداری که body و sidebar با آن جا می‌گیرند */
function headerOffset() {
    var header = document.querySelector('header.fixed-top') || document.querySelector('header.header');
    return header ? header.getBoundingClientRect().height : 0;
}

/* اسکرول تا یک بخش با محاسبهٔ مجدد مقصد در هر فریم.

   دلیل: در صفحه‌های بلند (کانجی و واژه‌ها) ردیف‌ها هنگام اسکرول با chunks.js
   پایین صفحه اضافه می‌شوند و ارتفاع سند بزرگ‌تر می‌شود. اگر مقصد فقط یک‌بار
   حساب شود (scrollIntoView)، اسکرول پیش از رسیدن به بخش متوقف می‌شود و کاربر
   چند بخش بالاتر می‌ایستد. این‌جا در هر فریم موقعیت تازهٔ همان بخش خوانده
   می‌شود، پس اسکرول همیشه به خود بخش می‌رسد. */
function scrollToSection(element) {
    var root = document.scrollingElement || document.documentElement;
    var previousBehavior = root.style.scrollBehavior;
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var frames = 0;
    var maxFrames = 400;
    var passes = 0;
    var maxPasses = 12;
    /* اگر تا این زمان بخش جابه‌جا شود، دوباره تا خودش می‌رویم */
    var deadline = performance.now() + 3000;
    var interrupted = false;

    /* اسکرول خودکار با کوچک‌ترین حرکت کاربر کنار می‌رود */
    function stopOnUserInput() {
        interrupted = true;
        releaseInput();
    }

    function releaseInput() {
        window.removeEventListener('wheel', stopOnUserInput);
        window.removeEventListener('touchstart', stopOnUserInput);
        window.removeEventListener('keydown', stopOnUserInput);
    }

    window.addEventListener('wheel', stopOnUserInput, { passive: true });
    window.addEventListener('touchstart', stopOnUserInput, { passive: true });
    window.addEventListener('keydown', stopOnUserInput);

    function maxScroll() {
        return Math.max(0, root.scrollHeight - window.innerHeight);
    }

    function destination() {
        var top = element.getBoundingClientRect().top + window.pageYOffset - headerOffset();
        return Math.min(Math.max(0, top), maxScroll());
    }

    function finish() {
        root.style.scrollBehavior = previousBehavior;
        releaseInput();
    }

    function snap() {
        window.scrollTo(0, destination());
    }

    /* پرش بلند: انیمیشن نرم از میان بخش‌های بارگذاری‌تدریجی می‌گذرد و همان
       عبور باعث بزرگ شدن سند و جابه‌جا شدن مقصد می‌شود؛ پس برای مسافت
       زیاد مستقیم می‌رویم و بعد دوباره می‌سنجیم. */
    function jumpAndSettle(attempt) {
        window.setTimeout(function () {
            if (Math.abs(destination() - window.pageYOffset) > 2) {
                snap();
            }
            if (attempt < 3) {
                jumpAndSettle(attempt + 1);
            } else {
                finish();
            }
        }, 250);
    }

    var distance = Math.abs(destination() - window.pageYOffset);

    if (reduced || distance > window.innerHeight * 2) {
        root.style.scrollBehavior = 'auto';
        snap();
        jumpAndSettle(0);
        return;
    }

    /* طوری که هر scrollTo تازه با انیمیشن مرورگر قاطی نشود */
    root.style.scrollBehavior = 'auto';

    /* پس از ایستادن، دوباره مى‌سنجیم: اگر بخش در این فاصله جابه‌جا شده باشد
       (ردیف‌های تازه بالای آن اضافه شده باشند) یک دور دیگر تا خودش می‌رویم. */
    function settle() {
        window.setTimeout(function () {
            if (interrupted) {
                finish();
                return;
            }
            if (Math.abs(destination() - window.pageYOffset) > 2 &&
                passes < maxPasses && performance.now() < deadline) {
                passes++;
                frames = 0;
                window.requestAnimationFrame(step);
                return;
            }
            finish();
        }, 250);
    }

    function step() {
        var destinationNow = destination();
        var diff = destinationNow - window.pageYOffset;
        if (Math.abs(diff) <= 1 || frames >= maxFrames) {
            window.scrollTo(0, destinationNow);
            settle();
            return;
        }
        var stepSize = Math.max(1, Math.abs(diff) * 0.16);
        window.scrollTo(0, window.pageYOffset + (diff > 0 ? stepSize : -stepSize));
        frames++;
        window.requestAnimationFrame(step);
    }

    window.requestAnimationFrame(step);
}

/* همهٔ لینک‌های لنگرِ منوی کنار (نه فقط آن‌هایی که کلاس scrollto دارند) */
document.querySelectorAll('#docs-sidebar a[href^="#"]').forEach((sidebarLink) => {

	sidebarLink.addEventListener('click', (e) => {

		var target = (sidebarLink.getAttribute("href") || '').replace('#', '');
		if (!target) return;

		var section = document.getElementById(target);
		if (!section) {
			/* این صفحه چنین بخشی ندارد؛ بگذار مرورگر خودش پرش لنگر را انجام دهد */
			return;
		}

		e.preventDefault();

        scrollToSection(section);

        
        //Collapse sidebar after clicking
		if (sidebar.classList.contains('sidebar-visible') && window.innerWidth < 1200){
			
			sidebar.classList.remove('sidebar-visible');
			sidebar.classList.add('sidebar-hidden');
		} 
		
    });
	
});


/* ===== Gumshoe SrollSpy ===== */
/* Ref: https://github.com/cferdinandi/gumshoe  */
// Initialize Gumshoe
var spy = new Gumshoe('#docs-nav a[href^="#"]:not([href="#"])', {
	offset: 69, //sticky header height
});


/* ====== SimpleLightbox Plugin ======= */
/*  Ref: https://github.com/andreknieriem/simplelightbox */

var lightbox = new SimpleLightbox('.simplelightbox-gallery a', {/* options */});

/* اگر صفحه با لنگر باز شود، مرورگر پیش از ساخته‌شدن ردیف‌ها و تصویرها می‌پرد؛
   پس از load یک بار دقیق‌تر می‌رویم تا مقصد درست زیر هدر بایستد. */
window.addEventListener('load', function () {
    var id = (window.location.hash || '').replace('#', '');
    if (!id) return;
    var element = document.getElementById(id);
    if (element) {
        scrollToSection(element);
    }
});
