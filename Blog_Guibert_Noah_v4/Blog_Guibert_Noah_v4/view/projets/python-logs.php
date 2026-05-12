<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🐍 Analyse de Logs — Python & SQL</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>06 janvier – 12 janvier 2025</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 1ère année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>En binôme (Nolann Ancelin)</span></div>
            <div class="meta-badge">⏱️ <span>1 semaine</span></div>
        </div>
        <p class="projet-intro">
            Projet réalisé en première année de BTS SIO SLAM. L'objectif était de mettre en place un système complet d'analyse de logs réseau : génération de pseudonymes via Python, création et administration d'une base de données MariaDB sous Linux, analyse des fichiers de logs, et génération automatique de scripts SQL d'insertion.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Situation :</strong> Dans une entreprise, un serveur proxy enregistre toutes les connexions réseau des employés dans des fichiers de logs texte. Ces fichiers bruts contiennent des informations sensibles (adresses IP, URLs consultées, méthodes HTTP). L'objectif est de traiter ces données pour les stocker dans une base de données exploitable, tout en anonymisant les identités des utilisateurs.</p>
        </div>
        <p>Ce projet m'a permis de travailler sur trois axes complémentaires :</p>
        <ul>
            <li>Anonymisation des données personnelles via génération de pseudonymes en Python</li>
            <li>Conception et administration d'une base de données relationnelle sous MariaDB/MySQL</li>
            <li>Automatisation de l'insertion de données via des scripts Python générant du SQL</li>
        </ul>
    </div>

    <!-- 2. CAHIER DES CHARGES -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Cahier des Charges</h2>
        <p>Le projet était organisé en 9 étapes progressives :</p>
        <ul>
            <li><strong>Étape 1 :</strong> Python — Générer des pseudonymes à partir d'un fichier CSV (nom, prénom, année de naissance)</li>
            <li><strong>Étape 2 :</strong> Configurer un serveur MariaDB sur machine virtuelle Linux (vSphere, Rocky Linux)</li>
            <li><strong>Étape 3 :</strong> Créer la base de données <code>logs_web</code> avec les tables <code>employes</code> et <code>journaux_acces</code></li>
            <li><strong>Étape 4 :</strong> Gérer les droits utilisateurs SQL (<code>utilog</code> lecture seule, <code>gestionlog</code> CRUD)</li>
            <li><strong>Étape 5 :</strong> Python — Analyser les fichiers de logs pour identifier les URLs les plus consultées par utilisateur</li>
            <li><strong>Étape 6 :</strong> Valider l'analyse en testant les droits à distance via phpMyAdmin</li>
            <li><strong>Étape 7 :</strong> Python — Générer automatiquement des scripts SQL d'insertion depuis les fichiers logs</li>
            <li><strong>Étape 8 :</strong> Importer et tester les scripts SQL en base de données</li>
            <li><strong>Étape 9 :</strong> Rédiger un mode opératoire complet</li>
        </ul>
        <p><strong>Contrainte technique :</strong> Accès à phpMyAdmin limité à l'IP de la VM Linux configurée sur le réseau vSphere Plot-J-517.</p>
    </div>

    <!-- 3. CONCEPTION -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Conception — Structure de la Base de Données</h2>
        <p>La base de données <strong>logs_web</strong> comprend deux tables liées par une clé étrangère sur l'adresse IP :</p>

        <div class="schema-bdd">
            <div class="table-schema">
                <div class="table-schema-header">📋 employes</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_employes <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row">nom <span class="field-type">VARCHAR(50)</span></div>
                    <div class="table-schema-row">prenom <span class="field-type">VARCHAR(50)</span></div>
                    <div class="table-schema-row">email <span class="field-type">VARCHAR(100) UNIQUE</span></div>
                    <div class="table-schema-row">adresse_ip <span class="field-type">VARCHAR(15) UNIQUE</span></div>
                    <div class="table-schema-row">date_creation <span class="field-type">DATETIME</span></div>
                    <div class="table-schema-row">date_modif <span class="field-type">DATETIME</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">📋 journaux_acces</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_acces <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> adresse_ip_employe <span class="field-type">VARCHAR(15)</span></div>
                    <div class="table-schema-row">horodatage <span class="field-type">DATETIME NOT NULL</span></div>
                    <div class="table-schema-row">url_consultee <span class="field-type">TEXT NOT NULL</span></div>
                    <div class="table-schema-row">methode_http <span class="field-type">VARCHAR(10)</span></div>
                    <div class="table-schema-row">code_reponse <span class="field-type">INT</span></div>
                    <div class="table-schema-row">date_creation <span class="field-type">DATETIME</span></div>
                </div>
            </div>
        </div>

        <p style="margin-top:15px; color:#94a3b8; font-size:0.9rem;">La clé étrangère <code>CONSTRAINT fk_adresse_ip FOREIGN KEY (adresse_ip_employe) REFERENCES employes(adresse_ip)</code> garantit l'intégrité référentielle entre les deux tables.</p>
    </div>

    <!-- 4. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Python 3</h4>
                <p>Langage principal pour le traitement des fichiers texte, la génération de pseudonymes et la création des scripts SQL d'insertion automatique.</p>
            </div>
            <div class="techno-item">
                <h4>MariaDB / SQL</h4>
                <p>SGBD utilisé pour stocker les logs. Choix justifié par la compatibilité MySQL, la gestion des droits utilisateurs, et l'accès via phpMyAdmin.</p>
            </div>
            <div class="techno-item">
                <h4>Linux (Rocky Linux)</h4>
                <p>Environnement serveur de la VM. Configuration réseau, renommage machine, activation de l'accès distant à MariaDB.</p>
            </div>
            <div class="techno-item">
                <h4>vSphere</h4>
                <p>Outil de virtualisation utilisé pour configurer les machines virtuelles et le VLan réseau (Plot-J-517).</p>
            </div>
            <div class="techno-item">
                <h4>phpMyAdmin</h4>
                <p>Interface graphique pour administrer la base de données, tester les requêtes SQL et vérifier les droits des utilisateurs.</p>
            </div>
            <div class="techno-item">
                <h4>Visual Studio Code</h4>
                <p>IDE utilisé pour l'écriture des scripts Python, avec exécution et débogage en local.</p>
            </div>
        </div>
    </div>

    <!-- 5. CODE SIGNIFICATIF -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Extraits de Code Significatifs</h2>

        <h3 style="color:var(--text); font-size:1rem; margin:20px 0 10px;">5.1 — Génération de pseudonymes (Python)</h3>
        <div class="code-block">
            <div class="code-block-header">
                pseudo.py — Génération de pseudonymes depuis un fichier CSV
                <span class="lang-badge">Python</span>
            </div>
            <pre>
