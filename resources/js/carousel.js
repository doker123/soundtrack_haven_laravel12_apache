function setupCarousel({ prevId, nextId }) {
    const prevBtn = document.getElementById(prevId);
    const nextBtn = document.getElementById(nextId);
    const carousel =
        prevBtn?.closest("[data-carousel]") ??
        nextBtn?.closest("[data-carousel]");
    const track = carousel?.querySelector(".carousel-track");

    if (!track || !prevBtn || !nextBtn) return;

    const updateButtons = () => {
        const maxScrollLeft = track.scrollWidth - track.clientWidth;
        const tolerance = 2;

        prevBtn.disabled = track.scrollLeft <= tolerance;
        nextBtn.disabled =
            maxScrollLeft <= tolerance ||
            track.scrollLeft >= maxScrollLeft - tolerance;
    };

    const scrollTrack = (direction) => {
        const step = Math.max(track.clientWidth * 0.75, 240);
        track.scrollBy({
            left: direction * step,
            behavior: "smooth",
        });
    };

    prevBtn.addEventListener("click", () => scrollTrack(-1));
    nextBtn.addEventListener("click", () => scrollTrack(1));
    track.addEventListener("scroll", updateButtons, { passive: true });
    window.addEventListener("resize", updateButtons);

    updateButtons();
}

document.addEventListener("DOMContentLoaded", () => {
    [
        { prevId: "albums-prev-btn", nextId: "albums-next-btn" },
        { prevId: "authors-prev-btn", nextId: "authors-next-btn" },
    ].forEach(setupCarousel);
});

