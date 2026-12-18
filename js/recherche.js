// Barre de recherche : propose les inscriptions pendant la frappe.
(function () {
    const champ = document.getElementById('recherche');

    // La liste est placée dans un conteneur pour s'afficher juste sous le champ.
    const conteneur = document.createElement('div');
    conteneur.className = 'recherche-conteneur';
    champ.replaceWith(conteneur);

    const liste = document.createElement('ul');
    liste.id = 'propositions';
    liste.className = 'propositions';
    liste.setAttribute('role', 'listbox');
    liste.setAttribute('aria-label', 'Inscriptions trouvées');
    liste.hidden = true;
    conteneur.append(champ, liste);

    champ.setAttribute('autocomplete', 'off');
    champ.setAttribute('role', 'combobox');
    champ.setAttribute('aria-autocomplete', 'list');
    champ.setAttribute('aria-controls', 'propositions');
    champ.setAttribute('aria-expanded', 'false');

    let minuterie;
    let numeroRecherche = 0; // sert à ignorer les réponses arrivées en retard
    let choix = -1;

    function ouvrir() {
        liste.hidden = false;
        champ.setAttribute('aria-expanded', 'true');
    }

    function fermer() {
        clearTimeout(minuterie);
        numeroRecherche++;
        liste.hidden = true;
        choix = -1;
        champ.setAttribute('aria-expanded', 'false');
        champ.removeAttribute('aria-activedescendant');
    }

    function afficherTexte(texte) {
        const li = document.createElement('li');
        li.className = 'proposition-info';
        li.textContent = texte;
        liste.replaceChildren(li);
        ouvrir();
    }

    function afficherInscriptions(inscriptions) {
        choix = -1;
        champ.removeAttribute('aria-activedescendant');

        if (inscriptions.length === 0) {
            afficherTexte('Aucun inscrit trouvé');
            return;
        }

        liste.replaceChildren(...inscriptions.map((inscription, i) => {
            const li = document.createElement('li');
            li.id = 'proposition-' + i;
            li.setAttribute('role', 'option');
            li.setAttribute('aria-selected', 'false');

            const lien = document.createElement('a');
            lien.href = 'detail.html?id=' + encodeURIComponent(inscription.activite);
            lien.tabIndex = -1;

            const nom = document.createElement('strong');
            nom.textContent = inscription.prenom + ' ' + inscription.nom;
            const activite = document.createElement('span');
            activite.textContent = inscription.activiteNom;

            lien.append(nom, activite);
            li.append(lien);
            return li;
        }));
        ouvrir();
    }

    async function rechercher(texte) {
        const numero = ++numeroRecherche;
        try {
            const reponse = await fetch('php/rechercher.php?q=' + encodeURIComponent(texte));
            if (!reponse.ok) throw new Error('Erreur ' + reponse.status);
            const inscriptions = await reponse.json();
            if (numero === numeroRecherche) afficherInscriptions(inscriptions);
        } catch (erreur) {
            if (numero === numeroRecherche) afficherTexte('La recherche est indisponible.');
        }
    }

    champ.addEventListener('input', () => {
        clearTimeout(minuterie);
        const texte = champ.value.trim();
        if (texte === '') {
            fermer();
            return;
        }
        minuterie = setTimeout(() => rechercher(texte), 200);
    });

    champ.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            fermer();
            return;
        }

        const options = liste.querySelectorAll('[role="option"]');
        if (liste.hidden || options.length === 0) return;

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (choix >= 0) options[choix].setAttribute('aria-selected', 'false');
            if (event.key === 'ArrowDown') {
                choix = (choix + 1) % options.length;
            } else {
                choix = choix <= 0 ? options.length - 1 : choix - 1;
            }
            options[choix].setAttribute('aria-selected', 'true');
            options[choix].scrollIntoView({ block: 'nearest' });
            champ.setAttribute('aria-activedescendant', options[choix].id);
        } else if (event.key === 'Enter' && choix >= 0) {
            event.preventDefault();
            options[choix].querySelector('a').click();
        }
    });

    document.addEventListener('click', (event) => {
        if (!conteneur.contains(event.target)) fermer();
    });
})();
