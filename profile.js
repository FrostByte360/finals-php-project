document.addEventListener("DOMContentLoaded", function () {
  // =========================================
  // PROFILE INFORMATION
  // =========================================

  const profileForm = document.getElementById("profileForm");
  const editButton = document.getElementById("editProfileButton");
  const cancelButton = document.getElementById("cancelEditButton");
  const profileActions = document.getElementById("profileActions");

  // Only the four personal information fields are editable here.
  const editableFields = [
    ...profileForm.querySelectorAll("input:not([type='hidden'])"),
  ];

  let originalValues = {};

  function saveOriginalValues() {
    originalValues = {};

    editableFields.forEach((field) => {
      originalValues[field.id] = field.value;
    });
  }

  function setEditMode(enabled) {
    editableFields.forEach((field) => {
      field.readOnly = !enabled;
    });

    editButton.hidden = enabled;
    profileActions.hidden = !enabled;
  }

  // Save the initial values and lock the fields.
  saveOriginalValues();
  setEditMode(false);

  editButton.addEventListener("click", function () {
    saveOriginalValues();
    setEditMode(true);
  });

  cancelButton.addEventListener("click", function () {
    editableFields.forEach((field) => {
      field.value = originalValues[field.id];
    });

    setEditMode(false);
  });

  // Let the browser submit the form to PHP.
  // Do not prevent the default form submission.

  // =========================================
  // PASSWORD UPDATE
  // =========================================

  const passwordForm = document.getElementById("passwordForm");

  const passwordFeedback = document.getElementById("passwordFeedback");

  passwordForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const newPassword = document.getElementById("newPassword").value;

    const confirmPassword = document.getElementById("confirmPassword").value;

    // Clear previous feedback.
    passwordFeedback.hidden = true;
    passwordFeedback.textContent = "";

    if (!passwordForm.reportValidity()) {
      return;
    }

    if (newPassword !== confirmPassword) {
      showPasswordFeedback("The new passwords do not match.", false);
      return;
    }

    if (newPassword.length < 8) {
      showPasswordFeedback(
        "Your new password must contain at least 8 characters.",
        false,
      );
      return;
    }

    const submitButton = passwordForm.querySelector("button[type='submit']");

    submitButton.disabled = true;
    submitButton.textContent = "Updating...";

    try {
      const formData = new FormData(passwordForm);

      const response = await fetch(passwordForm.action, {
        method: "POST",
        body: formData,
        headers: {
          Accept: "application/json",
        },
      });

      const result = await response.json();

      showPasswordFeedback(
        result.message || "An unexpected error occurred.",
        result.success,
      );

      if (result.success) {
        passwordForm.reset();
      }
    } catch (error) {
      console.error("Password update error:", error);

      showPasswordFeedback(
        "Unable to communicate with the server. Please try again.",
        false,
      );
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = "Update Password";
    }
  });

  function showPasswordFeedback(message, success) {
    passwordFeedback.textContent = message;

    passwordFeedback.classList.remove("feedback-success", "feedback-error");

    passwordFeedback.classList.add(
      success ? "feedback-success" : "feedback-error",
    );

    passwordFeedback.hidden = false;
  }

  // =========================================
  // DELETE ACCOUNT MODAL
  // =========================================

  const deleteModal = document.getElementById("deleteModal");

  const openDeleteModal = document.getElementById("openDeleteModal");

  const closeDeleteModal = document.getElementById("closeDeleteModal");

  const cancelDelete = document.getElementById("cancelDelete");

  const confirmDelete = document.getElementById("confirmDelete");

  const deletePassword = document.getElementById("deletePassword");

  const deleteFeedback = document.getElementById("deleteFeedback");

  const deleteCsrfToken = document.getElementById("deleteCsrfToken");

  function showDeleteFeedback(message, success) {
    deleteFeedback.textContent = message;

    deleteFeedback.classList.remove("feedback-success", "feedback-error");

    deleteFeedback.classList.add(
      success ? "feedback-success" : "feedback-error",
    );

    deleteFeedback.hidden = false;
  }

  function hideDeleteModal() {
    deleteModal.hidden = true;

    deletePassword.value = "";

    deleteFeedback.hidden = true;

    deleteFeedback.textContent = "";
  }

  openDeleteModal.addEventListener("click", function () {
    deleteModal.hidden = false;
    deletePassword.focus();
  });

  closeDeleteModal.addEventListener("click", hideDeleteModal);

  cancelDelete.addEventListener("click", hideDeleteModal);

  deleteModal.addEventListener("click", function (event) {
    if (event.target === deleteModal) {
      hideDeleteModal();
    }
  });

  confirmDelete.addEventListener("click", async function () {
    const password = deletePassword.value;

    if (!password) {
      showDeleteFeedback("Please enter your current password.", false);
      return;
    }

    const originalButtonText = confirmDelete.textContent;

    confirmDelete.disabled = true;
    confirmDelete.textContent = "Deleting...";

    try {
      const formData = new FormData();

      formData.append("password", password);
      formData.append("csrf_token", deleteCsrfToken.value);

      const response = await fetch("process_delete_account.php", {
        method: "POST",
        body: formData,
        headers: {
          Accept: "application/json",
        },
      });

      const result = await response.json();

      if (result.success) {
        showDeleteFeedback(result.message, true);

        // Return to the login page after successful deletion.
        window.location.assign("index.php");

        return;
      }

      showDeleteFeedback(
        result.message || "Unable to delete your account.",
        false,
      );
    } catch (error) {
      console.error("Account deletion error:", error);

      showDeleteFeedback(
        "Unable to communicate with the server. Please try again.",
        false,
      );
    } finally {
      confirmDelete.disabled = false;
      confirmDelete.textContent = originalButtonText;
    }
  });
});
