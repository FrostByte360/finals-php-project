/* ========================================
   IMAGE LIGHTBOX
======================================== */

const lightbox = document.getElementById("imageLightbox");

const lightboxImage = document.getElementById("lightboxImage");

const lightboxClose = document.getElementById("lightboxClose");

/* ========================================
   OPEN LIGHTBOX
======================================== */

// Event delegation supports dynamically generated images.

document.addEventListener("click", function (event) {
  const image = event.target.closest("[data-gallery-image]");

  if (!image || !lightbox) return;

  lightboxImage.src = image.src;
  lightboxImage.alt = image.alt;

  lightbox.classList.add("active");
});

/* ========================================
   CLOSE LIGHTBOX
======================================== */

function closeLightbox() {
  lightbox.classList.remove("active");

  lightboxImage.src = "";
}

lightboxClose.addEventListener("click", closeLightbox);

/* Close when clicking outside the image */

lightbox.addEventListener("click", function (event) {
  if (event.target === lightbox) {
    closeLightbox();
  }
});

/* Close using ESC key */

document.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    closeLightbox();
  }
});
