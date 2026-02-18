// Mobile Navigation Toggle
const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");

if (hamburger) {
  hamburger.addEventListener("click", () => {
    hamburger.classList.toggle("active");
    navMenu.classList.toggle("active");
  });
}

// Close mobile menu when clicking on a link
document.querySelectorAll(".nav-menu a").forEach((n) =>
  n.addEventListener("click", () => {
    hamburger.classList.remove("active");
    navMenu.classList.remove("active");
  }),
);

// Filter Mobil Functionality
function filterMobil() {
  const jenis = document.getElementById("filterJenis").value;
  const hargaMin = document.getElementById("filterHargaMin").value;
  const hargaMax = document.getElementById("filterHargaMax").value;

  const mobilCards = document.querySelectorAll(".mobil-card");

  mobilCards.forEach((card) => {
    const cardJenis = card.getAttribute("data-jenis");
    const cardHarga = parseInt(card.getAttribute("data-harga"));

    let showCard = true;

    if (jenis !== "semua" && cardJenis !== jenis) {
      showCard = false;
    }

    if (hargaMin && cardHarga < parseInt(hargaMin)) {
      showCard = false;
    }

    if (hargaMax && cardHarga > parseInt(hargaMax)) {
      showCard = false;
    }

    if (showCard) {
      card.style.display = "block";
      setTimeout(() => {
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
      }, 10);
    } else {
      card.style.opacity = "0";
      card.style.transform = "translateY(20px)";
      setTimeout(() => {
        card.style.display = "none";
      }, 300);
    }
  });
}

// =========================================
// TESTIMONI SLIDER - AUTO SCROLL (BARU)
// =========================================
document.addEventListener("DOMContentLoaded", function () {
  // Inisialisasi slider testimoni
  initTestimoniSlider();

  // Cek success messages
  checkSuccessMessages();

  // Inisialisasi filter mobil jika di halaman mobil
  if (window.location.pathname.includes("mobil.php")) {
    filterMobil();
  }
});

function initTestimoniSlider() {
  const sliderTrack = document.getElementById("testimoniTrack");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const sliderDots = document.getElementById("sliderDots");

  if (!sliderTrack) return;

  const cards = document.querySelectorAll(".testimoni-card");
  const totalCards = cards.length;

  if (totalCards === 0) return;

  // Variables
  let currentIndex = 0;
  let cardsPerView = getCardsPerView();
  let autoScrollInterval;
  const isAutoScroll = totalCards > cardsPerView;

  // Setup dots
  function setupDots() {
    if (!sliderDots) return;
    const totalDots = Math.ceil(totalCards / cardsPerView);
    sliderDots.innerHTML = "";

    for (let i = 0; i < totalDots; i++) {
      const dot = document.createElement("button");
      dot.className = "dot" + (i === 0 ? " active" : "");
      dot.setAttribute("aria-label", `Go to slide ${i + 1}`);
      dot.addEventListener("click", () => {
        currentIndex = i * cardsPerView;
        updateSlider();
        resetAutoScroll();
      });
      sliderDots.appendChild(dot);
    }
  }

  // Get cards per view based on screen width
  function getCardsPerView() {
    if (window.innerWidth <= 768) return 1;
    if (window.innerWidth <= 992) return 2;
    return 3;
  }

  // Update slider position
  function updateSlider() {
    const maxIndex = Math.max(0, totalCards - cardsPerView);
    currentIndex = Math.min(currentIndex, maxIndex);
    currentIndex = Math.max(0, currentIndex);

    const gap = 30;
    const cardWidth = cards[0].offsetWidth;
    const translateX = -currentIndex * (cardWidth + gap);

    sliderTrack.style.transform = `translateX(${translateX}px)`;

    // Update dots
    if (sliderDots) {
      const dots = sliderDots.querySelectorAll(".dot");
      const activeDotIndex = Math.floor(currentIndex / cardsPerView);
      dots.forEach((dot, index) => {
        dot.classList.toggle("active", index === activeDotIndex);
      });
    }

    // Update button states
    if (prevBtn) prevBtn.disabled = currentIndex === 0;
    if (nextBtn) nextBtn.disabled = currentIndex >= maxIndex;
  }

  // Next slide
  function nextSlide() {
    const maxIndex = Math.max(0, totalCards - cardsPerView);
    if (currentIndex < maxIndex) {
      currentIndex++;
    } else {
      currentIndex = 0;
    }
    updateSlider();
  }

  // Previous slide
  function prevSlide() {
    const maxIndex = Math.max(0, totalCards - cardsPerView);
    if (currentIndex > 0) {
      currentIndex--;
    } else {
      currentIndex = maxIndex;
    }
    updateSlider();
  }

  // Auto scroll
  function startAutoScroll() {
    if (!isAutoScroll) return;
    stopAutoScroll();
    autoScrollInterval = setInterval(() => {
      if (!sliderTrack.matches(":hover")) {
        nextSlide();
      }
    }, 4000);
  }

  function stopAutoScroll() {
    if (autoScrollInterval) {
      clearInterval(autoScrollInterval);
    }
  }

  function resetAutoScroll() {
    if (!isAutoScroll) return;
    stopAutoScroll();
    startAutoScroll();
  }

  // Event listeners
  if (prevBtn)
    prevBtn.addEventListener("click", () => {
      prevSlide();
      resetAutoScroll();
    });

  if (nextBtn)
    nextBtn.addEventListener("click", () => {
      nextSlide();
      resetAutoScroll();
    });

  // Pause on hover
  if (sliderTrack) {
    sliderTrack.addEventListener("mouseenter", stopAutoScroll);
    sliderTrack.addEventListener("mouseleave", startAutoScroll);
  }

  // Handle resize
  window.addEventListener("resize", () => {
    cardsPerView = getCardsPerView();
    currentIndex = Math.min(
      currentIndex,
      Math.max(0, totalCards - cardsPerView),
    );
    setupDots();
    updateSlider();
  });

  // Initialize
  setupDots();
  updateSlider();
  startAutoScroll();
}

