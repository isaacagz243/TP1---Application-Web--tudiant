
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
                    <li><a href="activites.php" class="active">Activités</a></li>
                    <li><a href="inscription.php">Inscription</a></li>
                    <li><a href="gestion.php">Gestion</a></li>
                </ul>
            </nav> 
        </div>
    </header>

    <main id="catalogue">

        <h2>Catalogue d'activités</h2>
        <p class="intro">Voici les activités offertes ce trimestre au Campus Hub. Il y a des activités universitaires (liées aux cours) et parauniversitaires (sport, culture, vie étudiante). Pour participer, choisis une activité et remplis le <a href="inscription.html">formulaire d'inscription</a>.</p>

        <!-- Tableau resume des activites -->
        <section id="resume">
            <h3>Résumé des activités</h3>
            <table>
                <center>
                    <p>Activités du trimestre d'automne 2026</p>
                </center>
                <tr>
                    <th>Activité</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Places</th>
                </tr>
                <tr>
                    <td><a href="detail.html?id=conference">Conférence : l'IA en éducation</a></td>
                    <td>Universitaire</td>
                    <td>29 octobre 2026</td>
                    <td>Pavillon Ringuet, salle 1012</td>
                    <td>80</td>
                </tr>
                <tr>
                    <td><a href="detail.html?id=atelier">Atelier CV et entrevue</a></td>
                    <td>Universitaire</td>
                    <td>5 novembre 2026</td>
                    <td>Pavillon Albert-Tessier</td>
                    <td>25</td>
                </tr>
                <tr>
                    <td><a href="detail.html?id=soccer">Tournoi de soccer intérieur</a></td>
                    <td>Parauniversitaire</td>
                    <td>8 novembre 2026</td>
                    <td>CAPS (gymnase)</td>
                    <td>48</td>
                </tr>
                <tr>
                    <td><a href="detail.html?id=culture">Soirée culturelle internationale</a></td>
                    <td>Parauniversitaire</td>
                    <td>14 novembre 2026</td>
                    <td>Café étudiant</td>
                    <td>120</td>
                </tr>
                <tr>
                    <td><a href="detail.html?id=benevolat">Collecte de denrées (bénévolat)</a></td>
                    <td>Parauniversitaire</td>
                    <td>21 novembre 2026</td>
                    <td>Hall principal</td>
                    <td>30</td>
                </tr>
            </table>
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

