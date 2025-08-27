/*==================== SHOW MENU ====================*/
const showMenu = (toggleId, navId) =>{
    const toggle = document.getElementById(toggleId),
    nav = document.getElementById(navId)
    
    // Validate that variables exist
    if(toggle && nav){
        toggle.addEventListener('click', ()=>{
            // We add the show-menu class to the div tag with the nav__menu class
            nav.classList.toggle('show-menu')
        })
    }
}
showMenu('nav-toggle','nav-menu')

/*==================== REMOVE MENU MOBILE ====================*/
const navLink = document.querySelectorAll('.nav__link')

function linkAction(){
    const navMenu = document.getElementById('nav-menu')
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))

/*==================== SCROLL SECTIONS ACTIVE LINK ====================*/
const sections = document.querySelectorAll('section[id]')

function scrollActive(){
    const scrollY = window.pageYOffset

    sections.forEach(current =>{
        const sectionHeight = current.offsetHeight
        const sectionTop = current.offsetTop - 50;
        sectionId = current.getAttribute('id')

        if(scrollY > sectionTop && scrollY <= sectionTop + sectionHeight){
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.add('active-link')
        }else{
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.remove('active-link')
        }
    })
}
window.addEventListener('scroll', scrollActive)

/*==================== CHANGE BACKGROUND HEADER ====================*/ 
function scrollHeader() {
    const nav = document.getElementById('header');
    // When the scroll is greater than or equal to 200 viewport height AND the screen width is greater than a certain breakpoint (e.g., 768px), add the scroll-header class to the header tag
    if (window.scrollY >= 60 && window.innerWidth >= 768) {
      nav.classList.add('scroll-header');
    } else {
      nav.classList.remove('scroll-header');
    }
  }
  
  window.addEventListener('scroll', scrollHeader);
    
/*==================== SHOW SCROLL TOP ====================*/ 
function scrollTop(){
    const scrollTop = document.getElementById('scroll-top');
    // When the scroll is higher than 560 viewport height, add the show-scroll class to the a tag with the scroll-top class
    if(this.scrollY >= 560) scrollTop.classList.add('show-scroll'); else scrollTop.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollTop)

/*==================== DARK LIGHT THEME ====================*/ 
const themeButton = document.getElementById('theme-button')
const darkTheme = 'dark-theme'
const iconTheme = 'bx-toggle-right'

// Previously selected topic (if user selected)
const selectedTheme = localStorage.getItem('selected-theme')
const selectedIcon = localStorage.getItem('selected-icon')

// We obtain the current theme that the interface has by validating the dark-theme class
const getCurrentTheme = () => document.body.classList.contains(darkTheme) ? 'dark' : 'light'
const getCurrentIcon = () => themeButton.classList.contains(iconTheme) ? 'bx-toggle-left' : 'bx-toggle-right'

// We validate if the user previously chose a topic
if (selectedTheme) {
  // If the validation is fulfilled, we ask what the issue was to know if we activated or deactivated the dark
  document.body.classList[selectedTheme === 'dark' ? 'add' : 'remove'](darkTheme)
  themeButton.classList[selectedIcon === 'bx-toggle-left' ? 'add' : 'remove'](iconTheme)
}

// Activate / deactivate the theme manually with the button
themeButton.addEventListener('click', () => {
    // Add or remove the dark / icon theme
    document.body.classList.toggle(darkTheme)
    themeButton.classList.toggle(iconTheme)
    // We save the theme and the current icon that the user chose
    localStorage.setItem('selected-theme', getCurrentTheme())
    localStorage.setItem('selected-icon', getCurrentIcon())
})

/*==================== SCROLL REVEAL ANIMATION ====================*/
const sr = ScrollReveal({
    distance: '30px',
    duration: 1500,
    reset: true,
});

sr.reveal(`.home__data, .home__img, 
           .about__data,
           .service__data,
           .about__content,
           .footer__content`, {
    origin: 'top',
    interval: 100,
})

