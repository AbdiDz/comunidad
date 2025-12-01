<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Foro de Comentarios</title>
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
<button id="toggleNavbar" aria-label="Toggle navigation" style="
  position: fixed; top: 20px; left: 20px; z-index: 1100;
  background: var(--primary);
  border: none;
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  box-shadow: var(--box-shadow);
  transition: opacity 0.3s ease;
">
  ☰
</button>

<nav id="sidebar" aria-label="Sidebar navigation">
  <div class="sidebar-header">
    <h2>Panel</h2>
    <button id="closeSidebar" aria-label="Close navigation">×</button>
  </div>
  <ul>
    <li><a href="foro.php">Inicio</a></li>
    <li><a href="#">Perfil</a></li>
    <li><a href="#">Configuración</a></li>
  </ul>
</nav>


<script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggleNavbar');
  const closeBtn = document.getElementById('closeSidebar');

  toggleBtn.addEventListener('click', () => {
    // Desvanece el botón y abre sidebar
    toggleBtn.classList.add('fade-out');
    // Espera la animación para mostrar el sidebar
    setTimeout(() => {
      sidebar.classList.add('active');
    }, 300);
  });

  closeBtn.addEventListener('click', () => {
    // Cierra el sidebar y después hace fade in en el botón
    sidebar.classList.remove('active');
    setTimeout(() => {
      toggleBtn.classList.remove('fade-out');
      toggleBtn.classList.add('fade-in');
      // Quitar la clase fade-in para que pueda volver a repetir la animación
      setTimeout(() => {
        toggleBtn.classList.remove('fade-in');
      }, 300);
    }, 300);
  });

  // Opcional: cerrar sidebar haciendo click fuera y volver a mostrar botón
  window.addEventListener('click', e => {
    if (
      sidebar.classList.contains('active') &&
      !sidebar.contains(e.target) &&
      e.target !== toggleBtn
    ) {
      sidebar.classList.remove('active');
      setTimeout(() => {
        toggleBtn.classList.remove('fade-out');
        toggleBtn.classList.add('fade-in');
        setTimeout(() => {
          toggleBtn.classList.remove('fade-in');
        }, 300);
      }, 300);
    }
  });
</script>


  <div class="seccion-comentarios">
    <div class="encabezado">
      <h1>Foro de Comentarios</h1>
      <div class="busqueda">
        <input type="text" id="searchInput" placeholder="Buscar comentarios..." />
        <button onclick="filtrarComentarios()">Buscar</button>
      </div>
      <div>
        <span>Bienvenido, <strong><?= htmlspecialchars($username) ?></strong></span>
        <form action="logout.php" method="post" style="display:inline; margin-left: 15px;">
          <button type="submit" style="cursor:pointer; padding: 5px 10px; font-size: 0.9rem;">
            Cerrar Sesión
          </button>
        </form>
      </div>
    </div>

    <div class="contenedor-comentarios">
      <div class="comentarios-lista" id="foro"></div>

      <div class="formulario">
        <h3>Escribe tu comentario</h3>
        <input type="text" id="asuntoInput" placeholder="Asunto" />
        <div style="position: relative;">
          <textarea id="comentarioInput" placeholder="Escribe tu comentario aquí..."></textarea>
          <input
            type="file"
            id="imagenInput"
            accept="image/*"
            style="display: none;"
            onchange="mostrarNombreImagen(this)"
          />
          <button
            type="button"
            onclick="document.getElementById('imagenInput').click()"
            style="position: absolute; bottom: 15px; right: 10px;"
          >
            🖼️
          </button>
        </div>
        <p id="imagenNombre"></p>
        <button class="boton" onclick="agregarComentario()">Publicar</button>
      </div>
    </div>
  </div>

  <script>
    let comentarios = [];

