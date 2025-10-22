const video = document.getElementById('maVideo');
  const btn = document.getElementById('muteToggle');

  btn.addEventListener('click', () => {
    if (video.muted) {
      video.muted = false;
      btn.textContent = 'Couper le son';
    } else {
      video.muted = true;
      btn.textContent = 'Activer le son';
    }
  });