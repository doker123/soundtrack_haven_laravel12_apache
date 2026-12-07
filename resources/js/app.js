import "./bootstrap";
import "./dropdown";
import "./carousel";
import AudioPlayer from "./AudioPlayer";

document.addEventListener("DOMContentLoaded", () => {
    const player = new AudioPlayer();

    const buildTrackQueue = () => {
        const trackEls = Array.from(
            document.querySelectorAll("[data-track-url]"),
        );
        const tracks = trackEls.map((el) => ({
            id: el.dataset.trackId,
            title: el.dataset.trackTitle,
            author: el.dataset.trackAuthor,
            cover: el.dataset.trackCover,
            duration: el.dataset.trackDuration,
            url: el.dataset.trackUrl,
        }));
        return { trackEls, tracks };
    };
    document.addEventListener("click", (e) => {
        if (
            e.target.closest(".playlist-menu-container") ||
            e.target.closest("button") ||
            e.target.closest("form") ||
            e.target.closest("a")
        ) {
            return;
        }

        const trackBtn = e.target.closest("[data-track-url]");
        if (!trackBtn) return;

        const { trackEls, tracks } = buildTrackQueue();
        const startIndex = trackEls.indexOf(trackBtn);
        if (startIndex !== -1) {
            player.setQueue(tracks, startIndex);
        }
    });
    ["play-album-btn", "play-all-author-tracks"].forEach((btnId) => {
        const btn = document.getElementById(btnId);
        if (!btn) return;

        btn.addEventListener("click", () => {
            const { tracks } = buildTrackQueue();
            player.setQueue(tracks, 0);
        });
    });
    let activeDropdown = null;

    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".playlist-menu-btn");
        if (btn) {
            e.stopPropagation();
            const container = btn.closest(".playlist-menu-container");
            const dropdown = container?.querySelector(".playlist-dropdown");
            if (dropdown) {
                if (activeDropdown && activeDropdown !== dropdown) {
                    activeDropdown.classList.add("hidden");
                }

                const isHidden = dropdown.classList.contains("hidden");
                if (isHidden) {
                    dropdown.classList.remove("hidden");
                    activeDropdown = dropdown;
                } else {
                    dropdown.classList.add("hidden");
                    activeDropdown = null;
                }
            }
            return;
        }
        if (e.target.closest(".playlist-dropdown")) {
            e.stopPropagation();
            return;
        }
        if (activeDropdown) {
            activeDropdown.classList.add("hidden");
            activeDropdown = null;
        }
    });
});
