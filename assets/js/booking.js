// === DOM ELEMENTS ===
const imgBtn = document.getElementById("openImg");
const videoBtn = document.getElementById("openVid");
const modal = document.getElementById("mediaModal");
const modalContent = document.querySelector(".modal-content");
const closeModal = document.getElementById("closeModal");

// === OPEN IMAGE POPUP ===
imgBtn.addEventListener("click", () => {
  modal.classList.remove("hidden");
  modalContent.classList.remove("video");
  modalContent.innerHTML = `
    <i class='bx bx-x close-btn' id="closeModal"></i>
    <img src="Picture/mazda6.jpg" alt="Mazda 6" class="popup-img">
  `;
  document.getElementById("closeModal").addEventListener("click", () => {
    modal.classList.add("hidden");
  });
});

// === OPEN VIDEO POPUP ===
videoBtn.addEventListener("click", () => {
  modal.classList.remove("hidden");
  modalContent.classList.add("video");
  modalContent.innerHTML = `
    <i class='bx bx-x close-btn' id="closeModal"></i>
    <video controls autoplay>
      <source src="video/mazda6.mp4" type="video/mp4">
      Browser Anda tidak mendukung tag video.
    </video>
  `;
  document.getElementById("closeModal").addEventListener("click", () => {
    modal.classList.add("hidden");
  });
});

// === CLOSE MODAL (klik area luar) ===
modal.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.classList.add("hidden");
  }
});
