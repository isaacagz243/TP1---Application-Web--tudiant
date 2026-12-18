<!DOCTYPE html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Campus Hub : découvrez et inscrivez-vous aux activités de votre communauté universitaire.">
    <title>Campus Hub</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="entete-site">
        <h1>Bienvenue sur le site du Campus Hub</h1>
        <div class="card">
            <img src="images/CampusHub.jpeg" alt="Logo de Campus Hub" width="40" height="40">
            
            <label for="recherche">Recherche</label>
            <input name=¨recherche¨ type="text" id="recherche" placeholder="Rechercher...">
        </div>

        <div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.html" >Accueil</a></li>
                    <li><a href="activites.php">Activités</a></li>
                    <li><a href="inscription.php">Inscription</a></li>
                    <li><a href="gestion.php" class="active">Gestion</a></li>
                </ul>
            </nav> 
        </div>
    </header>

   
    <main class="main" id="catalogue">
        <h2>Gestion des activités</h2>
        <p>Ajoutez, modifiez ou supprimez une activité.</p>

        <p class="msg cache" id="msg"></p>

        <section id="inscription">
            <form>
                <fieldset>
                    <legend id="titreForm">Ajouter une activité</legend>

                    <label for="titre">Titre</label>
                    <input type="text" id="titre">
                    <p class="erreur" id="err-titre"></p>

                    <label for="categorie">Catégorie</label>
                    <select id="categorie">
                        <option value="">-- Choisir --</option>
                        <option>Conférence</option>
                        <option>Atelier</option>
                        <option>Sport</option>
                        <option>Culture</option>
                        <option>Étude</option>
                        <option>Événement</option>
                        <option>Association</option>
                    </select>
                    <p class="erreur" id="err-categorie"></p>

                    <label for="date">Date</label>
                    <input name=¨date¨ type="date" id="date">
                    <p class="erreur" id="err-date"></p>

                    <label for="heure">Heure</label>
                    <input name=¨heure¨ type="time" id="heure">
                    <p class="erreur" id="err-heure"></p>

                    <label for="lieu">Lieu</label>
                    <input name=¨lieu¨ type="text" id="lieu">
                    <p class="erreur" id="err-lieu"></p>

                    <label for="places">Nombre de places</label>
                    <input name=¨places¨ type="number" id="places" min="0">
                    <p class="erreur" id="err-places"></p>

                    <label for="image">Image (optionnel)</label>
                    <input name=¨image¨ type="text" id="image" placeholder="images/photo.jpg">

                    <label for="resume">Courte description</label>
                    <input name=¨resume¨ type="text" id="resume">
                    <p class="erreur" id="err-resume"></p>

                    <label for="description">Description complète</label>
                    <textarea id="description" rows="5"></textarea>
                    <p class="erreur" id="err-description"></p>
                </fieldset>

                <button type="button" class="btn primaire" id="btnAjouter">Ajouter</button>
                <button type="button" class="btn cache" id="btnAnnuler">Annuler</button>
            </form>
        </section>

        <section id="resume-liste">
            <h3>Liste des activités</h3>
            <table id="tableau">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th class="mobile-cache">Catégorie</th>
                        <th class="mobile-cache">Date</th>
                        <th>Places</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="lignes"></tbody>
            </table>
            <p class="cache" id="vide">Aucune activité pour le moment.</p>
        </section>
    </main>

 <footer>
        <div class="conteneur pied-site">
            <section class="pied_site">
                <img src="images/CampusHub.jpeg" alt="Logo Campus Hub" width="40" height="40">
                Campus<span>Hub</span>
                <p>La plateforme qui rassemble toutes les activités de la communauté universitaire : conférences, ateliers, sports, culture et plus encore.</p>
            </section>

            <nav class="pied-nav-titre">
                <h2 id="pied-nav-titre">Navigation</h2>
                <ul>
                    <li><a href="index.html">Accueil</a></li>
                    <li><a href="activites.html">Catalogue des activités</a></li>
                    <li><a href="inscription.html">S'inscrire à une activité</a></li>
                    <li><a href="gestion.html">Gérer les activités</a></li>
                </ul>
            </nav>

            <section>
                <h2>Contact</h2>
                <address>
                    Trois-Rivières<br>
                    Téléphone : 819 436-2661<br>
                </address>
            </section>
        </div>

        <div class="pied-site_3">
            <p>&copy; 2026 Campus Hub</p>
        </div>
    </footer>

    <script src="js/recherche.js"></script>
    <script src="js/index.js"></script>

</body>

</html>

