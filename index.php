
<?php
declare(strict_types=1);

$pageTitle = "Edu-Quest | Apprendre, progresser, réussir";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="Edu-Quest : une plateforme pour accompagner les élèves et les enseignants dans leur parcours éducatif.">

    <style>
        :root {
            --primary: #5367e8;
            --primary-dark: #4052c7;
            --background: #f7f8fc;
            --text: #20243a;
            --muted: #68708a;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1100px, 90%);
            margin: auto;
        }

        /* Navigation */

        header {
            background: var(--white);
            border-bottom: 1px solid #e9eaf2;
        }

        nav {
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-button {
            background: var(--primary);
            color: white !important;
            padding: 11px 19px;
            border-radius: 9px;
        }

        .nav-button:hover {
            background: var(--primary-dark);
        }

        /* Hero */

        .hero {
            padding: 95px 0;
            background:
                radial-gradient(circle at 85% 20%, #e2e7ff 0, transparent 30%),
                var(--background);
        }

        .hero-content {
            max-width: 760px;
            margin: auto;
            text-align: center;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 14px;
            margin-bottom: 22px;
            border-radius: 30px;
            background: #e9ecff;
            color: var(--primary);
            font-size: 13px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 58px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            max-width: 620px;
            margin: 0 auto 30px;
            color: var(--muted);
            font-size: 17px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .button {
            display: inline-block;
            padding: 14px 23px;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.2s;
        }

        .button-primary {
            background: var(--primary);
            color: white;
        }

        .button-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .button-secondary {
            background: white;
            color: var(--text);
            border: 1px solid #e0e2ed;
        }

        .button-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Features */

        .features {
            padding: 75px 0;
            background: white;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: var(--muted);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            padding: 28px;
            border: 1px solid #eceef5;
            border-radius: 15px;
            background: white;
            transition: 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(30, 40, 90, 0.07);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #eef0ff;
            border-radius: 12px;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* Spaces */

        .spaces {
            padding: 75px 0;
        }

        .space-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .space-card {
            padding: 35px;
            background: white;
            border: 1px solid #eceef5;
            border-radius: 16px;
        }

        .space-card h3 {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .space-card p {
            color: var(--muted);
            margin-bottom: 23px;
        }

        /* Footer */

        footer {
            padding: 30px 0;
            background: #20243a;
            color: white;
            text-align: center;
        }

        footer p {
            color: #c3c7d8;
            font-size: 13px;
        }

        /* Responsive */

        @media (max-width: 700px) {
            nav {
                flex-direction: column;
                padding: 18px 0;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 16px;
            }

            .hero {
                padding: 65px 0;
            }

            .feature-grid,
            .space-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <nav aria-label="Navigation principale">
            <a href="index.php" class="logo">Edu-Quest.</a>

            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                <li><a href="#espaces">Nos espaces</a></li>
                <li>
                    <a href="#espaces" class="nav-button">Se connecter</a>
                </li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <!-- Section d'accueil -->
    <section class="hero" id="accueil">
        <div class="container">
            <div class="hero-content">

                <span class="hero-label">
                    Bienvenue sur Edu-Quest
                </span>

                <h1>
                    Apprendre, progresser et
                    <span>réussir ensemble.</span>
                </h1>

                <p>
                    Edu-Quest est une plateforme éducative conçue
                    pour accompagner les élèves et les enseignants
                    dans leurs activités et leur parcours scolaire.
                </p>

                <div class="hero-buttons">
                    <a href="#espaces" class="button button-primary">
                        Découvrir la plateforme
                    </a>

                    <a href="#fonctionnalites" class="button button-secondary">
                        En savoir plus
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Fonctionnalités -->
    <section class="features" id="fonctionnalites">
        <div class="container">

            <div class="section-heading">
                <h2>Une plateforme pour apprendre</h2>
                <p>Découvrez les possibilités offertes par Edu-Quest.</p>
            </div>

            <div class="feature-grid">

                <article class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h3>Ressources éducatives</h3>
                    <p>
                        Retrouvez des ressources et des documents
                        pour accompagner votre apprentissage.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Suivi des activités</h3>
                    <p>
                        Accédez aux activités et aux outils
                        pédagogiques mis à votre disposition.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <h3>Collaboration</h3>
                    <p>
                        Un espace pensé pour faciliter les échanges
                        entre les élèves et les enseignants.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- Espaces utilisateurs -->
    <section class="spaces" id="espaces">
        <div class="container">

            <div class="section-heading">
                <h2>Accédez à votre espace</h2>
                <p>Choisissez votre profil pour continuer.</p>
            </div>

            <div class="space-grid">

                <article class="space-card">
                    <h3>🎓 Espace élève</h3>
                    <p>
                        Retrouvez vos ressources, vos activités
                        et les outils mis à votre disposition.
                    </p>
                    <a href="student.php" class="button button-primary">
                        Espace élève
                    </a>
                </article>

                <article class="space-card">
                    <h3>👨‍🏫 Espace enseignant</h3>
                    <p>
                        Accédez aux outils pédagogiques et aux
                        fonctionnalités destinées aux enseignants.
                    </p>
                    <a href="teacher.php" class="button button-primary">
                        Espace enseignant
                    </a>
                </article>

            </div>
        </div>
    </section>

</main>

<footer>
    <div class="container">
        <p>
            &copy; <?= date('Y') ?> Edu-Quest.
            Tous droits réservés.
        </p>
    </div>
</footer>

</body>
</html>
