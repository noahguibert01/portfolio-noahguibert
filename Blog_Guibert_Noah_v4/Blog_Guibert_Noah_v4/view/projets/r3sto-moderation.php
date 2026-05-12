<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🛡️ Application de Modération R3st0 — Java / SQL</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>02 mars – 05 avril 2026</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 2ème année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>Équipe 6 (Guibert, + équipe)</span></div>
            <div class="meta-badge">🔧 <span>Java · Swing · JDBC · MVC · Singleton · AES · MariaDB</span></div>
        </div>
        <p class="projet-intro">
            Projet d'AP de 2ème année mené sur 3 itérations (5 semaines). L'objectif était de développer une <strong>application Java de bureau</strong> permettant aux modérateurs et administrateurs de R3st0.fr de contrôler les avis publiés : masquage motivé, archivage, rétablissement, suppression définitive — avec authentification, gestion des droits par rôle, et sécurisation complète de la connexion à la base de données distante.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Besoin client :</strong> Les propriétaires de r3st0.fr souhaitent une application installée sur les postes des modérateurs pour contrôler les avis publiés : messages illégaux, hors-sujet, agressifs, grossiers ou publicitaires doivent pouvoir être masqués, motivés, archivés ou supprimés selon le rôle de l'opérateur.</p>
        </div>
        <p>Le processus de modération suit un flux précis :</p>
        <ul>
            <li><strong>Quotidien — le modérateur</strong> parcourt les avis publiés la veille et masque ceux qui ne respectent pas la charte, en saisissant obligatoirement une justification</li>
            <li><strong>Hebdomadaire — le responsable (admin)</strong> traite les avis masqués : il peut les rétablir, les archiver ou les supprimer définitivement selon leur gravité</li>
            <li><strong>Règle clé :</strong> le responsable hérite de toutes les fonctionnalités du modérateur, plus les siennes propres</li>
        </ul>
        <p>Le projet s'appuie sur la <strong>base de données existante de R3st0.fr</strong>, avec migration SQL pour ajouter les nouvelles colonnes et tables nécessaires à la modération.</p>
    </div>

    <!-- 2. ARCHITECTURE -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Architecture — MVC Strict + Pattern DAO</h2>
        <p>L'application respecte une architecture <strong>MVC (Modèle-Vue-Contrôleur)</strong> complète, avec pattern DAO pour l'accès aux données :</p>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Modèle (DAO + POJO)</h4>
                <p><code>CommentaireDAO.java</code>, <code>UtilisateurDAO.java</code> — accès JDBC à MariaDB. Classes métier : <code>Commentaire.java</code>, <code>Utilisateur.java</code>, enum <code>StatutCommentaire</code>, enum <code>Role</code>.</p>
            </div>
            <div class="techno-item">
                <h4>Vue (Swing)</h4>
                <p><code>LoginView</code>, <code>ModerationListeView</code>, <code>ModerationDetailView</code> — interfaces Java Swing. Boutons actifs/inactifs selon le rôle de l'utilisateur connecté.</p>
            </div>
            <div class="techno-item">
                <h4>Contrôleur</h4>
                <p><code>LoginController</code>, <code>CommentaireController</code>, <code>ModerationController</code> — logique métier, appel des DAO, mise à jour de la vue selon résultat des opérations.</p>
            </div>
            <div class="techno-item">
                <h4>Singleton ConnexionBDD</h4>
                <p>Connexion JDBC unique partagée par toute l'application. Évite la saturation du SGBD par des connexions multiples. Chargement des paramètres depuis <code>server.properties</code>.</p>
            </div>
        </div>

        <p style="margin-top:20px;"><strong>Droits par rôle — résumé :</strong></p>
        <div style="overflow-x:auto; margin-top:10px;">
            <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
                <thead>
                    <tr style="background:#1e293b; color:var(--accent);">
                        <th style="padding:10px 14px; border:1px solid #334155;">Action</th>
                        <th style="padding:10px 14px; border:1px solid #334155; text-align:center;">Modérateur</th>
                        <th style="padding:10px 14px; border:1px solid #334155; text-align:center;">Admin (Responsable)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Lister les avis (par date/statut)</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Masquer un avis (avec raison obligatoire)</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Voir le détail d'un avis</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Archiver un avis</td><td style="text-align:center; border:1px solid #334155; color:#fca5a5;">✗</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Rétablir un avis masqué</td><td style="text-align:center; border:1px solid #334155; color:#fca5a5;">✗</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Supprimer définitivement un avis</td><td style="text-align:center; border:1px solid #334155; color:#fca5a5;">✗</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Java + Swing</h4>
                <p>Langage et framework d'interface graphique de bureau. Interface construite manuellement (pas de builder visuel) pour garder le contrôle total sur la logique de rendu des boutons selon le rôle.</p>
            </div>
            <div class="techno-item">
                <h4>JDBC + MariaDB</h4>
                <p>Accès base de données via JDBC avec <code>PreparedStatement</code> systématique. Base déployée sur le serveur distant du BTS SIO, partagée avec le site r3st0.fr.</p>
            </div>
            <div class="techno-item">
                <h4>Apache Commons Codec</h4>
                <p>Bibliothèque de hashage. Utilisée pour vérifier les mots de passe hashés en base avec <code>Crypt.crypt()</code> — les mots de passe ne circulent jamais en clair dans l'application.</p>
            </div>
            <div class="techno-item">
                <h4>Chiffrement AES (Crypto.java)</h4>
                <p>Classe maison utilisant <code>javax.crypto</code>. Le mot de passe de la BDD est stocké chiffré dans <code>server.properties</code> et déchiffré uniquement au lancement. La clé AES n'est pas stockée avec l'app.</p>
            </div>
            <div class="techno-item">
                <h4>Pattern Singleton</h4>
                <p>Design pattern appliqué à <code>ConnexionBDD.java</code> : une seule instance de connexion JDBC créée et réutilisée par tous les DAO et contrôleurs. Évite la saturation de connexions.</p>
            </div>
            <div class="techno-item">
                <h4>NetBeans + GitLab + Kanban</h4>
                <p>IDE Java. Versioning par branches GitLab (une par itération). Tableau Kanban avec User Stories priorisées selon la méthode MoSCoW (Must/Should/Could/Won't) et complexité en taille de T-shirt.</p>
            </div>
        </div>
    </div>

    <!-- 4. CODE -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Extraits de Code Significatifs</h2>

        <h3 style="color:var(--text); font-size:1rem; margin:20px 0 10px;">4.1 — Authentification avec vérification du rôle (LoginController)</h3>
        <div class="code-block">
            <div class="code-block-header">LoginController.java — Redirection selon le rôle utilisateur<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">private void</span> <span class="func">handleLogin</span>() {
    String mail = view.<span class="func">getMail</span>();
    String mdp  = view.<span class="func">getMdp</span>();

    <span class="comment">// Authentification via DAO — retourne null si identifiants invalides</span>
    Utilisateur user = dao.<span class="func">authentifier</span>(mail, mdp);

    <span class="keyword">if</span> (user != <span class="keyword">null</span>) {
        view.<span class="func">dispose</span>();  <span class="comment">// Ferme la fenêtre de login</span>

        <span class="keyword">if</span> (user.<span class="func">getIdRole</span>() == 2) {
            <span class="comment">// Rôle MODERATEUR → espace modération (sans boutons admin)</span>
            JOptionPane.<span class="func">showMessageDialog</span>(<span class="keyword">null</span>,
                <span class="string">"Bienvenue modérateur "</span> + user.<span class="func">getPseudoU</span>());
            <span class="func">demarrerModeration</span>();
        } <span class="keyword">else</span> {
            <span class="comment">// Rôle ADMIN → espace complet (masquer + archiver + supprimer)</span>
            JOptionPane.<span class="func">showMessageDialog</span>(<span class="keyword">null</span>,
                <span class="string">"Bienvenue "</span> + user.<span class="func">getPseudoU</span>());
            <span class="func">demarrerAdmin</span>();
        }
    } <span class="keyword">else</span> {
        JOptionPane.<span class="func">showMessageDialog</span>(view,
            <span class="string">"Identifiants incorrects."</span>, <span class="string">"Erreur"</span>,
            JOptionPane.ERROR_MESSAGE);
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le contrôleur délègue la vérification des identifiants au DAO (<code>authentifier()</code>), qui compare le mot de passe saisi avec le hash stocké en base via Apache Commons Codec. Si l'authentification réussit, le rôle détermine quelle interface est lancée — les boutons Archiver/Rétablir/Supprimer ne sont créés que pour le profil Admin, pas pour le modérateur. La vue de login est fermée avant d'ouvrir l'espace de modération.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.2 — Enum StatutCommentaire (mapping BDD ↔ Java)</h3>
        <div class="code-block">
            <div class="code-block-header">StatutCommentaire.java — Enum avec valeurs BDD et libellés<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">public enum</span> <span class="func">StatutCommentaire</span> {

    ACTIF(<span class="string">"actif"</span>,    <span class="string">"Actif"</span>),
    MASQUE(<span class="string">"masque"</span>,  <span class="string">"Masqué"</span>),
    ARCHIVE(<span class="string">"archive"</span>, <span class="string">"Archivé"</span>);

    <span class="keyword">private final</span> String valeurBDD;   <span class="comment">// Valeur stockée en base</span>
    <span class="keyword">private final</span> String libelle;     <span class="comment">// Libellé affiché dans l'UI</span>

    <span class="func">StatutCommentaire</span>(String valeurBDD, String libelle) {
        this.valeurBDD = valeurBDD;
        this.libelle   = libelle;
    }

    <span class="keyword">public</span> String <span class="func">getValeurBDD</span>() { <span class="keyword">return</span> valeurBDD; }

    <span class="keyword">@Override</span>
    <span class="keyword">public</span> String <span class="func">toString</span>() { <span class="keyword">return</span> libelle; }

    <span class="comment">/** Convertit la valeur SQL en enum (retourne ACTIF par défaut) */</span>
    <span class="keyword">public static</span> StatutCommentaire <span class="func">fromValeur</span>(String valeur) {
        <span class="keyword">if</span> (valeur == <span class="keyword">null</span>) <span class="keyword">return</span> ACTIF;
        <span class="keyword">for</span> (StatutCommentaire s : <span class="func">values</span>()) {
            <span class="keyword">if</span> (s.valeurBDD.<span class="func">equalsIgnoreCase</span>(valeur)) <span class="keyword">return</span> s;
        }
        <span class="keyword">return</span> ACTIF;
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> L'enum évite les "magic strings" dans le code — au lieu d'écrire <code>"masque"</code> partout dans les requêtes SQL, on utilise <code>StatutCommentaire.MASQUE.getValeurBDD()</code>. La méthode <code>fromValeur()</code> permet la conversion inverse : lire la chaîne SQL et obtenir l'objet Java correspondant. <code>toString()</code> retourne le libellé pour l'affichage dans les menus déroulants Swing ("Masqué", "Actif", "Archivé").
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.3 — Masquage motivé (CommentaireDAO)</h3>
        <div class="code-block">
            <div class="code-block-header">CommentaireDAO.java — masquerAvecRaison() avec raison obligatoire<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">public boolean</span> <span class="func">masquerAvecRaison</span>(<span class="keyword">long</span> idR, <span class="keyword">long</span> idU, String raison)
        <span class="keyword">throws</span> SQLException {

    <span class="comment">// Mise à jour du statut ET de la raison en une seule requête atomique</span>
    String sql = <span class="string">"UPDATE critiquer SET statut = ?, raison_masquage = ? "</span>
               + <span class="string">"WHERE idR = ? AND idU = ?"</span>;

    <span class="keyword">try</span> (PreparedStatement ps = ConnexionBDD.<span class="func">getInstance</span>()
                                             .<span class="func">getConnection</span>()
                                             .<span class="func">prepareStatement</span>(sql)) {
        ps.<span class="func">setString</span>(1, StatutCommentaire.MASQUE.<span class="func">getValeurBDD</span>());
        ps.<span class="func">setString</span>(2, raison);    <span class="comment">// Justification saisie par le modérateur</span>
        ps.<span class="func">setLong</span>(3, idR);
        ps.<span class="func">setLong</span>(4, idU);
        <span class="keyword">return</span> ps.<span class="func">executeUpdate</span>() > 0;
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> La méthode met à jour simultanément le <code>statut</code> et la <code>raison_masquage</code> dans la table <code>critiquer</code> en une seule requête — cohérence garantie : impossible d'avoir un commentaire masqué sans raison, ou une raison sans masquage. La colonne <code>raison_masquage</code> (VARCHAR) a été ajoutée à la table lors de la migration SQL de l'itération 3. Côté interface, un popup demande la raison avant de valider — si le champ est vide, un avertissement bloque l'action.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.4 — Filtrage dynamique par statut et date (CommentaireDAO)</h3>
        <div class="code-block">
            <div class="code-block-header">CommentaireDAO.java — Méthodes de filtrage combinées<span class="lang-badge">Java</span></div>
            <pre>
<span class="comment">/** Retourne les commentaires filtrés par statut uniquement */</span>
<span class="keyword">public</span> List&lt;Commentaire&gt; <span class="func">getParStatut</span>(StatutCommentaire statut)
        <span class="keyword">throws</span> SQLException {
    <span class="keyword">return</span> <span class="func">executer</span>(SELECT_BASE + <span class="string">"AND c.statut = ? ORDER BY c.dateCritique DESC"</span>,
                     statut.<span class="func">getValeurBDD</span>());
}

<span class="comment">/** Retourne les commentaires filtrés par statut ET par date (jour précis) */</span>
<span class="keyword">public</span> List&lt;Commentaire&gt; <span class="func">getParStatutEtDate</span>(StatutCommentaire statut, LocalDate date)
        <span class="keyword">throws</span> SQLException {
    <span class="keyword">return</span> <span class="func">executer</span>(SELECT_BASE
                   + <span class="string">"AND c.statut = ? AND DATE(c.dateCritique) = ? "</span>
                   + <span class="string">"ORDER BY c.dateCritique DESC"</span>,
                     statut.<span class="func">getValeurBDD</span>(), Date.<span class="func">valueOf</span>(date));
}

<span class="comment">/** Retourne tous les commentaires d'une date précise (tous statuts) */</span>
<span class="keyword">public</span> List&lt;Commentaire&gt; <span class="func">getParDate</span>(LocalDate date) <span class="keyword">throws</span> SQLException {
    <span class="keyword">return</span> <span class="func">executer</span>(SELECT_BASE
                   + <span class="string">"AND DATE(c.dateCritique) = ? ORDER BY c.dateCritique DESC"</span>,
                     Date.<span class="func">valueOf</span>(date));
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Trois méthodes distinctes évitent une requête unique avec trop de paramètres optionnels. <code>SELECT_BASE</code> est une constante Java contenant la requête de base (SELECT + JOINs communs) — les méthodes l'étendent avec les clauses WHERE spécifiques. <code>LocalDate</code> (API Java 8) est converti en <code>java.sql.Date</code> pour le PreparedStatement. Le <code>CommentaireController</code> choisit la bonne méthode selon ce que l'utilisateur a rempli dans l'interface (filtre statut seul, date seule, ou les deux).
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.5 — Rétablissement et suppression (Admin uniquement)</h3>
        <div class="code-block">
            <div class="code-block-header">CommentaireDAO.java — changerStatut() et supprimer()<span class="lang-badge">Java</span></div>
            <pre>
<span class="comment">/** Rétablit un avis (masqué → actif) et efface la raison de masquage */</span>
<span class="keyword">public boolean</span> <span class="func">changerStatut</span>(<span class="keyword">long</span> idR, <span class="keyword">long</span> idU, StatutCommentaire nouveauStatut)
        <span class="keyword">throws</span> SQLException {
    String sql = <span class="string">"UPDATE critiquer SET statut = ?, raison_masquage = NULL "</span>
               + <span class="string">"WHERE idR = ? AND idU = ?"</span>;
    <span class="keyword">try</span> (PreparedStatement ps = ConnexionBDD.<span class="func">getInstance</span>()
                                             .<span class="func">getConnection</span>()
                                             .<span class="func">prepareStatement</span>(sql)) {
        ps.<span class="func">setString</span>(1, nouveauStatut.<span class="func">getValeurBDD</span>());
        ps.<span class="func">setLong</span>(2, idR);
        ps.<span class="func">setLong</span>(3, idU);
        <span class="keyword">return</span> ps.<span class="func">executeUpdate</span>() > 0;
    }
}

<span class="comment">/** Suppression définitive — DELETE irréversible réservé à l'Admin */</span>
<span class="keyword">public boolean</span> <span class="func">supprimer</span>(<span class="keyword">long</span> idR, <span class="keyword">long</span> idU) <span class="keyword">throws</span> SQLException {
    String sql = <span class="string">"DELETE FROM critiquer WHERE idR = ? AND idU = ?"</span>;
    <span class="keyword">try</span> (PreparedStatement ps = ConnexionBDD.<span class="func">getInstance</span>()
                                             .<span class="func">getConnection</span>()
                                             .<span class="func">prepareStatement</span>(sql)) {
        ps.<span class="func">setLong</span>(1, idR);
        ps.<span class="func">setLong</span>(2, idU);
        <span class="keyword">return</span> ps.<span class="func">executeUpdate</span>() > 0;
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le rétablissement remet le statut à "actif" ET réinitialise <code>raison_masquage</code> à <code>NULL</code> en une requête — cohérence de données garantie : un avis actif n'a plus de raison de masquage associée. La suppression utilise <code>DELETE</code> avec les deux identifiants (clé composite <code>idR + idU</code>) pour cibler précisément la ligne. Côté interface, un popup de confirmation "Supprimer définitivement ce commentaire ? (action irréversible)" précède l'appel au DAO — l'utilisateur peut annuler.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.6 — Singleton ConnexionBDD + fichier de configuration chiffré</h3>
        <div class="code-block">
            <div class="code-block-header">ConnexionBDD.java — Pattern Singleton + chargement server.properties<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">private</span> <span class="func">ConnexionBDD</span>() <span class="keyword">throws</span> SQLException {
    <span class="keyword">try</span> {
        <span class="comment">// Chargement des paramètres depuis le fichier externe (non versionné)</span>
        Properties props = <span class="keyword">new</span> <span class="func">Properties</span>();
        FileInputStream in = <span class="keyword">new</span> <span class="func">FileInputStream</span>(<span class="string">"server.properties"</span>);
        props.<span class="func">load</span>(in); in.<span class="func">close</span>();

        String host   = props.<span class="func">getProperty</span>(<span class="string">"db.host"</span>);
        String port   = props.<span class="func">getProperty</span>(<span class="string">"db.port"</span>);
        String dbName = props.<span class="func">getProperty</span>(<span class="string">"db.name"</span>);
        String user   = props.<span class="func">getProperty</span>(<span class="string">"db.user"</span>);

        <span class="comment">// Déchiffrement du mot de passe (stocké chiffré AES en base64)</span>
        String password = Crypto.<span class="func">dechiffrer</span>(props.<span class="func">getProperty</span>(<span class="string">"db.password"</span>));

        String url = <span class="string">"jdbc:mysql://"</span> + host + <span class="string">":"</span> + port + <span class="string">"/"</span> + dbName
                   + <span class="string">"?zeroDateTimeBehavior=CONVERT_TO_NULL&serverTimezone=UTC"</span>;
        this.connection = DriverManager.<span class="func">getConnection</span>(url, user, password);

    } <span class="keyword">catch</span> (Exception e) {
        <span class="keyword">throw new</span> RuntimeException(<span class="string">"Erreur de connexion BDD : "</span> + e.<span class="func">getMessage</span>());
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Trois niveaux de sécurité sont appliqués : (1) les paramètres de connexion sont dans un fichier <code>server.properties</code> séparé du code source et non versionné sur GitLab ; (2) le mot de passe est stocké chiffré en AES/Base64 — même si le fichier est compromis, le mot de passe reste illisible sans la clé AES ; (3) la clé AES est dans le code compilé (.jar), pas dans le fichier de config — attaquant devrait avoir accès aux deux. Le pattern Singleton garantit qu'une seule connexion JDBC est ouverte.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">4.7 — Hashage des mots de passe (Apache Commons Codec)</h3>
        <div class="code-block">
            <div class="code-block-header">UtilisateurDAO.java — Vérification du mot de passe hashé<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">private boolean</span> <span class="func">verifierMotDePasse</span>(String saisi, String hash) {
    <span class="keyword">if</span> (hash == <span class="keyword">null</span>) <span class="keyword">return false</span>;
    <span class="keyword">try</span> {
        <span class="comment">// Crypt.crypt() re-hashe le mot de passe saisi avec le sel extrait du hash stocké</span>
        <span class="keyword">return</span> org.apache.commons.codec.digest.Crypt.<span class="func">crypt</span>(saisi, hash).<span class="func">equals</span>(hash);
    } <span class="keyword">catch</span> (Exception e) {
        <span class="keyword">return false</span>;
    }
}

<span class="keyword">public</span> Utilisateur <span class="func">authentifier</span>(String mail, String motDePasse) <span class="keyword">throws</span> SQLException {
    String sql = <span class="string">"SELECT idU, mailU, pseudoU, mdpU, roleU FROM utilisateur WHERE mailU = ?"</span>;
    <span class="comment">// [...] récupération depuis BDD, puis :</span>
    String hashEnBase = rs.<span class="func">getString</span>(<span class="string">"mdpU"</span>);
    <span class="keyword">if</span> (!<span class="func">verifierMotDePasse</span>(motDePasse, hashEnBase)) <span class="keyword">return null</span>;

    <span class="comment">// Vérification du rôle — seuls modérateur et admin ont accès</span>
    Role role = Role.<span class="func">fromValeur</span>(rs.<span class="func">getString</span>(<span class="string">"roleU"</span>));
    <span class="keyword">if</span> (role == Role.UTILISATEUR) <span class="keyword">return null</span>;  <span class="comment">// Accès refusé aux simples utilisateurs</span>

    Utilisateur u = <span class="keyword">new</span> <span class="func">Utilisateur</span>();
    u.<span class="func">setIdU</span>(rs.<span class="func">getLong</span>(<span class="string">"idU"</span>));
    u.<span class="func">setRole</span>(role);
    <span class="keyword">return</span> u;
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> <code>Crypt.crypt(saisi, hash)</code> utilise le sel (préfixe du hash) pour re-hasher le mot de passe saisi et compare le résultat avec le hash stocké — le mot de passe en clair n'est jamais conservé ni transmis. Double vérification : d'abord le mot de passe, ensuite le rôle — un utilisateur normal avec les bons identifiants se voit refuser l'accès à l'application de modération.
        </div>
    </div>

    <!-- 5. TESTS -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Jeux d'Essai — 29 Tests Documentés</h2>
        <div class="info-box">
            <p>Un rapport de tests complet (30/03/2026) documente <strong>29 cas de tests</strong> couvrant l'authentification, les actions par rôle, les filtres et la navigation. Tous les cas sont conformes.</p>
        </div>
        <div style="overflow-x:auto; margin-top:15px;">
            <table style="width:100%; border-collapse:collapse; font-size:0.86rem;">
                <thead>
                    <tr style="background:#1e293b; color:var(--accent);">
                        <th style="padding:9px 14px; border:1px solid #334155;">Domaine</th>
                        <th style="padding:9px 14px; border:1px solid #334155; text-align:center;">Nb cas</th>
                        <th style="padding:9px 14px; border:1px solid #334155;">Exemples de cas testés</th>
                        <th style="padding:9px 14px; border:1px solid #334155; text-align:center;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Connexion</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">5</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Connexion admin/modérateur valide, mauvais mdp, mail inexistant, champs vides</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Masquage avec raison</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">7</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Masquage depuis liste et détail, annulation, masquage sans raison (bloqué), vérification raison en BDD</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Actions Admin</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">5</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Archiver, rétablir, supprimer + confirmation, annuler suppression, boutons admin visibles</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Restrictions Modérateur</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">4</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Seuls Voir détail/Masquer/Quitter visibles, boutons Admin inaccessibles</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#0f172a;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Filtres</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">6</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Filtrer par statut (Masqués/Actifs/Archivés/Tous), par date, effacer le filtre date</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#1e293b;"><td style="padding:9px 14px; border:1px solid #334155; color:#cbd5e1;">Navigation & Scroll</td><td style="text-align:center; border:1px solid #334155; color:#94a3b8;">2</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;">Scroll horizontal liste, scroll horizontal détail (colonne RAISON MASQUAGE)</td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ OK</td></tr>
                    <tr style="background:#0f172a; font-weight:700;"><td style="padding:9px 14px; border:1px solid #334155; color:var(--accent);">TOTAL</td><td style="text-align:center; border:1px solid #334155; color:var(--accent);">29</td><td style="padding:9px 14px; border:1px solid #334155; color:#94a3b8;"></td><td style="text-align:center; border:1px solid #334155; color:#86efac;">✓ Tous conformes</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 6. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Traiter des demandes concernant les services réseau et système, applicatifs</h4>
                    <p>Application Java de bureau connectée à une base MariaDB distante (serveur BTS SIO). Gestion de la connexion réseau depuis l'application, requêtes vers la BDD partagée avec le site r3st0.fr.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'interface Java de modération (Test du bouton "Masquer" également)</p>
                        <img src="../../assets/preuves/moderation-connexion.png" alt="Interface modération connectée" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Backlog priorisé selon la méthode MoSCoW, complexité estimée en taille de T-shirt. 3 itérations avec Daily Scrum et un tableau Kanban GitLab.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du tableau Kanban GitLab. Lien du GitLab : https://gitlab.com/e6_moderation_r3st0/application_moderation_r3st0</p>
                        <img src="../../assets/preuves/moderation-kanban.png" alt="Kanban Modération" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Déployer un service</h4>
                    <p>Application packagée en .jar autonome avec dossier <code>lib/</code> et fichier <code>server.properties</code>, déployée sur le serveur FTP du BTS SIO. Base MariaDB distante partagée avec le site r3st0.fr.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Tutoriel d'installation pour le client afin de mettre en place l'application</p>
                        <a href="../../rapports/Rapport_Tutoriel.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Tutoriel d'installation
                        </a>
                </div>
            </div>

        </div>
    </div>

    <!-- 7. BILAN -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Bilan Critique</h2>
        <div class="bilan-grid">
            <div class="bilan-card positif">
                <h4>✓ Points positifs</h4>
                <ul>
                    <li>Architecture MVC stricte respectée sur 3 itérations</li>
                    <li>Sécurité avancée : hashage mdp, chiffrement AES config, droits SGBD ajustés</li>
                    <li>29/29 tests conformes documentés</li>
                    <li>Application déployée et fonctionnelle sur BDD distante</li>
                    <li>Méthode Agile MoSCoW + T-shirt sizing appliquée rigoureusement</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Migration SQL de la BDD existante (ajout <code>raison_masquage</code>, enum <code>statut</code>)</li>
                    <li>Gestion du scroll horizontal Swing après ajout de la colonne raison</li>
                    <li>Connexion distante : synchronisation de l'équipe sur un login commun</li>
                    <li>Pattern Singleton : comprendre le cycle de vie de la connexion JDBC</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Intégrer le système de modération au site web R3st0.fr (masquage visible côté public)</li>
                    <li>Ajouter des tests unitaires JUnit sur les méthodes DAO</li>
                    <li>Générer la Javadoc complète du projet</li>
                    <li>Ajouter un journal d'audit des actions de modération (qui a fait quoi, quand)</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Architecture MVC Java complète (Swing + DAO + Controllers)</li>
                    <li>Design pattern Singleton en Java</li>
                    <li>Chiffrement AES et hashage de mots de passe</li>
                    <li>Déploiement d'application Java avec BDD distante</li>
                    <li>Méthode Agile MoSCoW + rédaction de User Stories</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 8. DOCUMENTS -->
    <div class="section-bloc">
        <h2><span class="section-num">8</span> Documents Associés</h2>
        <p>Le projet est livré avec : 3 rapports d'itérations, un rapport de tests complet (29 cas), ainsi qu'un tutoriel d'installation utilisateur (partie compétences).</p>
        <a href="../../rapports/Rapport_mod1.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 1 (PDF)
        </a>
        <a href="../../rapports/Rapport_mod2.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 3 (PDF)
        </a>
        <a href="../../rapports/Rapport_mod3.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 3 (PDF)
        </a>
        <a href="../../rapports/Rapport_mod4.pdf" target="_blank" class="btn-rapport-detail">
            📄 Rapport de tests — 29 cas documentés
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>