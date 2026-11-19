// UPDATED JS
// ========================================
// ROOM RECORDS
// ========================================

let rooms = [];

// ========================================
// ELEMENT REFERENCES
// ========================================

const tableBody = document.getElementById("roomTableBody");

const searchInput = document.getElementById("searchRoom");

const statusFilter = document.getElementById("statusFilter");

const pageInformation = document.getElementById("pageInformation");

const paginationButtons = document.getElementById("paginationButtons");

const emptyMessage = document.getElementById("emptyMessage");

const roomModal = document.getElementById("roomModal");

const roomForm = document.getElementById("roomForm");

const modalTitle = document.getElementById("modalTitle");

const addRoomBtn = document.getElementById("addRoomBtn");

const closeModalBtn = document.getElementById("closeModalBtn");

const cancelRoomBtn = document.getElementById("cancelRoomBtn");

const deleteRoomBtn = document.getElementById("deleteRoomBtn");

const saveRoomBtn = document.getElementById("saveRoomBtn");

const occupantsSection = document.getElementById("occupantsSection");

const occupantsList = document.getElementById("occupantsList");

const occupantsCount = document.getElementById("occupantsCount");

const availableBoardersSelect = document.getElementById("availableBoarders");

const assignBoarderBtn = document.getElementById("assignBoarderBtn");

// ========================================
// PAGINATION SETTINGS
// ========================================

const roomsPerPage = 6;

let currentPage = 1;

// ========================================
// ROOM STATUS
// ========================================

function getRoomStatus(room) {
  return Number(room.boarders) >= Number(room.capacity)
    ? "Fully Occupied"
    : "Available";
}

// ========================================
// HTML ESCAPING
// ========================================

function escapeHTML(value) {
  return String(value).replace(/[&<>"']/g, (character) => {
    const entities = {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;",
    };

    return entities[character];
  });
}

// ========================================
// FETCH ROOM RECORDS FROM DATABASE
// ========================================

