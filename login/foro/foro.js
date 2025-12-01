// ==========================
// 🔁 Variables globales
// ==========================
let comentarios = [];

// ==========================
// 📦 Función: Renderizar comentarios
// ==========================
function renderizarComentarios(lista) {
  const contenedor = document.getElementById('foro');
  contenedor.innerHTML = '';

  lista.forEach(comentario => {
    const div = document.createElement('div');
    div.className = 'comentario';

    div.innerHTML = `
      <p><strong>${comentario.autor}:</strong> ${comentario.texto}</p>
    `;

    // Mostrar imagen si existe
    if (comentario.imagen) {
      div.innerHTML += `<img src="${comentario.imagen}" alt="Imagen" style="max-width:100%; margin-top:10px; border-radius:8px;">`;
    }

    // Respuestas (si las manejas más adelante)
    const respuestasDiv = document.createElement('div');
    respuestasDiv.className = 'respuestas';
    comentario.respuestas.forEach(resp => {
      respuestasDiv.innerHTML += `<div class="respuesta"><strong>${resp.autor}:</strong> ${resp.texto}</div>`;
    });

    div.appendChild(respuestasDiv);
    contenedor.appendChild(div);
  });
}

// ==========================
// 🔍 Función: Filtrar comentarios
// ==========================
function filtrarComentarios() {
  const filtro = document.getElementById('searchInput').value.toLowerCase();
  const filtrados = comentarios.filter(c =>
    c.texto.toLowerCase().includes(filtro)
  );
  renderizarComentarios(filtrados);
}

// ==========================
// 🖼️ Función: Mostrar nombre de imagen seleccionada
// ==========================
function mostrarNombreImagen(input) {
  const nombre = input.files.length > 0 ? input.files[0].name : '';
  document.getElementById('imagenNombre').textContent = nombre ? `Imagen seleccionada: ${nombre}` : '';
}

// ==========================
// ➕ Función: Agregar comentario
// ==========================
function agregarComentario() {
  const subject = document.getElementById('asuntoInput').value.trim();
  const comment = document.getElementById('comentarioInput').value.trim();
  const imagen = document.getElementById('imagenInput').files[0];

  if (subject === '' || comment === '') {
    alert('Por favor, completa el asunto y el comentario.');
    return;
  }

  const formData = new FormData();
  formData.append('subject', subject);
  formData.append('comment', comment);
  if (imagen) {
    formData.append('imagen', imagen);
  }

  fetch('insertar_comentario.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    console.log('Servidor:', data);
    document.getElementById('asuntoInput').value = '';
    document.getElementById('comentarioInput').value = '';
    document.getElementById('imagenInput').value = '';
    document.getElementById('imagenNombre').textContent = '';
    return fetch('obtener_comentarios.php');
  })
  .then(response => response.json())
  .then(data => {
    comentarios = data;
    renderizarComentarios(comentarios);
  })
  .catch(error => console.error('Error al insertar comentario:', error));
}

// ==========================
// ⏬ Inicialización al cargar la página
// ==========================
document.addEventListener('DOMContentLoaded', () => {
  fetch('obtener_comentarios.php')
    .then(response => response.json())
    .then(data => {
      comentarios = data;
      renderizarComentarios(comentarios);
    })
    .catch(error => console.error('Error al cargar los comentarios:', error));
});
