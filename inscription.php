<!DOCTYPE html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Campus Hub : découvrez et inscrivez-vous aux activités de votre communauté universitaire.">
    <title>Campus Hub</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/app.js"> </script>
</head>

<body>
    <header class="entete-site">
        <h1>Bienvenue sur le site du Campus Hub</h1>
        <div class="card">
            <img src="images/CampusHub.jpeg" alt="Logo de Campus Hub" width="40" height="40">
            
            <label for="recherche">Recherche</label>
            <input type="text" id="recherche" placeholder="Rechercher...">
        </div>

        <div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.html" >Accueil</a></li>
                    <li><a href="activites.php">Activités</a></li>
                    <li><a href="inscription.php" class="active">Inscription</a></li>
                    <li><a href="gestion.php" >Gestion</a></li>
                </ul>
            </nav> 
        </div>
    </header>



    <main id="catalogue" class="page-inscription">
        <h2>Inscription</h2>
        <p>Remplissez le formulaire pour réserver votre place.</p>

        <p class="msg cache" id="msg"></p>

        <section id="inscription">
            <h3>Inscription à une activité</h3>
            <p>Les champs avec une * sont obligatoires.</p>

            <form action="#inscription" method="post">

                <fieldset>
                    <legend>Tes informations</legend>

                    <div class="champs-ligne">
                        <div>
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" placeholder="Ex. : Tremblay" maxlength="40" required>
                        </div>
                        <div>
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" placeholder="Ex. : Awa" maxlength="40" required>
                        </div>
                    </div>

                    <label for="courriel">Courriel *</label>
                    <input type="email" id="courriel" name="courriel" placeholder="prenom.nom@uqtr.ca" required>

                    <div class="champs-ligne">
                        <div>
                            <label for="programme">Programme d'études</label>
                            <select id="programme" name="programme">
                                <option value="">-- Choisir --</option>
                                <option value="informatique">Informatique</option>
                                <option value="genie">Génie</option>
                                <option value="administration">Administration</option>
                                <option value="sciences">Sciences de la santé</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label for="session">Nombre de sessions complétées</label>
                            <input type="number" id="session" name="session" min="0" max="12" value="0">
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Ton activité</legend>

                    <label for="activite">Activité choisie *</label>
                    <select id="activite" name="activite" required>
                        <option value="">-- Choisir une activité --</option>
                        <option value="conference">Conférence : l'IA en éducation</option>
                        <option value="atelier">Atelier CV et entrevue</option>
                        <option value="soccer">Tournoi de soccer intérieur</option>
                        <option value="culture">Soirée culturelle internationale</option>
                        <option value="benevolat">Collecte de denrées (bénévolat)</option>
                    </select>

                    <p class="question">Tu participes comment ? *</p>
                    <div class="choix-groupe">
                        <span>
                            <input type="radio" id="seul" name="participation" value="seul" required>
                            <label for="seul" class="choix">Seul(e)</label>
                        </span>
                        <span>
                            <input type="radio" id="groupe" name="participation" value="groupe">
                            <label for="groupe" class="choix">Avec des amis</label>
                        </span>
                    </div>

                    <p class="question">Tu veux recevoir :</p>
                    <div class="choix-groupe">
                        <span>
                            <input type="checkbox" id="rappel" name="preferences" value="rappel">
                            <label for="rappel" class="choix">Un rappel par courriel</label>
                        </span>
                        <span>
                            <input type="checkbox" id="infolettre" name="preferences" value="infolettre">
                            <label for="infolettre" class="choix">L'infolettre du Campus Hub</label>
                        </span>
                    </div>

                    <label for="commentaire">Commentaire ou besoin particulier</label>
                    <textarea id="commentaire" name="commentaire" rows="4" maxlength="300" placeholder="Allergies, accessibilité, questions..."></textarea>
                </fieldset>

                <div class="actions-form">
                    <button type="submit" class="btn primaire">M'inscrire</button>
                    <button type="reset" class="btn">Effacer</button>
                </div>
            </form>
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

    <script src="js/donnees.js"></script>
    <script src="js/inscription.js"></script>
</body>

</html>