/**
 * Hero Section Scroll Down Button
 * Handles scroll down button functionality and video playback rate
 */

document.addEventListener('DOMContentLoaded', function() {
    // Set video playback speed
    const heroVideo = document.querySelector('video');
    if (heroVideo) {
        heroVideo.playbackRate = 0.5; // Set video speed to 50% (0.5x)
    }

    // Handle scroll down button
    const scrollDownBtn = document.getElementById('scrollDownBtn');
    if (scrollDownBtn) {
        scrollDownBtn.addEventListener('click', function() {
            const featuredSection = document.querySelector('.w-full.bg-white');
            if (featuredSection) {
                featuredSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }
});
