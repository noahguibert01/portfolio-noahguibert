<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>📱 R3st0 — Application Mobile Android</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>03 nov. – 15 déc. 2025</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 2ème année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>Groupe 4 (Renouvin-Mahot, Guibert, Ancelin)</span></div>
            <div class="meta-badge">🔧 <span>Java · Android Studio · PHP API · MySQL · OkHttp · Glide</span></div>
        </div>
        <p class="projet-intro">
            Projet d'AP de 2ème année mené en équipe de 3 sur 3 semaines (3 itérations). L'objectif était de développer une application Android native permettant de consulter des restaurants issus de la base de données R3st0, d'accéder à leurs fiches détaillées, et de gérer des réservations — le tout via une architecture <strong>client Android → API PHP → MySQL</strong>.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Architecture Globale</h2>
        <div class="info-box">
            <p><strong>Application :</strong> Client Android de R3st0.fr. L'app se connecte à une API PHP hébergée sur le serveur de la section SIO pour récupérer et envoyer des données au format JSON. La base de données MySQL est la même que celle du site web R3st0.</p>
        </div>
        <p>L'application repose sur une architecture <strong>3 couches</strong> :</p>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Couche Client (Android/Java)</h4>
                <p>Activities Java + layouts XML. Requêtes HTTP via <strong>OkHttp</strong>. Chargement d'images distantes via <strong>Glide</strong>. Navigation entre activités par <strong>Intent</strong>.</p>
            </div>
            <div class="techno-item">
                <h4>Couche API (PHP)</h4>
                <p>Endpoints PHP exposant les données en JSON : <code>api_liste_resto.php</code>, <code>api_detail_resto.php</code>, <code>api_reserver.php</code>, <code>api_annuler.php</code>. Utilisation des DAO existants du projet R3st0.</p>
            </div>
            <div class="techno-item">
                <h4>Couche Données (MySQL)</h4>
                <p>Base de données R3st0 partagée avec le site web. Tables : <code>resto</code>, <code>photo</code>, <code>critiquer</code>, <code>utilisateur</code>, <code>reservation</code> (créée en itération 3).</p>
            </div>
        </div>

        <p style="margin-top:20px;">Le projet a été conduit selon la méthode <strong>Scrum</strong> avec Daily Scrum en début de séance, tableau Kanban GitLab (labels priorité/complexité), et une branche GitLab par ticket.</p>
        <div class="info-box" style="margin-top:10px;">
            <strong>Répartition des tâches (itération 1) :</strong> Alexandre (Scrum Master) — assignation tickets, compte-rendu. Noah — création des vues XML et boutons. Nolan — GitLab et base de données.
        </div>
    </div>

    <!-- 2. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Java (Android)</h4>
                <p>Langage principal du client mobile. Activités (<code>MainActivity</code>, <code>ListeRestaurantActivity</code>, <code>DetailActivity</code>, <code>ReservationActivity</code>, <code>AnnulationActivity</code>) avec cycle de vie Android.</p>
            </div>
            <div class="techno-item">
                <h4>XML (Layouts Android)</h4>
                <p>Définition des interfaces : <code>activity_main.xml</code>, <code>activity_liste_restaurants.xml</code>, <code>activity_detail.xml</code>, <code>modele_resto.xml</code> (template de chaque élément de liste).</p>
            </div>
            <div class="techno-item">
                <h4>OkHttp 4.12.0</h4>
                <p>Librairie Java pour les requêtes HTTP asynchrones vers l'API PHP. Utilisée pour les appels GET (liste, détail) et POST (réservation, annulation). Gère les appels successifs sans bloquer le thread UI.</p>
            </div>
            <div class="techno-item">
                <h4>Glide 4.16.0</h4>
                <p>Librairie de chargement d'images distantes. Récupère les photos des restaurants depuis l'URL du serveur, affiche un placeholder pendant le chargement, gère les erreurs de lien mort.</p>
            </div>
            <div class="techno-item">
                <h4>PHP (API REST)</h4>
                <p>Endpoints PHP retournant du JSON. Utilisation des DAO de R3st0 (<code>RestoDAO::getOneById()</code>). Header <code>Content-Type: application/json</code> pour la compatibilité client.</p>
            </div>
            <div class="techno-item">
                <h4>Android Studio + GitLab</h4>
                <p>IDE de développement Android. Versioning par branches GitLab synchronisées depuis Android Studio. Tableau Kanban Issues pour le suivi des tickets par itération.</p>
            </div>
        </div>
    </div>

    <!-- 3. ITÉRATIONS -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Développement par Itérations</h2>

        <!-- ITÉRATION 1 -->
        <h3 style="color:var(--accent); font-size:1.05rem; margin:25px 0 15px; padding-bottom:8px; border-bottom:1px solid #1e3a5f;">📦 Itération 1 — Interface & Liste des restaurants (03/11/2025)</h3>

        <p>Objectif : mettre en place la structure de l'application, connecter la BDD, et afficher la liste des restaurants depuis l'API.</p>

        <div class="code-block">
            <div class="code-block-header">Resto.java — Classe modèle (POJO)<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">public class</span> <span class="func">Resto</span> {
    <span class="keyword">private int</span> id;
    <span class="keyword">private</span> String nom;
    <span class="keyword">private</span> String ville;
    <span class="keyword">private</span> String imagePath;  <span class="comment">// Chemin de l'image sur le serveur</span>

    <span class="keyword">public</span> <span class="func">Resto</span>(<span class="keyword">int</span> id, String nom, String ville, String imagePath) {
        this.id        = id;
        this.nom       = nom;
        this.ville     = ville;
        this.imagePath = imagePath;
    }

    <span class="comment">// Getters</span>
    <span class="keyword">public</span> String <span class="func">getNom</span>()       { <span class="keyword">return</span> nom; }
    <span class="keyword">public</span> String <span class="func">getVille</span>()     { <span class="keyword">return</span> ville; }
    <span class="keyword">public int</span>    <span class="func">getId</span>()        { <span class="keyword">return</span> id; }
    <span class="keyword">public</span> String <span class="func">getImagePath</span>() { <span class="keyword">return</span> imagePath; }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> La classe <code>Resto</code> est un POJO (Plain Old Java Object) qui représente un restaurant côté client Android. Elle mappe les champs JSON retournés par l'API. <code>imagePath</code> contient le chemin relatif de la photo sur le serveur — l'URL complète est construite dynamiquement dans l'Adapter en préfixant l'adresse du serveur.
        </div>

        <div class="code-block" style="margin-top:20px;">
            <div class="code-block-header">RestoAdapter.java — Affichage de la liste avec RecyclerView<span class="lang-badge">Java</span></div>
            <pre>
