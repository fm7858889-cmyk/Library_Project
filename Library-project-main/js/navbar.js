document.addEventListener('DOMContentLoaded', () => {
  const navLinks = document.querySelectorAll('.nav-links a');
  
  function updateActiveLink() {
    const currentPath = window.location.pathname.split('/').pop() || 'dashboard.php';
    const currentHash = window.location.hash;
    
    navLinks.forEach(link => link.classList.remove('active'));

    let activeSet = false;
    navLinks.forEach(link => {
      const href = link.getAttribute('href');
      // If the link perfectly matches current path + hash
      if (href === currentPath + currentHash) {
        link.classList.add('active');
        activeSet = true;
      }
    });

    if (!activeSet) {
      navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (currentPath === 'dashboard.php' && !currentHash && href === 'dashboard.php') {
          link.classList.add('active');
        } else if (currentPath === 'about.php' && href === 'about.php') {
          link.classList.add('active');
        }
      });
    }
  }

  // Initial update
  updateActiveLink();

  // Listen for hash changes (when navigating on the same page)
  window.addEventListener('hashchange', () => {
    updateActiveLink();
  });

  // Listen for clicks to update immediately for a smoother experience
  navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      navLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');
    });
  });
});
