/**
 * CornTime — Gestion de la modale de paiement
 * Ouvre/ferme la modale de paiement et gère le formatage des champs
 */

document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('paymentModal');
  const closeBtn = document.getElementById('paymentModalCloseBtn');
  const confirmBtn = document.getElementById('confirmBtn');
  const paymentForm = document.getElementById('paymentForm');

  if (!modal) return;

  // ─────────────────────────────────────────────────────────
  // GESTION OUVERTURE/FERMETURE
  // ─────────────────────────────────────────────────────────

  /**
   * Ouvre la modale de paiement
   */
  function openModal() {
    modal.classList.add('open');
    document.body.style.overflow = 'hidden'; // Bloquer le scroll du body
    // Accessibilité : donner le focus au premier champ
    const firstInput = modal.querySelector('input[type="text"], input[type="email"]');
    if (firstInput) firstInput.focus();
  }

  /**
   * Ferme la modale de paiement
   */
  function closeModal() {
    modal.classList.remove('open');
    document.body.style.overflow = ''; // Restaurer le scroll du body
  }

  // Rendre les fonctions globales pour les onclick du HTML
  window.closePayment = closeModal;
  window.goToPayment = openModal;

  // Clic sur "Confirmer la réservation"
  if (confirmBtn) {
    confirmBtn.addEventListener('click', openModal);
  }

  // Clic sur le bouton fermeture [X]
  if (closeBtn) {
    closeBtn.addEventListener('click', closeModal);
  }

  // Clic sur l'overlay (hors modale) → fermer
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });

  // Touche Echap → fermer
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('open')) {
      closeModal();
    }
  });

  // ─────────────────────────────────────────────────────────
  // FORMATAGE AUTOMATIQUE DES CHAMPS
  // ─────────────────────────────────────────────────────────

  const cardInput = document.getElementById('cardNumber');
  if (cardInput) {
    cardInput.addEventListener('input', () => {
      // Enlever les espaces et garder que les chiffres
      let value = cardInput.value.replace(/\D/g, '').substring(0, 16);
      // Ajouter les espaces tous les 4 chiffres
      cardInput.value = value.replace(/(.{4})/g, '$1 ').trim();
    });
  }

  const expiryInput = document.getElementById('expiry');
  if (expiryInput) {
    expiryInput.addEventListener('input', () => {
      // Enlever les non-chiffres
      let value = expiryInput.value.replace(/\D/g, '').substring(0, 4);
      // Formater en MM/AA
      if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2);
      }
      expiryInput.value = value;
    });
  }

  const cvvInput = document.getElementById('cvv');
  if (cvvInput) {
    cvvInput.addEventListener('input', () => {
      // Garder que les chiffres, max 3
      cvvInput.value = cvvInput.value.replace(/\D/g, '').substring(0, 3);
    });
  }

  // ─────────────────────────────────────────────────────────
  // VALIDATION ET ENVOI DU FORMULAIRE
  // ─────────────────────────────────────────────────────────

  if (paymentForm) {
    paymentForm.addEventListener('submit', (e) => {
      e.preventDefault();

      // Récupérer tous les champs requis (sauf le token caché)
      const inputs = paymentForm.querySelectorAll('input[type="text"], input[type="email"]');
      let isValid = true;

      // Valider chaque champ
      inputs.forEach((input) => {
        if (!input.value.trim()) {
          input.classList.add('input-error');
          isValid = false;
        } else {
          input.classList.remove('input-error');
        }
      });

      if (!isValid) {
        console.warn('Veuillez remplir tous les champs');
        return;
      }

      // Désactiver le bouton pour éviter les double-clics
      const submitBtn = paymentForm.querySelector('.btn-pay');
      submitBtn.disabled = true;
      const originalContent = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span>Traitement...</span>';

      // Soumettre le formulaire après une courte attente
      setTimeout(() => {
        paymentForm.submit();
      }, 300);
    });
  }
});