<span class="keyword">import</span> random

listeperso = []
pseudos = []

<span class="comment"># Lecture des données depuis le fichier d'entrée</span>
<span class="keyword">with</span> <span class="func">open</span>(<span class="string">"testEntree.txt"</span>, <span class="string">"r"</span>) <span class="keyword">as</span> fichier:
    ligne = fichier.readline()
    <span class="keyword">while</span> ligne:
        listeperso.<span class="func">append</span>(ligne.<span class="func">strip</span>())  <span class="comment"># Nettoyage des espaces</span>
        ligne = fichier.readline()

<span class="comment"># Génération des pseudos à partir des données lues</span>
<span class="keyword">for</span> nomx <span class="keyword">in</span> listeperso:
    prenom, nom_de_famille, date = nomx.<span class="func">split</span>(<span class="string">";"</span>)
    prenom = prenom[:<span class="string">1</span>].<span class="func">lower</span>()           <span class="comment"># 1ère lettre du prénom</span>
    nom_de_famille = nom_de_famille[:<span class="string">3</span>].<span class="func">lower</span>()  <span class="comment"># 3 premières lettres du nom</span>
    date = <span class="string">2025</span> - <span class="func">int</span>(date)              <span class="comment"># Calcul de l'âge</span>
    rdm = random.<span class="func">randint</span>(<span class="string">10</span>, <span class="string">99</span>)         <span class="comment"># Nombre aléatoire 2 chiffres</span>
    pseudos.<span class="func">append</span>(prenom + nom_de_famille + <span class="func">str</span>(date) + <span class="func">str</span>(rdm))

<span class="comment"># Écriture des pseudos dans le fichier de sortie</span>
<span class="keyword">with</span> <span class="func">open</span>(<span class="string">"testSortie.txt"</span>, <span class="string">"w"</span>) <span class="keyword">as</span> fichier:
    <span class="keyword">for</span> pseudox <span class="keyword">in</span> pseudos:
        fichier.<span class="func">write</span>(pseudox + <span class="string">"\n"</span>)
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le script lit un fichier CSV (Prénom;Nom;AnnéeNaissance), découpe chaque ligne, et génère un pseudonyme en combinant : 1ère lettre du prénom + 3 premières lettres du nom + âge calculé + nombre aléatoire à 2 chiffres. Exemple : <code>Emile;ZOLA;1840</code> → <code>ezol18534</code>. L'aléatoire prévient les collisions entre pseudos identiques.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.2 — Création des utilisateurs SQL avec droits différenciés</h3>
        <div class="code-block">
            <div class="code-block-header">
                Commandes SQL — Gestion des droits utilisateurs
                <span class="lang-badge">SQL</span>
            </div>
            <pre>