async function loadRooms() {
  tableBody.innerHTML = "";
  emptyMessage.hidden = false;
  emptyMessage.textContent = "Loading room records...";

  try {
    const response = await fetch("fetch_rooms.php", {
      method: "GET",
      headers: {
        Accept: "application/json",
      },
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to retrieve room records.");
    }

    rooms = result.rooms.map((room) => ({
      id: Number(room.id),
      roomNumber: String(room.roomNumber),
      roomType: String(room.roomType),
      capacity: Number(room.capacity),
      boarders: Number(room.boarders),
      rent: Number(room.rent),
    }));

    currentPage = 1;

    displayRooms();
  } catch (error) {
    console.error("Room retrieval error:", error);

    tableBody.innerHTML = "";
    emptyMessage.textContent =
      "Unable to load room records. Please refresh the page.";

    emptyMessage.hidden = false;
  }
}

// ========================================
// DISPLAY ROOM RECORDS
// ========================================

function displayRooms() {
  const searchValue = searchInput.value.trim().toLowerCase();

  const selectedStatus = statusFilter.value;

  // SEARCH ROOMS

  let filteredRooms = rooms.filter((room) => {
    return room.roomNumber.toLowerCase().includes(searchValue);
  });

  // FILTER STATUS

  if (selectedStatus !== "") {
    filteredRooms = filteredRooms.filter((room) => {
      return getRoomStatus(room) === selectedStatus;
    });
  }

  // PAGINATION CALCULATIONS

  const totalRooms = filteredRooms.length;

  const totalPages = Math.ceil(totalRooms / roomsPerPage);

  currentPage = Math.min(currentPage, Math.max(totalPages, 1));

  const startIndex = (currentPage - 1) * roomsPerPage;

  const endIndex = startIndex + roomsPerPage;

  const displayedRooms = filteredRooms.slice(startIndex, endIndex);

  // CLEAR TABLE

  tableBody.innerHTML = "";

  // EMPTY RESULT

  if (totalRooms === 0) {
    emptyMessage.textContent = "No rooms found.";
    emptyMessage.hidden = false;
  } else {
    emptyMessage.hidden = true;
  }

  // GENERATE TABLE ROWS

  displayedRooms.forEach((room) => {
    const status = getRoomStatus(room);

    const statusClass = status === "Fully Occupied" ? "occupied" : "available";

    const row = document.createElement("tr");

    row.innerHTML = `

            <td>${escapeHTML(room.roomNumber)}</td>

            <td>${escapeHTML(room.roomType)}</td>

            <td>${room.boarders} / ${room.capacity}</td>

            <td>₱${Number(room.rent).toLocaleString("en-PH", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            })}</td>

            <td>
                <span class="status ${statusClass}">
                    ${status}
                </span>
            </td>

            <td>
                <button
                    type="button"
                    class="manage-btn"
                    data-room-id="${room.id}">
                    Manage
                </button>
            </td>

        `;

    tableBody.appendChild(row);
  });

  // UPDATE PAGE INFORMATION

  pageInformation.textContent =
    totalRooms === 0
      ? "Showing 0 rooms"
      : `Showing ${startIndex + 1}-${Math.min(endIndex, totalRooms)} of ${totalRooms} rooms`;

  // GENERATE PAGINATION

  displayPagination(totalPages);
}

// ========================================
// GENERATE PAGINATION BUTTONS
// ========================================

function displayPagination(totalPages) {
  paginationButtons.innerHTML = "";

  // Hide pagination if only one page exists.

  if (totalPages <= 1) {
    return;
  }

  // PREVIOUS BUTTON

  const previousButton = document.createElement("button");

  previousButton.textContent = "‹";

  previousButton.className = "page-btn";

  previousButton.disabled = currentPage === 1;

  previousButton.addEventListener("click", () => {
    currentPage--;

    displayRooms();
  });

  paginationButtons.appendChild(previousButton);

  // NUMBERED BUTTONS

  for (let i = 1; i <= totalPages; i++) {
    const pageButton = document.createElement("button");

    pageButton.textContent = i;

    pageButton.className = "page-btn";

    if (i === currentPage) {
      pageButton.classList.add("active");
    }

    pageButton.addEventListener("click", () => {
      currentPage = i;

      displayRooms();
    });

    paginationButtons.appendChild(pageButton);
  }

  // NEXT BUTTON

  const nextButton = document.createElement("button");

  nextButton.textContent = "›";

  nextButton.className = "page-btn";

  nextButton.disabled = currentPage === totalPages;

  nextButton.addEventListener("click", () => {
    currentPage++;

    displayRooms();
  });

  paginationButtons.appendChild(nextButton);
}

// ========================================
// OPEN ADD ROOM MODAL
// ========================================

function openAddModal() {
  roomForm.reset();

  document.getElementById("roomId").value = "";

  modalTitle.textContent = "Add New Room";

  deleteRoomBtn.hidden = true;

  occupantsSection.hidden = true;

  roomModal.hidden = false;
}

// ========================================
// OPEN EDIT ROOM MODAL
// ========================================

function openEditModal(roomId) {
  const room = rooms.find((room) => room.id === roomId);

  if (!room) return;

  document.getElementById("roomId").value = room.id;

  document.getElementById("roomNumber").value = room.roomNumber;

  document.getElementById("roomType").value = room.roomType;

  document.getElementById("roomCapacity").value = room.capacity;

  document.getElementById("monthlyRent").value = room.rent;

  modalTitle.textContent = "Manage Room";

  deleteRoomBtn.hidden = false;

  occupantsSection.hidden = false;

  roomModal.hidden = false;

  loadRoomOccupants(room.id);
}

// ========================================
// CLOSE MODAL
// ========================================

function closeModal() {
  roomModal.hidden = true;

  roomForm.reset();
}

async function loadRoomOccupants(roomId) {
  occupantsList.textContent = "Loading occupants...";
  occupantsCount.textContent = "Loading...";

  availableBoardersSelect.innerHTML =
    '<option value="">Loading boarders...</option>';

  assignBoarderBtn.disabled = true;

  try {
    const response = await fetch(
      `fetch_room_occupants.php?room_id=${encodeURIComponent(roomId)}`,
      {
        method: "GET",
        headers: {
          Accept: "application/json",
        },
      },
    );

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to retrieve occupants.");
    }

    // DISPLAY CURRENT OCCUPANTS

    occupantsCount.textContent = result.occupants.length;
    occupantsList.innerHTML = "";

    if (result.occupants.length === 0) {
      occupantsList.textContent = "No boarders assigned to this room.";
    } else {
      const list = document.createElement("ul");

      result.occupants.forEach((boarder) => {
        const item = document.createElement("li");

        const name = document.createElement("strong");
        name.textContent = boarder.fullName;

        const email = document.createElement("small");
        email.textContent = boarder.email;

        const removeButton = document.createElement("button");

        removeButton.type = "button";
        removeButton.className = "remove-boarder-btn";
        removeButton.textContent = "Remove";
        removeButton.dataset.boarderId = boarder.id;

        item.append(
          name,
          document.createElement("br"),
          email,
          document.createElement("br"),
          removeButton,
        );

        list.appendChild(item);
      });

      occupantsList.appendChild(list);
    }

    // DISPLAY AVAILABLE BOARDERS

    availableBoardersSelect.innerHTML = "";

    const defaultOption = document.createElement("option");

    defaultOption.value = "";
    defaultOption.textContent = "Select a Boarder";

    availableBoardersSelect.appendChild(defaultOption);

    result.availableBoarders.forEach((boarder) => {
      const option = document.createElement("option");

      option.value = boarder.id;
      option.textContent = `${boarder.fullName} (${boarder.email})`;

      availableBoardersSelect.appendChild(option);
    });

    if (result.availableBoarders.length === 0) {
      defaultOption.textContent = "No available boarders";
    }

    assignBoarderBtn.disabled = result.availableBoarders.length === 0;
  } catch (error) {
    console.error("Occupant retrieval error:", error);

    occupantsList.textContent = error.message;
    occupantsCount.textContent = "—";

    availableBoardersSelect.innerHTML =
      '<option value="">Unable to load boarders</option>';

    assignBoarderBtn.disabled = true;
  }
}