function renderizarComentarios(lista) {
  const contenedor = document.getElementById("foro");
  contenedor.innerHTML = "";
  
  lista.forEach((comentario) => {
    const div = document.createElement("div");
    div.className = "comentario";
    // Agrega esta línea para la transición:
    div.style.transition = "all 0.3s ease"; // <-- Aquí se añade
    div.style.border = "1px solid #ccc";
    div.style.padding = "15px";
    div.style.marginBottom = "20px";
    div.style.borderRadius = "8px";
    div.style.backgroundColor = "#f9f9f9";

    // HTML del comentario principal
    let html = `
      <div class="comentario-principal">
        <h3 style="margin-top: 0; color: #333;">${comentario.asunto || 'Sin asunto'}</h3>
        <p><strong>${comentario.autor}:</strong> ${comentario.texto.replace(/^<b>.*?<\/b>: /, '')}</p>
    `;

    if (comentario.imagen) {
      html += `<img src="uploads/${comentario.imagen}" alt="Imagen adjunta" style="max-width:200px; display:block; margin-top:10px; border-radius:4px;">`;
    }
    html += `</div>`;

    // Sección de respuestas
    const respuestasDiv = document.createElement("div");
    respuestasDiv.className = "respuestas";
    respuestasDiv.style.marginTop = "15px";
    respuestasDiv.style.paddingLeft = "15px";
    respuestasDiv.style.borderLeft = "3px solid #eee";

    if (comentario.respuestas && comentario.respuestas.length > 0) {
      respuestasDiv.innerHTML += `<h4 style="margin-bottom: 10px;">Respuestas (${comentario.respuestas.length}):</h4>`;
      
      comentario.respuestas.forEach((resp) => {
        const respDiv = document.createElement("div");
        respDiv.className = "respuesta";
        respDiv.style.marginBottom = "10px";
        respDiv.style.padding = "8px";
        respDiv.style.backgroundColor = "#f0f0f0";
        respDiv.style.borderRadius = "4px";
        respDiv.innerHTML = `
          <p style="margin: 0;"><strong>${resp.autor}:</strong> ${resp.texto}</p>
          <small style="color: #666;">${new Date().toLocaleString()}</small>
        `;
        respuestasDiv.appendChild(respDiv);
      });
    }

    // Formulario para responder
    const formRespuesta = document.createElement("form");
    formRespuesta.style.marginTop = "15px";
    formRespuesta.innerHTML = `
      <div style="display: flex; gap: 10px; align-items: center;">
        <input type="text" name="respuesta" placeholder="Escribe una respuesta..." 
               style="flex-grow: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        <button type="submit" style="padding: 8px 15px; background-color: #4CAF50; color: white; 
                border: none; border-radius: 4px; cursor: pointer;">Responder</button>
      </div>
    `;

    formRespuesta.addEventListener("submit", function(e) {
      e.preventDefault();
      const boton = this.querySelector('button[type="submit"]');
      const input = this.querySelector('input[name="respuesta"]');
      const respuesta = input.value.trim();
      
      if (respuesta === "") {
        alert("No puedes enviar una respuesta vacía.");
        return;
      }
      
      boton.disabled = true;
      boton.textContent = "Enviando...";

      const formData = new FormData();
      formData.append("comentario_id", comentario.id);
      formData.append("respuesta", respuesta);

      fetch("insertar_respuesta.php", {
        method: "POST",
        body: formData
      })
      .then(response => {
        if (!response.ok) throw new Error("Error en el servidor");
        return response.text();
      })
      .then(data => {
        console.log(data);
        input.value = "";
        recargarComentarios();
      })
      .catch(error => {
        console.error("Error:", error);
        alert("Error al enviar la respuesta. Intenta nuevamente.");
      })
      .finally(() => {
        boton.disabled = false;
        boton.textContent = "Responder";
      });
    });

    div.innerHTML = html;
    div.appendChild(respuestasDiv);
    div.appendChild(formRespuesta);
    contenedor.appendChild(div);
  });
}

// Función para recargar los comentarios
function recargarComentarios() {
  fetch("obtener_comentarios.php")
    .then(response => response.json())
    .then(data => {
      comentarios = data;
      renderizarComentarios(comentarios);
    })
    .catch(error => console.error("Error:", error));
}


    function filtrarComentarios() {
      const filtro = document.getElementById("searchInput").value.toLowerCase();
      const filtrados = comentarios.filter(
        (c) =>
          c.texto.toLowerCase().includes(filtro) ||
          (c.asunto && c.asunto.toLowerCase().includes(filtro))
      );
      renderizarComentarios(filtrados);
    }

    function mostrarNombreImagen(input) {
      const nombre = input.files.length > 0 ? input.files[0].name : "";
      document.getElementById("uploads/imagen").textContent = nombre
        ? `Imagen seleccionada: ${nombre}`
        : "";
    }

    function agregarComentario() {
      const subject = document.getElementById("asuntoInput").value.trim();
      const comment = document.getElementById("comentarioInput").value.trim();
      const imagen = document.getElementById("imagenInput").files[0];

      if (subject === "" || comment === "") {
        alert("Por favor, completa el asunto y el comentario.");
        return;
      }

      const formData = new FormData();
      formData.append("subject", subject);
      formData.append("comment", comment);
      if (imagen) {
        formData.append("imagen", imagen);
      }

      fetch("insertar_comentario.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.text())
        .then((data) => {
          alert(data);
          document.getElementById("asuntoInput").value = "";
          document.getElementById("comentarioInput").value = "";
          document.getElementById("imagenInput").value = "";
          document.getElementById("imagenNombre").textContent = "";
          return fetch("obtener_comentarios.php");
        })
        .then((response) => response.json())
        .then((data) => {
          comentarios = data;
          renderizarComentarios(comentarios);
        })
        .catch((error) =>
          console.error("Error al insertar comentario:", error)
        );
    }

    // Cargar comentarios al inicio
    fetch("obtener_comentarios.php")
      .then((response) => response.json())
      .then((data) => {
        comentarios = data;
        renderizarComentarios(comentarios);
      })
      .catch((error) =>
        console.error("Error al cargar los comentarios:", error)
      );
  </script>
</body>
</html>
