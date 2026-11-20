const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

/* ========================================
   BOARDING HOUSE DATA
======================================== */

let boardingHouses = [];

async function loadBoardingHouses() {
  try {
    const response = await fetch("fetch_boarding_houses.php");

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to retrieve boarding houses.");
    }

    boardingHouses = data.boardingHouses.map((house) => {
      const minimumRent = house.minimumRent;
      const maximumRent = house.maximumRent;

      let monthlyRent = "No rooms available yet";

      if (minimumRent !== null && maximumRent !== null) {
        monthlyRent =
          minimumRent === maximumRent
            ? `₱${minimumRent.toLocaleString("en-PH")}`
            : `₱${minimumRent.toLocaleString("en-PH")} - ₱${maximumRent.toLocaleString("en-PH")}`;
      }

      return {
        ...house,

        description: house.description || "No property description provided.",

        roomTypes: house.roomTypes || "No rooms registered yet.",

        monthlyRent,

        images: [],
      };
    });

    displayBoardingHouses();
  } catch (error) {
    console.error("Boarding house loading error:", error);

    container.innerHTML = `
            <div class="empty-message">
                <h3>Unable to Load Boarding Houses</h3>
                <p>Please refresh the page and try again.</p>
            </div>
        `;
  }
}

/* ========================================
   DATABASE FAVORITES
======================================== */

let favorites = [];

async function loadFavorites() {
  try {
    const response = await fetch("fetch_favorites.php");

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to retrieve favorites.");
    }

    favorites = data.favorites;
  } catch (error) {
    console.error("Favorites loading error:", error);

    throw error;
  }
}

function getFavorites() {
  return favorites;
}

function isFavorite(id) {
  return favorites.includes(Number(id));
}

