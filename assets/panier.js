// === PANIER.JS — Gestion du panier dynamique ===

const API = '../client/api_panier.php';

// Ajouter un plat au panier (appelé depuis menu.php)
async function ajouterAuPanier(platId, btn) {
  btn.disabled = true;
  btn.textContent = '⏳';

  try {
    const formData = new FormData();
    formData.append('action', 'ajouter');
    formData.append('plat_id', platId);

    const res  = await fetch(API, { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
      // Mettre à jour le compteur dans la navbar
      const compteur = document.querySelector('.cart-count');
      if (compteur) compteur.textContent = data.nb_total;

      // Animation de confirmation
      btn.textContent = '✓ Ajouté !';
      btn.style.background = '#22c55e';
      setTimeout(() => {
        btn.textContent = '+ Ajouter';
        btn.style.background = '';
        btn.disabled = false;
      }, 1500);
    } else {
      alert(data.error || 'Erreur');
      btn.textContent = '+ Ajouter';
      btn.disabled = false;
    }
  } catch (err) {
    console.error('Erreur panier:', err);
    btn.textContent = '+ Ajouter';
    btn.disabled = false;
  }
}

// Changer la quantité sur la page panier
async function changerQuantite(platId, delta) {
  const action = delta > 0 ? 'ajouter' : 'retirer';
  const formData = new FormData();
  formData.append('action', action);
  formData.append('plat_id', platId);

  const res  = await fetch(API, { method: 'POST', body: formData });
  const data = await res.json();

  if (data.success) {
    // Recharger la page pour rafraîchir le panier
    location.reload();
  }
}

// Supprimer un plat du panier
async function supprimerDuPanier(platId) {
  const formData = new FormData();
  formData.append('action', 'supprimer');
  formData.append('plat_id', platId);

  const res  = await fetch(API, { method: 'POST', body: formData });
  const data = await res.json();

  if (data.success) location.reload();
}

// Vider le panier entier
async function viderPanier() {
  if (!confirm('Vider tout le panier ?')) return;

  const formData = new FormData();
  formData.append('action', 'vider');

  const res  = await fetch(API, { method: 'POST', body: formData });
  const data = await res.json();

  if (data.success) location.reload();
}