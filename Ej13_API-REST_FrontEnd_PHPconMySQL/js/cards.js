const apiBaseUrl = "http://localhost/IngenieriaDeSoftwareIFTS18/BibliotecaPeliculas/BibliotecaBackend/index.php/clientes";

document.addEventListener("DOMContentLoaded", () => {
  cargarComponentes();
  cargarTarjetas();
});

function cargarComponentes() {
  const componentes = [
    { id: "header-container", url: "partials/header.html" },
    { id: "footer-container", url: "partials/footer.html" }
  ];

  componentes.forEach(({ id, url }) => {
    fetch(url)
      .then(checkStatus)
      .then(r => r.text())
      .then(html => {
        const target = document.getElementById(id);
        if (target) target.innerHTML = html;
      })
      .catch(err => {
        console.warn(`No se pudo cargar ${url}:`, err);
      });
  });
}

function cargarTarjetas() {
  fetch(apiBaseUrl, { method: "GET", headers: { "Accept": "application/json" } })
    .then(checkStatus)
    .then(r => r.json())
    .then(data => {
      llenarTarjetas(Array.isArray(data) ? data : []);
    })
    .catch(err => {
      console.error("Error al cargar películas:", err);
      document.getElementById("cardsGrid").innerHTML = `<p class="mensaje">No se pudo cargar la colección.</p>`;
    });
}

function llenarTarjetas(data) {
  const grid = document.getElementById("cardsGrid");
  grid.innerHTML = "";

  if (!data || data.length === 0) {
    grid.innerHTML = `<p class="mensaje">No hay películas registradas aún.</p>`;
    return;
  }

  data.forEach(item => {
    const card = document.createElement("article");
    card.className = "movie-card";
    card.innerHTML = `
      <span class="badge">${escapeHtml(item.DOMICILIO ?? "")}</span>
      <h3>${escapeHtml(item.NOMBRE_CLI ?? "Sin título")}</h3>
      <p>${escapeHtml(item.MAIL ?? "Año no disponible")}</p>
      <div class="movie-meta">
        <span>${escapeHtml(item.TELEFONO ?? "Puntaje no disponible")}</span>
        <span class="movie-score">ID: ${item.CLIENTE_ID ?? "--"}</span>
      </div>
    `;
    grid.appendChild(card);
  });
}

function checkStatus(response) {
  if (response.ok) return response;
  return response.text().then(text => {
    let msg = text;
    try { msg = JSON.parse(text); } catch (e) {}
    const error = new Error("HTTP " + response.status + " - " + (msg.error || msg.mensaje || response.statusText));
    error.response = response;
    throw error;
  });
}

function escapeHtml(str) {
  return String(str)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}