occupantsList.addEventListener("click", async function (event) {
  const removeButton = event.target.closest(".remove-boarder-btn");

  if (!removeButton) {
    return;
  }

  const roomId = document.getElementById("roomId").value;
  const boarderId = removeButton.dataset.boarderId;

  if (!roomId || !boarderId) {
    alert("Unable to identify the room or boarder.");
    return;
  }

  const confirmed = confirm(
    "Are you sure you want to remove this boarder from the room?",
  );

  if (!confirmed) {
    return;
  }

  const formData = new FormData();

  formData.append("room_id", roomId);
  formData.append("boarder_id", boarderId);

  formData.append(
    "csrf_token",
    roomForm.querySelector('[name="csrf_token"]').value,
  );

  removeButton.disabled = true;
  removeButton.textContent = "Removing...";

  try {
    const response = await fetch("process_remove_boarder.php", {
      method: "POST",
      body: formData,
      headers: {
        Accept: "application/json",
      },
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to remove boarder.");
    }

    alert(result.message);

    // Refresh occupants and room directory.
    await loadRoomOccupants(roomId);
    await loadRooms();
  } catch (error) {
    console.error("Boarder removal error:", error);

    alert(error.message);

    removeButton.disabled = false;
    removeButton.textContent = "Remove";
  }
});

// ========================================
// ADD / UPDATE ROOM
// ========================================

roomForm.addEventListener("submit", async function (event) {
  event.preventDefault();

  const formData = new FormData(roomForm);

  saveRoomBtn.disabled = true;
  saveRoomBtn.textContent = "Saving...";

  try {
    // Determine whether this is a new room or an existing room.
    // const roomId = document.getElementById("roomId").value.trim();

    // let endpoint = "process_add_room.php";
    const roomId = document.getElementById("roomId").value.trim();

    let endpoint = "process_add_room.php";

    if (roomId !== "") {
      endpoint = "process_update_room.php";
      formData.set("room_id", roomId);
    }

    const response = await fetch(endpoint, {
      method: "POST",
      body: formData,
      headers: {
        Accept: "application/json",
      },
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to save room.");
    }

    alert(result.message);

    roomForm.reset();

    roomModal.hidden = true;

    await loadRooms();
  } catch (error) {
    console.error("Room saving error:", error);

    alert(error.message);
  } finally {
    saveRoomBtn.disabled = false;
    saveRoomBtn.textContent = "Save Room";
  }
});

// ========================================
// DELETE ROOM
// ========================================

deleteRoomBtn.addEventListener("click", async function () {
  const roomId = document.getElementById("roomId").value.trim();

  if (!roomId) {
    alert("Invalid room ID.");
    return;
  }

  const confirmation = confirm("Are you sure you want to delete this room?");

  if (!confirmation) return;

  const formData = new FormData();

  formData.append("room_id", roomId);

  // CSRF Protection
  formData.append(
    "csrf_token",
    roomForm.querySelector('[name="csrf_token"]').value,
  );

  try {
    const response = await fetch("process_delete_room.php", {
      method: "POST",
      body: formData,
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      alert(result.message || "Unable to delete room.");
      return;
    }

    alert(result.message);

    closeModal();

    // Retrieve the updated room records from MySQL.
    await loadRooms();
  } catch (error) {
    console.error("Room deletion error:", error);

    alert("Something went wrong while deleting the room.");
  }
});

// ========================================
// EVENT LISTENERS
// ========================================

addRoomBtn.addEventListener("click", openAddModal);

closeModalBtn.addEventListener("click", closeModal);

cancelRoomBtn.addEventListener("click", closeModal);

searchInput.addEventListener("input", () => {
  currentPage = 1;
  displayRooms();
});

statusFilter.addEventListener("change", () => {
  currentPage = 1;
  displayRooms();
});

assignBoarderBtn.addEventListener("click", async function () {
  const roomId = document.getElementById("roomId").value;

  const boarderId = availableBoardersSelect.value;

  if (!roomId || !boarderId) {
    alert("Please select a boarder first.");
    return;
  }

  const formData = new FormData();

  formData.append("room_id", roomId);

  formData.append("boarder_id", boarderId);

  formData.append(
    "csrf_token",
    roomForm.querySelector('[name="csrf_token"]').value,
  );

  assignBoarderBtn.disabled = true;

  assignBoarderBtn.textContent = "Assigning...";

  try {
    const response = await fetch("process_assign_boarder.php", {
      method: "POST",
      body: formData,
      headers: {
        Accept: "application/json",
      },
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to assign boarder.");
    }

    alert(result.message);

    await loadRoomOccupants(roomId);

    await loadRooms();
  } catch (error) {
    console.error("Boarder assignment error:", error);

    alert(error.message);
  } finally {
    assignBoarderBtn.textContent = "Assign Boarder";
  }
});

// MANAGE BUTTON EVENT DELEGATION

tableBody.addEventListener("click", function (event) {
  const button = event.target.closest(".manage-btn");

  if (!button) return;

  const roomId = Number(button.dataset.roomId);

  openEditModal(roomId);
});

// CLOSE MODAL WHEN CLICKING OUTSIDE IT

roomModal.addEventListener("click", function (event) {
  if (event.target === roomModal) {
    closeModal();
  }
});

// ========================================
// INITIALIZE DIRECTORY
// ========================================

loadRooms();