sr.reveal(`.share__img, .send__content`, {
    origin: 'left'
})

sr.reveal(`.share__data, .send__img`, {
    origin: 'right'
})


// START CAROUSEL PORTFOLIO JS
const wrapper = document.querySelector(".wrapper");
const carousel = document.querySelector(".carousel");
const firstCardWidth = carousel.querySelector(".card").offsetWidth;
const arrowBtns = document.querySelectorAll(".wrapper i");
const carouselChildrens = [...carousel.children];

let isDragging = false, isAutoPlay = true, startX, startScrollLeft, timeoutId;

// Get the number of cards that can fit in the carousel at once
let cardPerView = Math.round(carousel.offsetWidth / firstCardWidth);

// Insert copies of the last few cards to beginning of carousel for infinite scrolling
carouselChildrens.slice(-cardPerView).reverse().forEach(card => {
    carousel.insertAdjacentHTML("afterbegin", card.outerHTML);
});

// Insert copies of the first few cards to end of carousel for infinite scrolling
carouselChildrens.slice(0, cardPerView).forEach(card => {
    carousel.insertAdjacentHTML("beforeend", card.outerHTML);
});

// Scroll the carousel at appropriate postition to hide first few duplicate cards on Firefox
carousel.classList.add("no-transition");
carousel.scrollLeft = carousel.offsetWidth;
carousel.classList.remove("no-transition");

// Add event listeners for the arrow buttons to scroll the carousel left and right
arrowBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        carousel.scrollLeft += btn.id == "left" ? -firstCardWidth : firstCardWidth;
    });
});

const dragStart = (e) => {
    isDragging = true;
    carousel.classList.add("dragging");
    // Records the initial cursor and scroll position of the carousel
    startX = e.pageX;
    startScrollLeft = carousel.scrollLeft;
}

const dragging = (e) => {
    if(!isDragging) return; // if isDragging is false return from here
    // Updates the scroll position of the carousel based on the cursor movement
    carousel.scrollLeft = startScrollLeft - (e.pageX - startX);
}

const dragStop = () => {
    isDragging = false;
    carousel.classList.remove("dragging");
}

const infiniteScroll = () => {
    // If the carousel is at the beginning, scroll to the end
    if(carousel.scrollLeft === 0) {
        carousel.classList.add("no-transition");
        carousel.scrollLeft = carousel.scrollWidth - (2 * carousel.offsetWidth);
        carousel.classList.remove("no-transition");
    }
    // If the carousel is at the end, scroll to the beginning
    else if(Math.ceil(carousel.scrollLeft) === carousel.scrollWidth - carousel.offsetWidth) {
        carousel.classList.add("no-transition");
        carousel.scrollLeft = carousel.offsetWidth;
        carousel.classList.remove("no-transition");
    }

    // Clear existing timeout & start autoplay if mouse is not hovering over carousel
    clearTimeout(timeoutId);
    if(!wrapper.matches(":hover")) autoPlay();
}

const autoPlay = () => {
    if(window.innerWidth < 800 || !isAutoPlay) return; // Return if window is smaller than 800 or isAutoPlay is false
    // Autoplay the carousel after every 2500 ms
    timeoutId = setTimeout(() => carousel.scrollLeft += firstCardWidth, 2500);
}
autoPlay();

carousel.addEventListener("mousedown", dragStart);
carousel.addEventListener("mousemove", dragging);
document.addEventListener("mouseup", dragStop);
carousel.addEventListener("scroll", infiniteScroll);
wrapper.addEventListener("mouseenter", () => clearTimeout(timeoutId));
wrapper.addEventListener("mouseleave", autoPlay);
// END CAROUSEL PORTFOLIO JS

// START CAROUSEL GAMES JS
const wrapper2 = document.querySelector(".wrapperGames");
const carouselGames = document.querySelector(".carouselGames");
const firstCardWidth2 = carouselGames.querySelector(".cardGames").offsetWidth;
const arrowBtns2 = document.querySelectorAll(".wrapperGames i");
const carouselChildrens2 = [...carouselGames.children];

