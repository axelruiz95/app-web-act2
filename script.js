// Alerta de bienvenida (solo en index)
document.addEventListener("DOMContentLoaded", function () {
  if (document.body.id === "inicio") {
    alert("🎃 Bienvenido al sitio de Halloween 🎃");
  }
});

// Contador de días para Halloween
function countdownHalloween() {
  const hoy = new Date();
  const halloween = new Date(hoy.getFullYear(), 9, 31); // 31 octubre
  if (hoy > halloween) {
    halloween.setFullYear(hoy.getFullYear() + 1); // si ya pasó, calcula el próximo año
  }
  const diff = halloween - hoy;
  const dias = Math.ceil(diff / (1000 * 60 * 60 * 24));
  const contador = document.getElementById("contador");
  if (contador) {
    contador.textContent = `Faltan ${dias} días para Halloween 👻`;
  }
}
countdownHalloween();

// Botón para cambiar tema
function toggleTheme() {
  document.body.classList.toggle("tema-alternativo");
}
