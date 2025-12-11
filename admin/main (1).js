document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll(".sidebar a");
  const mainContent = document.getElementById("mainContent");

  links.forEach(link => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      const page = link.getAttribute("data-page");

      // efek fade-out
      mainContent.style.opacity = 0;

      fetch(`pages/${page}`)
        .then(res => res.text())
        .then(data => {
          setTimeout(() => {
            mainContent.innerHTML = data;
            mainContent.style.opacity = 1;
          }, 300); // 0.3 detik transisi
        });
    });
  });
});