<span class="keyword">@Override</span>
<span class="keyword">public void</span> <span class="func">onBindViewHolder</span>(@NonNull RestoViewHolder holder, <span class="keyword">int</span> position) {
    Resto resto = lesRestos.<span class="func">get</span>(position);
    holder.txtNom.<span class="func">setText</span>(resto.<span class="func">getNom</span>());
    holder.txtVille.<span class="func">setText</span>(resto.<span class="func">getVille</span>());

    <span class="comment">// Construction de l'URL image (10.0.2.2 = localhost vu depuis l'émulateur)</span>
    String urlImage = <span class="string">"http://10.0.2.2/p1_g1_siteresto2025/photos/"</span>
                    + resto.<span class="func">getImagePath</span>();

    <span class="comment">// Chargement asynchrone via Glide avec placeholder et gestion d'erreur</span>
    Glide.<span class="func">with</span>(holder.itemView.<span class="func">getContext</span>())
         .<span class="func">load</span>(urlImage)
         .<span class="func">placeholder</span>(android.R.drawable.ic_menu_camera)  <span class="comment">// Image pendant chargement</span>
         .<span class="func">error</span>(android.R.drawable.ic_delete)             <span class="comment">// Image si lien mort</span>
         .<span class="func">centerCrop</span>()
         .<span class="func">into</span>(holder.imgPhoto);
}

