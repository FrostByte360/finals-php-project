window.addEventListener("pageshow", function (event) {
  // Check whether the page was restored from browser history.
  if (event.persisted) {
    // Reload the page so PHP can verify the current session.
    window.location.reload();
  }
});
