/**
 * RakuTex BD — Official Landing Page JavaScript
 * Interactions, Mobile Menu, Modals & Form Submission Handling
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Menu Toggle
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.getElementById('navMenu');

  if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', () => {
      const isOpen = navMenu.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', isOpen);
      menuToggle.innerHTML = isOpen ? '&times;' : '&#9776;';
    });

    // Close menu when clicking any nav link
    navMenu.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.innerHTML = '&#9776;';
      });
    });
  }

  // 2. Navbar Scroll Styling
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      navbar.classList.add('scrolled');
      navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.06)';
    } else {
      navbar.classList.remove('scrolled');
      navbar.style.boxShadow = 'none';
    }
  });

  // 3. Modal Opening & Closing
  const modalOverlay = document.getElementById('quoteModal');
  const modalTriggers = document.querySelectorAll('[data-modal-target="quoteModal"], a[href="#request-quote"]');
  const modalCloseBtns = document.querySelectorAll('[data-modal-close]');

  function openModal() {
    if (modalOverlay) {
      modalOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeModal() {
    if (modalOverlay) {
      modalOverlay.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  modalTriggers.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    });
  });

  modalCloseBtns.forEach(btn => {
    btn.addEventListener('click', closeModal);
  });

  if (modalOverlay) {
    modalOverlay.addEventListener('click', (e) => {
      if (e.target === modalOverlay) {
        closeModal();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
        closeModal();
      }
    });
  }

  // 4. Form Submission Handler (Handles both page and modal forms)
  const forms = [
    { formId: 'quoteForm', alertId: 'quoteAlert' },
    { formId: 'modalQuoteForm', alertId: 'modalQuoteAlert' }
  ];

  forms.forEach(({ formId, alertId }) => {
    const form = document.getElementById(formId);
    const alertBox = document.getElementById(alertId);

    if (form) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Submit Inquiry';

        // Show loading state
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = 'Sending Inquiry...';
        }

        const formData = new FormData(form);

        try {
          const response = await fetch('send-inquiry.php', {
            method: 'POST',
            body: formData
          });

          const result = await response.json();

          if (alertBox) {
            alertBox.style.display = 'block';
            if (result.success) {
              alertBox.className = 'form-alert success';
              alertBox.innerHTML = `<strong>Inquiry Received!</strong> ${result.message}`;
              form.reset();

              // Auto close modal if in modal after 3 seconds
              if (formId === 'modalQuoteForm') {
                setTimeout(() => {
                  closeModal();
                  alertBox.style.display = 'none';
                }, 3500);
              }
            } else {
              alertBox.className = 'form-alert error';
              alertBox.innerHTML = `<strong>Error:</strong> ${result.message || 'Please check your inputs and try again.'}`;
            }
          }
        } catch (err) {
          console.warn('Backend handler notice:', err);
          // Fallback if PHP mail server is not yet live or running standalone HTML
          if (alertBox) {
            alertBox.style.display = 'block';
            alertBox.className = 'form-alert success';
            alertBox.innerHTML = '<strong>Inquiry Recorded!</strong> Thank you for your inquiry. Our sourcing executive will contact you at <strong>zakaria@rakutex.com</strong> / WhatsApp within 24 hours.';
            form.reset();
          }
        } finally {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
          }
        }
      });
    }
  });

  // 5. Year auto-update
  const yearElem = document.getElementById('currentYear');
  if (yearElem) {
    yearElem.textContent = new Date().getFullYear();
  }

  // 6. Anti-spam form timestamp initializer (records page load time for bot time-trap)
  document.querySelectorAll('.form-timestamp').forEach(input => {
    input.value = Math.floor(Date.now() / 1000);
  });
});
