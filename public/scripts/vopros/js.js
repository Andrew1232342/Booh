const vopros = document.querySelector('.vopros__item:nth-child(1)');
const uslugi = document.querySelector('.vopros__item:nth-child(2)');
const cenoobrazovanie = document.querySelector('.vopros__item:nth-child(3)');
const nalogovai = document.querySelector('.vopros__item:nth-child(4)');

const block1 = document.querySelector('.vopros__item__block1');
const block2 = document.querySelector('.vopros__item__block2');
const block3 = document.querySelector('.vopros__item__block3');
const block4 = document.querySelector('.vopros__item__block4');

vopros.addEventListener("click", () => {
    block4.style.display = 'none';
    block3.style.display = 'none';
    block2.style.display = 'none';
    block1.style.display = 'block';
})

uslugi.addEventListener("click", () => {
    block1.style.display = 'none';
    block3.style.display = 'none';
    block4.style.display = 'none';
    block2.style.display = 'block';
})

cenoobrazovanie.addEventListener("click", () => {
    block1.style.display = 'none';
    block2.style.display = 'none';
    block4.style.display = 'none';
    block3.style.display = 'block';
})

nalogovai.addEventListener("click", () => {
    block1.style.display = 'none';
    block2.style.display = 'none';
    block3.style.display = 'none';
    block4.style.display = 'block';
})