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

    // 1. Обычный клик по конкретному треку
    document.addEventListener("click", (e) => {
        // Игнорируем клики по интерактивным элементам внутри карточки трека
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

    // 2. Кнопки воспроизведения всех треков на странице (альбом / автор)
    ["play-album-btn", "play-all-author-tracks"].forEach((btnId) => {
        const btn = document.getElementById(btnId);
        if (!btn) return;

        btn.addEventListener("click", () => {
            const { tracks } = buildTrackQueue();
            player.setQueue(tracks, 0);
        });
    });

    // 4. Логика меню добавления в плейлист (только по нажатию)
    let activeDropdown = null;

    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".playlist-menu-btn");
        if (btn) {
            e.stopPropagation();
            const container = btn.closest(".playlist-menu-container");
            const dropdown = container?.querySelector(".playlist-dropdown");
            if (dropdown) {
                // Если открыто другое меню — закрываем его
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

        // Если клик внутри выпадающего списка — не закрываем и не запускаем трек
        if (e.target.closest(".playlist-dropdown")) {
            e.stopPropagation();
            return;
        }

        // Клик в любое другое место страницы — закрываем активное меню
        if (activeDropdown) {
            activeDropdown.classList.add("hidden");
            activeDropdown = null;
        }
    });
});