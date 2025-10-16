const header = document.querySelector('.header__fixed');

window.addEventListener('scroll', () => {
    const ScrollY = window.scrollY;

    if (ScrollY > 220) {
        header.style.cssText = `
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        `
    }

    if (ScrollY < 220) {
        header.style.cssText = `
            display: none;
        `
    }
})



