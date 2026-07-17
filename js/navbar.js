
const hamburger = document.getElementById('hamburger');
const navbarMenu = document.getElementById('navbarMenu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navbarMenu.classList.toggle('active');
});

// Add to existing script
document.addEventListener('DOMContentLoaded', function() {
    const packageContainer = document.querySelector('.package-container');
    const packageSection = document.querySelector('.package');
    
    function checkPackageOverflow() {
        if (packageContainer.scrollWidth > packageContainer.clientWidth) {
            packageSection.style.paddingBottom = '30px';
        } else {
            packageSection.style.paddingBottom = '80px';
        }
    }
    
    checkPackageOverflow();
    window.addEventListener('resize', checkPackageOverflow);
});
