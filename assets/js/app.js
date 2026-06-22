document.addEventListener('DOMContentLoaded', () => {
  const year = new Date().getFullYear();
  const footer = document.querySelector('.site-footer');
  if (footer) {
    const note = document.createElement('p');
    note.textContent = `© ${year} LaundryPro. Semua hak dilindungi.`;
    note.style.marginTop = '12px';
    note.style.color = 'rgba(255,255,255,0.7)';
    footer.appendChild(note);
  }

  document.querySelectorAll('.tracker-step').forEach((item, index) => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.tracker-step').forEach((step, i) => {
        step.classList.toggle('active', i === index);
      });
    });
  });
});
