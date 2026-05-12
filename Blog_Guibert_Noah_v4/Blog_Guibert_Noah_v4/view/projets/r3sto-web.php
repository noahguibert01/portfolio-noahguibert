<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🍽️ R3st0.fr — Site Web PHP / SQL</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>Septembre 2025 — itération n°2</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 2ème année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>Équipe n°7 (Gloria, Guilbert, Chirade)</span></div>
            <div class="meta-badge">🔧 <span>PHP · SQL · NetBeans · GitLab · Kanban</span></div>
        </div>
        <p class="projet-intro">
            Projet d'AP (Activité Professionnelle) de 2ème année mené en équipe de 3 sur une application PHP/SQL existante : <strong>r3st0.fr</strong>, un site de critique de restaurants à l'image de TripAdvisor ou La Fourchette. L'équipe était chargée de corriger des tickets de maintenance et d'ajouter des fonctionnalités sur une base de code fournie, selon une méthode agile inspirée de Scrum.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Présentation du Projet</h2>
        <div class="info-box">
            <p><strong>Application :</strong> R3st0.fr — site de critique de restaurants permettant de consulter des fiches restaurants, de les rechercher par nom/adresse/multi-critères, de s'inscrire et de laisser des avis notés de 1 à 5.</p>
        </div>
        <p>Deux types d'utilisateurs ont accès au site :</p>
        <ul>
            <li><strong>Visiteur non authentifié :</strong> recherche par nom, adresse, multi-critères ; consultation des fiches et avis ; inscription</li>
            <li><strong>Utilisateur authentifié :</strong> personnalisation du profil, ajout de restaurants en favoris, rédaction de critiques et notation (1→5)</li>
        </ul>
        <p>Le projet consistait à <strong>reprendre une base de code existante</strong>, traiter des tickets de maintenance (bugs), ajouter des fonctionnalités, et déployer l'application sur le serveur de la section. Chaque itération produisait un livrable poussé sur GitLab et un compte-rendu documentant les modifications.</p>
    </div>

    <!-- 2. MÉTHODE AGILE -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Méthode de Gestion de Projet — Agile / Scrum</h2>
        <p>Le projet était conduit selon une méthode itérative empruntant des éléments de <strong>Scrum</strong> :</p>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Daily Scrum</h4>
                <p>Chaque séance débutait par une courte réunion d'équipe : bilan de la séance précédente et planification de la suivante. Les traces sont intégrées au compte-rendu d'itération.</p>
            </div>
            <div class="techno-item">
                <h4>Tableau Kanban (GitLab)</h4>
                <p>Tickets gérés via GitLab Issues Board : colonnes "À faire" / "En cours" / "Terminé", labels de complexité (peu complexe / normale / complexe) et de priorité.</p>
            </div>
            <div class="techno-item">
                <h4>Branches GitLab</h4>
                <p>Chaque ticket était traité sur une branche dédiée. Quand la tâche était terminée et testée, la branche était poussée puis fusionnée avec la branche principale.</p>
            </div>
            <div class="techno-item">
                <h4>Itérations courtes</h4>
                <p>1 à 2 séances par itération. Chaque itération produisait une version exécutable livrée sur GitLab et un compte-rendu technique complet.</p>
            </div>
        </div>
        <div class="info-box" style="margin-top:20px;">
            <strong>Daily Scrum du 29/09/2025 :</strong> La semaine précédente, Garence avait terminé le ticket n°1, Romain les parties I, II et IV du ticket n°2, et Noah la partie III du ticket n°2. Objectif de la séance : 1 ticket par heure par membre.
        </div>
    </div>

    <!-- 3. ARCHITECTURE -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Architecture Technique — Pattern MVC</h2>
        <p>L'application r3st0.fr est construite selon le <strong>pattern MVC (Modèle-Vue-Contrôleur)</strong> :</p>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Modèle (DAO)</h4>
                <p><code>RestoDAO.class.php</code>, <code>UtilisateurDAO.class.php</code>, <code>CritiqueDAO.class.php</code> — accès aux données via PDO avec requêtes préparées.</p>
            </div>
            <div class="techno-item">
                <h4>Vue</h4>
                <p><code>vue/listeRestos.php</code>, <code>vueDetailResto.php</code>, <code>vueRechercheResto.php</code>... — affichage HTML généré dynamiquement.</p>
            </div>
            <div class="techno-item">
                <h4>Contrôleur</h4>
                <p><code>includes/controleurPrincipal.inc.php</code>, <code>controleur/rechercheResto.php</code> — logique applicative, appel des DAO, sélection de la vue.</p>
            </div>
            <div class="techno-item">
                <h4>Routage par action</h4>
                <p>Navigation via paramètre GET <code>?action=xxx</code> (ex: <code>?action=inscription</code>, <code>?action=recherche&critere=multi</code>). Actions inconnues → page par défaut + message d'erreur.</p>
            </div>
        </div>
    </div>

    <!-- 4. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>PHP (PDO)</h4>
                <p>Langage serveur principal. Toutes les requêtes SQL utilisent PDO avec <code>bindValue()</code> pour prévenir les injections. Pattern DAO strict pour séparer accès données et logique.</p>
            </div>
            <div class="techno-item">
                <h4>MySQL / SQL</h4>
                <p>Base de données des restaurants, utilisateurs, critiques. Requêtes complexes : <code>AVG()</code>, <code>INNER JOIN</code>, <code>GROUP BY</code>, <code>ORDER BY</code>, <code>LIMIT</code>.</p>
            </div>
            <div class="techno-item">
                <h4>HTML / CSS</h4>
                <p>Vues PHP générées dynamiquement. Correction d'un bug d'inclusion CSS (<code>require_once</code> → balise <code>&lt;link&gt;</code>) en itération 2.</p>
            </div>
            <div class="techno-item">
                <h4>GitLab + Kanban</h4>
                <p>Versioning par branches (une par ticket), tableau Kanban avec labels de priorité/complexité, suivi des Issues et Merge Requests.</p>
            </div>
            <div class="techno-item">
                <h4>NetBeans v.21</h4>
                <p>IDE principal pour le développement PHP, synchronisé avec le dépôt GitLab distant pour chaque membre de l'équipe.</p>
            </div>
            <div class="techno-item">
                <h4>Regex PHP (preg_match)</h4>
                <p>Validation côté serveur du code postal (exactement 5 chiffres) avec <code>preg_match('/^[0-9]{5}$/', $cpR)</code> pour bloquer les saisies invalides.</p>
            </div>
        </div>
    </div>

    <!-- 5. TICKETS TRAITÉS -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Tickets Traités — Itération n°2</h2>
        <p>L'itération n°2 comprenait 9 tickets (n°3 à n°11), répartis entre les membres de l'équipe. Voici les tickets traités par Noah Guibert :</p>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°3 — Correction du chargement CSS (Bug)</h3>
        <div class="code-block">
            <div class="code-block-header">vue/listeRestos.php — Correction require_once → balise link<span class="lang-badge">PHP → HTML</span></div>
            <pre>
