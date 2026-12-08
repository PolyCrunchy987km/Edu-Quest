
<?php
declare(strict_types=1);

$pageTitle = "Edu-Quest - Portail documentaire";

$resources = [
    [
        "title" => "Littérature et romans",
        "description" => "Découvrez des romans, des récits et des œuvres littéraires.",
        "category" => "Livres",
        "icon" => "📚",
        "color" => "blue"
    ],
    [
        "title" => "Sciences et découvertes",
        "description" => "Explorez les sciences, la technologie et le monde qui nous entoure.",
        "category" => "Documents",
        "icon" => "🔬",
        "color" => "green"
    ],
    [
        "title" => "Histoire et géographie",
        "description" => "Partez à la découverte des civilisations et des territoires.",
        "category" => "Documents",
        "icon" => "🌍",
        "color" => "orange"
    ],
    [
        "title" => "Ressources numériques",
        "description" => "Accédez à une sélection de ressources éducatives en ligne.",
        "category" => "Numérique",
        "icon" => "💻",
        "color" => "purple"
    ],
    [
        "title" => "Presse et actualités",
        "description" => "Consultez des articles et découvrez l'actualité.",
        "category" => "Presse",
        "icon" => "📰",
        "color" => "yellow"
    ],
    [
        "title" => "Arts et culture",
        "description" => "Découvrez les arts, la musique et le patrimoine culturel.",
        "category" => "Culture",
        "icon" => "🎨",
        "color" => "pink"
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <meta name="description"
          content="Edu-Quest, votre portail documentaire et éducatif.">

    <style>
        :root {
            --primary: #294c70;
            --primary-dark: #1e3956;
            --accent: #e8a943;
            --background: #f4f6f9;
            --white: #ffffff;
            --text: #283746;
            --muted: #6d7b89;
            --border: #e1e6ec;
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

        button, input {
            font: inherit;
        }

        .container {
            width: min(1150px, 92%);
            margin: auto;
        }

        /* HEADER */

        header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }

        .topbar {
            min-height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            font-size: 22px;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 14px;
        }

        .header-links a {
            color: var(--muted);
        }

        .header-links a:hover {
            color: var(--primary);
        }

        /* NAVIGATION */

        .navigation {
            background: var(--primary);
        }

        .navigation ul {
            display: flex;
            list-style: none;
            flex-wrap: wrap;
        }

        .navigation a {
            display: block;
            padding: 14px 20px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .navigation a:hover,
        .navigation a.active {
            background: var(--primary-dark);
        }

        /* HERO */

        .hero {
            padding: 65px 20px;
            text-align: center;
            color: white;
            background:
                linear-gradient(
                    120deg,
                    rgba(30, 57, 86, 0.96),
                    rgba(54, 91, 126, 0.92)
                );
        }

        .hero h1 {
            font-size: clamp(30px, 5vw, 43px);
            margin-bottom: 12px;
        }

        .hero p {
            max-width: 650px;
            margin: auto;
            color: #e0e9f1;
            font-size: 16px;
        }

        /* SEARCH */

        .search-section {
            margin-top: -25px;
            position: relative;
        }

        .search-box {
            max-width: 780px;
            margin: auto;
            padding: 12px;
            display: flex;
            gap: 10px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(20, 40, 60, 0.12);
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: none;
            outline: none;
            font-size: 15px;
        }

        .search-box button {
            border: none;
            border-radius: 8px;
            padding: 12px 23px;
            background: var(--accent);
            color: #26384a;
            font-weight: bold;
            cursor: pointer;
        }

        .search-box button:hover {
            background: #d9952c;
        }

        /* MAIN CONTENT */

        main {
            padding: 55px 0;
        }

        .section-heading {
            margin-bottom: 25px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 25px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 5px;
        }

        /* RESOURCE CARDS */

        .resource-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .resource-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .resource-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(30, 50, 70, 0.08);
        }

        .resource-icon {
            height: 120px;
            display: grid;
            place-items: center;
            font-size: 43px;
        }

        .blue { background: #e3edf8; }
        .green { background: #e4f0e7; }
        .orange { background: #f8eadb; }
        .purple { background: #eee8f8; }
        .yellow { background: #f8f1d9; }
        .pink { background: #f7e6eb; }

        .resource-content {
            padding: 20px;
        }

        .category {
            display: inline-block;
            margin-bottom: 10px;
            padding: 4px 10px;
            border-radius: 20px;
            background: #edf1f5;
            color: var(--primary);
            font-size: 11px;
            font-weight: bold;
        }

        .resource-content h3 {
            margin-bottom: 8px;
            font-size: 17px;
        }

        .resource-content p {
            color: var(--muted);
            font-size: 13px;
        }

        .empty-message {
            display: none;
            padding: 30px;
            text-align: center;
            color: var(--muted);
            background: white;
            border-radius: 10px;
        }

        /* QUICK ACCESS */

        .quick-access {
            margin-top: 65px;
        }

        .access-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .access-card {
            padding: 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .access-card h3 {
            color: var(--primary);
            margin-bottom: 8px;
        }

        .access-card p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .access-card a {
            display: inline-block;
            padding: 9px 15px;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: bold;
        }

        .access-card a:hover {
            background: var(--primary-dark);
        }

        /* FOOTER */

        footer {
            margin-top: 30px;
            padding: 30px 0;
            background: var(--primary-dark);
            color: white;
            text-align: center;
        }

        footer p {
            color: #d3dfeb;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .resource-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .access-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                flex-direction: column;
                padding: 15px 0;
            }

            .header-links {
                justify-content: center;
                flex-wrap: wrap;
            }

            .navigation ul {
                justify-content: center;
            }

            .navigation a {
                padding: 11px;
                font-size: 12px;
            }

            .resource-grid {
                grid-template-columns: 1fr;
            }

            .search-box {
                flex-direction: column;
            }

            .search-box button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container topbar">

        <a href="index.php" class="logo">
            <span class="logo-icon">📖</span>
            <span>Edu-Quest</span>
        </a>

        <div class="header-links">
            <a href="#acces">Mon espace</a>
            <a href="data/documentalist.php">Documentaliste</a>
        </div>

    </div>

    <nav class="navigation" aria-label="Menu principal">
        <div class="container">
            <ul>
                <li><a class="active" href="index.php">Accueil</a></li>
                <li><a href="#catalogue">Catalogue</a></li>
                <li><a href="#nouveautes">Nouveautés</a></li>
                <li><a href="#ressources">Ressources numériques</a></li>
                <li><a href="#acces">Nos espaces</a></li>
            </ul>
        </div>
    </nav>
</header>

<section class="hero">
    <div class="container">
        <h1>Bienvenue sur Edu-Quest</h1>

        <p>
            Votre portail documentaire et éducatif.
            Recherchez, explorez et découvrez de nouvelles ressources
            pour enrichir vos connaissances.
        </p>
    </div>
</section>

<section class="search-section container">
    <form class="search-box" id="searchForm" role="search">
        <input
            type="search"
            id="searchInput"
            placeholder="Que recherchez-vous ? Un livre, un auteur, un sujet..."
            aria-label="Rechercher une ressource"
        >

        <button type="submit">Rechercher</button>
    </form>
</section>

<main class="container">

    <section id="catalogue">
        <div class="section-heading">
            <h2>Explorer les ressources</h2>
            <p>
                Découvrez les différentes catégories documentaires
                disponibles sur Edu-Quest.
            </p>
        </div>

        <div class="resource-grid" id="resourceGrid">

            <?php foreach ($resources as $resource): ?>
                <article
                    class="resource-card"
                    data-search="<?= htmlspecialchars(
                        strtolower(
                            $resource['title'] . ' ' .
                            $resource['description'] . ' ' .
                            $resource['category']
                        ),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >
                    <div class="resource-icon <?= htmlspecialchars($resource['color']) ?>">
                        <?= htmlspecialchars($resource['icon']) ?>
                    </div>

                    <div class="resource-content">
                        <span class="category">
                            <?= htmlspecialchars($resource['category']) ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($resource['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($resource['description']) ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>

        </div>

        <div class="empty-message" id="emptyMessage">
            Aucun résultat trouvé. Essayez avec un autre mot-clé.
        </div>
    </section>

    <section class="quick-access" id="acces">
        <div class="section-heading">
            <h2>Accéder à votre espace</h2>
            <p>
                Retrouvez les outils adaptés à votre profil.
            </p>
        </div>

        <div class="access-grid">

            <article class="access-card">
                <h3>🎓 Espace élève</h3>
                <p>
                    Consultez les ressources et les outils
                    mis à disposition des élèves.
                </p>
                <a href="data/student.php">Accéder à l'espace</a>
            </article>

            <article class="access-card">
                <h3>👨‍🏫 Espace enseignant</h3>
                <p>
                    Retrouvez les outils pédagogiques
                    et les ressources pour les enseignants.
                </p>
                <a href="data/teacher.php">Accéder à l'espace</a>
            </article>

            <article class="access-card">
                <h3>📚 Espace documentaliste</h3>
                <p>
                    Gérez les ressources documentaires
                    et les activités du portail.
                </p>
                <a href="data/documentalist.php">Accéder à l'espace</a>
            </article>

        </div>
    </section>

</main>

<footer>
    <div class="container">
        <p>
            &copy; <?= date('Y') ?> Edu-Quest.
            Portail documentaire open source.
        </p>
    </div>
</footer>

<script>
    const searchForm = document.getElementById("searchForm");
    const searchInput = document.getElementById("searchInput");
    const cards = document.querySelectorAll(".resource-card");
    const emptyMessage = document.getElementById("emptyMessage");

    searchForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const query = searchInput.value
            .trim()
            .toLocaleLowerCase("fr");

        let visibleCount = 0;

        cards.forEach(function(card) {
            const content = card.dataset.search;
            const matches = content.includes(query);

            card.style.display = matches ? "" : "none";

            if (matches) {
                visibleCount++;
            }
        });

        emptyMessage.style.display =
            visibleCount === 0 ? "block" : "none";
    });

    searchInput.addEventListener("input", function() {
        if (searchInput.value.trim() === "") {
            cards.forEach(function(card) {
                card.style.display = "";
            });

            emptyMessage.style.display = "none";
        }
    });
</script>

</body>
</html>
