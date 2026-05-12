<?php include('header.php'); ?>

<main class="container">
    <section class="stages-section">
        <h1>Mes Stages</h1>
        <p class="subtitle">Stages réalisés dans le cadre du BTS SIO SLAM.</p>

        <!-- MICROCHIP -->
        <div class="stage-card">
            <div class="stage-header">
                <span class="stage-date">12 Mai - 22 Juin 2025 (6 semaines)</span>
                <h3>Stage de Première Année | Microchip Nantes</h3>
            </div>
            <div class="stage-body">
                <h4>Projet : Migration et refonte de l'Intranet</h4>
                <p>Migration de l'intranet interne depuis un ancien serveur <strong>Solaris</strong> (machine datant d'avant l'an 2000) vers un nouveau serveur <strong>Linux</strong> local à Nantes, avec modernisation complète de l'interface et configuration du serveur Apache. Mission réalisée en autonomie au sein du service informatique de Microchip, entreprise spécialisée dans les composants électroniques pour le secteur aérospatial.</p>
                <div class="skills-tags">
                    <span>PHP</span><span>SQL</span><span>Linux</span><span>Solaris</span><span>Apache</span><span>HTML/CSS/JS</span>
                </div>

                <div class="actions-btn">
                    <a href="projets/microchip.php" class="btn-rapport">Voir le détail →</a>
                    <a href="../rapports/Rapport_Stage_Microchip.pdf" target="_blank" class="btn-rapport">Voir le Rapport</a>
                </div>
            </div>
        </div>

        <!-- CAP SPORTS ET NATURE -->
        <div class="stage-card highlight">
            <div class="stage-header">
                <span class="stage-date">5 Janvier - 12 Février 2026 (6 semaines)</span>
                <h3>Stage de Deuxième Année | CAP Sports et Nature</h3>
            </div>
            <div class="stage-body">
                <h4>Projet : Création de A à Z d'un Intranet</h4>
                <p>Développement complet d'un intranet interne pour l'association <strong>CAP Sports et Nature</strong> (base de loisirs à Saint-Julien-de-Concelles), remplaçant une gestion du matériel et des locations sur fichiers Excel. L'intranet inclut un inventaire du stock, un planning de réservations, un calcul automatique des revenus et la génération de contrats PDF. Projet réalisé en architecture MVC, hébergé sur le NAS de l'association.</p>

                <div class="skills-tags">
                    <span>PHP (MVC)</span><span>MySQL</span><span>HTML/CSS/JS</span><span>HTML2PDF</span><span>WAMP</span>
                </div>

                <div class="actions-btn">
                    <a href="projets/cap.php" class="btn-rapport">Voir le détail →</a>
                    <a href="../rapports/Rapport_Stage_Cap.pdf" target="_blank" class="btn-rapport">Voir le Rapport</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include('footer.php'); ?>
