<?php include('header-projet.php'); ?>

<main class="container">
<div class="projet-detail">

    <a href="../stages.php" class="back-link">← Retour aux stages</a>

    <!-- EN-TÊTE -->
    <div class="projet-detail-header">
        <h1>🏢 Stage Microchip Nantes — Migration & Refonte Intranet</h1>
        <div class="projet-detail-meta">
            <div class="meta-badge">📅 <span>12 Mai – 22 Juin 2025 (6 semaines)</span></div>
            <div class="meta-badge">🎓 <span>BTS SIO SLAM — 1ère Année</span></div>
            <div class="meta-badge">👤 <span>Stage individuel</span></div>
            <div class="meta-badge">🔧 <span>PHP · SQL · HTML · CSS · JS · Linux · Apache</span></div>
        </div>
        <p class="projet-intro">
            Stage de première année effectué au sein du service informatique de <strong>Microchip Technology Nantes</strong>, entreprise internationale spécialisée dans la conception de microcontrôleurs et composants électroniques destinés notamment au secteur aérospatial. Ma mission principale : <strong>sauver et moderniser l'intranet interne</strong> en le migrant depuis un ancien serveur Solaris (datant d'avant 2000) vers un nouveau serveur Linux.
        </p>
    </div>

    <!-- 1. PRÉSENTATION ENTREPRISE -->
    <div class="section-bloc">
        <h2><span class="section-num">1</span> Présentation de l'entreprise</h2>
        <div class="info-box">
            <p><strong>Microchip Technology</strong> est une entreprise internationale fondée en 1989, spécialisée dans la conception de microcontrôleurs, circuits intégrés analogiques et solutions de connectivité. Le site de Nantes compte <strong>173 employés</strong> et se consacre principalement aux <strong>tests de résistance de microcomposants</strong> destinés au secteur spatial (sondes, satellites…).</p>
        </div>
        <p>Les composants sont testés dans des conditions extrêmes : chaleur (+120°C), froid (-50°C) et radiations, sur des durées pouvant dépasser 2 ans. Plusieurs outils internes supportent cette activité :</p>
        <ul>
            <li><strong>FTL (Final Test Launcher) :</strong> logiciel Python pour contrôler les machines de test et consulter leur état en temps réel.</li>
            <li><strong>Test Manager :</strong> logiciel Python pour récupérer et stocker les données de tests en base de données.</li>
            <li><strong>L'Intranet :</strong> outil central pour suivre et organiser tous les équipements techniques de l'entreprise.</li>
        </ul>
        <p>Durant mon stage, j'ai eu l'opportunité de visiter les salles de test et d'échanger avec les co-créateurs de ces logiciels internes pour comprendre leur fonctionnement.</p>
    </div>

    <!-- 2. CONTEXTE & PROBLÉMATIQUE -->
    <div class="section-bloc">
        <h2><span class="section-num">2</span> Contexte & Problématique</h2>
        <div class="info-box">
            <p><strong>Situation initiale :</strong> L'intranet de Microchip Nantes était hébergé sur une machine très ancienne (avant l'an 2000), nommée <strong>Atropos</strong>, fonctionnant sous <strong>Solaris</strong>. Cette machine était instable et risquait une panne définitive à tout moment, ce qui aurait entraîné la perte totale de l'intranet et de ses données.</p>
        </div>
        <p>L'intranet est un outil indispensable pour l'entreprise : chaque machine et outil y est enregistré avec ses spécificités (numéro, version, titre, date…), permettant aux employés de localiser et gérer le matériel. Sa perte aurait été critique.</p>
        <p><strong>Ma mission :</strong> migrer l'intranet vers un nouveau serveur Linux local à Nantes, moderniser son interface, et le remettre en service de manière stable et fiable.</p>
    </div>

    <!-- 3. MISSIONS RÉALISÉES -->
    <div class="section-bloc">
        <h2><span class="section-num">3</span> Missions réalisées</h2>

        <p>Le projet s'est déroulé en plusieurs grandes étapes :</p>

        <ul>
            <li><strong>Analyse de l'existant :</strong> exploration du système Solaris (Atropos), compréhension de l'arborescence de l'intranet et des fonctionnalités à conserver.</li>
            <li><strong>Tri et nettoyage des fichiers :</strong> suppression de fichiers inutiles (logs, doublons) pour simplifier l'arborescence avant le transfert.</li>
            <li><strong>Migration des fichiers :</strong> transfert des fichiers essentiels depuis le serveur Solaris vers le nouveau serveur Linux local.</li>
            <li><strong>Montage des disques réseau :</strong> montage de <code>ntonetapp01</code> et <code>ntonetapp04</code> sur le nouveau serveur pour accéder aux documents PDF liés aux équipements.</li>
            <li><strong>Modernisation de l'interface :</strong> refonte des pages HTML, CSS et PHP pour une interface plus claire, dynamique et facile à maintenir.</li>
            <li><strong>Déploiement Apache :</strong> configuration du serveur Apache pour rendre l'intranet accessible sur le réseau interne de l'entreprise.</li>
            <li><strong>Tests & validation :</strong> vérification du bon fonctionnement de toutes les pages, avec des tests de fichiers locaux pour pallier le blocage du disque ntonetapp04.</li>
        </ul>

        <div class="info-box">
            <p>🔗 Nouvel URL interne de l'intranet : <strong>http://nan-vm-pdrintra.microchip.com</strong> (accessible uniquement depuis le réseau de l'entreprise)</p>
        </div>

        <p>L'intranet comprend trois pages principales :</p>
        <ul>
            <li><strong>Mfg Page (Test Probe Aerospace) :</strong> menu de pilotage avec accès aux outils Probe, Test Final et Groupes — documents stockés sur <code>ntonetapp01</code>.</li>
            <li><strong>Quality Page :</strong> accès aux spécifications et documents qualité — documents stockés sur <code>ntonetapp04</code>.</li>
            <li><strong>Application Web Aerospace :</strong> page nouvelle créée listant toutes les applications internes (ECN, FTL Aide, Test Manager, Workday…).</li>
        </ul>
    </div>

    <!-- 4. DIFFICULTÉS RENCONTRÉES -->
    <div class="section-bloc">
        <h2><span class="section-num">4</span> Difficultés rencontrées</h2>

        <ul>
            <li>
                <strong>Problème d'accès au disque ntonetapp04 :</strong> les autorisations d'accès n'étaient pas configurées sur le nouveau serveur Linux. Des réunions ont été organisées avec le service informatique pour tenter de résoudre le problème, sans succès avant la fin du stage. L'intranet fonctionne néanmoins dès que l'accès sera rétabli.
            </li>
            <li>
                <strong>Choix du serveur :</strong> une première machine virtuelle commandée s'est avérée inutilisable (arrivée en retard, localisée à Londres, impossible à configurer). Le service informatique a finalement opté pour un serveur physique local à Nantes.
            </li>
            <li>
                <strong>Découverte de Solaris :</strong> système d'exploitation très ancien avec une logique différente de Linux. La prise en main de la machine Atropos et de son arborescence a demandé un temps d'adaptation.
            </li>
        </ul>
    </div>

    <!-- 5. TECHNOLOGIES UTILISÉES -->
    <div class="section-bloc">
        <h2><span class="section-num">5</span> Technologies & outils utilisés</h2>

        <div class="techno-grid">
            <div class="techno-item">
                <h4>🐧 Linux</h4>
                <p>Administration du nouveau serveur, commandes shell, montage de disques réseau, gestion des droits.</p>
            </div>
            <div class="techno-item">
                <h4>☀️ Solaris</h4>
                <p>Exploration de l'ancien serveur Atropos, compréhension de l'arborescence, transfert des fichiers existants.</p>
            </div>
            <div class="techno-item">
                <h4>🌐 Apache</h4>
                <p>Configuration du serveur web pour rendre l'intranet accessible sur le réseau interne de l'entreprise.</p>
            </div>
            <div class="techno-item">
                <h4>🐘 PHP</h4>
                <p>Refonte et modernisation des pages dynamiques de l'intranet (pages Mfg, Quality, Application Web).</p>
            </div>
            <div class="techno-item">
                <h4>🗄️ SQL</h4>
                <p>Interactions avec la base de données de l'intranet pour afficher les données des équipements.</p>
            </div>
            <div class="techno-item">
                <h4>🖥️ PuTTY / Telnet</h4>
                <p>Outils de communication avec les serveurs (ancien Solaris et nouveau Linux) via terminal.</p>
            </div>
            <div class="techno-item">
                <h4>🖥️ Hyper-V</h4>
                <p>Machine virtuelle Linux configurée en local pour développer et tester l'intranet sans toucher au réseau principal.</p>
            </div>
            <div class="techno-item">
                <h4>💻 HTML / CSS / JS</h4>
                <p>Modernisation de l'interface de l'intranet : mise en page, style, dynamisme des pages.</p>
            </div>
        </div>
    </div>

    <!-- 6. COMPÉTENCES BTS SIO -->
    <div class="section-bloc">
        <h2><span class="section-num">6</span> Compétences BTS SIO mobilisées</h2>

        <div class="competences-e5">
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Vérifier les conditions de la continuité d'un service informatique</h4>
                    <p>L'intranet était hébergé sur une machine Solaris datant d'avant l'an 2000, instable et risquant une panne définitive. J'ai analysé les risques et migré le service vers un nouveau serveur Linux local plus fiable.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de la machine Atropos Solaris (voir rapport de stage) + capture du nouvel intranet fonctionnel sur le serveur Linux.</p>
                        <img src="../../assets/preuves/microchip-continuite1.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/microchip-continuite2.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Traiter des demandes concernant les services réseau et système, applicatifs</h4>
                    <p>Diagnostic et traitement du blocage d'accès au disque réseau ntonetapp04 — participation aux réunions avec le service informatique, tests d'accès alternatifs avec fichiers locaux pour débloquer le projet.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du schéma de fonctionnement de l'intranet qui illustre les disques réseau montés et la configuration serveur.</p>
                        <img src="../../assets/preuves/microchip-schemaf.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Analyser les objectifs et les modalités d'organisation d'un projet</h4>
                    <p>Analyse du fonctionnement de l'ancien intranet Solaris, identification des fonctionnalités à conserver, définition des étapes de migration avec Laurent Raingeard avant tout transfert de fichiers.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran du schéma de l'intranet ci-dessus (site map avec les 3 pages principales, les disques et l'arborescence) — voir section 3.</p>
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Planifier les activités</h4>
                    <p>Découpage du projet en phases successives sur 6 semaines : exploration Solaris → tri des fichiers → migration → modernisation interface → configuration Apache → tests. Suivi régulier avec le tuteur.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Rapport de stages hebdomadaire disponible ci-dessous.</p>
                         <a href="../../rapports/microchip-rapport1.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 1
                        </a>
                         <a href="../../rapports/microchip-rapport2.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 2
                        </a>
                         <a href="../../rapports/microchip-rapport3.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 3
                        </a>
                         <a href="../../rapports/microchip-rapport4.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 4
                        </a>
                         <a href="../../rapports/microchip-rapport5.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 5
                        </a>
                         <a href="../../rapports/microchip-rapport6.pdf" target="_blank" class="btn-rapport-detail">
                            📄 Rapport Hebdomadaire 6
                        </a>
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Réaliser les tests d'intégration et d'acceptation d'un service</h4>
                    <p>Tests de l'intranet migré sur le nouveau serveur Linux : vérification des pages, accès depuis le réseau interne, tests d'affichage des documents avec fichiers locaux en remplacement du disque ntonetapp04 inaccessible.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Captures d'écran la comparaison avant/après de l'intranet (pour quelques pages).</p>
                        <img src="../../assets/preuves/microchip-avantapres1.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                        <img src="../../assets/preuves/microchip-avantapres2.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Déployer un service</h4>
                    <p>Configuration du serveur Apache sur la nouvelle machine Linux, montage des disques réseau ntonetapp01 et ntonetapp04, mise en ligne de l'intranet accessible via l'URL interne http://nan-vm-pdrintra.microchip.com.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de l'intranet ouvert depuis le navigateur avec l'URL interne visible, ou de la configuration Apache sur le serveur Linux.</p>
                        <img src="../../assets/preuves/microchip-continuite2.png" alt="Intranet déployé Microchip" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Mettre en place son environnement d'apprentissage personnel</h4>
                    <p>Découverte autonome du système Solaris (commandes, arborescence, logique différente de Linux) et de la configuration Apache — technologies non vues en cours, apprises sur le tas pendant le stage.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Photo de la machine Atropos (je n'ai pas pu réaliser de capture d'écran des mes commandes sur Atropos).</p>
                        <img src="../../assets/preuves/microchip-continuite1.png" alt="Terminal Solaris Atropos" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
            <div class="competence-row">
                <div class="comp-check">✓</div>
                <div class="comp-content">
                    <h4>Développer son projet professionnel</h4>
                    <p>Stage en entreprise internationale permettant de découvrir le quotidien d'un développeur en conditions réelles — responsabilités concrètes, échanges avec des techniciens expérimentés, compréhension du rôle d'un service informatique.</p>
                    <div class="preuve-bloc">
                        <span class="preuve-label">📸 Preuve</span>
                        <p>Capture d'écran de mon organigramme dans l'entreprise.</p>
                        <img src="../../assets/preuves/microchip-organigram.png" alt="Atropos vs nouveau serveur" class="preuve-img" onerror="this.style.display='none'">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 7. BILAN -->
    <div class="section-bloc">
        <h2><span class="section-num">7</span> Bilan</h2>

        <div class="bilan-grid">
            <div class="bilan-card positif">
                <h4>✓ Ce qui a été réalisé</h4>
                <ul>
                    <li>Migration complète Solaris → Linux</li>
                    <li>Montage des disques réseau</li>
                    <li>Interface modernisée (HTML/CSS/PHP)</li>
                    <li>Déploiement Apache opérationnel</li>
                    <li>Nouvelle page Application Web Aerospace</li>
                </ul>
            </div>
            <div class="bilan-card negatif">
                <h4>✗ Point en suspens</h4>
                <ul>
                    <li>Accès au disque ntonetapp04 non résolu</li>
                    <li>Page Quality incomplète (droits manquants)</li>
                </ul>
            </div>
            <div class="bilan-card acquis">
                <h4>◆ Compétences acquises</h4>
                <ul>
                    <li>Administration Linux / Solaris</li>
                    <li>Configuration Apache</li>
                    <li>Travail en autonomie en entreprise</li>
                    <li>Gestion de réunions techniques</li>
                    <li>Adaptation aux imprévus</li>
                </ul>
            </div>
            <div class="bilan-card amelio">
                <h4>→ Apports personnels</h4>
                <ul>
                    <li>Découverte du quotidien en entreprise</li>
                    <li>Compréhension des enjeux SI réels</li>
                    <li>Travail avec des techniciens expérimentés</li>
                    <li>Confiance en autonomie technique</li>
                </ul>
            </div>
        </div>

        <a href="../../rapports/Rapport_Stage_Microchip.pdf" target="_blank" class="btn-rapport-detail">
            📄 Consulter le rapport de stage complet
        </a>
    </div>

</div>
</main>

<?php include('footer-projet.php'); ?>
