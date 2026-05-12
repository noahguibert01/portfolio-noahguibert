<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🌐 Intranet Corpany — PHP / SQL / HTML / CSS</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>Janvier – Mai 2025</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 1ère année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>Groupe de 4 (Guibert, Heymad, Charly, Garence)</span></div>
            <div class="meta-badge">🔧 <span>PHP · SQL · HTML · CSS · JS · GitLab</span></div>
        </div>
        <p class="projet-intro">
            Projet de groupe réalisé en première année de BTS SIO SLAM sur plusieurs semaines (AP). L'objectif était de concevoir et développer de A à Z un intranet d'entreprise pour <strong>Corpany</strong>, une société fictive spécialisée dans les solutions technologiques pour l'éducation. Le projet couvre l'étude de marché, la conception UML, le développement web full-stack et le déploiement.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Client fictif :</strong> Corpany — entreprise spécialisée dans les solutions technologiques pour l'éducation. Elle a besoin d'un intranet interne pour centraliser les outils, faciliter la collaboration entre équipes et gérer les accès selon les profils utilisateurs (Administrateur, RH, Gestionnaire de contenu, Support...).</p>
        </div>
        <p>La problématique principale était de créer un système sécurisé avec authentification, gestion des droits par groupe, et administration complète des utilisateurs — tout en respectant une charte graphique professionnelle et en gérant le projet en équipe via GitLab.</p>
        <ul>
            <li><strong>Mission 1 :</strong> Étude de marché (SharePoint, Google Sites, Jive...) et chiffrage des coûts</li>
            <li><strong>Missions suivantes :</strong> Maquettage, conception BDD, développement itératif, tests</li>
            <li><strong>Livrable final :</strong> Application web fonctionnelle avec authentification, gestion des utilisateurs, actualités et gestion documentaire</li>
        </ul>
    </div>

    <!-- 2. CAHIER DES CHARGES -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Cahier des Charges</h2>
        <p>Les fonctionnalités à développer ont été identifiées lors de l'étude de marché initiale :</p>
        <ul>
            <li><strong>Authentification :</strong> Page de connexion sécurisée avec vérification en base de données — les comptes sont créés uniquement par un administrateur</li>
            <li><strong>Gestion des utilisateurs (Admin) :</strong> Ajouter, modifier, supprimer un utilisateur avec choix du groupe — liste rafraîchie dynamiquement</li>
            <li><strong>Droits différenciés par groupe :</strong> Page d'accueil et fonctionnalités adaptées selon le groupe (Admin, RH, Gestionnaire, Support)</li>
            <li><strong>Actualités :</strong> Affichage d'actualités sur la page d'accueil, gérables depuis une interface dédiée</li>
            <li><strong>Gestion documentaire :</strong> Dépôt, consultation et suppression de fichiers via une interface "Mes Documents"</li>
            <li><strong>Déconnexion :</strong> Destruction de la session PHP avec redirection vers la page de connexion</li>
            <li><strong>GitLab :</strong> Dépôt versionné avec branches par mission, gestion collaborative du code</li>
        </ul>
        <p><strong>Contrainte technique :</strong> Stack PHP/MySQL sur serveur Laragon (local), hébergement futur prévu. Respect de la charte graphique Corpany (logo, couleurs d'entreprise).</p>
    </div>

    <!-- 3. CONCEPTION -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Conception — Modélisation UML & Base de Données</h2>

        <p>La conception a démarré par un <strong>diagramme de cas d'utilisation (Use Case)</strong> réalisé sur Draw.io, puis un <strong>diagramme UML relationnel</strong> sur Umbrello pour modéliser la base de données.</p>

        <div class="info-box">
            <strong>Acteurs identifiés dans le diagramme de cas d'utilisation :</strong><br>
            <ul style="margin:10px 0 0; padding-left:18px;">
                <li><strong>Utilisateur non connecté</strong> → Connexion uniquement</li>
                <li><strong>Equipe Support</strong> → Connexion, actualités, navigation accueil</li>
                <li><strong>Gestionnaire de Contenu</strong> → Connexion, actualités, outils, formation</li>
                <li><strong>Ressource Humaine</strong> → Connexion, actualités, coin RH, outils</li>
                <li><strong>Administrateur</strong> → Tous les droits, dont gestion des utilisateurs</li>
            </ul>
        </div>

        <p>La base de données a été conçue en deux itérations sur Umbrello/Draw.io :</p>

        <div class="schema-bdd">
            <div class="table-schema">
                <div class="table-schema-header">📋 users</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_users <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row">nom <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">prenom <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">identifiant <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">mdp <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">date_creation <span class="field-type">DATE</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> id_groups <span class="field-type">INT</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">📋 groups</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_groupe <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row">nom_groupe <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">role <span class="field-type">VARCHAR</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">📋 actualite</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_actualite <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row">titre_actualite <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">actualite <span class="field-type">LONGTEXT</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> id_groupe <span class="field-type">INT</span></div>
                </div>
            </div>
        </div>

        <p style="margin-top:15px; color:#94a3b8; font-size:0.9rem;">La table <code>actualite</code> a été ajoutée en mission 9 pour permettre des actualités propres à chaque groupe, liée à <code>groups</code> par clé étrangère (relation 1 groupe → 1..* actualités).</p>
    </div>

    <!-- 4. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>PHP (PDO)</h4>
                <p>Langage serveur pour toute la logique métier : authentification, gestion des sessions, requêtes SQL via PDO avec requêtes préparées pour sécuriser les accès.</p>
            </div>
            <div class="techno-item">
                <h4>MySQL</h4>
                <p>SGBD stockant les utilisateurs, groupes et actualités. Administré via phpMyAdmin avec gestion des relations et des droits.</p>
            </div>
            <div class="techno-item">
                <h4>HTML / CSS</h4>
                <p>Structure et mise en forme de toutes les pages. CSS organisé en fichiers séparés par page (StyleAdmin.css, StyleAdministration.css...) pour la maintenabilité.</p>
            </div>
            <div class="techno-item">
                <h4>JavaScript</h4>
                <p>Gestion des modales (ouverture/fermeture formulaire Modifier), gestion documentaire asynchrone (actualites-manager.js, document-manager.js).</p>
            </div>
            <div class="techno-item">
                <h4>GitLab</h4>
                <p>Versioning collaboratif du code avec branches par mission. Permettait de travailler en parallèle sans conflit et de conserver l'historique des modifications.</p>
            </div>
            <div class="techno-item">
                <h4>Laragon / Umbrello / Draw.io</h4>
                <p>Laragon pour le serveur local Apache/PHP/MySQL. Umbrello et Draw.io pour la modélisation UML des diagrammes de classes et de cas d'utilisation.</p>
            </div>
        </div>
    </div>

    <!-- 5. CODE -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Extraits de Code Significatifs</h2>

        <h3 style="color:var(--text); font-size:1rem; margin:20px 0 10px;">5.1 — Connexion à la base de données via PDO (ConnexionBase.php)</h3>
        <div class="code-block">
            <div class="code-block-header">
                ConnexionBase.php — Connexion PDO sécurisée
                <span class="lang-badge">PHP</span>
            </div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="comment">// Paramètres de connexion à la base corpany_projet_intranet</span>
$db     = <span class="string">"corpany_projet_intranet"</span>;
$dbhost = <span class="string">"localhost"</span>;
$dbport = <span class="string">3306</span>;
$dbuser = <span class="string">"root"</span>;
$dbpasswd = <span class="string">"joliverie"</span>;

<span class="keyword">try</span> {
    <span class="comment">// Connexion via PDO avec gestion du charset UTF-8</span>
    $connexion = <span class="keyword">new</span> <span class="func">PDO</span>(
        <span class="string">'mysql:host='</span>.$dbhost.<span class="string">';port='</span>.$dbport.<span class="string">';dbname='</span>.$db,
        $dbuser, $dbpasswd
    );
    $connexion-><span class="func">exec</span>(<span class="string">"SET CHARACTER SET utf8"</span>);
    <span class="comment">// Mode erreur : exception levée si requête invalide</span>
    $connexion-><span class="func">setAttribute</span>(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} <span class="keyword">catch</span> (PDOException $e) {
    <span class="keyword">echo</span> <span class="string">"Erreur de connexion : "</span> . $e-><span class="func">getMessage</span>();
    <span class="func">die</span>();
}
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> La connexion utilise <strong>PDO</strong> (PHP Data Objects) plutôt que MySQLi — PDO est plus portable et permet d'utiliser les requêtes préparées sur plusieurs SGBD. Le mode <code>ERRMODE_EXCEPTION</code> transforme toutes les erreurs SQL en exceptions PHP catchables, ce qui évite des erreurs silencieuses en production. Le fichier est inclus via <code>include</code> dans toutes les pages nécessitant un accès BDD.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.2 — Authentification avec vérification de session (insertion.php)</h3>
        <div class="code-block">
            <div class="code-block-header">
                insertion.php — Vérification des identifiants et redirection par rôle
                <span class="lang-badge">PHP</span>
            </div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">session_start</span>();

<span class="comment">// Récupération sécurisée des données du formulaire POST</span>
$username = $_POST[<span class="string">'nom_users'</span>];
$password = $_POST[<span class="string">'mdp_users'</span>];

<span class="comment">// Requête préparée : le "?" évite les injections SQL</span>
$stmt = $conn-><span class="func">prepare</span>(<span class="string">"SELECT * FROM users WHERE nom_users = ?"</span>);
$stmt-><span class="func">bind_param</span>(<span class="string">"s"</span>, $username);
$stmt-><span class="func">execute</span>();
$result = $stmt-><span class="func">get_result</span>();

<span class="keyword">if</span> ($result->num_rows > 0) {
    $user = $result-><span class="func">fetch_assoc</span>();

    <span class="keyword">if</span> ($password == $user[<span class="string">'mdp_users'</span>]) {
        <span class="comment">// Stockage des infos en session après authentification réussie</span>
        $_SESSION[<span class="string">'user_id'</span>]  = $user[<span class="string">'id'</span>];
        $_SESSION[<span class="string">'username'</span>] = $user[<span class="string">'nom_users'</span>];

        <span class="comment">// Redirection selon le rôle de l'utilisateur</span>
        <span class="keyword">if</span> ($user[<span class="string">'role'</span>] == <span class="string">'admin'</span>) {
            <span class="func">header</span>(<span class="string">"Location: index_admin.php"</span>);
        } <span class="keyword">else</span> {
            <span class="func">header</span>(<span class="string">"Location: index.php"</span>);
        }
        <span class="func">exit</span>;
    }
}

<span class="comment">// Authentification échouée → message d'erreur en session</span>
$_SESSION[<span class="string">'error'</span>] = <span class="string">"Nom d'utilisateur ou mot de passe incorrect"</span>;
<span class="func">header</span>(<span class="string">"Location: creationDeCompte.html"</span>);
<span class="func">exit</span>;
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Après vérification du couple identifiant/mot de passe, les informations de l'utilisateur sont stockées en <strong>session PHP</strong> (<code>$_SESSION</code>). La redirection se fait ensuite selon le rôle : un administrateur est envoyé sur <code>index_admin.php</code>, un utilisateur standard sur <code>index.php</code>. En production, le mot de passe devrait être hashé avec <code>password_hash()</code> et vérifié avec <code>password_verify()</code> — point d'amélioration identifié dans le code source.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.3 — Gestion CRUD des utilisateurs (Administration.php)</h3>
        <div class="code-block">
            <div class="code-block-header">
                Administration.php — Suppression et mise à jour d'un utilisateur
                <span class="lang-badge">PHP</span>
            </div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">include</span> <span class="string">'php/connexion.php'</span>;

<span class="comment">// === SUPPRESSION ===</span>
<span class="keyword">if</span> (<span class="func">isset</span>($_POST[<span class="string">'id'</span>]) && <span class="func">isset</span>($_POST[<span class="string">'delete'</span>])) {
    $id   = $_POST[<span class="string">'id'</span>];
    $stmt = $connexion-><span class="func">prepare</span>(<span class="string">"DELETE FROM users WHERE id_users = ?"</span>);
    $stmt-><span class="func">execute</span>([$id]);
    <span class="keyword">echo</span> <span class="string">"&lt;script&gt;window.location.href = 'Administration.php';&lt;/script&gt;"</span>;
    <span class="func">exit</span>();
}

<span class="comment">// === MISE À JOUR ===</span>
<span class="keyword">if</span> (<span class="func">isset</span>($_POST[<span class="string">'update'</span>])) {
    $id          = $_POST[<span class="string">'user_id'</span>];
    $nom         = $_POST[<span class="string">'nom'</span>];
    $prenom      = $_POST[<span class="string">'prenom'</span>];
    $identifiant = $_POST[<span class="string">'identifiant'</span>];
    $id_groups   = $_POST[<span class="string">'id_groups'</span>];

    $stmt = $connexion-><span class="func">prepare</span>(
        <span class="string">"UPDATE users SET nom=?, prenom=?, identifiant=?, id_groups=? WHERE id_users=?"</span>
    );
    $stmt-><span class="func">execute</span>([$nom, $prenom, $identifiant, $id_groups, $id]);
    <span class="keyword">echo</span> <span class="string">"&lt;script&gt;window.location.href = 'Administration.php';&lt;/script&gt;"</span>;
    <span class="func">exit</span>();
}

<span class="comment">// === LECTURE : liste des utilisateurs avec leur groupe ===</span>
$reponse = $connexion-><span class="func">query</span>(
    <span class="string">"SELECT users.*, `groups`.nom_groupe FROM users
     INNER JOIN `groups` ON users.id_groups = `groups`.id_groupe LIMIT 25"</span>
);
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> La page <code>Administration.php</code> gère trois actions en une seule page PHP (pattern POST/Redirect/GET simplifié). La <strong>requête JOIN</strong> sur <code>users</code> et <code>groups</code> affiche le nom du groupe au lieu de son identifiant numérique — plus lisible pour l'administrateur. La liste est rafraîchie automatiquement après chaque opération via redirection JavaScript (alternative à <code>header()</code> quand du contenu a déjà été envoyé).
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.4 — Ajout d'un utilisateur (ajouter_utilisateur.php)</h3>
        <div class="code-block">
            <div class="code-block-header">
                ajouter_utilisateur.php — Insertion en base via PDO
                <span class="lang-badge">PHP</span>
            </div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">include</span> <span class="string">'connexion.php'</span>;

<span class="keyword">if</span> ($_SERVER[<span class="string">'REQUEST_METHOD'</span>] === <span class="string">'POST'</span>) {
    $nom        = $_POST[<span class="string">'nom'</span>];
    $prenom     = $_POST[<span class="string">'prenom'</span>];
    $identifiant = $_POST[<span class="string">'identifiant'</span>];
    $password   = $_POST[<span class="string">'password'</span>];
    $id_groups  = $_POST[<span class="string">'id_groups'</span>];

    <span class="keyword">try</span> {
        <span class="comment">// Requête préparée avec 5 paramètres positionnels</span>
        $stmt = $connexion-><span class="func">prepare</span>(
            <span class="string">"INSERT INTO users (nom, prenom, identifiant, mdp, id_groups)
             VALUES (?, ?, ?, ?, ?)"</span>
        );
        $stmt-><span class="func">execute</span>([$nom, $prenom, $identifiant, $password, $id_groups]);

        <span class="comment">// Redirection vers la liste des utilisateurs après succès</span>
        <span class="func">header</span>(<span class="string">'Location: Administration.php'</span>);
        <span class="func">exit</span>();
    } <span class="keyword">catch</span> (PDOException $e) {
        <span class="keyword">echo</span> <span class="string">"Erreur lors de l'ajout : "</span> . $e-><span class="func">getMessage</span>();
    }
}
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le formulaire d'ajout envoie les données via POST. La vérification <code>REQUEST_METHOD === 'POST'</code> évite d'exécuter le code si la page est visitée directement (GET). La requête préparée sécurise l'insertion contre les injections SQL. En cas de succès, <code>header('Location: ...')</code> redirige immédiatement vers la liste — si une erreur PDO survient (identifiant déjà existant, par exemple), le message est affiché sans crash.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.5 — Déconnexion avec destruction de session</h3>
        <div class="code-block">
            <div class="code-block-header">
                deconnexion.php — Destruction de la session PHP
                <span class="lang-badge">PHP</span>
            </div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">session_start</span>();         <span class="comment">// Ouvre la session existante</span>
<span class="func">session_destroy</span>();       <span class="comment">// Détruit toutes les données de session</span>
<span class="func">header</span>(<span class="string">"Location: ../creationDeCompte.html"</span>);
<span class="func">exit</span>;
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> La déconnexion propre nécessite d'abord <code>session_start()</code> pour accéder à la session active, puis <code>session_destroy()</code> pour l'invalider côté serveur. L'utilisateur est alors redirigé vers la page de connexion. Sans ce mécanisme, la session resterait active même après fermeture de l'onglet, ce qui pose un problème de sécurité.
        </div>
    </div>

    <!-- 6. RÉSULTATS -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Résultats Obtenus</h2>
        <div class="info-box">
            <p>✅ <strong>Authentification fonctionnelle</strong> — Connexion sécurisée avec session PHP, redirection selon le rôle (Admin / Utilisateur standard).</p>
            <p>✅ <strong>CRUD Utilisateurs complet</strong> — Ajout, modification (via modale JS), suppression d'utilisateurs depuis l'interface Administrateur.</p>
            <p>✅ <strong>Droits par groupe</strong> — Interface adaptée selon le groupe de l'utilisateur connecté (page admin avec onglet Administration, pages spécifiques par rôle).</p>
            <p>✅ <strong>Actualités dynamiques</strong> — Gestion des actualités via JavaScript et JSON, affichées sur la page d'accueil.</p>
            <p>✅ <strong>Gestion documentaire</strong> — Dépôt et suppression de fichiers via PHP, suivi via fichier JSON.</p>
            <p>✅ <strong>Versioning GitLab</strong> — Dépôt versionné avec branches par mission, travail collaboratif organisé.</p>
        </div>
        <p>Lien GitLab du projet : <code>https://gitlab.com/m8495703/intranet.git</code></p>
    </div>

    <!-- 7. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Gérer des sauvegardes</h4>
                    <p>Gestion de fichiers via PHP (<code>upload</code>, <code>download.php</code>, <code>delete.php</code>) avec inventaire JSON des fichiers déposés par les utilisateurs.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de la page de gestion de fichiers de l'intranet (liste des fichiers uploadés avec boutons télécharger/supprimer).</p>
                        <img src="../../assets/preuves/intranet-sauvegardes.png" alt="Gestion fichiers intranet" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Mettre en place et vérifier les niveaux d'habilitation associés à un service</h4>
                    <p>Système de groupes avec droits différenciés : l'Administrateur accède à la page d'administration, les autres rôles ont une interface réduite sans cet onglet.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Deux captures côte à côte : interface Administrateur (avec l'onglet admin visible) et interface utilisateur simple (sans cet onglet).</p>
                        <img src="../../assets/preuves/intranet-habilitation.png" alt="Droits admin vs user" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/intranet-habilitation1.png" alt="Droits admin vs user" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Collecter, suivre et orienter des demandes</h4>
                    <p>Travail en équipe de 4 avec GitLab : Revue de code, intégration des contributions de chaque membre dans le dépôt principal.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Lien du GitLab : https://gitlab.com/m8495703/intranet</p>
                        <img src="../../assets/preuves/intranet-gitlab.png" alt="GitLab branches intranet" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Participer à l'évolution d'un site Web exploitant les données de l'organisation</h4>
                    <p>Développement complet du site intranet Corpany en PHP/SQL : pages dynamiques alimentées par la base de données (liste utilisateurs, actualités par groupe).</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 6 (Résultats obtenus) — Capture d'écran de l'intranet et sa page d'accueil fonctionnelle.</p>
                        <img src="../../assets/preuves/intranet-habilitation1.png" alt="Droits admin vs user" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Étude de marché initiale, chiffrage, diagramme de cas d'utilisation et UML réalisés avant tout développement. Projet découpé en missions numérotées.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 3 (Conception UML) — Voir le diagramme de cas d'utilisation et le MLD.</p>
                        <a href="../../rapports/intranet-diagramme.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Diagramme de cas d'utilisation et MLD
                        </a>
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Déployer un service</h4>
                    <p>Déploiement local sur FileZilla (Apache/PHP/MySQL), structuration des fichiers</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Je n'ai malheureusement plus les preuves du déploiment de l'intranet sur FileZilla.</p>
                        <img src="../../assets/preuves/intranet-deploy.png" alt="Déploiement Laragon" class="preuve-img" onerror="this.style.display='none'">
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
                    <li>Projet complet et fonctionnel livré dans les délais</li>
                    <li>Authentification et sessions PHP opérationnelles</li>
                    <li>CRUD utilisateurs avec interface modale propre</li>
                    <li>Versioning GitLab bien organisé par mission</li>
                    <li>Modélisation UML réalisée avant le code</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Coordination à 4 sur GitLab (conflits de branches)</li>
                    <li>Mots de passe stockés en clair (non hashés)</li>
                    <li>Pas de vérification de session sur toutes les pages</li>
                    <li>CSS redondant entre les différents fichiers de style</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Hasher les mots de passe avec <code>password_hash()</code></li>
                    <li>Ajouter une vérification de session sur chaque page protégée</li>
                    <li>Rendre les actualités 100% dynamiques via BDD</li>
                    <li>Consolider les fichiers CSS en une feuille de style globale</li>
                    <li>Ajouter la pagination sur la liste des utilisateurs</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Développement web full-stack PHP/SQL</li>
                    <li>Authentification et gestion de sessions</li>
                    <li>Travail collaboratif en équipe avec GitLab</li>
                    <li>Modélisation UML (Use Case, relationnel)</li>
                    <li>Gestion de fichiers côté serveur en PHP</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 9. DOCUMENTS -->
    <div class="section-bloc">
        <h2><span class="section-num">9</span> Documents Associés</h2>
        <p>Le projet est accompagné de comptes-rendus hebdomadaires (AP), du diagramme UML, du README GitLab et du code source complet versionné.</p>
        <a href="https://gitlab.com/m8495703/intranet.git" target="_blank" class="btn-rapport-detail">
            🔗 Accéder au dépôt GitLab
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>