<span class="comment">// AVANT (incorrect) : require_once est du PHP, pas du HTML</span>
<span class="comment">// Il n'envoie jamais les règles CSS au navigateur</span>
require_once <span class="string">"$racine/css/ref.css"</span>;

<span class="comment">// APRÈS (correct) : balise &lt;link&gt; standard reconnue par tous les navigateurs</span>
&lt;<span class="keyword">head</span>&gt;
    &lt;<span class="keyword">meta</span> charset=<span class="string">"utf-8"</span>&gt;
    &lt;<span class="keyword">title</span>&gt;&lt;?= $titre ?&gt;&lt;/<span class="keyword">title</span>&gt;
    &lt;<span class="keyword">link</span> rel=<span class="string">"stylesheet"</span> type=<span class="string">"text/css"</span> href=<span class="string">"./css/ref.css"</span>&gt;
&lt;/<span class="keyword">head</span>&gt;

<span class="comment">/* css/ref.css — Centrage du texte de pied de page */</span>
<span class="func">#ref</span> {
    text-align: right;
    margin-top: 15px;
    margin-right: 20px;
    font-size: 14px;
    color: #333;
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Diagnostic :</strong> Le texte "Mise à jour effectuée par équipe n°7" apparaissait non centré car <code>require_once</code> est une instruction PHP qui inclut du code PHP — elle n'a aucun sens pour charger une feuille de style CSS. Le navigateur ne recevait jamais les règles de mise en forme. <strong>Correction :</strong> remplacement par une balise <code>&lt;link rel="stylesheet"&gt;</code> et création du fichier <code>css/ref.css</code> avec les règles de positionnement.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°4 — Message d'erreur pour action inconnue</h3>
        <div class="code-block">
            <div class="code-block-header">includes/controleurPrincipal.inc.php — Ajout du message d'erreur<span class="lang-badge">PHP</span></div>
            <pre>
