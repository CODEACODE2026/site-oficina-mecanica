<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Site institucional da <?php echo htmlspecialchars($site['name'] ?? 'Oficina Mecanica'); ?> com servicos, localizacao e contato via WhatsApp.">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Oficina Mecanica'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="#inicio" aria-label="Ir para o inicio">
                <?php echo htmlspecialchars($site['name'] ?? 'Oficina Mecanica'); ?>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
                Menu
            </button>
            <nav class="site-nav" id="site-menu" aria-label="Menu principal">
                <a href="#sobre">Sobre</a>
                <a href="#servicos">Servicos</a>
                <a href="#localizacao">Localizacao</a>
                <a href="#contato">Contato</a>
            </nav>
        </div>
    </header>
