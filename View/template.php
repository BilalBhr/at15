<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDM Classroom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:     #0f1117;
            --paper:   #f7f6f2;
            --mid:     #6b6d72;
            --rule:    #e2e1dc;
            --accent:  #c8500a;
            --surface: #ffffff;
            --nav-h:   64px;
        }

        html { font-size: 16px; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── NAV ── */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--nav-h);
            background: var(--surface);
            border-bottom: 1px solid var(--rule);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            gap: 2rem;
        }

        .site-nav .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: var(--ink);
            text-decoration: none;
            margin-right: auto;
            letter-spacing: -0.01em;
        }

        .site-nav .brand span {
            color: var(--accent);
        }

        .site-nav a.nav-link {
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--mid);
            text-decoration: none;
            padding: 0.25rem 0;
            border-bottom: 2px solid transparent;
            transition: color 0.15s, border-color 0.15s;
        }

        .site-nav a.nav-link:hover {
            color: var(--ink);
            border-bottom-color: var(--accent);
        }

        /* ── HERO ── */
        .hero {
            position: relative;
            height: 420px;
            overflow: hidden;
        }

        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: brightness(0.55);
        }

        .hero-copy {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            padding: 3rem;
        }

        .hero-copy h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3.25rem);
            color: #fff;
            line-height: 1.15;
            max-width: 600px;
        }

        .hero-copy h1 span {
            color: var(--accent);
        }

        /* ── CONTENT CARD ── */
        .content-wrap {
            flex: 1;
            padding: 3rem 2rem 4rem;
            max-width: 760px;
            margin: 0 auto;
            width: 100%;
        }

        .card-title {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        /* ── FORMS ── */
        .field { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            color: var(--mid);
            margin-bottom: 0.4rem;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 0.65rem 0.9rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--rule);
            border-radius: 4px;
            outline: none;
            transition: border-color 0.15s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--ink);
        }

        .btn-row { display: flex; gap: 0.75rem; margin-top: 1.75rem; }

        .btn {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.6rem 1.4rem;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: opacity 0.15s;
        }

        .btn:hover { opacity: 0.85; }

        .btn-primary   { background: var(--ink);   color: #fff; }
        .btn-secondary { background: transparent;  color: var(--mid); border: 1px solid var(--rule); }

        /* inline message */
        #imsg {
            margin-top: 1rem;
            font-size: 0.85rem;
            color: var(--accent);
            min-height: 1.2em;
        }

        /* ── TABLE ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            margin-top: 1.5rem;
        }

        .data-table th {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--mid);
            border-bottom: 1px solid var(--rule);
            padding: 0.6rem 0.5rem;
            text-align: left;
        }

        .data-table td {
            padding: 0.65rem 0.5rem;
            border-bottom: 1px solid var(--rule);
            color: var(--ink);
            vertical-align: middle;
        }

        .data-table img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }

        /* search bar inline */
        .search-row {
            display: flex;
            gap: 0.75rem;
            align-items: flex-end;
            margin-top: 1.5rem;
        }

        .search-row .field { flex: 1; margin: 0; }

        /* ── FOOTER ── */
        .site-footer {
            border-top: 1px solid var(--rule);
            padding: 2rem;
            text-align: center;
            font-size: 0.78rem;
            color: var(--mid);
        }

        .site-footer strong {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--ink);
            display: block;
            margin-bottom: 0.3rem;
        }

        .site-footer span { color: var(--accent); }

        @media (max-width: 600px) {
            .site-nav { gap: 1rem; padding: 0 1rem; }
            .hero-copy { padding: 1.5rem; }
            .content-wrap { padding: 2rem 1rem; }
        }
    </style>
</head>
<body>

<nav class="site-nav">
    <a class="brand" href="#">TDM<span>.</span>Classroom</a>
    <a class="nav-link" href="<?= URL ?>accueil">Accueil</a>
    <a class="nav-link" href="<?= URL ?>save">Nouveau</a>
    <a class="nav-link" href="<?= URL ?>search">Rechercher</a>
</nav>

<div class="hero">
    <img src="<?= URL ?>public/images/school.jpg" alt="">
    <div class="hero-copy">
        <h1>Bienvenue à<br>TDM<span>-</span>Classroom<span>.</span></h1>
    </div>
</div>

<main class="content-wrap">
    <p class="card-title"><?= $titre ?></p>
    <?= $content ?>
</main>

<footer class="site-footer">
    <strong>TDM<span>.</span>Classroom</strong>
    Copyright &copy; Tous droits réservés.
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
    $('#ibc').click(function(){
        var login    = $('#ilog').val();
        var password = $('#ipass').val();
        $.ajax({
            type: 'POST',
            url: '<?= URL ?>accueil/aut',
            data: 'login=' + login + '&pass=' + password,
            dataType: 'json'
        }).done(function(res){
            if(res.message === 'ok'){
                window.location = '<?= URL ?>save';
            }
            $('#imsg').html(res.message);
        });
    });

    $('#iball').click(function(){
        $.ajax({
            type: 'POST',
            url: '<?= URL ?>search/all',
            data: 'display=all',
            dataType: 'json'
        }).done(function(res){ renderTable(res.all); });
    });

    $('#ibyville').click(function(){
        var ville = $('#iville').val();
        $.ajax({
            type: 'POST',
            url: '<?= URL ?>search/ville',
            data: 'byville=' + ville,
            dataType: 'json'
        }).done(function(res){ renderTable(res.all); });
    });

    function renderTable(rows){
        var t = $('#iresall').empty();
        t.append('<tr><th>Nom</th><th>Prénom</th><th>Ville</th><th>Photo</th></tr>');
        for(var i in rows){
            var r = rows[i];
            t.append('<tr>'
                + '<td>' + r.nom    + '</td>'
                + '<td>' + r.prenom + '</td>'
                + '<td>' + r.ville  + '</td>'
                + '<td><img src="' + r.image + '" alt=""></td>'
                + '</tr>');
        }
    }
});
</script>
</body>
</html>
