# Site Oficina Mecanica

Site institucional Nivel 1 para apresentar servicos, localizacao e contato via WhatsApp.

## Tecnologias

- PHP 8+
- HTML5
- CSS3
- JavaScript

## Estrutura

```text
+-- assets/
|   +-- css/
|   |   +-- style.css
|   +-- js/
|       +-- main.js
+-- includes/
|   +-- footer.php
|   +-- header.php
+-- .env.example
+-- index.php
+-- README.md
```

## Como usar

1. Copie esta pasta para `public_html` ou para a pasta do dominio no cPanel.
2. Edite os dados da oficina em `index.php`.
3. Ajuste cores e espacamentos em `assets/css/style.css`.
4. Atualize o link do WhatsApp e do mapa com os dados reais da oficina.

## Desenvolvimento local

Com PHP instalado:

```bash
php -S localhost:8000
```

Depois acesse:

```text
http://localhost:8000
```

## Observacoes

- Nao usa banco de dados.
- Nao usa Node.js.
- Nao usa Next.js.
- Nao exige build step.
- `.env.example` existe apenas por padrao do projeto, sem variaveis obrigatorias.
