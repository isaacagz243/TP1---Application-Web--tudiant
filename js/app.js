document.addEventListener('DOMContentLoaded', () => {
    // Sélection des éléments du DOM
    const form = document.querySelector('#inscription form');
    const msgZone = document.getElementById('msg');

    // Fonction utilitaire pour afficher un message dans votre balise <p id="msg">
    function afficherMessage(texte, estErreur = false) {
        msgZone.textContent = texte;
        msgZone.classList.remove('cache');
        
        
        msgZone.style.padding = '12px';
        msgZone.style.borderRadius = '6px';
        msgZone.style.fontWeight = 'bold';
        if (estErreur) {
            msgZone.style.backgroundColor = '#fdecea';
            msgZone.style.color = '#b71c1c';
        } else {
            msgZone.style.backgroundColor = '#e8f5e9';
            msgZone.style.color = '#1b5e20';
        }
    }

    // Écoute de la soumission du formulaire
    form.addEventListener('submit', async function (event) {
        
        event.preventDefault();

        const courriel = document.getElementById('courriel').value.trim();

        // 1. Validation supplémentaire
        if (!courriel.toLowerCase().endsWith('@uqtr.ca')) {
            afficherMessage('Veuillez utiliser une adresse courriel valide se terminant par @uqtr.ca.', true);
            document.getElementById('courriel').focus();
            return;
        }

        // 2. Envoi au serveur PHP, qui enregistre l'inscription dans la base de données
        const bouton = form.querySelector('button[type="submit"]');
        bouton.disabled = true;
        try {
            const reponse = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            const resultat = await reponse.json();

            if (reponse.ok) {
                // 3. Réinitialisation, puis confirmation (reset efface le message affiché)
                form.reset();
                afficherMessage(resultat.message);
            } else {
                afficherMessage(resultat.erreur, true);
            }
        } catch (erreur) {
            afficherMessage("L'inscription n'a pas pu être envoyée. Vérifie que le site est ouvert avec un serveur PHP.", true);
        } finally {
            bouton.disabled = false;
        }
        msgZone.scrollIntoView({ block: 'center' });
    });

    // Effacer le message si l'utilisateur clique sur le bouton "Effacer"
    form.addEventListener('reset', () => {
        msgZone.classList.add('cache');
        msgZone.textContent = '';
        msgZone.removeAttribute('style'); // enlève aussi la couleur, sinon un bandeau vide reste affiché
    });
});