// Contact Form Validation
const contactForm = document.getElementById("contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const message = document.getElementById("message").value.trim();

    let isValid = true;

    document.querySelectorAll(".error-message").forEach((el) => el.remove());

    if (!name) {
      showError("name", "Nama harus diisi");
      isValid = false;
    }

    if (!email) {
      showError("email", "Email harus diisi");
      isValid = false;
    } else if (!isValidEmail(email)) {
      showError("email", "Email tidak valid");
      isValid = false;
    }

    if (!message) {
      showError("message", "Pesan harus diisi");
      isValid = false;
    }

    if (isValid) {
      alert("Terima kasih! Pesan Anda telah berhasil dikirim.");
      contactForm.reset();
    }
  });
}

function showError(fieldId, message) {
  const field = document.getElementById(fieldId);
  const errorElement = document.createElement("div");
  errorElement.className = "error-message";
  errorElement.style.color = "red";
  errorElement.style.fontSize = "0.9rem";
  errorElement.style.marginTop = "5px";
  errorElement.textContent = message;

  field.parentNode.appendChild(errorElement);
  field.style.borderColor = "red";
}

function isValidEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

// SIMPLE Testimoni Modal Functions
function showTestimoniModal() {
  const modal = document.getElementById("addTestimoniModal");
  if (modal) {
    modal.style.display = "block";
    document.body.style.overflow = "hidden";
  }
}

function closeTestimoniModal() {
  const modal = document.getElementById("addTestimoniModal");
  if (modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
}

// Close modal when clicking outside
window.addEventListener("click", function (event) {
  const modal = document.getElementById("addTestimoniModal");
  if (modal && event.target === modal) {
    closeTestimoniModal();
  }
});

// Close modal with Escape key
document.addEventListener("keydown", function (event) {
  const modal = document.getElementById("addTestimoniModal");
  if (modal && modal.style.display === "block" && event.key === "Escape") {
    closeTestimoniModal();
  }
});

// Foto upload preview
function previewFoto(event) {
  const input = event.target;
  const preview = document.getElementById("fotoPreview");

  if (input.files && input.files[0]) {
    const reader = new FileReader();

    reader.onload = function (e) {
      preview.src = e.target.result;
      preview.style.display = "block";
    };

    reader.readAsDataURL(input.files[0]);
  }
}

// Check URL for success messages
function checkSuccessMessages() {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has("msg")) {
    const msg = urlParams.get("msg");
    let message = "";

    switch (msg) {
      case "added":
        message = "✅ Testimoni berhasil ditambahkan!";
        break;
      case "updated":
        message = "✅ Testimoni berhasil diperbarui!";
        break;
      case "deleted":
        message = "✅ Testimoni berhasil dihapus!";
        break;
    }

    if (message) {
      alert(message);
      // Remove message from URL
      const newUrl = window.location.pathname;
      window.history.replaceState({}, document.title, newUrl);
    }
  }
}
