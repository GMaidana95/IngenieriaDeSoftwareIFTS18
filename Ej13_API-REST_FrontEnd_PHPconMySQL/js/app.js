// ----- AJUSTA AQUÍ la URL base de tu API -----
// Debe apuntar al archivo index.php de la API que atiende GET/POST/PUT/DELETE
const apiBaseUrl = "http://localhost/IngenieriaDeSoftwareIFTS18/BibliotecaPeliculas/BibliotecaBackend/index.php/clientes";

document.addEventListener("DOMContentLoaded", () => {
  cargarComponentes();
  cargarPeliculas();

  document.getElementById("peliculaForm").addEventListener("submit", guardarPelicula);
  document.getElementById("cancelarBtn").addEventListener("click", limpiarFormulario);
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

// ----------------- CARGAR PELÍCULAS -----------------
function cargarPeliculas() {
  mostrarMensaje("Cargando películas...", "info");
  fetch(apiBaseUrl, { method: "GET", headers: { "Accept": "application/json" } })
    .then(checkStatus)
    .then(r => r.json())
    .then(data => {
      llenarTabla(Array.isArray(data) ? data : []);
      mostrarMensaje("", "clear");
    })
    .catch(err => {
      console.error("Error al cargar películas:", err);
      mostrarMensaje("Error al cargar películas. Revisa consola.", "error");
    });
}

function llenarTabla(data) {
  const tabla = document.getElementById("peliculasTable");
  tabla.innerHTML = "";

  if (!data || data.length === 0) {
    tabla.innerHTML = `<tr><td colspan="6" style="text-align:center;">No hay películas registradas</td></tr>`;
    return;
  }

  data.forEach(item => {
    const fila = document.createElement("tr");
    fila.innerHTML = `
      <td data-label="ID">${item.CLIENTE_ID ?? ""}</td>
      <td data-label="Título">${escapeHtml(item.NOMBRE_CLI ?? "")}</td>
      <td data-label="Género">${escapeHtml(item.DOMICILIO ?? "")}</td>
      <td data-label="Año">${escapeHtml(item.MAIL ?? "")}</td>
      <td data-label="Puntuación">${escapeHtml(item.TELEFONO ?? "")}</td>
      <td data-label="Acciones">
        <button class="action-btn action-edit" data-id="${item.CLIENTE_ID}">Editar</button>
        <button class="action-btn action-delete" data-id="${item.CLIENTE_ID}">Eliminar</button>
      </td>
    `;
    tabla.appendChild(fila);
  });

  tabla.querySelectorAll(".action-edit").forEach(btn => {
    btn.addEventListener("click", () => editarPelicula(btn.dataset.id));
  });
  tabla.querySelectorAll(".action-delete").forEach(btn => {
    btn.addEventListener("click", () => eliminarPelicula(btn.dataset.id));
  });
}

// ----------------- GUARDAR (POST / PUT) -----------------
function guardarPelicula(e) {
  e.preventDefault();

  const id = document.getElementById("PELICULA_ID").value;
  const payload = {
    nombre: document.getElementById("TITULO").value.trim(),
    domicilio: document.getElementById("GENERO").value.trim(),
    mail: document.getElementById("ANO").value.trim(),
    telefono: document.getElementById("PUNTUACION").value.trim()
  };

  if (!payload.nombre || !payload.domicilio || !payload.mail || !payload.telefono) {
    mostrarMensaje("Todos los campos son obligatorios.", "error");
    return;
  }

  const url = id ? `${apiBaseUrl}/${encodeURIComponent(id)}` : apiBaseUrl;
  const method = id ? "PUT" : "POST";

  fetch(url, {
    method,
    headers: { "Content-Type": "application/json", "Accept": "application/json" },
    body: JSON.stringify(payload)
  })
    .then(checkStatus)
    .then(r => r.json())
    .then(res => {
      mostrarMensaje(res.mensaje || "Operación exitosa", "success");
      limpiarFormulario();
      cargarPeliculas();
    })
    .catch(err => {
      console.error("Error al guardar película:", err);
      mostrarMensaje("Error al guardar película. Revisa consola.", "error");
    });
}

// ----------------- EDITAR (GET con id) -----------------
function editarPelicula(id) {
  if (!id) return;
  mostrarMensaje("Cargando película...", "info");

  fetch(`${apiBaseUrl}/${encodeURIComponent(id)}`, {
    method: "GET",
    headers: { "Accept": "application/json" }
  })
    .then(checkStatus)
    .then(r => r.json())
    .then(item => {
      if (!item || Object.keys(item).length === 0) {
        mostrarMensaje("Película no encontrada", "error");
        return;
      }
      document.getElementById("PELICULA_ID").value = item.CLIENTE_ID ?? "";
      document.getElementById("TITULO").value = item.NOMBRE_CLI ?? "";
      document.getElementById("GENERO").value = item.DOMICILIO ?? "";
      document.getElementById("ANO").value = item.MAIL ?? "";
      document.getElementById("PUNTUACION").value = item.TELEFONO ?? "";
      document.getElementById("guardarBtn").textContent = "Actualizar película";
      mostrarMensaje("", "clear");
    })
    .catch(err => {
      console.error("Error al obtener película:", err);
      mostrarMensaje("Error al obtener película. Revisa consola.", "error");
    });
}

// ----------------- ELIMINAR -----------------
function eliminarPelicula(id) {
  if (!id) return;
  if (!confirm("¿Deseas eliminar esta película?")) return;

  fetch(`${apiBaseUrl}/${encodeURIComponent(id)}`, {
    method: "DELETE",
    headers: { "Accept": "application/json" }
  })
    .then(checkStatus)
    .then(r => r.json())
    .then(res => {
      mostrarMensaje(res.mensaje || "Película eliminada", "success");
      cargarPeliculas();
    })
    .catch(err => {
      console.error("Error al eliminar película:", err);
      mostrarMensaje("Error al eliminar película. Revisa consola.", "error");
    });
}

// ----------------- UTILIDADES -----------------
function limpiarFormulario() {
  document.getElementById("peliculaForm").reset();
  document.getElementById("PELICULA_ID").value = "";
  document.getElementById("guardarBtn").textContent = "Guardar película";
  mostrarMensaje("", "clear");
}

function mostrarMensaje(texto, tipo) {
  const el = document.getElementById("mensaje");
  if (!el) return;
  if (tipo === "clear") { el.textContent = ""; el.style.color = ""; return; }
  el.textContent = texto;
  if (tipo === "error") el.style.color = "#c92a2a";
  else if (tipo === "success") el.style.color = "#1f8a70";
  else el.style.color = "#334155";
}

// Chequear status HTTP y lanzar error si no está ok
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

// Escapar HTML simple para evitar inyección en tabla
function escapeHtml(str) {
  return String(str)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}
