document.addEventListener("DOMContentLoaded", function () {
  // Acordeón de servicios
  const headers = document.querySelectorAll(".service-header");
  headers.forEach((header) => {
    header.addEventListener("click", function () {
      this.classList.toggle("active");
      const content = this.nextElementSibling;
      if (content.classList.contains("open")) {
        content.style.maxHeight = "0";
        setTimeout(() => {
          content.classList.remove("open");
        }, 500);
      } else {
        content.classList.add("open");
        content.style.maxHeight = content.scrollHeight + "px";
      }
    });
  });

  // Imágenes expandibles
  const images = document.querySelectorAll(".service-img");
  let expandedImg = null;

  images.forEach((img) => {
    img.addEventListener("click", function () {
      if (expandedImg && expandedImg !== this) {
        collapseImage(expandedImg);
      }

      if (this.classList.contains("expanded")) {
        collapseImage(this);
        expandedImg = null;
      } else {
        expandImage(this);
        expandedImg = this;
      }
    });
  });

  function expandImage(img) {
    img.classList.add("expanded");
    const closeBtn = document.createElement("div");
    closeBtn.className = "close-btn";
    closeBtn.innerHTML = "×";
    closeBtn.onclick = function () {
      collapseImage(img);
      expandedImg = null;
      this.remove();
    };
    document.body.appendChild(closeBtn);
    img.closeBtn = closeBtn;
  }

  function collapseImage(img) {
    img.classList.remove("expanded");
    if (img.closeBtn) {
      img.closeBtn.remove();
      img.closeBtn = null;
    }
  }

  // Cerrar imagen al hacer clic fuera
  document.addEventListener("click", function (e) {
    if (
      expandedImg &&
      !expandedImg.contains(e.target) &&
      !e.target.classList.contains("close-btn")
    ) {
      collapseImage(expandedImg);
      expandedImg = null;
    }
  });
});
