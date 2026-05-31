// ════════════════════════════════════════════════════
//  R2 Photography — main.js
// ════════════════════════════════════════════════════

// ─── Save hash & remove from URL before browser scrolls ─
var initialHash = window.location.hash;
if (initialHash) {
    history.replaceState(null, null, window.location.pathname + window.location.search);
}

document.addEventListener("DOMContentLoaded", function () {
    if (initialHash) {
        var target = document.querySelector(initialHash);
        if (target) {
            setTimeout(function () {
                var navH = navbar ? navbar.offsetHeight : 0;
                var top = target.getBoundingClientRect().top + window.scrollY - navH;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }, 100);
        }
    }
});

// ─── NAV ─────────────────────────────────────────────
const navbar = document.getElementById("navbar");
const menuBtn = document.getElementById("menuBtn");
const mobileMenu = document.getElementById("mobileMenu");

const sections = document.querySelectorAll("section[id]");
const navAnchors = document.querySelectorAll(".nav-links a");

// ─── SCROLL: nav scroll state + active link ──────────
function updateNav() {
    navbar.classList.toggle("scrolled", window.scrollY > 50);
    document
        .getElementById("topBtn")
        .classList.toggle("visible", window.scrollY > 400);

    let current = "";
    sections.forEach((sec) => {
        if (window.scrollY >= sec.offsetTop - 100) current = sec.id;
    });
    navAnchors.forEach((a) => {
        a.classList.toggle("active", a.getAttribute("href") === "#" + current);
    });
}

window.addEventListener("scroll", () => {
    updateNav();
}, { passive: true });
document.addEventListener("DOMContentLoaded", updateNav);

menuBtn.addEventListener("click", () => {
  const isOpen = mobileMenu.classList.toggle("open");
  menuBtn.classList.toggle("open", isOpen);
  menuBtn.setAttribute("aria-expanded", isOpen);
  mobileMenu.setAttribute("aria-hidden", !isOpen);
  document.body.style.overflow = isOpen ? "hidden" : "";
});

function closeMobile() {
  mobileMenu.classList.remove("open");
  menuBtn.classList.remove("open");
  menuBtn.setAttribute("aria-expanded", "false");
  mobileMenu.setAttribute("aria-hidden", "true");
  document.body.style.overflow = "";
}

// Close mobile menu on outside click
document.addEventListener("click", (e) => {
  if (
    mobileMenu.classList.contains("open") &&
    !mobileMenu.contains(e.target) &&
    !menuBtn.contains(e.target)
  )
    closeMobile();
});


// ─── REVEAL ON SCROLL ────────────────────────────────
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add("visible");
        revealObserver.unobserve(e.target);
      }
    });
  },
  { threshold: 0.12 },
);
document
  .querySelectorAll(".reveal")
  .forEach((el) => revealObserver.observe(el));

// ─── SMOOTH SCROLL — on anchor click ─────────────────
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    const target = document.querySelector(this.getAttribute("href"));
    if (!target) return;

    e.preventDefault();

    var top = target.getBoundingClientRect().top + window.scrollY - navbar.offsetHeight;
    window.scrollTo({ top: top, behavior: 'smooth' });

    if (mobileMenu.classList.contains("open")) closeMobile();
  });
});

// ─── PORTFOLIO FILTER ────────────────────────────────
function filterPortfolio(btn, cat) {
  document
    .querySelectorAll(".filter-btn")
    .forEach((b) => b.classList.remove("active"));
  btn.classList.add("active");

  document.querySelectorAll(".portfolio-item").forEach((item) => {
    const match = cat === "all" || item.dataset.cat === cat;

    if (match) {
      item.style.display = "block";
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          item.style.opacity = "1";
          item.style.transform = "scale(1) translateY(0)";
        });
      });
    } else {
      item.style.opacity = "0";
      item.style.transform = "scale(0.94) translateY(8px)";
      setTimeout(() => {
        if (item.style.opacity === "0") item.style.display = "none";
      }, 350);
    }
  });
}

