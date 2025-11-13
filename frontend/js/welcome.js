// script.js
// Menjaga animasi marquee tetap berjalan halus dan loop otomatis
const marquee = document.getElementById("marquee");

// Gandakan konten untuk efek seamless (jaga agar looping mulus)
marquee.innerHTML += marquee.innerHTML;
