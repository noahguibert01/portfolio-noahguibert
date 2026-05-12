<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../projets.php" class="back-link">← Retour aux projets</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>☕ Thali — CRUD Java & SQL</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>31 mars – 03 avril 2025</span></div>
            <div class="meta-badge">🏫 <span>La Joliverie — 1ère année BTS SIO</span></div>
            <div class="meta-badge">👥 <span>En binôme (Nolann Noël-Lilo)</span></div>
            <div class="meta-badge">⏱️ <span>4 jours — 10 étapes</span></div>
        </div>
        <p class="projet-intro">
            Projet réalisé en première année de BTS SIO SLAM. L'objectif était de prendre en main une application Java existante de gestion d'excursions et d'étapes (Thali Mini), et d'y implémenter progressivement l'ensemble des opérations CRUD — Create, Read, Update, Delete — en Java avec accès à une base de données MySQL via JDBC, sous NetBeans.
        </p>
    </div>

    <!-- 1. CONTEXTE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Situation :</strong> L'application Thali Mini est un logiciel de gestion de voyages organisés. Elle permet de gérer des <strong>excursions</strong> (voyages avec un tarif, une durée, une description) et leurs <strong>étapes</strong> (étapes ordonnées qui composent chaque excursion). L'application existante était partiellement développée — il fallait comprendre son architecture, puis implémenter les fonctionnalités manquantes.</p>
        </div>
        <p>L'enjeu principal était de travailler sur une base de code existante en Java, d'en comprendre l'architecture (pattern DAO), et d'y ajouter progressivement des fonctionnalités tout en maintenant la cohérence avec la base de données MySQL.</p>
    </div>

    <!-- 2. CAHIER DES CHARGES -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Cahier des Charges — 10 Étapes</h2>
        <ul>
            <li><strong>Étape 1 :</strong> Prise en main — import de la BDD Thali, création de l'utilisateur SQL <code>thali_util</code>, import du projet dans NetBeans avec connecteur JDBC</li>
            <li><strong>Étape 2 :</strong> Découverte des classes DAO — implémentation de la méthode <code>getOneById()</code> pour récupérer une excursion par son code</li>
            <li><strong>Étape 3 :</strong> Modification de l'interface graphique — affichage du temps total d'une excursion, ajout des boutons CRUD (Ajouter, Modifier, Visualiser, Supprimer)</li>
            <li><strong>Étape 4 :</strong> Visualisation — affichage des informations d'une excursion dans une seconde fenêtre via le bouton Visualiser</li>
            <li><strong>Étape 5 :</strong> Ajout (Create) — formulaire d'ajout d'excursion avec insertion en base de données</li>
            <li><strong>Étape 6 :</strong> Découverte de la gestion des étapes — analyse du CRUD existant sur les étapes, tests de l'ajout/déplacement/suppression</li>
            <li><strong>Étape 7 :</strong> Création d'une étape (Create) — nouveau formulaire, insertion SQL avec calcul automatique du numéro d'ordre</li>
            <li><strong>Étape 8 :</strong> Suppression d'une étape (Delete) — confirmation via pop-up, suppression en base, recalcul des numéros d'ordre</li>
            <li><strong>Étape 9 :</strong> Modification d'une étape (Update) — formulaire de modification, méthode <code>updateEtape()</code> avec requête SQL UPDATE</li>
            <li><strong>Étape 10 :</strong> Déplacement d'une étape — échange des numéros d'ordre entre deux étapes avec valeurs temporaires</li>
        </ul>
        <p><strong>Contrainte technique :</strong> Utilisation obligatoire du pattern DAO (Data Access Object) avec connexion JDBC via <code>ConnexionBDD.java</code>. L'interface graphique était développée avec le builder visuel de NetBeans (Swing).</p>
    </div>

    <!-- 3. ARCHITECTURE -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Architecture — Pattern DAO & BDD</h2>
        <p>L'application repose sur le <strong>pattern DAO (Data Access Object)</strong>, qui sépare la logique d'accès aux données de la logique métier et de l'interface graphique :</p>

        <div class="techno-grid" style="margin-bottom:20px;">
            <div class="techno-item">
                <h4>Couche Vue (Swing)</h4>
                <p>Fenêtres Java Swing générées via NetBeans : <code>jFrameLesExcursions</code>, <code>jDialogInfoExcursion</code>, <code>jDialogModifierPage</code>...</p>
            </div>
            <div class="techno-item">
                <h4>Couche DAO</h4>
                <p>Classes <code>DaoExcursion</code> et <code>DaoEtape</code> : méthodes <code>getAll()</code>, <code>getOneById()</code>, <code>insert()</code>, <code>update()</code>, <code>delete()</code>.</p>
            </div>
            <div class="techno-item">
                <h4>Couche Modèle</h4>
                <p>Classes <code>MiniExcursion</code>, <code>MiniExcursionPayante</code>, <code>Etape</code> — représentent les entités métier mappées sur les tables SQL.</p>
            </div>
            <div class="techno-item">
                <h4>ConnexionBDD.java</h4>
                <p>Classe utilitaire centralisant la connexion JDBC à MySQL. Utilisée dans toutes les méthodes DAO pour obtenir une <code>Connection</code>.</p>
            </div>
        </div>

        <p><strong>Structure de la base de données Thali :</strong></p>
        <div class="schema-bdd">
            <div class="table-schema">
                <div class="table-schema-header">📋 excursion</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> code_excursion <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">libelle <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">tarif <span class="field-type">DECIMAL</span></div>
                    <div class="table-schema-row">description <span class="field-type">TEXT</span></div>
                </div>
            </div>
            <div class="table-schema">
                <div class="table-schema-header">📋 etape</div>
                <div class="table-schema-body">
                    <div class="table-schema-row"><span class="pk-badge">PK</span> id_etape <span class="field-type">INT AUTO_INCREMENT</span></div>
                    <div class="table-schema-row"><span class="fk-badge">FK</span> code_excursion <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">numero_ordre <span class="field-type">INT</span></div>
                    <div class="table-schema-row">libelle_etape <span class="field-type">VARCHAR</span></div>
                    <div class="table-schema-row">duree <span class="field-type">INT (minutes)</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. TECHNOLOGIES -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Technologies Utilisées</h2>
        <div class="techno-grid">
            <div class="techno-item">
                <h4>Java (Swing)</h4>
                <p>Langage principal. L'interface graphique est construite avec Swing via le builder visuel de NetBeans, en évitant de modifier le code auto-généré.</p>
            </div>
            <div class="techno-item">
                <h4>JDBC (MySQL Connector)</h4>
                <p>API Java de connexion aux bases de données. Le connecteur est ajouté manuellement dans les <code>Libraries</code> du projet NetBeans pour permettre les requêtes SQL depuis Java.</p>
            </div>
            <div class="techno-item">
                <h4>MySQL / phpMyAdmin</h4>
                <p>SGBD pour stocker les excursions et leurs étapes. phpMyAdmin utilisé pour vérifier l'impact des opérations CRUD directement en base.</p>
            </div>
            <div class="techno-item">
                <h4>NetBeans IDE</h4>
                <p>IDE choisi pour sa compatibilité native avec les projets Java Swing et son builder d'interfaces graphiques intégré (drag & drop de composants).</p>
            </div>
        </div>
    </div>

    <!-- 5. CODE SIGNIFICATIF -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Extraits de Code Significatifs</h2>

        <h3 style="color:var(--text); font-size:1rem; margin:20px 0 10px;">5.1 — Méthode getOneById() — pattern DAO (Étape 2)</h3>
        <div class="code-block">
            <div class="code-block-header">
                DaoExcursion.java — Récupération d'une excursion par son code
                <span class="lang-badge">Java</span>
            </div>
            <pre>
