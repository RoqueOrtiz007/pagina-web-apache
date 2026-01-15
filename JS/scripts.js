document.addEventListener("DOMContentLoaded", () => {
  // Configuración dinámica para cada slider
  const sliders = [
    {
      className: 'asesoria',
      base: '../IMAGE/asesoria ',
      ext: '.png',
      count: 1
    },
    {
      className: 'programas',
      base: '../IMAGE/programas ',
      ext: '.png',
      count: 3
    },
    {
      className: 'routers',
      base: '../IMAGE/routers ',
      ext: '.png',
      count: 4
    },
    {
      className: 'mantenimiento',
      base: '../IMAGE/mantenimiento',
      ext: '.jpg',
      count: 3
    },
    {
      className: 'marcas',
      base: '../IMAGE/marca',
      ext: '.png',
      count: 8
    },
    // ========== NUEVO: SLIDER PARA SERVICIOS REALIZADOS ==========
    {
      className: 'servicios',
      base: '../IMAGE/servicio',
      ext: '.png',
      count: 4  // servicio1.png hasta servicio4.png
    }
  ];

  sliders.forEach(sliderInfo => {
    // Buscar el slider en .card-image o en .trabajo-image
    let slider = document.querySelector(`.card-image .slider.${sliderInfo.className}`);
    
    if (!slider) {
      slider = document.querySelector(`.trabajo-image .slider.${sliderInfo.className}`);
    }
    
    if (!slider) {
      console.warn(`Slider no encontrado: ${sliderInfo.className}`);
      return;
    }

    let currentIndex = 0;
    let interval;

    const leftArrow = slider.querySelector('.arrow.left');
    const rightArrow = slider.querySelector('.arrow.right');

    if (!leftArrow || !rightArrow) {
      console.warn(`Elementos del slider no encontrados: ${sliderInfo.className}`);
      return;
    }

    slider.querySelectorAll('img').forEach(img => img.remove());

    const imgs = [];
    for (let i = 1; i <= sliderInfo.count; i++) {
      const img = document.createElement('img');
      img.src = `${sliderInfo.base}${i}${sliderInfo.ext}`;
      img.alt = `${sliderInfo.className} ${i}`;
      img.addEventListener('click', () => abrirModal(img.src));
      img.onerror = () => {
        console.error(`Error al cargar imagen: ${img.src}`);
      };
      img.style.display = 'none';
      img.classList.add('slider-img');
      slider.appendChild(img);
      imgs.push(img);
    }

    if (imgs.length > 0) {
      imgs[0].style.display = 'block';
      imgs[0].classList.add('active');
    } else {
      console.warn(`No se crearon imágenes para el slider: ${sliderInfo.className}`);
    }

    if (imgs.length <= 1) {
      leftArrow.style.display = 'none';
      rightArrow.style.display = 'none';
    }

    function cambiarImagen(nuevoIndex) {
      if (imgs[currentIndex]) {
        imgs[currentIndex].style.display = 'none';
        imgs[currentIndex].classList.remove('active');
      }
      currentIndex = nuevoIndex;
      if (imgs[currentIndex]) {
        imgs[currentIndex].style.display = 'block';
        imgs[currentIndex].classList.add('active');
      }
    }

    leftArrow.addEventListener("click", (e) => {
      e.stopPropagation();
      let newIndex = (currentIndex - 1 + imgs.length) % imgs.length;
      cambiarImagen(newIndex);
      reiniciarAutoSlide();
    });

    rightArrow.addEventListener("click", (e) => {
      e.stopPropagation();
      let newIndex = (currentIndex + 1) % imgs.length;
      cambiarImagen(newIndex);
      reiniciarAutoSlide();
    });

    function reiniciarAutoSlide() {
      clearInterval(interval);
      iniciarAutoSlide();
    }

    function iniciarAutoSlide() {
      if (imgs.length > 1) {
        interval = setInterval(() => {
          let newIndex = (currentIndex + 1) % imgs.length;
          cambiarImagen(newIndex);
        }, 5000);
      }
    }

    slider.addEventListener('mouseenter', () => {
      clearInterval(interval);
    });

    slider.addEventListener('mouseleave', () => {
      iniciarAutoSlide();
    });

    iniciarAutoSlide();
  });
});

// =======================
// MODAL DE IMÁGENES
// =======================
const modal = document.getElementById("modal");
const modalImg = document.getElementById("modal-img");
let scale = 1;

function abrirModal(src) {
  if (!modal || !modalImg) {
    console.error('Modal elements not found');
    return;
  }
  
  modal.style.display = "flex";
  modalImg.src = src;
  scale = 1;
  modalImg.style.transform = "scale(1)";
  
  // Prevenir scroll del body cuando el modal está abierto
  document.body.style.overflow = 'hidden';
}

function cerrarModal() {
  if (!modal) {
    console.error('Modal element not found');
    return;
  }
  
  modal.style.display = "none";
  scale = 1;
  
  // Restaurar scroll del body
  document.body.style.overflow = 'auto';
}

// Cerrar modal al hacer click fuera de la imagen
if (modal) {
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      cerrarModal();
    }
  });
}

// Cerrar modal con tecla Escape
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
    cerrarModal();
  }
});

// Zoom con rueda del mouse
window.addEventListener("wheel", function(e) {
  if (modal && modal.style.display === "flex" && e.ctrlKey) {
    e.preventDefault();
    scale += e.deltaY * -0.001;
    scale = Math.min(Math.max(0.5, scale), 3);
    if (modalImg) {
      modalImg.style.transform = `scale(${scale})`;
    }
  }
}, {passive: false});

// =======================
// EFECTOS ADICIONALES
// =======================

// Efecto smooth scroll para enlaces internos
document.addEventListener('DOMContentLoaded', function() {
  // Animación de aparición para las cards
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  // Observar las cards de servicios
  const cards = document.querySelectorAll('.card');
  cards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `all 0.6s ease ${index * 0.2}s`;
    observer.observe(card);
  });

  // Observar las cards de trabajos realizados
  const trabajoCards = document.querySelectorAll('.trabajo-card');
  trabajoCards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `all 0.6s ease ${index * 0.2}s`;
    observer.observe(card);
  });
});

// Efecto de click para botones WhatsApp
document.querySelectorAll('.whatsapp-btn, .whatsapp-btn-float').forEach(btn => {
  btn.addEventListener('click', function(e) {
    // Crear efecto de ondas
    const ripple = document.createElement('span');
    ripple.style.position = 'absolute';
    ripple.style.borderRadius = '50%';
    ripple.style.background = 'rgba(255,255,255,0.6)';
    ripple.style.transform = 'scale(0)';
    ripple.style.animation = 'ripple 0.6s linear';
    ripple.style.left = '50%';
    ripple.style.top = '50%';
    ripple.style.width = '20px';
    ripple.style.height = '20px';
    ripple.style.marginLeft = '-10px';
    ripple.style.marginTop = '-10px';
    ripple.style.pointerEvents = 'none';
    
    this.style.position = 'relative';
    this.style.overflow = 'hidden';
    this.appendChild(ripple);
    
    setTimeout(() => {
      if (ripple && ripple.parentNode) {
        ripple.remove();
      }
    }, 600);
  });
});

// CSS para el efecto ripple (agregado dinámicamente)
if (!document.querySelector('#ripple-styles')) {
  const style = document.createElement('style');
  style.id = 'ripple-styles';
  style.textContent = `
    @keyframes ripple {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }
  `;
  document.head.appendChild(style);
}

// Log de inicialización
console.log('SYNAPTECH - Script inicializado correctamente');