let isDragging2 = false, isAutoPlay2 = true, startX2, startScrollLeft2, timeoutId2;

// Get the number of cards that can fit in the carousel at once
let cardPerView2 = Math.round(carouselGames.offsetWidth / firstCardWidth2);

// Insert copies of the last few cards to beginning of carousel for infinite scrolling
carouselChildrens2.slice(-cardPerView2).reverse().forEach(card => {
    carouselGames.insertAdjacentHTML("afterbegin", card.outerHTML);
});

// Insert copies of the first few cards to end of carousel for infinite scrolling
carouselChildrens2.slice(0, cardPerView2).forEach(card => {
    carouselGames.insertAdjacentHTML("beforeend", card.outerHTML);
});

// Scroll the carousel at appropriate postition to hide first few duplicate cards on Firefox
carouselGames.classList.add("no-transition");
carouselGames.scrollLeft = carouselGames.offsetWidth;
carouselGames.classList.remove("no-transition");

// Add event listeners for the arrow buttons to scroll the carousel left and right
arrowBtns2.forEach(btn => {
    btn.addEventListener("click", () => {
        carouselGames.scrollLeft += btn.id == "left2" ? -firstCardWidth2 : firstCardWidth2;
    });
});

const dragStart2 = (e) => {
    isDragging2 = true;
    carouselGames.classList.add("dragging");
    // Records the initial cursor and scroll position of the carousel
    startX2 = e.pageX;
    startScrollLeft2 = carouselGames.scrollLeft;
}

const dragging2 = (e) => {
    if(!isDragging2) return; // if isDragging is false return from here
    // Updates the scroll position of the carousel based on the cursor movement
    carouselGames.scrollLeft = startScrollLeft2 - (e.pageX - startX2);
}

const dragStop2 = () => {
    isDragging2 = false;
    carouselGames.classList.remove("dragging");
}

const infiniteScroll2 = () => {
    // If the carousel is at the beginning, scroll to the end
    if(carouselGames.scrollLeft === 0) {
        carouselGames.classList.add("no-transition");
        carouselGames.scrollLeft = carouselGames.scrollWidth - (2 * carouselGames.offsetWidth);
        carouselGames.classList.remove("no-transition");
    }
    // If the carousel is at the end, scroll to the beginning
    else if(Math.ceil(carouselGames.scrollLeft) === carouselGames.scrollWidth - carouselGames.offsetWidth) {
        carouselGames.classList.add("no-transition");
        carouselGames.scrollLeft = carouselGames.offsetWidth;
        carouselGames.classList.remove("no-transition");
    }

    // Clear existing timeout & start autoplay if mouse is not hovering over carousel
    clearTimeout(timeoutId2);
    if(!wrapper2.matches(":hover")) autoPlay2();
}

const autoPlay2 = () => {
    if(window.innerWidth < 800 || !isAutoPlay2) return; // Return if window is smaller than 800 or isAutoPlay is false
    // Autoplay the carousel after every 2500 ms
    timeoutId2 = setTimeout(() => carouselGames.scrollLeft += firstCardWidth2, 2500);
}
autoPlay2();

carouselGames.addEventListener("mousedown", dragStart2);
carouselGames.addEventListener("mousemove", dragging2);
document.addEventListener("mouseup", dragStop2);
carouselGames.addEventListener("scroll", infiniteScroll2);
wrapper2.addEventListener("mouseenter", () => clearTimeout(timeoutId2));
wrapper2.addEventListener("mouseleave", autoPlay2);
// END CAROUSEL GAMES JS