<span class="keyword">public</span> MiniExcursionPayante <span class="func">getOneById</span>(String code) {
    MiniExcursionPayante excursionTrouvee = <span class="keyword">null</span>;

    <span class="comment">// Connexion à la base de données via ConnexionBDD</span>
    Connection cnx = ConnexionBDD.<span class="func">getConnexion</span>();

    <span class="comment">// Requête préparée — le "?" est remplacé par le paramètre code</span>
    String sql = <span class="string">"SELECT * FROM excursion WHERE code_excursion = ?"</span>;
    PreparedStatement ps = cnx.<span class="func">prepareStatement</span>(sql);
    ps.<span class="func">setString</span>(1, code);
    ResultSet rs = ps.<span class="func">executeQuery</span>();

    <span class="keyword">if</span> (rs.<span class="func">next</span>()) {
        <span class="comment">// Récupération des champs avec rs.get&lt;type&gt;(nomColonne)</span>
        excursionTrouvee = <span class="keyword">new</span> <span class="func">MiniExcursionPayante</span>(
            rs.<span class="func">getString</span>(<span class="string">"code_excursion"</span>),
            rs.<span class="func">getString</span>(<span class="string">"libelle"</span>),
            rs.<span class="func">getDouble</span>(<span class="string">"tarif"</span>),
            DaoEtape.<span class="func">getAllByExcursion</span>(code)  <span class="comment">// Liste des étapes associées</span>
        );
    }
    <span class="keyword">return</span> excursionTrouvee;
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Cette méthode utilise une <strong>requête préparée</strong> (PreparedStatement) pour éviter les injections SQL — le paramètre <code>code</code> est passé via <code>setString()</code> et non concaténé dans la chaîne SQL. La méthode retourne <code>null</code> si aucune excursion n'est trouvée, ce qui permet de gérer proprement l'absence de résultat côté interface (affichage d'un message d'erreur).
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.2 — Ajout d'une excursion en base (Étape 5)</h3>
        <div class="code-block">
            <div class="code-block-header">
                DaoExcursion.java — Méthode insert()
                <span class="lang-badge">Java</span>
            </div>
            <pre>
<span class="keyword">public void</span> <span class="func">insertExcursion</span>(String code, String libelle, double tarif, String desc) {
    Connection cnx = ConnexionBDD.<span class="func">getConnexion</span>();

    <span class="comment">// Requête SQL d'insertion avec paramètres préparés</span>
    String sql = <span class="string">"INSERT INTO excursion (code_excursion, libelle, tarif, description) VALUES (?, ?, ?, ?)"</span>;
    PreparedStatement ps = cnx.<span class="func">prepareStatement</span>(sql);
    ps.<span class="func">setString</span>(1, code);
    ps.<span class="func">setString</span>(2, libelle);
    ps.<span class="func">setDouble</span>(3, tarif);
    ps.<span class="func">setString</span>(4, desc);

    <span class="keyword">int</span> lignesAffectees = ps.<span class="func">executeUpdate</span>();

    <span class="comment">// Confirmation à l'utilisateur uniquement si l'insertion a réussi</span>
    <span class="keyword">if</span> (lignesAffectees > 0) {
        JOptionPane.<span class="func">showMessageDialog</span>(<span class="keyword">null</span>, <span class="string">"Excursion ajoutée avec succès !"</span>);
    }
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> <code>executeUpdate()</code> retourne le nombre de lignes affectées en base. On vérifie que ce nombre est supérieur à 0 avant d'afficher le message de confirmation — si le formulaire est incomplet ou si une contrainte SQL est violée (code déjà existant), aucun message positif n'est affiché. Le switch-case dans le bouton OK permet de réutiliser la même fenêtre pour l'ajout et la visualisation en distinguant le mode actif.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.3 — Suppression d'une étape avec recalcul d'ordre (Étape 8)</h3>
        <div class="code-block">
            <div class="code-block-header">
                DaoEtape.java — Méthode supprimerEtape() avec réordonnancement
                <span class="lang-badge">Java</span>
            </div>
            <pre>
<span class="keyword">public void</span> <span class="func">supprimerEtape</span>(String codeExcursion, <span class="keyword">int</span> numEtape) {
    Connection cnx = ConnexionBDD.<span class="func">getConnexion</span>();

    <span class="comment">// 1. Suppression de l'étape ciblée</span>
    String sqlDelete = <span class="string">"DELETE FROM etape WHERE code_excursion = ? AND numero_ordre = ?"</span>;
    PreparedStatement ps = cnx.<span class="func">prepareStatement</span>(sqlDelete);
    ps.<span class="func">setString</span>(1, codeExcursion);
    ps.<span class="func">setInt</span>(2, numEtape);
    ps.<span class="func">executeUpdate</span>();

    <span class="comment">// 2. Décalage des étapes suivantes : numéro - 1</span>
    String sqlUpdate = <span class="string">"UPDATE etape SET numero_ordre = numero_ordre - 1 "</span>
                     + <span class="string">"WHERE code_excursion = ? AND numero_ordre > ?"</span>;
    PreparedStatement psUpdate = cnx.<span class="func">prepareStatement</span>(sqlUpdate);
    psUpdate.<span class="func">setString</span>(1, codeExcursion);
    psUpdate.<span class="func">setInt</span>(2, numEtape);
    psUpdate.<span class="func">executeUpdate</span>();
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Après la suppression, les étapes suivantes auraient des numéros d'ordre non consécutifs (ex : 1, 2, 4, 5 si l'étape 3 est supprimée). La requête UPDATE corrige cela en soustrayant 1 à tous les numéros d'ordre supérieurs à celui de l'étape supprimée. Deux requêtes SQL distinctes mais logiquement liées — une transaction aurait été idéale ici pour garantir l'atomicité.
        </div>

        <h3 style="color:var(--text); font-size:1rem; margin:25px 0 10px;">5.4 — Déplacement d'une étape avec valeurs temporaires (Étape 10)</h3>
        <div class="code-block">
            <div class="code-block-header">
                DaoEtape.java — Échange de numéros d'ordre via valeurs tampon
                <span class="lang-badge">Java</span>
            </div>
            <pre>
<span class="keyword">public void</span> <span class="func">changerNumEtapeHaut</span>(String codeExcursion, <span class="keyword">int</span> numEtape) {
    Connection cnx = ConnexionBDD.<span class="func">getConnexion</span>();
    <span class="keyword">int</span> numEtapeHaut = numEtape - 1;  <span class="comment">// L'étape du dessus</span>

    <span class="comment">// Problème : deux étapes ne peuvent pas avoir le même numéro simultanément</span>
    <span class="comment">// Solution : numéros tampon 9998 et 9999 le temps de l'échange</span>

    <span class="comment">// Étape 1 : affecter des numéros temporaires</span>
    <span class="func">updateNumOrdre</span>(codeExcursion, numEtape,     9998);
    <span class="func">updateNumOrdre</span>(codeExcursion, numEtapeHaut, 9999);

    <span class="comment">// Étape 2 : affecter les bons numéros (échange effectif)</span>
    <span class="func">updateNumOrdre</span>(codeExcursion, 9998, numEtapeHaut);
    <span class="func">updateNumOrdre</span>(codeExcursion, 9999, numEtape);
}
            </pre>
        </div>
        <div class="code-explanation">
            <strong>Explication :</strong> Échanger directement deux numéros d'ordre est impossible si la colonne a une contrainte d'unicité — la première mise à jour créerait un doublon temporaire. L'astuce consiste à passer par des valeurs tampon (9998 et 9999) qui ne seront jamais utilisées normalement. C'est une solution pragmatique ; une transaction SQL avec UPDATE conditionnel aurait aussi fonctionné de façon plus élégante.
        </div>
    </div>

    <!-- 6. RÉSULTATS -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Résultats Obtenus</h2>
        <div class="info-box">
            <p>✅ <strong>CRUD Excursions complet</strong> — Visualiser, Ajouter, Modifier, Supprimer une excursion depuis l'interface graphique, avec persistance en base MySQL.</p>
            <p>✅ <strong>CRUD Étapes complet</strong> — Ajouter, Modifier, Supprimer et Déplacer les étapes d'une excursion, avec recalcul automatique des numéros d'ordre.</p>
            <p>✅ <strong>Affichage dynamique</strong> — Le temps total de l'excursion se calcule et s'affiche automatiquement à partir de la somme des durées des étapes.</p>
            <p>✅ <strong>Confirmation utilisateur</strong> — Pop-up de confirmation avant suppression, messages de succès/erreur à chaque opération.</p>
            <p>✅ <strong>Tests validés</strong> — Chaque fonctionnalité a été testée avec des cas nominaux et des cas d'erreur (excursion inexistante, formulaire incomplet, suppression d'une étape inexistante).</p>
        </div>
    </div>

    <!-- 7. COMPÉTENCES E5 -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Compétences E5 Couvertes</h2>
        <div class="competences-e5">

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Recenser et identifier les ressources numériques</h4>
                    <p>Prise en main d'un projet Java existant : analyse de l'arborescence des classes, compréhension du schéma de BDD et identification du connecteur JDBC nécessaire avant toute modification.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'arborescence du projet dans NetBeans (panneau Projects) avec les packages et classes existants.</p>
                        <img src="../../assets/preuves/thali-ressources.png" alt="Arborescence NetBeans Thali" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Projet découpé en 10 étapes progressives à réaliser dans l'ordre, chacune s'appuyant sur la précédente. Lecture et compréhension du code existant imposée avant toute modification.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 2. Présentation du sujet avec les 10 étapes numérotées.</p>
                        <img src="../../assets/preuves/thali-objectifs.png" alt="Sujet Thali étapes" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Réaliser les tests d'intégration et d'acceptation d'un service</h4>
                    <p>Tests systématiques après chaque étape : cas nominaux (valeurs correctes), cas limites (excursion inexistante, formulaire vide), et vérification directe en base de données via phpMyAdmin.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'application avec une opération CRUD réussie (on prend exemple de modifier l'emplacement d'une étape avec des flèches).</p>
                        <img src="../../assets/preuves/thali-test1.png" alt="Tests Thali" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/thali-test2.png" alt="Tests Thali" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/thali-test3.png" alt="Tests Thali" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Mettre en place son environnement d'apprentissage personnel</h4>
                    <p>Première expérience avec le pattern DAO, JDBC et le builder Swing de NetBeans — technologies nouvelles abordées en autonomie à partir des ressources et de la documentation fournies.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Voir section 5 (partie code), prouvant la prise en main de JDBC et les pattern DAO.</p>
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
                    <li>CRUD complet fonctionnel sur excursions et étapes</li>
                    <li>Requêtes préparées utilisées systématiquement (sécurité)</li>
                    <li>Tests réalisés sur chaque fonctionnalité</li>
                    <li>Réutilisation des fenêtres avec switch-case (code sec)</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Difficultés rencontrées</h4>
                <ul>
                    <li>Comprendre le code existant (classes DAO, héritage MiniExcursionPayante)</li>
                    <li>Ne pas modifier le code auto-généré par NetBeans</li>
                    <li>Problème d'unicité lors de l'échange de numéros d'ordre</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Améliorations possibles</h4>
                <ul>
                    <li>Utiliser des transactions SQL (BEGIN/COMMIT) pour les opérations multi-requêtes</li>
                    <li>Ajouter une validation côté Java avant l'envoi SQL</li>
                    <li>Centraliser la gestion des exceptions JDBC</li>
                    <li>Séparer davantage la logique métier de l'interface</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Pattern DAO en Java</li>
                    <li>Connexion JDBC et requêtes préparées</li>
                    <li>Interface graphique Swing (NetBeans)</li>
                    <li>CRUD complet sur base MySQL depuis Java</li>
                    <li>Lecture et extension d'un code existant</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 9. RAPPORT -->
    <div class="section-bloc">
        <h2><span class="section-num">9</span> Documents Associés</h2>
        <p>Le projet est documenté en 10 comptes-rendus d'étapes (un PDF par étape) avec captures d'écran du code, de l'interface et des tests en base de données.</p>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_01.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°1
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_02.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°2
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_03.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°3
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_04.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°4
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_05.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°5
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_06.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°6
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_07.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°7
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_08.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°8
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_09.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°9
        </a>
        <a href="../../rapports/G_10_GuibertNoah_NoelLilo_E_10.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le compte-rendu n°10
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>