<span class="comment">// AVANT : action inconnue → page défaut sans informer l'utilisateur</span>
<span class="keyword">else</span> {
    <span class="keyword">return</span> $lesActions[<span class="string">"defaut"</span>];
}

<span class="comment">// APRÈS : ajout d'un message d'erreur explicite avant la redirection</span>
<span class="keyword">else</span> {
    <span class="func">ajouterMessage</span>(<span class="string">"La page $action n'existe pas."</span>);
    <span class="keyword">return</span> $lesActions[<span class="string">"defaut"</span>];
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Diagnostic :</strong> Quand un utilisateur accédait à <code>?action=noahguibert</code> (action inexistante), l'application renvoyait silencieusement la page par défaut sans aucun retour visuel. Résultat après correction : un bandeau "Liste des erreurs — La page noahguibert n'existe pas." s'affiche clairement en haut de la page.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°5 — Amélioration du chiffrement des mots de passe</h3>
        <div class="code-block">
            <div class="code-block-header">UtilisateurDAO.class.php + authentification.inc.php — Hashage sécurisé<span class="lang-badge">PHP</span></div>
            <pre>
<span class="comment">// AVANT dans updateMdp() : crypt() est obsolète et peu sécurisé</span>
$mdpHash = <span class="func">crypt</span>($mdpClair);

<span class="comment">// APRÈS : password_hash() avec algorithme recommandé (bcrypt par défaut)</span>
$mdpHash = <span class="func">password_hash</span>($mdpClair, PASSWORD_DEFAULT);
$stmt-><span class="func">bindValue</span>(<span class="string">':mdpU'</span>, $mdpHash, PDO::PARAM_STR);

<span class="comment">// Dans authentification.inc.php — login() : vérification avec password_verify()</span>
<span class="keyword">if</span> (<span class="func">password_verify</span>($mdpU, $mdpBD) == <span class="keyword">true</span>) {
    <span class="comment">// Hash correct → session ouverte</span>
    $_SESSION[<span class="string">"idU"</span>] = $idU;
    $_SESSION[<span class="string">"mailU"</span>] = $mailU;
} <span class="keyword">elseif</span> (<span class="func">trim</span>($mdpBD) == <span class="func">trim</span>(<span class="func">crypt</span>($mdpU, $mdpBD))) {
    <span class="comment">// Rétrocompatibilité : anciens mots de passe en crypt()</span>
    $_SESSION[<span class="string">"idU"</span>] = $idU;
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> <code>crypt()</code> est une fonction obsolète en PHP — son algorithme dépend du système et peut être très faible (DES). <code>password_hash()</code> utilise bcrypt par défaut, un algorithme intentionnellement lent qui résiste aux attaques par force brute. La vérification se fait avec <code>password_verify()</code> qui compare le mot de passe saisi avec le hash stocké en base. Un fallback sur <code>crypt()</code> maintient la compatibilité pour les anciens comptes.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°6 — Correction du Top 4 des restaurants (COUNT → AVG)</h3>
        <div class="code-block">
            <div class="code-block-header">RestoDAO.class.php — Méthode getTop4()<span class="lang-badge">SQL</span></div>
            <pre>
<span class="comment">-- AVANT : COUNT() additionne les notes (5/5 + 4/5 = 9 → faux classement)</span>
<span class="keyword">SELECT</span> <span class="func">COUNT</span>(note) <span class="keyword">AS</span> NotesCumulees, r.idR, ...
<span class="keyword">FROM</span> resto r
<span class="keyword">INNER JOIN</span> critiquer c <span class="keyword">ON</span> r.idR = c.idR
<span class="keyword">GROUP BY</span> r.idR, nomR, ...
<span class="keyword">ORDER BY</span> NotesCumulees <span class="keyword">DESC LIMIT</span> 4;

<span class="comment">-- APRÈS : AVG() calcule la vraie moyenne des notes</span>
$requete = <span class="string">"SELECT AVG(note) AS NotesCumulees, r.idR, r.nomR,
             r.numAdrR, r.voieAdrR, r.cpR, r.villeR,
             r.latitudeDegR, r.longitudeDegR, r.descR, r.horaire
             FROM resto r
             INNER JOIN critiquer c ON r.idR = c.idR
             GROUP BY r.idR, r.nomR, r.voieAdrR, r.cpR, r.villeR,
                      r.latitudeDegR, r.longitudeDegR, r.descR, r.horaire
             ORDER BY NotesCumulees DESC
             LIMIT 4"</span>;
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Diagnostic :</strong> Un restaurant avec 2 avis à 5/5 obtenait un score de 10 (COUNT), battant un restaurant avec 10 avis à 4,9/5 qui obtenait 49 — le classement était donc basé sur le volume d'avis, non sur la qualité. <code>AVG()</code> corrige cela en calculant la <strong>moyenne réelle</strong> des notes, ce qui correspond au comportement attendu d'un "Top 4 des meilleurs restaurants".
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°7 — Affichage de la note moyenne sur la fiche restaurant</h3>
        <div class="code-block">
            <div class="code-block-header">detailResto.php + vueDetailResto.php — Affichage de la note avec décimales<span class="lang-badge">PHP</span></div>
            <pre>
<span class="comment">// detailResto.php — deux variables : arrondie (pour les étoiles) et brute (pour l'affichage)</span>
$noteMoy     = <span class="func">round</span>(CritiqueDAO::<span class="func">getNoteMoyenneByIdR</span>($idR), 0);
$noteMoyBrut = CritiqueDAO::<span class="func">getNoteMoyenneByIdR</span>($idR);  <span class="comment">// ex : 4.5</span>

<span class="comment">// vueDetailResto.php (ligne 39) — affichage de la note ET des étoiles</span>
&lt;<span class="keyword">span</span> id=<span class="string">"note"</span>&gt;
    &lt;?php <span class="keyword">echo</span> $noteMoyBrut ?&gt;          <span class="comment">&lt;!-- Affiche "4.5" --&gt;</span>
    &lt;?php <span class="keyword">for</span> ($i = 1; $i &lt;= 5; $i++) { ?&gt;   <span class="comment">&lt;!-- Boucle 5 étoiles --&gt;</span>
        &lt;?php } ?&gt;
&lt;/<span class="keyword">span</span>&gt;
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Deux variables distinctes sont nécessaires : <code>$noteMoy</code> (arrondie à l'entier) pilote le nombre d'étoiles affichées (boucle for de 1 à 5), tandis que <code>$noteMoyBrut</code> affiche la note décimale exacte (ex: "4.5") à côté des étoiles pour plus de précision. Résultat visible sur la fiche "La petite auberge" : note 4.5 accompagnée de 5 emojis têtes de bonhomme.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°8 — Validation du code postal par regex</h3>
        <div class="code-block">
            <div class="code-block-header">controleur/rechercheResto.php — Validation côté serveur<span class="lang-badge">PHP</span></div>
            <pre>
<span class="comment">// Validation du code postal : exactement 5 chiffres</span>
<span class="keyword">if</span> ($cpR !== <span class="string">""</span> && !<span class="func">preg_match</span>(<span class="string">'/^[0-9]{5}$/'</span>, $cpR)) {
    $erreurs[] = <span class="string">"le code postal saisi n'est pas valide"</span>;
}

<span class="comment">// Si des erreurs → réaffichage du formulaire avec les messages d'erreur</span>
<span class="keyword">&lt;?php</span> <span class="keyword">if</span> (!<span class="func">empty</span>($erreurs)): ?&gt;
    &lt;<span class="keyword">div</span> id=<span class="string">"error"</span>&gt;Liste des erreurs&lt;/<span class="keyword">div</span>&gt;
    &lt;<span class="keyword">ul</span>&gt;
        <span class="keyword">&lt;?php</span> <span class="keyword">foreach</span> ($erreurs <span class="keyword">as</span> $msg): ?&gt;
            &lt;<span class="keyword">li</span>&gt;&lt;?= <span class="func">htmlspecialchars</span>($msg, ENT_QUOTES, <span class="string">'UTF-8'</span>) ?&gt;&lt;/<span class="keyword">li</span>&gt;
        <span class="keyword">&lt;?php</span> <span class="keyword">endforeach</span>; ?&gt;
    &lt;/<span class="keyword">ul</span>&gt;
<span class="keyword">&lt;?php</span> <span class="keyword">endif</span>; ?&gt;
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> L'expression régulière <code>/^[0-9]{5}$/</code> vérifie que le code postal contient <em>exactement</em> 5 chiffres (ancres <code>^</code> et <code>$</code>). Si la saisie est invalide (ex: "44A00"), la recherche est bloquée et le formulaire est réaffiché avec le message d'erreur — la valeur saisie est conservée dans le champ. <code>htmlspecialchars()</code> protège l'affichage du message contre les injections XSS.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°9 — Message d'erreur email déjà existant</h3>
        <div class="code-block">
            <div class="code-block-header">inscription.php — Vérification de doublon d'email<span class="lang-badge">PHP</span></div>
            <pre>
<span class="comment">// Vérification si l'email existe déjà en base</span>
$utilisateurExistant = UtilisateurDAO::<span class="func">getOneByMail</span>($mailU);

<span class="keyword">if</span> ($utilisateurExistant !== <span class="keyword">null</span>) {
    <span class="comment">// Email déjà utilisé → message d'erreur affiché sur le formulaire</span>
    <span class="func">ajouterMessage</span>(<span class="string">"Ce compte existe déjà."</span>);
} <span class="keyword">else</span> {
    <span class="comment">// Email disponible → création du compte</span>
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Sans cette vérification, un utilisateur pouvait s'inscrire deux fois avec le même email, créant des doublons en base. La méthode DAO <code>getOneByMail()</code> interroge la base — si elle retourne un objet (non <code>null</code>), l'email est déjà pris et <code>ajouterMessage()</code> affiche "Ce compte existe déjà." sur le formulaire d'inscription sans planter l'application.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°10 — Sécurisation anti-injection SQL + closeCursor()</h3>
        <div class="code-block">
            <div class="code-block-header">RestoDAO.class.php — getAllByNomR() sécurisée<span class="lang-badge">PHP</span></div>
            <pre>
<span class="keyword">public static function</span> <span class="func">getAllByNomR</span>(?string $nomR): array {
    $pdo    = Bdd::<span class="func">getConnexion</span>();
    $sql    = <span class="string">"SELECT * FROM resto"</span>;
    $params = [];

    <span class="comment">// Ajout conditionnel du filtre — jamais concaténé directement</span>
    <span class="keyword">if</span> ($nomR !== <span class="keyword">null</span> && $nomR !== <span class="string">''</span>) {
        $sql .= <span class="string">" WHERE nomR LIKE :nom"</span>;
        $params[<span class="string">':nom'</span>] = <span class="string">'%'</span> . $nomR . <span class="string">'%'</span>;
    }

    $stmt = $pdo-><span class="func">prepare</span>($sql);
    <span class="keyword">foreach</span> ($params <span class="keyword">as</span> $k => $v) {
        $stmt-><span class="func">bindValue</span>($k, $v, PDO::PARAM_STR);
    }
    $stmt-><span class="func">execute</span>();
    $rows = $stmt-><span class="func">fetchAll</span>(PDO::FETCH_ASSOC);
    $stmt-><span class="func">closeCursor</span>();  <span class="comment">// Libère le curseur PDO (évite l'erreur "pending result sets")</span>

    $lesObjets = [];
    <span class="keyword">foreach</span> ($rows <span class="keyword">as</span> $enreg) {
        $lesObjets[] = self::<span class="func">enregistrementVersObjet</span>($enreg);
    }
    <span class="keyword">return</span> $lesObjets;
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Deux problèmes corrigés :</strong> (1) Les champs de recherche étaient auparavant concaténés directement dans les requêtes SQL → risque d'injection (<code>' OR 1=1 --</code>). Correction : tous les paramètres passent par <code>bindValue()</code> avec typage explicite. (2) L'erreur "pending result sets… closeCursor()" survenait quand des boucles appelaient d'autres méthodes DAO avant que le curseur PDO de la requête courante soit libéré. <code>closeCursor()</code> libère explicitement le curseur après <code>fetchAll()</code>.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">Ticket n°11 — Correction de la recherche multi-critères</h3>
        <div class="code-block">
            <div class="code-block-header">RestoDAO.class.php — getAllMultiCriteres() corrigée<span class="lang-badge">SQL</span></div>
            <pre>
<span class="comment">-- AVANT : variable $filtre inutilisable + INNER JOIN inutile</span>
<span class="comment">-- → requête ne renvoyait aucun résultat</span>

<span class="comment">-- APRÈS : requête reconstruite proprement avec conditions optionnelles</span>
$requete = <span class="string">"SELECT DISTINCT r.* "</span>
         . <span class="string">" FROM resto r "</span>
         . <span class="string">" WHERE (:nomR IS NULL OR r.nomR LIKE :nomR) "</span>
         . <span class="string">" AND (:voieAdrR IS NULL OR r.voieAdrR LIKE :voieAdrR) "</span>
         . <span class="string">" AND (:cpR IS NULL OR r.cpR LIKE :cpR) "</span>
         . <span class="string">" AND (:villeR IS NULL OR r.villeR LIKE :villeR) "</span>
         . <span class="string">" ORDER BY r.nomR"</span>;
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Diagnostic :</strong> La méthode <code>getAllMultiCriteres()</code> ne fonctionnait pas — une variable <code>$filtre</code> mal initialisée cassait la requête, et un <code>INNER JOIN</code> inutile réduisait les résultats aux seuls restaurants ayant des critiques. <strong>Correction :</strong> requête reconstruite avec <code>SELECT DISTINCT r.*</code> sur <code>FROM resto</code> uniquement, filtres optionnels via <code>IS NULL OR LIKE</code> permettant de combiner n'importe quels critères (nom + ville, adresse seule, etc.).
        </div>
    </div>

    <!-- 6. TESTS -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Jeux d'Essai & Tests</h2>
        <div class="info-box">
            <p>Le ticket n°10 (sécurisation anti-injection) a fait l'objet d'un jeu d'essai complet :</p>
        </div>
        <div style="overflow-x:auto; margin-top:15px;">
            <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
                <thead>
                    <tr style="background:#1e293b; color:var(--accent);">
                        <th style="padding:10px 14px; text-align:left; border:1px solid #334155;">Cas de test</th>
                        <th style="padding:10px 14px; text-align:left; border:1px solid #334155;">Saisie</th>
                        <th style="padding:10px 14px; text-align:left; border:1px solid #334155;">Résultat attendu</th>
                        <th style="padding:10px 14px; text-align:left; border:1px solid #334155;">Résultat obtenu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#0f172a;">
                        <td style="padding:10px 14px; border:1px solid #334155; color:#cbd5e1;">Recherche normale</td>
                        <td style="padding:10px 14px; border:1px solid #334155; font-family:monospace; color:#86efac;">nomR = "Pot"</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#94a3b8;">Résultats correspondant au mot-clé</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#86efac;">✓ Conforme</td>
                    </tr>
                    <tr style="background:#1e293b;">
                        <td style="padding:10px 14px; border:1px solid #334155; color:#cbd5e1;">Tentative injection SQL</td>
                        <td style="padding:10px 14px; border:1px solid #334155; font-family:monospace; color:#fca5a5;">nomR = ' OR 1=1</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#94a3b8;">Aucun élargissement, requête filtrée</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#86efac;">✓ Conforme</td>
                    </tr>
                    <tr style="background:#0f172a;">
                        <td style="padding:10px 14px; border:1px solid #334155; color:#cbd5e1;">Injection sur ville</td>
                        <td style="padding:10px 14px; border:1px solid #334155; font-family:monospace; color:#fca5a5;">villeR = Nantes' OR 'x'='x</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#94a3b8;">Filtrée, aucun comportement anormal</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#86efac;">✓ Conforme</td>
                    </tr>
                    <tr style="background:#1e293b;">
                        <td style="padding:10px 14px; border:1px solid #334155; color:#cbd5e1;">Code postal invalide</td>
                        <td style="padding:10px 14px; border:1px solid #334155; font-family:monospace; color:#fbbf24;">cpR = 44A00</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#94a3b8;">Message "code postal non valide"</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#86efac;">✓ Conforme</td>
                    </tr>
                    <tr style="background:#0f172a;">
                        <td style="padding:10px 14px; border:1px solid #334155; color:#cbd5e1;">Recherche combinée</td>
                        <td style="padding:10px 14px; border:1px solid #334155; font-family:monospace; color:#86efac;">Nom + Ville</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#94a3b8;">Requête exécutée, pas d'erreur</td>
                        <td style="padding:10px 14px; border:1px solid #334155; color:#86efac;">✓ Conforme</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 7. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Gérer des sauvegardes</h4>
                    <p>Utilisation de GitLab et diviser chaque itération par branche. L'historique Git permet une sauvegarde complète et traçable de l'évolution du projet.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Lien du GitLab : https://gitlab.com/noahguibert01/p1_g7_siteresto2025</p>
                        <img src="../../assets/preuves/r3sto-web-git.png" alt="GitLab branches R3sto Web" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Participer à l'évolution d'un site Web exploitant les données de l'organisation</h4>
                    <p>Reprise et amélioration d'une application PHP/SQL existante (r3st0.fr) : correction de bugs, ajout de fonctionnalités (hashage des mots de passe, validation des formulaires, recherche multi-critères), modification des vues et contrôleurs.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 5 listant les tickets traités et le code de ces derniers — Captures avant/après du ticket 6 (pris pour exemple) prouvent les évolutions apportées au site. (La requête SQL pour appeler le top 4 des meilleurs restaurant contenait une erreur)</p>
                        <img src="../../assets/preuves/r3sto-web-ticket1.png" alt="Kanban GitLab R3sto Web" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/r3sto-web-ticket2.png" alt="Kanban GitLab R3sto Web" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Méthode agile Scrum : Daily Scrum en début de séance, tableau Kanban GitLab avec labels priorité/complexité, itérations courtes avec livrables, répartition des tickets entre membres de l'équipe.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du tableau Kanban GitLab avec les tickets répartis en colonnes (À faire / En cours / Terminé).</p>
                        <img src="../../assets/preuves/r3sto-web-kanban.png" alt="Kanban GitLab R3sto Web" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Déployer un service</h4>
                    <p>Déploiement du site sur le serveur de la section SIO après validation de chaque itération. Le site r3st0.fr est accessible en ligne depuis une URL.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Lien du site déployé et accessible uniquement avec la connexion SIO : https://10.15.253.248/guibertn/public/PhpProjectSiteRestoInitial/?action=accueil.</p>
                        <img src="../../assets/preuves/r3sto-web-deploy.png" alt="Site R3sto déployé" class="preuve-img" onerror="this.style.display='none'">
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
                    <li>Tous les tickets de l'itération traités et validés</li>
                    <li>Sécurité renforcée (injections SQL bloquées, hashage bcrypt)</li>
                    <li>Méthode agile respectée (Daily Scrum, Kanban, branches Git)</li>
                    <li>Jeux d'essai documentés avec cas nominaux et cas limites</li>
                    <li>Architecture MVC maintenue et respectée</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Comprendre une base de code existante volumineuse (MVC PHP)</li>
                    <li>Erreur PDO <code>closeCursor()</code> difficile à diagnostiquer</li>
                    <li>Gestion des conflits de fusion GitLab entre membres</li>
                    <li>Bug <code>require_once</code> pour CSS non trivial à identifier</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Automatiser les tests (PHPUnit) pour éviter les régressions</li>
                    <li>Migrer tous les anciens mots de passe <code>crypt()</code> vers bcrypt</li>
                    <li>Ajouter un accès administrateur (gestion des contenus)</li>
                    <li>Déploiement continu via pipeline GitLab CI/CD</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Lecture et maintenance d'un code existant (MVC PHP)</li>
                    <li>Sécurisation : injections SQL, hashage bcrypt, XSS</li>
                    <li>Validation serveur avec regex PHP</li>
                    <li>Méthode agile Scrum appliquée en équipe</li>
                    <li>Gestion de projet GitLab (branches, tickets, Kanban)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 9. DOCUMENTS -->
    <div class="section-bloc">
        <h2><span class="section-num">9</span> Documents Associés</h2>
        <p>Le compte-rendu d'itération n°1, 2 et 3 documente les 9 tickets traités avec captures d'écran du code avant/après, résultats des tests et Daily Scrum.</p>
        <a href="../../rapports/Rapport_r3sto1.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 1 (PDF)
        </a>
        <a href="../../rapports/Rapport_r3sto2.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 2 (PDF)
        </a>
        <a href="../../rapports/Rapport_r3sto3.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu d'itération 3 (PDF)
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>