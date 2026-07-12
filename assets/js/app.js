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

  const payButton = document.querySelector('[data-payment-token]');
  if (payButton) {
    payButton.addEventListener('click', () => {
      const token = payButton.dataset.paymentToken;
      if (window.snap && typeof window.snap.pay === 'function') {
        window.snap.pay(token);
      } else {
        const chip = document.createElement('div');
        chip.className = 'chip';
        chip.style.marginTop = '12px';
        chip.style.background = 'rgba(52,168,83,0.08)';
        chip.style.color = '#166534';
        chip.style.borderColor = 'rgba(52,168,83,0.2)';
        chip.textContent = 'Mode demo: token pembayaran berhasil dibuat. Setelah kredensial Midtrans aktif, tombol ini akan melanjutkan ke gateway asli.';
        payButton.parentElement.appendChild(chip);
      }
    });
  }
});
