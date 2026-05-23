const snapContainer = document.querySelector('.snap-container');
snapContainer.addEventListener('scroll', function() {
    const scrolled = snapContainer.scrollTop;
    // Efek parallax 20% kecepatan scroll
    document.body.style.backgroundPositionY = -(scrolled * 0.2) + 'px';
});