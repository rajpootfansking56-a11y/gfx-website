document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchVideos");
    const videoCards = document.querySelectorAll(".video-card");

    // Client-side search optimization
    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            const query = e.target.value.toLowerCase().trim();

            videoCards.forEach(card => {
                const title = card.getAttribute("data-title");
                const desc = card.getAttribute("data-desc");

                if (title.includes(query) || desc.includes(query)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    }
});