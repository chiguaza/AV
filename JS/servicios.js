// Función para alternar la visualización de los servicios (acordeón)
function toggleService(serviceId) {
  const content = document.getElementById(serviceId);
  const arrow = document.getElementById("arrow-" + serviceId);

  if (content.style.maxHeight) {
    content.style.maxHeight = null;
    arrow.style.transform = "rotate(0deg)";
  } else {
    content.style.maxHeight = content.scrollHeight + "px";
    arrow.style.transform = "rotate(180deg)";
  }
}

// Función para abrir el modal con la imagen ampliada
function openModal(element) {
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImage");
  modal.style.display = "flex";
  modalImg.src = element.querySelector(".service-image").src;
}

// Función para cerrar el modal
function closeModal() {
  document.getElementById("imageModal").style.display = "none";
}

// Cerrar el modal al hacer clic fuera de la imagen
window.onclick = function (event) {
  const modal = document.getElementById("imageModal");
  if (event.target === modal) {
    closeModal();
  }
};

// Abrir el primer servicio por defecto al cargar la página
window.onload = function () {
  toggleService("hospedaje");
};
