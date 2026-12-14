document.addEventListener('DOMContentLoaded', function () {
    const tickerTracks = document.querySelectorAll('.ticker-track');
    tickerTracks.forEach(function (track) {
        if (track.dataset.pauseHover === 'true') {
            track.classList.add('pause-hover');
        }
        const tickerWrapper = track.closest('.news-ticker');
        if (track.scrollWidth < tickerWrapper.offsetWidth * 2) {
            track.innerHTML += track.innerHTML;
        }
    });
});
