const darkModeToggle = document.getElementById("darkModeToggle");
const body = document.body;

darkModeToggle.addEventListener("click", () => {
  body.classList.toggle("dark-mode");

  // Opsional: Ubah emoji pada tombol
  if (body.classList.contains("dark-mode")) {
    darkModeToggle.textContent = "☀️";
  } else {
    darkModeToggle.textContent = "🌙";
  }

  // Opsional: Simpan preferensi pengguna di localStorage
  localStorage.setItem("darkMode", body.classList.contains("dark-mode"));
});

// Opsional: Cek preferensi pengguna saat halaman dimuat
if (localStorage.getItem("darkMode") === "true") {
  body.classList.add("dark-mode");
  darkModeToggle.textContent = "☀️";
}

// Data Kost (bisa diambil dari API atau database)
const kostData = [
  {
      id: "1",
      title: "Kost Elite Senayan",
      location: "Jakarta Pusat",
      rating: "4.5 (80 ulasan)",
      price: "Rp 2.500.000 / bulan",
      img: "https://storage.googleapis.com/a1aa/image/Y3DK2zKAD5bkHBlCLwyIibzOs4WhdQ9dvN3t9fxDqMlmFfkTA.jpg",
      facilities: ["AC", "Wi-Fi", "Kamar Mandi Dalam", "Parkir"]
  },
  {
      id: "2",
      title: "Kost Modern Bekasi",
      location: "Bekasi",
      rating: "4.2 (60 ulasan)",
      price: "Rp 1.800.000 / bulan",
      img: "https://storage.googleapis.com/a1aa/image/jOHcaiyeGgQXL6DSyUpcphTg1WM32enxBcTSB4QZWAFvEeJnA.jpg",
      facilities: ["AC", "Dapur", "Parkir", "Wi-Fi"]
  },
  {
      id: "3",
      title: "Kost Amanah Surabaya",
      location: "Surabaya",
      rating: "4.7 (95 ulasan)",
      price: "Rp 2.000.000 / bulan",
      img: "images/kost sby.jpg",
      facilities: ["Kamar Mandi Dalam", "AC", "Wi-Fi", "Parkir"]
  }
];

// Mendapatkan ID dari URL
const params = new URLSearchParams(window.location.search);
const kostId = params.get('id');

// Mencari data kost berdasarkan ID
const kost = kostData.find(k => k.id === kostId);

if (kost) {
  document.getElementById('kost-title').textContent = kost.title;
  document.getElementById('kost-location').textContent = kost.location;
  document.getElementById('kost-rating').textContent = kost.rating;
  document.getElementById('kost-price').textContent = kost.price;
  document.getElementById('kost-img').src = kost.img;
  
  // Menampilkan fasilitas
  const facilitiesList = document.getElementById('kost-facilities');
  kost.facilities.forEach(facility => {
      const li = document.createElement('li');
      li.textContent = facility;
      facilitiesList.appendChild(li);
  });
} else {
  document.getElementById('kost-details').innerHTML = "<h3>Kost tidak ditemukan.</h3>";
}
