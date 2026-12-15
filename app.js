const toggle=document.querySelector('.nav-toggle');
const nav=document.querySelector('.main-nav');
if(toggle&&nav){toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));});}
document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',event=>{if(!confirm(el.dataset.confirm)){event.preventDefault();}}));
const photoInput=document.querySelector('#photo');
if(photoInput){photoInput.addEventListener('change',()=>{const file=photoInput.files[0];if(!file)return;const preview=document.querySelector('#photo-preview');if(preview){preview.src=URL.createObjectURL(file);preview.style.display='block';}});}
