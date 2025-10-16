const checkbox = document.querySelector('#inlineCheckbox11');
const checkbox1 = document.querySelector('#inlineCheckbox12');
const checkbox2 = document.querySelector('#inlineCheckbox13');
const checkbox3 = document.querySelector('#inlineCheckbox14');
const button = document.querySelector('#button1');
const button1 = document.querySelector('#button2');
const button2 = document.querySelector('#button3');
const button3 = document.querySelector('#button4');



checkbox.addEventListener('change', function() {
    if (this.checked) {
        button.disabled = !this.checked;
        button.style.cssText = `
      background-color: #0f4298;
      `;
    } else {
        button.disabled = true;
        button.style.cssText = `
      background-color: #5c5c5c;
      `;
    }
});

checkbox1.addEventListener('change', function() {
    if (this.checked) {
        button1.disabled = !this.checked;
        button1.style.cssText = `
      background-color: #0f4298;
      `;
    } else {
        button1.disabled = true;
        button1.style.cssText = `
      background-color: #5c5c5c;
      `;
    }
});

checkbox2.addEventListener('change', function() {
    if (this.checked) {
        button2.disabled = !this.checked;
        button2.style.cssText = `
      background-color: #0f4298;
      `;
    } else {
        button2.disabled = true;
        button2.style.cssText = `
      background-color: #5c5c5c;
      `;
    }
});

checkbox3.addEventListener('change', function() {
    if (this.checked) {
        button3.disabled = !this.checked;
        button3.style.cssText = `
      background-color: #0f4298;
      `;
    } else {
        button3.disabled = true;
        button3.style.cssText = `
      background-color: #5c5c5c;
      `;
    }
});