async function toggleFavorite(id) {
  try {
    const formData = new FormData();

    formData.append("property_id", id);
    formData.append("csrf_token", csrfToken);

    const response = await fetch("process_toggle_favorite.php", {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to update favorites.");
    }

    if (data.isFavorite) {
      favorites.push(Number(id));
    } else {
      favorites = favorites.filter((favoriteID) => favoriteID !== Number(id));
    }

    displayBoardingHouses();

    // Refresh the modal's favorite button if it is open.
    if (modal.style.display === "flex") {
      showPropertyInformation(Number(id));
    }
  } catch (error) {
    console.error("Favorite update error:", error);

    alert("Unable to update your favorites. Please try again.");
  }
}

/* ========================================
   DISPLAY BOARDING HOUSE CARDS
======================================== */

const container = document.getElementById("boardingHouseContainer");

const searchInput = document.getElementById("searchRoom");

const currentPage = window.location.pathname.split("/").pop();

const isFavoritesPage = currentPage === "favorites.php";

function displayBoardingHouses(searchTerm = "") {
  container.innerHTML = "";

  let displayedHouses = boardingHouses;

  // FAVORITES PAGE FILTER

  if (isFavoritesPage) {
    const favorites = getFavorites();

    displayedHouses = displayedHouses.filter((house) =>
      favorites.includes(house.id),
    );
  }

  // SEARCH FILTER

  displayedHouses = displayedHouses.filter((house) => {
    const searchText = searchTerm.toLowerCase();

    return (
      house.name.toLowerCase().includes(searchText) ||
      house.location.toLowerCase().includes(searchText)
    );
  });

  // EMPTY RESULT

  if (displayedHouses.length === 0) {
    container.innerHTML = `
            <div class="empty-message">
                <h3>No Boarding Houses Found</h3>
                <p>
                    ${
                      isFavoritesPage
                        ? "You haven't added any boarding houses to your favorites yet."
                        : "Try searching with another boarding house name or location."
                    }
                </p>
            </div>
        `;

    return;
  }

  // GENERATE CARDS

  displayedHouses.forEach((house) => {
    const favorite = isFavorite(house.id);

    const card = document.createElement("div");

    card.classList.add("boarding-house-card");

    card.innerHTML = `

            <div class="boarding-house-details">

                <h3>${house.name}</h3>

                <p class="property-location">
                    <span>Location:</span> ${house.location}
                </p>

            </div>

            <div class="boarding-house-actions">

                <button
                    class="more-information-button"
                    data-action="information"
                    data-id="${house.id}"
                >
                    More Information
                </button>

                <button
                    class="favorite-button ${favorite ? "favorited" : ""}"
                    data-action="favorite"
                    data-id="${house.id}"
                >
                    ${favorite ? "Remove Favorite" : "Add to Favorites"}
                </button>

            </div>

        `;

    container.appendChild(card);
  });
}

/* ========================================
   SEARCH FUNCTIONALITY
======================================== */

if (searchInput) {
  searchInput.addEventListener("input", function () {
    displayBoardingHouses(this.value);
  });
}

/* ========================================
   CARD BUTTON EVENTS
======================================== */

container.addEventListener("click", function (event) {
  const button = event.target.closest("button");

  if (!button) return;

  const id = Number(button.dataset.id);

  const action = button.dataset.action;

  if (action === "information") {
    showPropertyInformation(id);
  }

  if (action === "favorite") {
    toggleFavorite(id);
  }
});

/* ========================================
   PROPERTY INFORMATION MODAL
======================================== */

const modal = document.getElementById("propertyModal");

const modalInformation = document.getElementById("modalInformation");

const closeModal = document.getElementById("closeModal");

function showPropertyInformation(id) {
  const house = boardingHouses.find((property) => property.id === id);

  if (!house) return;

  // Shared gallery images
  const galleryImages = [
    "assets/gallery-1.png",
    "assets/gallery-2.png",
    "assets/gallery-3.png",
    "assets/gallery-4.png",
  ];

  modalInformation.innerHTML = `

        <h2>${house.name}</h2>

        <!-- PROPERTY PHOTO GALLERY -->

        <div class="property-photo-gallery">

            ${galleryImages
              .map(
                (image, index) => `
                <div class="property-photo">
                    <img
                        src="${image}"
                        alt="${house.name} photograph ${index + 1}"
                        data-gallery-image
                    >
                </div>
            `,
              )
              .join("")}

        </div>

        <!-- PROPERTY INFORMATION -->

        <div class="modal-details">

            <p>
                <strong>Location:</strong>
                ${house.location}
            </p>

            <p>
                <strong>Description:</strong>
                ${house.description}
            </p>

            <p>
                <strong>Room Types:</strong>
                ${house.roomTypes}
            </p>

            <p>
                <strong>Monthly Rent:</strong>
                ${house.monthlyRent}
            </p>

            <p>
                <strong>Property Owner:</strong>
                ${house.owner}
            </p>

            <p>
                <strong>Contact Number:</strong>
                ${house.contact}
            </p>

        </div>

        <!-- MESSAGING AND FAVORITES -->

        <div class="modal-actions">

            <button
                class="inquire-button"
                onclick="initiatePropertyConversation(${house.id})"
            >
                <span>Inquire Now</span>
            </button>

            <button
                class="modal-favorite-button"
                onclick="toggleFavorite(${house.id})"
            >
                ${
                  isFavorite(house.id)
                    ? "Remove from Favorites"
                    : "Add to Favorites"
                }
            </button>

        </div>

    `;

  modal.style.display = "flex";
}

function hideModal() {
  modal.style.display = "none";
}

closeModal.addEventListener("click", hideModal);

// Close modal when clicking outside the content

modal.addEventListener("click", function (event) {
  if (event.target === modal) {
    hideModal();
  }
});

// Close modal using Escape key

document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    hideModal();
  }
});

/* ========================================
   START PROPERTY INQUIRY CONVERSATION
======================================== */

async function initiatePropertyConversation(propertyId) {
  try {
    const formData = new FormData();

    formData.append("property_id", propertyId);
    formData.append("csrf_token", csrfToken);

    const response = await fetch("process_start_conversation.php", {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to start the conversation.");
    }

    // Open the conversation using its actual database ID.
    window.location.href =
      "user_messages.php?conversationId=" +
      encodeURIComponent(data.conversationId);
  } catch (error) {
    console.error("Start conversation error:", error);

    alert(error.message || "Something went wrong. Please try again.");
  }
}

/* ========================================
   INITIALIZE PAGE
======================================== */

async function initializeDashboard() {
  try {
    await loadBoardingHouses();

    await loadFavorites();

    displayBoardingHouses();
  } catch (error) {
    console.error("Dashboard initialization error:", error);

    container.innerHTML = `
      <div class="empty-message">
        <h3>Unable to Load Dashboard</h3>
        <p>Please refresh the page and try again.</p>
      </div>
    `;
  }
}

initializeDashboard();
