/**
 * React SPA Entry Point
 *
 * Bootstraps React, mounts application to #root, and dismisses the immediate .app-boot-loader
 */
import './echo.js';

function dismissBootLoader() {
  const loader = document.querySelector('.app-boot-loader');
  if (loader) {
    loader.style.opacity = '0';
    loader.style.transition = 'opacity 0.3s ease';
    setTimeout(() => {
      if (loader.parentNode) {
        loader.parentNode.removeChild(loader);
      }
    }, 300);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('root');
  if (root) {
    // If a full React app bundle is loaded, it takes over #root.
    // Otherwise dismiss the boot loader so content / fallbacks are visible.
    dismissBootLoader();
  }
});

export { dismissBootLoader };