// START CAROUSEL ANIMATION JS
const wrapper3 = document.querySelector(".wrapperAnimation");
const carouselAnimation = document.querySelector(".carouselAnimation");
const firstCardWidth3 = carouselAnimation.querySelector(".cardAnimation").offsetWidth;
const arrowBtns3 = document.querySelectorAll(".wrapperAnimation i");
const carouselChildrens3 = [...carouselAnimation.children];

let isDragging3 = false, isAutoPlay3 = true, startX3, startScrollLeft3, timeoutId3;

// Get the number of cards that can fit in the carousel at once
let cardPerView3 = Math.round(carouselAnimation.offsetWidth / firstCardWidth3);

// Insert copies of the last few cards to beginning of carousel for infinite scrolling
carouselChildrens3.slice(-cardPerView3).reverse().forEach(card => {
    carouselAnimation.insertAdjacentHTML("afterbegin", card.outerHTML);
});

// Insert copies of the first few cards to end of carousel for infinite scrolling
carouselChildrens3.slice(0, cardPerView3).forEach(card => {
    carouselAnimation.insertAdjacentHTML("beforeend", card.outerHTML);
});

// Scroll the carousel at appropriate postition to hide first few duplicate cards on Firefox
carouselAnimation.classList.add("no-transition");
carouselAnimation.scrollLeft = carouselAnimation.offsetWidth;
carouselAnimation.classList.remove("no-transition");

// Add event listeners for the arrow buttons to scroll the carousel left and right
arrowBtns3.forEach(btn => {
    btn.addEventListener("click", () => {
        carouselAnimation.scrollLeft += btn.id == "left3" ? -firstCardWidth3 : firstCardWidth3;
    });
});

const dragStart3 = (e) => {
    isDragging3 = true;
    carouselAnimation.classList.add("dragging");
    // Records the initial cursor and scroll position of the carousel
    startX3 = e.pageX;
    startScrollLeft3 = carouselAnimation.scrollLeft;
}

const dragging3 = (e) => {
    if(!isDragging3) return; // if isDragging is false return from here
    // Updates the scroll position of the carousel based on the cursor movement
    carouselAnimation.scrollLeft = startScrollLeft3 - (e.pageX - startX3);
}

const dragStop3 = () => {
    isDragging3 = false;
    carouselAnimation.classList.remove("dragging");
}

const infiniteScroll3 = () => {
    // If the carousel is at the beginning, scroll to the end
    if(carouselAnimation.scrollLeft === 0) {
        carouselAnimation.classList.add("no-transition");
        carouselAnimation.scrollLeft = carouselAnimation.scrollWidth - (2 * carouselAnimation.offsetWidth);
        carouselAnimation.classList.remove("no-transition");
    }
    // If the carousel is at the end, scroll to the beginning
    else if(Math.ceil(carouselAnimation.scrollLeft) === carouselAnimation.scrollWidth - carouselAnimation.offsetWidth) {
        carouselAnimation.classList.add("no-transition");
        carouselAnimation.scrollLeft = carouselAnimation.offsetWidth;
        carouselAnimation.classList.remove("no-transition");
    }

    // Clear existing timeout & start autoplay if mouse is not hovering over carousel
    clearTimeout(timeoutId3);
    if(!wrapper3.matches(":hover")) autoPlay3();
}

const autoPlay3 = () => {
    if(window.innerWidth < 800 || !isAutoPlay3) return; // Return if window is smaller than 800 or isAutoPlay is false
    // Autoplay the carousel after every 2500 ms
    timeoutId3 = setTimeout(() => carouselAnimation.scrollLeft += firstCardWidth3, 2500);
}
autoPlay2();

carouselAnimation.addEventListener("mousedown", dragStart3);
carouselAnimation.addEventListener("mousemove", dragging3);
document.addEventListener("mouseup", dragStop3);
carouselAnimation.addEventListener("scroll", infiniteScroll3);
wrapper3.addEventListener("mouseenter", () => clearTimeout(timeoutId3));
wrapper3.addEventListener("mouseleave", autoPlay3);
// END CAROUSEL ANIMATION JS