let page3State = 0;

function moveSlide(trackId, direction) {
    const track = document.getElementById(trackId);
    if (!track) return;

    page3State += direction;
    if (page3State < 0) page3State = 0;
    if (page3State > 1) page3State = 1;

    track.style.transition = "transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)";
    track.style.transform = `translateX(${page3State * -50}%)`;
}