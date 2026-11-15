document.addEventListener("DOMContentLoaded", function () {
  // =========================================
  // PROFILE INFORMATION
  // =========================================

  const profileForm = document.getElementById("profileForm");
  const editButton = document.getElementById("editProfileButton");
  const cancelButton = document.getElementById("cancelEditButton");
  const profileActions = document.getElementById("profileActions");

  const editableFields = [...profileForm.querySelectorAll("input")];

  // Include landlord-only editable fields when present.
  const businessFields = [
    document.getElementById("businessPermit"),
    document.getElementById("propertyLocation"),
  ].filter(Boolean);

  const allEditableFields = [...editableFields, ...businessFields];

  let originalValues = {};

  function saveOriginalValues() {
    originalValues = {};

    allEditableFields.forEach((field) => {
      originalValues[field.id] = field.value;
    });
  }

  function setEditMode(enabled) {
    allEditableFields.forEach((field) => {
      field.readOnly = !enabled;
    });

    editButton.hidden = enabled;
    profileActions.hidden = !enabled;
  }

  saveOriginalValues();

  editButton.addEventListener("click", function () {
    saveOriginalValues();
    setEditMode(true);
  });

  cancelButton.addEventListener("click", function () {
    allEditableFields.forEach((field) => {
      field.value = originalValues[field.id];
    });

    setEditMode(false);
  });

  profileForm.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!profileForm.reportValidity()) {
      return;
    }

    alert(
      "Profile information validated!\n\n" +
        "Database saving has not been connected yet.",
    );

    // Update the original values for the current page.
    saveOriginalValues();
    setEditMode(false);
  });

  // =========================================
  // PASSWORD UPDATE
  // =========================================

  const passwordForm = document.getElementById("passwordForm");

  passwordForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const currentPassword = document.getElementById("currentPassword").value;

    const newPassword = document.getElementById("newPassword").value;

    const confirmPassword = document.getElementById("confirmPassword").value;

    if (!currentPassword || !newPassword || !confirmPassword) {
      alert("Please complete all password fields.");
      return;
    }

    if (newPassword !== confirmPassword) {
      alert("The new passwords do not match.");
      return;
    }

    if (newPassword.length < 8) {
      alert("Your new password must contain at least 8 characters.");
      return;
    }

    alert(
      "Password fields validated!\n\n" +
        "Actual password verification and updating will be handled by PHP.",
    );

    passwordForm.reset();
  });

  // =========================================
  // DELETE ACCOUNT MODAL
  // =========================================

  const deleteModal = document.getElementById("deleteModal");

  const openDeleteModal = document.getElementById("openDeleteModal");

  const closeDeleteModal = document.getElementById("closeDeleteModal");

  const cancelDelete = document.getElementById("cancelDelete");

  const confirmDelete = document.getElementById("confirmDelete");

  function hideDeleteModal() {
    deleteModal.hidden = true;
  }

  openDeleteModal.addEventListener("click", function () {
    deleteModal.hidden = false;
  });

  closeDeleteModal.addEventListener("click", hideDeleteModal);
  cancelDelete.addEventListener("click", hideDeleteModal);

  deleteModal.addEventListener("click", function (event) {
    if (event.target === deleteModal) {
      hideDeleteModal();
    }
  });

  confirmDelete.addEventListener("click", function () {
    alert(
      "This is currently a front-end prototype.\n\n" +
        "Account deletion has not been connected to the database.",
    );

    hideDeleteModal();
  });
});