<span class="comment">-- Utilisateur lecture seule (consultation des logs uniquement)</span>
<span class="keyword">CREATE USER</span> <span class="string">'utilog'</span> <span class="keyword">IDENTIFIED BY</span> <span class="string">'utilog'</span>;
<span class="keyword">GRANT SELECT ON</span> logs_web.* <span class="keyword">TO</span> <span class="string">'utilog'</span>;

<span class="comment">-- Utilisateur gestion complète (CRUD sur toutes les tables)</span>
<span class="keyword">CREATE USER</span> <span class="string">'gestionlog'</span> <span class="keyword">IDENTIFIED BY</span> <span class="string">'gestionlog'</span>;
<span class="keyword">GRANT INSERT, UPDATE, DELETE, SELECT ON</span> logs_web.* <span class="keyword">TO</span> <span class="string">'gestionlog'</span>;

<span class="comment">-- Vérification : gestionlog ne peut PAS créer de tables</span>
<span class="comment">-- #1142 - La commande CREATE est interdite à l'utilisateur gestionlog</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Deux profils d'accès sont définis selon le principe du moindre privilège. <code>utilog</code> peut uniquement lire (SELECT) — utile pour des rapports. <code>gestionlog</code> peut insérer, modifier et supprimer — nécessaire pour alimenter la base. Ni l'un ni l'autre ne peut modifier la structure de la base (pas de CREATE/DROP), ce qui protège l'intégrité du schéma.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.3 — Analyse des URLs les plus consultées par utilisateur</h3>
        <div class="code-block">
            <div class="code-block-header">
                url_par_utilisateur.py — Analyse des logs par IP
                <span class="lang-badge">Python</span>
            </div>
            <pre>
<span class="comment"># Récupération des IP uniques présentes dans les logs</span>
ipusers = []
<span class="keyword">for</span> logsx <span class="keyword">in</span> listelogs:
    <span class="keyword">if</span> logsx.<span class="func">split</span>()[<span class="string">1</span>] <span class="keyword">not in</span> ipusers:
        ipusers.<span class="func">append</span>(logsx.<span class="func">split</span>()[<span class="string">1</span>])  <span class="comment"># Évite les doublons</span>

<span class="comment"># Pour chaque IP, trouver l'URL la plus visitée</span>
<span class="keyword">for</span> k <span class="keyword">in</span> ipusers:
    element_max = <span class="keyword">None</span>
    occurrence_max = <span class="string">0</span>
    urlvisited = []

    <span class="keyword">for</span> logsx <span class="keyword">in</span> listelogs:
        <span class="keyword">if</span> logsx.<span class="func">split</span>()[<span class="string">1</span>] == ipusers[d - <span class="string">1</span>]:
            urlvisited.<span class="func">append</span>(logsx.<span class="func">split</span>()[<span class="string">4</span>])  <span class="comment"># Extraction de l'URL</span>

    <span class="keyword">for</span> element <span class="keyword">in</span> <span class="func">set</span>(urlvisited):
        count = urlvisited.<span class="func">count</span>(element)
        <span class="keyword">if</span> count > occurrence_max:
            element_max = element
            occurrence_max = count

    <span class="func">print</span>(f<span class="string">"Pour l'utilisateur {ipusers[d-1]}, le site le plus visité est {element_max}, pour un total de {occurrence_max} visites."</span>)
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le script extrait d'abord toutes les adresses IP uniques du fichier de logs (champ [1] de chaque ligne). Pour chacune, il filtre toutes les lignes correspondant à cette IP, extrait l'URL (champ [4]) et compte les occurrences. L'URL avec le compteur le plus élevé est retenue et affichée. Résultat : identification du site le plus fréquenté par chaque employé.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.4 — Requête SQL de classement des visites</h3>
        <div class="code-block">
            <div class="code-block-header">
                Requête SQL — Classement des URLs par employé
                <span class="lang-badge">SQL</span>
            </div>
            <pre>
<span class="keyword">SELECT</span>
    employes.id_employes,
    journaux_acces.url_consultee,
    <span class="func">COUNT</span>(journaux_acces.url_consultee) <span class="keyword">AS</span> nb_visite
<span class="keyword">FROM</span> journaux_acces
<span class="keyword">INNER JOIN</span> employes
    <span class="keyword">ON</span> employes.adresse_ip = journaux_acces.adresse_ip_employe
