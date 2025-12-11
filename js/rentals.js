const cars = [
  {
    name: "BMW i8",
    price: 8000000,
    capacity: 2,
    transmission: "Automatic",
    available: true,
    service: "Chauffeur Package",
    img: "Picture/chauffeur.jpg",
  },
  {
    name: "Toyota Alphard",
    price: 6000000,
    capacity: 6,
    transmission: "Automatic",
    available: false,
    service: "Corporate Package",
    img: "Picture/alphard1.png",
  },
  {
    name: "Mercedes S-Class",
    price: 9500000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "Chauffeur Package",
    img: "Picture/mercedes.jpg",
  },
  {
    name: "Hiace Van",
    price: 5500000,
    capacity: 8,
    transmission: "Manual",
    available: true,
    service: "Corporate Package",
    img: "Picture/hiace.jpg",
  },
  {
    name: "Audi A8",
    price: 9000000,
    capacity: 4,
    transmission: "Automatic",
    available: false,
    service: "Charter Service",
    img: "Picture/audi.jpg",
  },
  {
    name: "Rolls Royce Ghost",
    price: 15000000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "VIP Chauffeur",
    img: "Picture/rolls.jpg",
  },
  {
    name: "Lexus LM350h",
    price: 12000000,
    capacity: 6,
    transmission: "Automatic",
    available: true,
    service: "Corporate Package",
    img: "Picture/lexuslm.jpg",
  },
  {
    name: "Maybach S680",
    price: 20000000,
    capacity: 4,
    transmission: "Automatic",
    available: false,
    service: "VIP Chauffeur",
    img: "Picture/maybach.jpg",
  },
  {
    name: "Toyota Vellfire",
    price: 7500000,
    capacity: 6,
    transmission: "Automatic",
    available: true,
    service: "Corporate Package",
    img: "Picture/vellfire.jpg",
  },
  {
    name: "Nissan Elgrand",
    price: 7000000,
    capacity: 6,
    transmission: "Automatic",
    available: false,
    service: "Corporate Package",
    img: "Picture/elgrand.jpg",
  },
  {
    name: "BMW 7 Series",
    price: 9500000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "Chauffeur Package",
    img: "Picture/bmw7.jpg",
  },
  {
    name: "Mercedes E-Class",
    price: 8000000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "Chauffeur Package",
    img: "Picture/eclass.jpg",
  },
  {
    name: "Toyota Camry",
    price: 6000000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "Long & Short Term",
    img: "Picture/camry.jpg",
  },
  {
    name: "Honda Accord",
    price: 5800000,
    capacity: 4,
    transmission: "Automatic",
    available: false,
    service: "Long & Short Term",
    img: "Picture/accord.jpg",
  },
  {
    name: "Mazda 6",
    price: 5700000,
    capacity: 4,
    transmission: "Automatic",
    available: true,
    service: "Long & Short Term",
    img: "Picture/mazda6.jpg",
  },
  {
    name: "Hyundai Staria",
    price: 8500000,
    capacity: 8,
    transmission: "Automatic",
    available: true,
    service: "Corporate Package",
    img: "Picture/staria.jpg",
  },
  {
    name: "Kia Carnival",
    price: 7800000,
    capacity: 8,
    transmission: "Automatic",
    available: true,
    service: "Corporate Package",
    img: "Picture/carnival.jpg",
  },
  {
    name: "Toyota Fortuner",
    price: 6500000,
    capacity: 7,
    transmission: "Automatic",
    available: true,
    service: "Charter Service",
    img: "Picture/fortuner.jpg",
  },
  {
    name: "Land Cruiser",
    price: 12500000,
    capacity: 7,
    transmission: "Automatic",
    available: true,
    service: "Charter Service",
    img: "Picture/landcruiser.jpg",
  },
  {
    name: "Range Rover",
    price: 18000000,
    capacity: 5,
    transmission: "Automatic",
    available: true,
    service: "VIP Chauffeur",
    img: "Picture/range.jpg",
  },
];

const container = document.getElementById("carsContainer");
const searchInput = document.getElementById("searchInput");
const priceRange = document.getElementById("priceRange");
const priceValue = document.getElementById("priceValue");
const filterToggle = document.getElementById("filterToggle");
const filterPanel = document.getElementById("filterPanel");
const applyFilter = document.getElementById("applyFilter");
const pickupDate = document.getElementById("pickupDate");
const serviceSelect = document.getElementById("serviceSelect");
const transmissionSelect = document.getElementById("transmissionSelect");
const capacitySelect = document.getElementById("capacitySelect");

function formatRupiah(num) {
  return "Rp" + num.toLocaleString("id-ID");
}

function renderCars(list) {
  container.innerHTML = "";
  if (list.length === 0) {
    container.innerHTML = `<p style="color:#360303; text-align:center;">No cars match your filter.</p>`;
    return;
  }
  list.forEach((car) => {
    const card = document.createElement("div");
    card.classList.add("car-card");
    if (!car.available) card.classList.add("unavailable");
    card.innerHTML = `
      <img src="${car.img}" alt="${car.name}">
      <div class="car-info">
        <h4>${car.name}</h4>
        <p>${car.transmission} | ${car.capacity} Seats</p>
        <div class="price">${formatRupiah(car.price)}/day</div>
        <button onclick="window.location.href='booking.php'">View Details</button>  <!-- Diubah: Mengarah ke booking.php -->
      </div>`;
    container.appendChild(card);
  });
}
renderCars(cars);

filterToggle.addEventListener("click", () => {
  filterPanel.style.display =
    filterPanel.style.display === "block" ? "none" : "block";
});

priceRange.addEventListener("input", () => {
  priceValue.textContent = `${formatRupiah(priceRange.value * 10000)}/day`;
});

applyFilter.addEventListener("click", () => {
  const dateVal = pickupDate.value;
  let filtered = cars.filter((c) => c.price <= priceRange.value * 10000);

  if (serviceSelect.value !== "All")
    filtered = filtered.filter((c) => c.service === serviceSelect.value);
  if (transmissionSelect.value !== "All")
    filtered = filtered.filter(
      (c) => c.transmission === transmissionSelect.value
    );
  if (capacitySelect.value !== "All")
    filtered = filtered.filter((c) => c.capacity == capacitySelect.value);

  // fungsi popup alert kecil
  function showMiniAlert(message) {
    const pickupBox = document.querySelector(".pickup");
    const oldAlert = pickupBox.querySelector(".mini-alert");
    if (oldAlert) oldAlert.remove();

    const alertDiv = document.createElement("div");
    alertDiv.classList.add("mini-alert");
    alertDiv.innerText = message;
    pickupBox.appendChild(alertDiv);

    setTimeout(() => alertDiv.remove(), 2500);
  }

  // hapus tanda merah dulu setiap klik
  pickupDate.classList.remove("error-date");

  if (dateVal) {
    const availableCars = filtered.filter((c) => c.available);
    showMiniAlert(`Menampilkan mobil untuk ${dateVal}`);
    renderCars(availableCars);
  } else {
    // jika belum pilih tanggal → urutkan: available di atas, non-available di bawah
    const sortedCars = filtered.sort((a, b) => {
      if (a.available === b.available) return 0;
      return a.available ? -1 : 1;
    });

    showMiniAlert("Tanggal belum dipilih — menampilkan semua mobil hari ini");
    pickupDate.classList.add("error-date");
    renderCars(sortedCars);
  }

  filterPanel.style.display = "none";
});

searchInput.addEventListener("input", () => {
  const val = searchInput.value.toLowerCase();
  const filtered = cars.filter((c) => c.name.toLowerCase().includes(val));
  renderCars(filtered);
});
