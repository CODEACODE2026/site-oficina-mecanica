# Deploy - Site Oficina Mecanica

## Publicacao

1. Copiar o conteudo da pasta `projects/site-oficina-mecanica/site/` para `public_html` ou para a pasta do dominio no cPanel.
2. Conferir se os caminhos relativos de `assets/` e `includes/` estao corretos.
3. Ajustar os dados publicos em `index.php` antes de colocar o site no ar.

## Verificacoes Pos-Deploy

- Abrir a pagina inicial no navegador.
- Validar o menu mobile.
- Verificar os links de WhatsApp, telefone e mapa.
- Confirmar que o layout funciona bem em desktop e celular.

## Rollback

Se houver problema apos a publicacao:

1. Restaurar a versao anterior da pasta do site no cPanel.
2. Reverter os arquivos alterados em `site/`.
3. Testar novamente antes de reativar o dominio.
