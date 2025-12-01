// public/assets/app.js
document.addEventListener('DOMContentLoaded', () => {
  // gallery lightbox
  document.querySelectorAll('.gallery-img').forEach(img => {
    img.addEventListener('click', () => {
      const src = img.dataset.src || img.src;
      let lb = document.getElementById('lightbox');
      if (!lb) {
        lb = document.createElement('div');
        lb.id = 'lightbox';
        lb.style = 'position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.6);z-index:1000;';
        lb.innerHTML = '<img style="max-width:90%;max-height:90%;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,0.4);" src="" />';
        lb.addEventListener('click', () => lb.remove());
        document.body.appendChild(lb);
      }
      lb.querySelector('img').src = src;
    });
  });
});