<span class="keyword">GROUP BY</span>
    journaux_acces.url_consultee,
    employes.id_employes
<span class="keyword">ORDER BY</span>
    employes.id_employes,
    <span class="func">COUNT</span>(journaux_acces.url_consultee) <span class="keyword">DESC</span>;
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Cette requête joint les deux tables sur l'adresse IP (lien employé ↔ accès), groupe les résultats par URL et par employé pour compter les visites (<code>COUNT</code>), et trie d'abord par employé puis par nombre de visites décroissant. Résultat : pour chaque employé, toutes les URLs visitées classées du plus au moins fréquenté. La requête a retourné 116 lignes sur les données importées (3729 entrées en base).
        </div>
    </div>

    <!-- 6. RÉSULTATS -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Résultats Obtenus</h2>
        <div class="info-box">
            <p>✅ <strong>Base de données opérationnelle</strong> — 3729 entrées importées dans <code>journaux_acces</code> depuis les fichiers logs proxy de 3 journées.</p>
            <p>✅ <strong>Scripts Python fonctionnels</strong> — Génération correcte des pseudonymes, analyse des URLs, et création automatique des fichiers <code>.sql</code> d'insertion.</p>
            <p>✅ <strong>Droits utilisateurs validés</strong> — Tests réalisés en local et à distance : <code>utilog</code> ne peut que lire, <code>gestionlog</code> ne peut pas créer de tables (erreur #1142 confirmée).</p>
            <p>✅ <strong>Requête SQL de classement validée</strong> — 116 lignes de résultats correctement groupées et ordonnées par employé et nombre de visites.</p>
        </div>
        <p>Exemple de résultats d'analyse pour l'employé n°1 : <strong>google.fr</strong> (735 visites), imdb.com (693), netflix.com (679)...</p>
    </div>

    <!-- 7. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Le projet était découpé en 9 étapes numérotées avec des livrables précis. Nous avons dû lire et comprendre chaque étape avant de coder, en planifiant l'ordre des tâches (configuration VM, création BDD pour moi, scripts Python pour mon binôme, requêtes SQL pour moi).</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir la section numéro 2. Ou ci-dessous le livrable fourni.</p>
                        <img src="../../assets/preuves/python-objectifs.png" alt="Sujet Python étapes" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Mettre en place son environnement d'apprentissage personnel</h4>
                    <p>Mise en pratique de Python (traitement de fichiers texte, listes) et de MariaDB sous Linux, administrée via phpMyAdmin — technologies abordées en même temps pour la première fois, et fait également parti de notre tout premier projet.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir la section numéro 5 (code Python et SQL)</p>
                        <img src="../../assets/preuves/python-env.png" alt="Script Python ou phpMyAdmin" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- 8. BILAN -->
    <div class="section-bloc">
        <h2><span class="section-num">8</span> Bilan Critique</h2>
        <div class="bilan-grid">
            <div class="bilan-card positif">
                <h4>✓ Points positifs</h4>
                <ul>
                    <li>Projet terminé dans les délais impartis</li>
                    <li>Scripts Python fonctionnels et bien commentés</li>
                    <li>Base de données correctement structurée avec clé étrangère</li>
                    <li>Droits utilisateurs validés en local et à distance</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Configuration du VLan vSphere pour l'accès distant à phpMyAdmin</li>
                    <li>Gestion des lignes mal formatées dans les fichiers logs (ValueError)</li>
                    <li>Comprendre la contrainte FOREIGN KEY et l'ordre d'insertion</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Ajouter une interface graphique au script d'analyse Python</li>
                    <li>Gérer les erreurs de parsing de façon plus robuste (regex)</li>
                    <li>Mettre en place des index SQL pour accélérer les requêtes sur grande volumétrie</li>
                    <li>Automatiser l'import SQL (cron job Linux)</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Traitement de fichiers texte en Python</li>
                    <li>Administration MariaDB sous Linux</li>
                    <li>Gestion des droits utilisateurs SQL</li>
                    <li>Requêtes SQL avancées (JOIN, GROUP BY, ORDER BY)</li>
                    <li>Virtualisation réseau (vSphere, VLan)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- RAPPORT -->
    <div class="section-bloc">
        <h2><span class="section-num">9</span> Document Associé</h2>
        <p>Le compte-rendu complet du projet (18 pages) détaille toutes les étapes avec captures d'écran, code source annoté et mode opératoire d'utilisation.</p>
        <a href="../../rapports/Projet-python.pdf" target="_blank" class="btn-rapport-detail">
            📄 Télécharger le compte-rendu complet (PDF)
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>