// ─── TESTIMONIALS SLIDER ─────────────────────────────
let currentSlide = 0;

function initTestimonials() {
  const track = document.getElementById("testimonialTrack");
  if (!track) return;
  
  const slides = track.querySelectorAll(".testimonial-slide");
  const dotsContainer = document.getElementById("sliderDots");
  const total = slides.length;
  
  dotsContainer.innerHTML = '';
  
  for (let i = 0; i < total; i++) {
    const dot = document.createElement("button");
    dot.className = "dot" + (i === 0 ? " active" : "");
    dot.setAttribute("role", "tab");
    dot.setAttribute("aria-label", `Go to testimonial ${i + 1}`);
    dot.onclick = () => goToSlide(i);
    dotsContainer.appendChild(dot);
  }

  updateSlider();
}

function updateSlider() {
  const track = document.getElementById("testimonialTrack");
  const slides = track.querySelectorAll(".testimonial-slide");
  const total = slides.length;
  if (total === 0) return;

  const isDesktop = window.innerWidth >= 992;
  const perView = isDesktop ? 2 : 1;
  
  if (currentSlide > total - perView) {
    currentSlide = 0;
  }
  if (currentSlide < 0) {
    currentSlide = Math.max(0, total - perView);
  }

  const movePercent = 100 / perView;
  track.style.transform = `translateX(-${currentSlide * movePercent}%)`;

  document.querySelectorAll(".dot").forEach((d, i) => {
    d.classList.toggle("active", i === currentSlide);
  });
}

function goToSlide(n) {
  currentSlide = n;
  updateSlider();
}

function nextSlide() {
  const track = document.getElementById("testimonialTrack");
  const slides = track.querySelectorAll(".testimonial-slide");
  const total = slides.length;
  const isDesktop = window.innerWidth >= 992;
  const perView = isDesktop ? 2 : 1;
  
  if (currentSlide >= total - perView) {
    currentSlide = 0;
  } else {
    currentSlide++;
  }
  updateSlider();
}

function prevSlide() {
  const track = document.getElementById("testimonialTrack");
  const slides = track.querySelectorAll(".testimonial-slide");
  const total = slides.length;
  const isDesktop = window.innerWidth >= 992;
  const perView = isDesktop ? 2 : 1;
  
  if (currentSlide <= 0) {
    currentSlide = Math.max(0, total - perView);
  } else {
    currentSlide--;
  }
  updateSlider();
}

window.addEventListener('resize', updateSlider);

document.addEventListener('DOMContentLoaded', initTestimonials);

setInterval(nextSlide, 5000);

// ─── LIGHTBOX ────────────────────────────────────────
function openLightbox(title, imgSrc, category, description) {
  const lightbox = document.getElementById("lightbox");
  const inner = document.getElementById("lightboxInner");
  const titleBox = document.getElementById("lightboxTitle");
  const catBox = document.getElementById("lightboxCat");
  const labelBox = document.getElementById("lightboxLabel");
  const descBox = document.getElementById("lightboxDesc");

  if (titleBox) titleBox.style.display = "none";

  const existingImg = inner.querySelector("img");
  if (existingImg) existingImg.remove();

  const img = document.createElement("img");
  img.src = imgSrc;
  img.alt = description || title;

  inner.insertBefore(img, document.getElementById("lightboxDetails"));

  if (labelBox) labelBox.textContent = title;
  if (catBox) catBox.textContent = category || "";
  if (descBox) descBox.textContent = description || "";

  lightbox.classList.add("open");
  document.body.style.overflow = "hidden";
}

function closeLightbox(e) {
  const lightbox = document.getElementById("lightbox");

  if (!e || e.target.id === "lightbox") {
    lightbox.classList.remove("open");
    document.body.style.overflow = "";
  }
}

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") closeLightbox();
});

// ════════════════════════════════════════════════════
//  TAB SYSTEM — Enquiry / Review
// ════════════════════════════════════════════════════
let activeTab = 0;
let isAnimating = false;

