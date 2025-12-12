// Menu
// let menu = document.querySelector('.menu-icon');
// 
// menu.onclick = () => {
    // menu.classList.toggle('move');
// };
// Toggle Menu
const menu = document.querySelector(".menu-icon");
const navbar = document.querySelector(".navbar");

menu.addEventListener("click", () => {
  navbar.classList.toggle("open-menu");
  menu.classList.toggle("move");
});
// Cloce Menu On Page Scroll
window.onscroll = () => {
  navbar.classList.remove("open-menu");
  menu.classList.remove("move");
}
// Input Form Date
// window.onload = () => {
  // let today = new Date().toISOString().split("T")[0];
  // document.getElementById("start-date").value = new Date(
    // Date.now() + 7 * 86400000
  // );
// }

