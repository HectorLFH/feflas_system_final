document.addEventListener('DOMContentLoaded', function () {
  const menuToggle = document.getElementById('menuToggle');
  const mainNav = document.getElementById('mainNav');
  const dropdownBtn = document.querySelector('.dropdown-btn');
  const navDropdown = document.querySelector('.nav-dropdown');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', function () {
      mainNav.classList.toggle('active');
    });
  }

  if (dropdownBtn && navDropdown) {
    dropdownBtn.addEventListener('click', function (e) {
      if (window.innerWidth <= 1100) {
        e.preventDefault();
        navDropdown.classList.toggle('open');
      }
    });
  }

  document.addEventListener('click', function (e) {
    const target = e.target;

    if (target.matches('[data-confirm]')) {
      if (!confirm(target.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    }

    if (
      window.innerWidth <= 1100 &&
      mainNav &&
      menuToggle &&
      !mainNav.contains(e.target) &&
      !menuToggle.contains(e.target)
    ) {
      mainNav.classList.remove('active');
      if (navDropdown) {
        navDropdown.classList.remove('open');
      }
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 1100) {
      mainNav.classList.remove('active');
      if (navDropdown) {
        navDropdown.classList.remove('open');
      }
    }
  });
});