function getPillOffset(btn) {
  const track = document.getElementById("tabTrack");
  if (!track || !btn) return 0;
  const trackRect = track.getBoundingClientRect();
  const btnRect = btn.getBoundingClientRect();
  return btnRect.left - trackRect.left;
}

function switchTab(index) {
  if (index === activeTab || isAnimating) return;
  isAnimating = true;

  // Reset forms on tab switch
  document.getElementById('contactForm').reset();
  document.getElementById('reviewForm').reset();
  document.getElementById('enquirySuccess').style.display = 'none';
  document.getElementById('reviewSuccess').style.display = 'none';

  const slider = document.getElementById("panelsSlider");
  const pill = document.getElementById("tabPill");
  const buttons = document.querySelectorAll(".tab-btn");
  const panels = document.querySelectorAll(".contact-panel");

  const currentPanel = panels[activeTab];
  const nextPanel = panels[index];
  const targetBtn = buttons[index];

  pill.style.width = targetBtn.offsetWidth - 8 + "px";
  pill.style.transform = `translateX(${getPillOffset(targetBtn)}px)`;

  buttons.forEach((b, i) => b.classList.toggle("active", i === index));

  currentPanel.classList.add("leaving");

  setTimeout(() => {
    slider.style.transition = "transform 0.5s cubic-bezier(0.65, 0, 0.35, 1)";
    slider.style.transform = `translateX(-${index * 100}%)`;

    nextPanel.classList.add("entering");

    setTimeout(() => {
      nextPanel.classList.remove("entering");
      nextPanel.classList.add("panel-animate");

      setTimeout(() => {
        currentPanel.classList.remove("leaving");
        nextPanel.classList.remove("panel-animate");
        activeTab = index;
        isAnimating = false;
      }, 520);
    }, 80);
  }, 120);
}

function initPill() {
  const pill = document.getElementById("tabPill");
  const activeBtn = document.querySelector(".tab-btn.active");
  if (!pill || !activeBtn) return;

  pill.style.transition = "none";
  pill.style.width = activeBtn.offsetWidth + "px";
  pill.style.transform = `translateX(${getPillOffset(activeBtn)}px)`;

  requestAnimationFrame(() => {
    pill.style.transition = "";
  });
}

window.addEventListener("load", initPill);
window.addEventListener("resize", () => {
  const pill = document.getElementById("tabPill");
  const buttons = document.querySelectorAll(".tab-btn");
  const activeBtn = buttons[activeTab];
  if (!pill || !activeBtn) return;

  pill.style.transition = "none";
  pill.style.width = activeBtn.offsetWidth + "px";
  pill.style.transform = `translateX(${getPillOffset(activeBtn)}px)`;

  requestAnimationFrame(() => {
    pill.style.transition = "";
  });
});

// ─── FORM SUBMISSION (AJAX) ─────────────────────────
function submitForm(form, type) {
    var btn = form.querySelector('button[type="submit"]');
    var originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = 'Sending...';

    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        },
    })
    .then(function(r) {
        return r.json().then(function(data) {
            if (!r.ok) {
                var msg = data.message || 'Something went wrong.';
                if (data.errors) {
                    var first = Object.values(data.errors)[0];
                    if (first) msg = first[0] || msg;
                }
                throw new Error(msg);
            }
            return data;
        });
    })
    .then(function(data) {
        if (data.success) {
            form.reset();
            var successId = type === 'enquiry' ? 'enquirySuccess' : 'reviewSuccess';
            var el = document.getElementById(successId);
            if (el) el.style.display = 'block';
            btn.innerHTML = 'Sent!';
            setTimeout(function() {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                if (el) el.style.display = '';
            }, 4000);
        } else {
            throw new Error(data.message || 'Something went wrong.');
        }
    })
    .catch(function(err) {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        alert(err.message || 'Network error. Please try again.');
    });

    return false;
}