<span class="comment">// ViewHolder — conteneur des vues d'un élément de liste</span>
<span class="keyword">public static class</span> <span class="func">RestoViewHolder</span> <span class="keyword">extends</span> RecyclerView.ViewHolder {
    TextView txtNom, txtVille;
    ImageView imgPhoto;

    <span class="keyword">public</span> <span class="func">RestoViewHolder</span>(@NonNull View itemView) {
        <span class="keyword">super</span>(itemView);
        txtNom   = itemView.<span class="func">findViewById</span>(R.id.txtNom);
        txtVille = itemView.<span class="func">findViewById</span>(R.id.txtVille);
        imgPhoto = itemView.<span class="func">findViewById</span>(R.id.imgPhoto);
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le pattern <strong>RecyclerView + ViewHolder</strong> est la méthode recommandée par Android pour les listes performantes — il recycle les vues déjà créées plutôt que d'en instancier de nouvelles à chaque scroll. <code>10.0.2.2</code> est l'adresse spéciale de l'émulateur Android qui pointe vers le <code>localhost</code> de la machine hôte. Glide gère le chargement en arrière-plan sans bloquer le thread principal de l'UI.
        </div>

        <!-- ITÉRATION 2 -->
        <h3 style="color:var(--accent); font-size:1.05rem; margin:35px 0 15px; padding-bottom:8px; border-bottom:1px solid #1e3a5f;">📦 Itération 2 — Fiche détaillée d'un restaurant (24/11/2025)</h3>

        <p>Objectif : permettre à l'utilisateur de cliquer sur un restaurant pour accéder à une page de détail (adresse complète, description, photo grand format).</p>

        <div class="code-block">
            <div class="code-block-header">RestoAdapter.java — Navigation vers DetailActivity via Intent<span class="lang-badge">Java</span></div>
            <pre>
holder.itemView.<span class="func">setOnClickListener</span>(<span class="keyword">new</span> View.OnClickListener() {
    <span class="keyword">@Override</span>
    <span class="keyword">public void</span> <span class="func">onClick</span>(View v) {
        <span class="comment">// Création de l'Intent pour ouvrir DetailActivity</span>
        android.content.Intent intent = <span class="keyword">new</span> android.content.Intent(
            v.<span class="func">getContext</span>(), DetailActivity.<span class="keyword">class</span>
        );

        <span class="comment">// Transmission de l'ID du restaurant à la nouvelle activité</span>
        intent.<span class="func">putExtra</span>(<span class="string">"idResto"</span>, resto.<span class="func">getId</span>());

        <span class="comment">// Lancement de l'activité de détail</span>
        v.<span class="func">getContext</span>().<span class="func">startActivity</span>(intent);
    }
});
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> En Android, la navigation entre écrans se fait via des <strong>Intent</strong>. L'ID du restaurant est transmis comme "extra" (paramètre nommé). <code>DetailActivity</code> le récupère avec <code>getIntent().getIntExtra("idResto", -1)</code>, puis effectue un appel OkHttp vers <code>api_detail_resto.php?id=X</code> pour charger les données complètes du restaurant.
        </div>

        <div class="code-block" style="margin-top:20px;">
            <div class="code-block-header">api_detail_resto.php — Endpoint PHP retournant le détail en JSON<span class="lang-badge">PHP</span></div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">header</span>(<span class="string">"Content-Type: application/json; charset=UTF-8"</span>);

<span class="func">require_once</span> <span class="string">"modele/dao/Bdd.class.php"</span>;
<span class="func">require_once</span> <span class="string">"modele/dao/RestoDAO.class.php"</span>;
<span class="func">require_once</span> <span class="string">"modele/dao/PhotoDAO.class.php"</span>;
<span class="func">require_once</span> <span class="string">"modele/dao/CritiqueDAO.class.php"</span>;
<span class="func">use</span> modele\dao\Bdd;
<span class="func">use</span> modele\dao\RestoDAO;

Bdd::<span class="func">connecter</span>();

<span class="keyword">if</span> (<span class="func">isset</span>($_GET[<span class="string">'id'</span>])) {
    $id    = $_GET[<span class="string">'id'</span>];
    $resto = RestoDAO::<span class="func">getOneById</span>($id);

    <span class="keyword">if</span> ($resto) {
        $lesPhotos = $resto-><span class="func">getLesPhotos</span>();
        $photo     = (<span class="func">count</span>($lesPhotos) > 0) ? $lesPhotos[0]-><span class="func">getCheminP</span>() : <span class="string">""</span>;

        <span class="comment">// Construction du tableau JSON à retourner</span>
        $response = [
            <span class="string">'id'</span>          => $resto-><span class="func">getIdR</span>(),
            <span class="string">'nom'</span>         => $resto-><span class="func">getNomR</span>(),
            <span class="string">'ville'</span>       => $resto-><span class="func">getVilleR</span>(),
            <span class="string">'adresse'</span>     => $resto-><span class="func">getNumAdr</span>() . <span class="string">" "</span> . $resto-><span class="func">getVoieAdr</span>(),
            <span class="string">'cp'</span>          => $resto-><span class="func">getCpR</span>(),
            <span class="string">'description'</span> => $resto-><span class="func">getDescR</span>(),
            <span class="string">'image'</span>       => $photo
        ];
        <span class="keyword">echo</span> <span class="func">json_encode</span>($response);
    }
}
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> L'endpoint reçoit l'ID en GET, utilise le DAO existant de R3st0 pour interroger la base, construit un tableau PHP associatif et le sérialise en JSON avec <code>json_encode()</code>. Le header <code>Content-Type: application/json</code> est essentiel — sans lui, OkHttp ne saurait pas comment interpréter la réponse. La réutilisation des DAO du projet web évite de dupliquer la logique SQL.
        </div>

        <!-- ITÉRATION 3 -->
        <h3 style="color:var(--accent); font-size:1.05rem; margin:35px 0 15px; padding-bottom:8px; border-bottom:1px solid #1e3a5f;">📦 Itération 3 — Système de Réservation & Annulation (01/12/2025)</h3>

        <p>Objectif : implémenter un système complet de réservation — création d'une réservation depuis Android avec code unique, et annulation via ce code.</p>

        <div class="schema-bdd" style="margin:15px 0;">
            <div class="table-schema">
                <div class="table-schema-header">📋 reservation (nouvelle table)</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> idResa <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> idR <span class="field-type">INT → resto</span></div>
                    <div class="table-schema-row">nomClient <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">telClient <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">dateResa <span class="field-type">DATE</span></div>
                    <div class="table-schema-row">heureResa <span class="field-type">TIME</span></div>
                    <div class="table-schema-row">nbPers <span class="field-type">INT</span></div>
                    <div class="table-schema-row">codeResa <span class="field-type">VARCHAR (ex: R-45A2)</span></div>
                </div>
            </div>
        </div>

        <div class="code-block">
            <div class="code-block-header">ReservationActivity.java — Formulaire avec DatePicker et créneaux horaires<span class="lang-badge">Java</span></div>
            <pre>
<span class="comment">// DatePicker natif Android — s'affiche au clic sur le champ date</span>
btnDate.<span class="func">setOnClickListener</span>(v -> {
    <span class="keyword">final</span> Calendar c = Calendar.<span class="func">getInstance</span>();
    <span class="keyword">new</span> <span class="func">DatePickerDialog</span>(ReservationActivity.<span class="keyword">this</span>,
        (view, year, month, day) -> {
            String date = year + <span class="string">"-"</span> + (month+1) + <span class="string">"-"</span> + day;
            btnDate.<span class="func">setText</span>(date);  <span class="comment">// Affichage de la date choisie</span>
        },
        c.<span class="func">get</span>(Calendar.YEAR),
        c.<span class="func">get</span>(Calendar.MONTH),
        c.<span class="func">get</span>(Calendar.DAY_OF_MONTH)
    ).<span class="func">show</span>();
});

<span class="comment">// Génération dynamique des créneaux horaires de 15 min (12:00, 12:15, ...)</span>
List&lt;String&gt; creneaux = <span class="keyword">new</span> ArrayList&lt;&gt;();
<span class="keyword">for</span> (<span class="keyword">int</span> h = 11; h &lt;= 22; h++) {
    <span class="keyword">for</span> (<span class="keyword">int</span> m : <span class="keyword">new int</span>[]{0, 15, 30, 45}) {
        creneaux.<span class="func">add</span>(String.<span class="func">format</span>(<span class="string">"%02d:%02d"</span>, h, m));
    }
}
ArrayAdapter&lt;String&gt; adapter = <span class="keyword">new</span> ArrayAdapter&lt;&gt;(
    <span class="keyword">this</span>, android.R.layout.simple_spinner_item, creneaux
);
spinnerHeure.<span class="func">setAdapter</span>(adapter);
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Le <strong>DatePickerDialog</strong> est un composant natif Android qui ouvre un calendrier système — il garantit une saisie de date valide sans besoin de validation manuelle. Les créneaux de 15 minutes sont générés dynamiquement en Java (double boucle) et alimentent un <strong>Spinner</strong> (liste déroulante Android). Cette approche est plus fiable qu'un champ texte libre et améliore l'expérience utilisateur.
        </div>

        <div class="code-block" style="margin-top:20px;">
            <div class="code-block-header">api_reserver.php — Endpoint de création de réservation avec code unique<span class="lang-badge">PHP</span></div>
            <pre>
<span class="keyword">&lt;?php</span>
<span class="func">header</span>(<span class="string">"Content-Type: application/json; charset=UTF-8"</span>);

<span class="comment">// Récupération des données POST envoyées par Android (JSON body)</span>
$data     = <span class="func">json_decode</span>(<span class="func">file_get_contents</span>(<span class="string">"php://input"</span>), <span class="keyword">true</span>);
$idR      = $data[<span class="string">'idR'</span>];
$nom      = $data[<span class="string">'nomClient'</span>];
$tel      = $data[<span class="string">'telClient'</span>];
$date     = $data[<span class="string">'dateResa'</span>];
$heure    = $data[<span class="string">'heureResa'</span>];
$nbPers   = $data[<span class="string">'nbPers'</span>];

<span class="comment">// Génération d'un code unique (ex: R-45A2)</span>
$code = <span class="string">'R-'</span> . <span class="func">strtoupper</span>(<span class="func">substr</span>(<span class="func">md5</span>(<span class="func">uniqid</span>()), 0, 4));

<span class="comment">// Insertion en base avec requête préparée PDO</span>
$stmt = $pdo-><span class="func">prepare</span>(
    <span class="string">"INSERT INTO reservation (idR, nomClient, telClient, dateResa, heureResa, nbPers, codeResa)
     VALUES (?, ?, ?, ?, ?, ?, ?)"</span>
);
$stmt-><span class="func">execute</span>([$idR, $nom, $tel, $date, $heure, $nbPers, $code]);

<span class="comment">// Retour du code de réservation à l'application Android</span>
<span class="keyword">echo</span> <span class="func">json_encode</span>([<span class="string">'success'</span> => <span class="keyword">true</span>, <span class="string">'code'</span> => $code]);
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Android envoie les données de réservation dans le <strong>body de la requête POST au format JSON</strong> (pas en paramètres d'URL). Côté PHP, <code>file_get_contents("php://input")</code> lit ce body brut et <code>json_decode()</code> le convertit en tableau. Le code unique (ex: <code>R-45A2</code>) est généré via <code>uniqid()</code> + <code>md5()</code> + troncature à 4 caractères — suffisamment court pour être mémorisable, suffisamment aléatoire pour éviter les collisions. Ce code est retourné à l'app et affiché à l'utilisateur pour une annulation ultérieure.
        </div>

        <div class="code-block" style="margin-top:20px;">
            <div class="code-block-header">api_annuler.php — Suppression d'une réservation par son code<span class="lang-badge">PHP</span></div>
            <pre>
<span class="keyword">&lt;?php</span>
$data = <span class="func">json_decode</span>(<span class="func">file_get_contents</span>(<span class="string">"php://input"</span>), <span class="keyword">true</span>);
$code = $data[<span class="string">'codeResa'</span>];

<span class="comment">// Suppression de la réservation identifiée par son code unique</span>
$stmt = $pdo-><span class="func">prepare</span>(<span class="string">"DELETE FROM reservation WHERE codeResa = ?"</span>);
$stmt-><span class="func">execute</span>([$code]);

<span class="keyword">if</span> ($stmt-><span class="func">rowCount</span>() > 0) {
    <span class="keyword">echo</span> <span class="func">json_encode</span>([<span class="string">'success'</span> => <span class="keyword">true</span>, <span class="string">'message'</span> => <span class="string">'Réservation annulée.'</span>]);
} <span class="keyword">else</span> {
    <span class="keyword">echo</span> <span class="func">json_encode</span>([<span class="string">'success'</span> => <span class="keyword">false</span>, <span class="string">'message'</span> => <span class="string">'Code introuvable.'</span>]);
}
<span class="keyword">?&gt;</span>
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> L'annulation utilise le code unique généré lors de la réservation — l'utilisateur n'a pas besoin de s'authentifier pour annuler sa réservation. <code>rowCount()</code> vérifie si la suppression a bien affecté une ligne (code existant) ou non (code introuvable), et retourne un message adapté à l'application Android. L'interface affiche ensuite "Réservation annulée." ou un message d'erreur selon la réponse.
        </div>
    </div>

    <!-- 4. RÉSULTATS -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Résultats par Itération</h2>
        <div class="info-box">
            <p>✅ <strong>Itération 1 validée</strong> — Application structurée, BDD connectée, liste des restaurants affichée avec photos depuis le serveur via OkHttp + Glide.</p>
            <p>✅ <strong>Itération 2 validée</strong> — Navigation liste → fiche détaillée fonctionnelle avec Intent, API PHP <code>api_detail_resto.php</code> opérationnelle, architecture MVC respectée.</p>
            <p>✅ <strong>Itération 3 validée</strong> — Transfert de données Android ↔ PHP ↔ SQL fonctionnel dans les deux sens (lecture, écriture et suppression). Réservation créée avec code unique, annulation opérationnelle.</p>
        </div>
        <p style="margin-top:15px;">Lien GitLab du projet : <code>https://gitlab.com/bachelorAimeCoder/restoapp_android_groupe_4</code></p>
    </div>

    <!-- 5. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Gérer des sauvegardes</h4>
                    <p>Utilisation de GitLab et diviser chaque itération par branche. L'historique Git permet une sauvegarde complète et traçable de l'évolution du projet.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Lien du GitLab : https://gitlab.com/bachelorAimeCoder/restoapp_android_groupe_4</p>
                        <img src="../../assets/preuves/r3sto-mobile-git.png" alt="GitLab branches R3sto Mobile" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Traiter des demandes concernant les services réseau et système, applicatifs</h4>
                    <p>Architecture client/serveur complète : l'application Android communique avec un serveur PHP via HTTP (OkHttp), qui interroge une base MySQL distante.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'application Android lors de la réservartion d'un restaurant (restaurant de la base de données distante, lien avec le site web également).</p>
                        <img src="../../assets/preuves/r3sto-mobile-api.png" alt="Appli Android données serveur" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Méthode Scrum : élection du Scrum Master, Daily Scrum en début de séance, tableau Kanban GitLab avec labels priorité/complexité, itérations courtes de 1 semaine avec livrables définis.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du tableau Kanban GitLab avec les itérations et tickets répartis.</p>
                        <img src="../../assets/preuves/r3sto-mobile-kanban.png" alt="Kanban GitLab R3sto Mobile" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- 6. BILAN -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Bilan Critique</h2>
        <div class="bilan-grid">
            <div class="bilan-card positif">
                <h4>✓ Points positifs</h4>
                <ul>
                    <li>3 itérations validées dans les délais</li>
                    <li>Architecture client/serveur propre et extensible</li>
                    <li>Réutilisation des DAO PHP du projet web</li>
                    <li>DatePicker natif pour une UX soignée</li>
                    <li>Méthode Scrum bien appliquée (Daily Scrum, Kanban)</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Adresse <code>10.0.2.2</code> spécifique à l'émulateur (à adapter pour un vrai appareil)</li>
                    <li>Gestion des appels HTTP asynchrones (OkHttp hors thread UI)</li>
                    <li>Première expérience avec le cycle de vie des Activities Android</li>
                    <li>Débogage des échanges JSON entre Android et PHP</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Authentification utilisateur dans l'app (connexion avec compte)</li>
                    <li>Gestion de l'historique des réservations</li>
                    <li>Notifications push lors d'une confirmation de réservation</li>
                    <li>Migration vers Retrofit (plus moderne qu'OkHttp brut)</li>
                    <li>Configuration dynamique de l'URL serveur (pas hardcodée)</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Développement Android natif (Java, Activities, Intents)</li>
                    <li>Architecture API REST (PHP → JSON → Android)</li>
                    <li>Librairies OkHttp et Glide</li>
                    <li>Gestion de projet Scrum en équipe</li>
                    <li>Conception d'une BDD multi-clients (web + mobile)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 7. DOCUMENTS -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Documents Associés</h2>
        <p>Le projet est documenté en 3 comptes-rendus d'itération (itérations 1, 2 et 3) avec captures d'écran des interfaces, extraits de code commentés et Daily Scrum.</p>
        <a href="https://gitlab.com/bachelorAimeCoder/restoapp_android_groupe_4" target="_blank" class="btn-rapport-detail">
            🔗 Accéder au dépôt GitLab
        </a>
        <a href="../../rapports/Rapport_mobile1.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 1 (PDF)
        </a>
        <a href="../../rapports/Rapport_mobile2.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 2 (PDF)
        </a>
        <a href="../../rapports/Rapport_mobile3.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 3 (PDF)
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>