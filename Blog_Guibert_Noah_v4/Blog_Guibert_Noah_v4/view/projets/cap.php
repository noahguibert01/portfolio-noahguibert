<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../stages.php" class="back-link">← Retour aux stages</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🏕️ Stage CAP Sports et Nature — Création d'un Intranet de A à Z</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>5 Janvier – 12 Février 2026 (6 semaines)</span></div>
            <div class="meta-badge">🎓 <span>BTS SIO SLAM — 2ème Année</span></div>
            <div class="meta-badge">👤 <span>Stage individuel</span></div>
            <div class="meta-badge">🔧 <span>PHP (MVC) · MySQL · HTML · CSS · JS · HTML2PDF</span></div>
        </div>
        <p class="projet-intro">
            Stage de deuxième année effectué au sein de l'association <strong>CAP Sports et Nature</strong>, base de loisirs située à Saint-Julien-de-Concelles, au bord du plan d'eau du Chêne. Ma mission : concevoir et développer <strong>de A à Z un intranet complet</strong> pour remplacer une gestion du matériel et des locations qui reposait entièrement sur des fichiers Excel éparpillés.
        </p>
    </div>

    <!-- 1. PRÉSENTATION -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Présentation de l'association</h2>
        <div class="info-box">
            <p><strong>CAP Sports et Nature</strong> est une association fondée en 1985 (anciennement Olac Voile), située à Saint-Julien-de-Concelles. Elle propose des activités sportives de pleine nature accessibles à tous — enfants, adultes, personnes en situation de handicap — et rassemble environ <strong>200 adhérents</strong>.</p>
        </div>
        <p>L'association propose plusieurs sections d'activités :</p>
        <ul>
            <li><strong>Voile & Catamaran :</strong> cours et stages sur le plan d'eau du Chêne.</li>
            <li><strong>VTT :</strong> école de VTT pour apprendre à rouler et entretenir son matériel.</li>
            <li><strong>Nautisme :</strong> location de kayaks, paddles et pédalos, surtout en période estivale.</li>
            <li><strong>Autres activités :</strong> tir à l'arc, course d'orientation, sport-santé, team building pour entreprises…</li>
        </ul>
        <p>L'association accueille des écoles, des entreprises pour du team building, et des clients individuels. Elle est structurée autour d'un bureau général (président, vice-président, trésorier, secrétaire), 6 sections sportives, 3 commissions et une équipe de 4 salariés, 2 apprentis et 1 stagiaire.</p>
    </div>

    <!-- 2. CONTEXTE & PROBLÉMATIQUE -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Situation initiale :</strong> Avant mon arrivée, la gestion du matériel (chasubles, balles, plots, kayaks…) et des locations clients était organisée sur <strong>plusieurs fichiers Excel éparpillés</strong>, ce qui entraînait des pertes d'efficacité, des risques de double-location et une visibilité quasi nulle sur l'état des stocks.</p>
        </div>
        <p><strong>Ma mission :</strong> créer un intranet complet hébergé sur le NAS de l'association, avec deux fonctionnalités principales :</p>
        <ul>
            <li>Un <strong>inventaire du matériel</strong> permettant de suivre l'état et la quantité de chaque équipement.</li>
            <li>Un <strong>planning de locations</strong> sous forme de calendrier pour gérer les réservations des clients en temps réel.</li>
        </ul>
        <p>J'ai travaillé en totale autonomie sur la partie développement, avec des points réguliers avec mon tuteur <strong>Nicolas Krouk</strong> pour valider les avancées et ajuster les fonctionnalités.</p>
    </div>

    <!-- 3. MISSIONS RÉALISÉES -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Fonctionnalités développées</h2>

        <p>L'intranet a été développé avec une <strong>architecture MVC</strong> (Modèle-Vue-Contrôleur) pour séparer proprement les responsabilités du code.</p>

        <ul>
            <li>
                <strong>Gestion de l'inventaire (stock matériel) :</strong> tableau listant tout le matériel avec ses détails (nom, catégorie, référence, quantité, état, lieu de stockage, date de vérification, achat nécessaire…). Filtres dynamiques, opérations CRUD complètes (ajout, modification, suppression). Permet à l'équipe de savoir exactement ce qu'elle a en stock et ce qui nécessite une réparation ou un achat.
            </li>
            <li>
                <strong>Planning des locations :</strong> interface calendrier permettant de naviguer jour par jour et de visualiser immédiatement les créneaux occupés pour chaque matériel (ex : Kayak 1, Kayak 2…). Évite les doubles réservations au même créneau.
            </li>
            <li>
                <strong>Formulaire de réservation :</strong> création d'une location avec choix du matériel, nom du client, heures de début/fin et tarif. Calcul automatique du montant en fonction de la durée.
            </li>
            <li>
                <strong>Suivi financier :</strong> calcul automatique des revenus des locations directement depuis le planning.
            </li>
            <li>
                <strong>Génération de contrats PDF :</strong> grâce à la bibliothèque <strong>HTML2PDF</strong>, l'intranet génère automatiquement des contrats de location propres et prêts à l'emploi pour les clients et l'association.
            </li>
        </ul>

        <div class="info-box">
            <p>L'intranet est hébergé sur le <strong>NAS de l'association</strong> (avec l'aide du bénévole Ilian Akrim Gélineau, spécialisé en réseau), accessible depuis le réseau interne de CAP Sports et Nature.</p>
        </div>
    </div>

    <!-- 4. ARCHITECTURE & BDD -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Architecture & Base de données</h2>

        <p>L'intranet suit une architecture <strong>MVC stricte</strong> avec séparation claire entre modèles (requêtes SQL), contrôleurs (logique métier) et vues (HTML/CSS). Voici les principales tables de la base de données :</p>

        <div class="schema-bdd">
            <div class="table-schema">
                <div class="table-schema-header">📦 materiels</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_materiel <span class="field-type">INT</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> id_categorie <span class="field-type">INT</span></div>
                    <div class="table-schema-row">id_nom <span class="field-type">INT</span></div>
                    <div class="table-schema-row">reference <span class="field-type">VARCHAR(50)</span></div>
                    <div class="table-schema-row">date_achat <span class="field-type">DATE</span></div>
                    <div class="table-schema-row">quantite <span class="field-type">VARCHAR(50)</span></div>
                    <div class="table-schema-row">quantite_max <span class="field-type">VARCHAR(50)</span></div>
                    <div class="table-schema-row">etat <span class="field-type">VARCHAR(100)</span></div>
                    <div class="table-schema-row">achat_necessaire <span class="field-type">ENUM</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">📅 locations</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_location <span class="field-type">INT</span></div>
                    <div class="table-schema-row">client_nom <span class="field-type">VARCHAR(100)</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> id_type <span class="field-type">INT</span></div>
                    <div class="table-schema-row">date_location <span class="field-type">DATE</span></div>
                    <div class="table-schema-row">heure_debut <span class="field-type">TIME</span></div>
                    <div class="table-schema-row">heure_fin <span class="field-type">TIME</span></div>
                    <div class="table-schema-row">tarification_30min <span class="field-type">INT</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">🏷️ categories</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_categorie <span class="field-type">INT</span></div>
                    <div class="table-schema-row">nom_categorie <span class="field-type">VARCHAR(50)</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">🚣 types_location</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_type <span class="field-type">INT</span></div>
                    <div class="table-schema-row">nom_type <span class="field-type">VARCHAR(50)</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. DIFFICULTÉS -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Difficultés rencontrées</h2>
        <ul>
            <li>
                <strong>Mauvais respect initial du MVC :</strong> au démarrage du projet, je mélangeais les fonctions du contrôleur et du modèle. En relisant mes cours de BTS, j'ai refactorisé le code pour bien séparer la logique SQL (modèle) de la logique métier (contrôleur), rendant le projet plus propre et maintenable.
            </li>
            <li>
                <strong>Optimisation du CSS :</strong> au fur et à mesure des ajouts de fonctionnalités, le style devenait difficile à gérer (boutons répétés, formulaires incohérents…). J'ai réorganisé le CSS pour garantir une cohérence visuelle sur toutes les pages.
            </li>
            <li>
                <strong>Découverte de HTML2PDF :</strong> première utilisation de cette bibliothèque. La documentation a demandé du temps à comprendre, et plusieurs essais ont été nécessaires pour que les contrats de location générés soient propres et professionnels pour les clients de l'association.
            </li>
        </ul>
    </div>

    <!-- 6. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Technologies & outils utilisés</h2>

        <div class="techno-grid">
            <div class="techno-item">
                <h4>🐘 PHP (MVC)</h4>
                <p>Développement de l'ensemble du site avec une architecture Modèle-Vue-Contrôleur stricte pour séparer données, logique et affichage.</p>
            </div>
            <div class="techno-item">
                <h4>🗄️ MySQL / phpMyAdmin</h4>
                <p>Conception et gestion de la base de données : matériel, locations, catégories, types. Requêtes SQL pour toutes les opérations CRUD.</p>
            </div>
            <div class="techno-item">
                <h4>🌐 HTML / CSS / JS</h4>
                <p>Interface utilisateur des pages inventaire et planning. JavaScript pour rendre le tableau de stock et le calendrier dynamiques.</p>
            </div>
            <div class="techno-item">
                <h4>📄 HTML2PDF</h4>
                <p>Bibliothèque PHP intégrée depuis un .zip pour générer automatiquement les contrats de location en PDF à partir des données PHP.</p>
            </div>
            <div class="techno-item">
                <h4>🖥️ WAMP</h4>
                <p>Serveur local pour développer et tester l'intranet en dehors du réseau de l'association, et le présenter au tuteur lors des points hebdomadaires.</p>
            </div>
            <div class="techno-item">
                <h4>💻 VSCode</h4>
                <p>Éditeur de code principal utilisé pour l'ensemble du développement PHP, HTML, CSS et JavaScript du projet.</p>
            </div>
            <div class="techno-item">
                <h4>🗂️ NAS</h4>
                <p>Hébergement final de l'intranet sur le NAS de l'association, configuré avec l'aide du bénévole réseau Ilian Akrim Gélineau.</p>
            </div>
            <div class="techno-item">
                <h4>📦 Composer</h4>
                <p>Gestionnaire de dépendances PHP utilisé pour la gestion des bibliothèques du projet (vendor).</p>
            </div>
        </div>
    </div>

    <!-- 7. COMPÉTENCES BTS SIO -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Compétences BTS SIO mobilisées</h2>

        <div class="competences-e5">
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Recenser et identifier les ressources numériques</h4>
                    <p>Analyse des besoins de l'association avant de commencer : identification des données à gérer (matériel, locations, catégories), conception de la structure de la base de données MySQL à partir de zéro.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du schéma MLD avec les 5 tables de la base de données utilisé pour l'intranet.</p>
                        <img src="../../assets/preuves/cap-bdd.png" alt="Arborescence projet CAP" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Gérer des sauvegardes</h4>
                    <p>Sauvegarde régulière du projet sur le poste de travail et transmission du code source à l'association en fin de stage pour assurer la continuité après mon départ.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'arborescence du projet (dossiers app/controllers, models, views, public) montrant la structure complète du code livré.</p>
                        <img src="../../assets/preuves/cap-code.png" alt="Arborescence projet CAP" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Participer à l'évolution d'un site Web exploitant les données de l'organisation</h4>
                    <p>Développement d'un intranet complet exploitant les données internes de CAP (matériel, locations, revenus) — pages dynamiques en PHP/MySQL accessibles depuis le réseau interne via le NAS.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 3 (Fonctionnalités développées) — Captures d'écran des page inventaire et planning.</p>
                        <img src="../../assets/preuves/cap-location.png" alt="Arborescence projet CAP" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/cap-stock.png" alt="Arborescence projet CAP" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Discussions régulières avec le tuteur Nicolas Krouk pour comprendre les besoins de l'association, définir les fonctionnalités prioritaires et cadrer le périmètre du projet sur 6 semaines.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de la page d'accueil de l'intranet (avec les deux blocs "État du matériel" et "Gestion des locations") montrant que les tâches ont été respectées.</p>
                        <img src="../../assets/preuves/cap-objectifs.png" alt="Accueil intranet CAP" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Planifier les activités</h4>
                    <p>Organisation personnelle du travail sur 6 semaines : développement par fonctionnalités successives (base MVC → inventaire → planning → calcul revenus → PDF), avec points hebdomadaires pour valider chaque livrable.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Les rapports hebdomadaire du stage.</p>
                        <a href="../../rapports/cap-rapport1.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 1
                        </a>
                         <a href="../../rapports/cap-rapport2.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 2
                        </a>
                         <a href="../../rapports/cap-rapport3.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 3
                        </a>
                         <a href="../../rapports/cap-rapport4.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 4
                        </a>
                         <a href="../../rapports/cap-rapport5.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 5
                        </a>
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Réaliser les tests d'intégration et d'acceptation d'un service</h4>
                    <p>Validation de chaque fonctionnalité en local via WAMP avant présentation au tuteur : tests des opérations CRUD de l'inventaire, du planning (double réservation impossible), du calcul des revenus et de la génération PDF des contrats.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du planning avec une réservation créée et visible, et d'un contrat PDF généré automatiquement par l'intranet.</p>
                        <img src="../../assets/preuves/cap-test.png" alt="Tests intranet CAP" class="preuve-img" onerror="this.style.display='none'">
                        <a href="../../rapports/Contrat_Hubert.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Contrat de test (Hubert)
                        </a>
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Déployer un service</h4>
                    <p>Mise en ligne de l'intranet sur le NAS de l'association avec l'aide du bénévole réseau Ilian Akrim Gélineau — l'outil est accessible depuis le réseau interne de CAP Sports et Nature.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'intranet ouvert depuis le NAS.</p>
                        <img src="../../assets/preuves/cap-accueil.png" alt="Intranet CAP sur NAS" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Mettre en place son environnement d'apprentissage personnel</h4>
                    <p>Apprentissage autonome de la bibliothèque HTML2PDF via sa documentation officielle pour générer les contrats de location en PDF — technologie non vue en cours, intégrée depuis zéro en lisant la doc.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Contrat de location PDF généré automatiquement avec HTML2PDF.</p>
                        <a href="../../rapports/Contrat_Hubert.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Contrat de test (Hubert)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 8. BILAN -->
    <div class="section-bloc">
        <h2><span class="section-num">8</span> Bilan</h2>

        <div class="bilan-grid">
            <div class="bilan-card positif">
                <h4>✓ Ce qui a été réalisé</h4>
                <ul>
                    <li>Inventaire matériel complet (CRUD + filtres)</li>
                    <li>Planning des locations (calendrier dynamique)</li>
                    <li>Calcul automatique des revenus</li>
                    <li>Génération de contrats PDF (HTML2PDF)</li>
                    <li>Architecture MVC propre et maintenable</li>
                    <li>Projet validé par le tuteur Nicolas Krouk</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Point en suspens</h4>
                <ul>
                    <li>Installation finale sur le NAS non réalisée personnellement (confiée à l'association après le stage)</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Architecture MVC appliquée en conditions réelles</li>
                    <li>Intégration d'une bibliothèque externe (HTML2PDF)</li>
                    <li>Gestion de projet autonome de A à Z</li>
                    <li>Compréhension des besoins métier d'une association</li>
                    <li>Optimisation CSS à grande échelle</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Apports personnels</h4>
                <ul>
                    <li>Confiance dans la création de projets complets</li>
                    <li>Savoir lire et appliquer une documentation technique</li>
                    <li>Rigueur dans l'organisation d'un code propre</li>
                    <li>Répondre aux attentes réelles d'un client/tuteur</li>
                </ul>
            </div>
        </div>

        <a href="../../rapports/Rapport_Stage_Cap.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le rapport de stage complet
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>
