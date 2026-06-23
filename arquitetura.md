# Arquitetura - Site Oficina Mecanica

## Classificacao

Nivel 1 - Site Simples.

## Justificativa

O projeto e um site institucional de pagina unica para uma oficina mecanica, com objetivo de apresentar servicos, informar localizacao e gerar contatos via WhatsApp. Nao ha area administrativa, banco de dados, login, painel interno, API, processamento complexo ou necessidade de infraestrutura dedicada.

## Tecnologias

- PHP 8+
- HTML5
- CSS3
- JavaScript

## Hospedagem

- Hospedagem compartilhada.
- cPanel.
- Publicacao em `public_html` ou pasta equivalente do dominio.

## Template Base

Template oficial:

```text
templates/site-simples-php
```

Estrutura prevista para a etapa de desenvolvimento:

```text
projects/site-oficina-mecanica/site/
+-- assets/
|   +-- css/
|   |   +-- style.css
|   +-- js/
|       +-- main.js
+-- includes/
|   +-- footer.php
|   +-- header.php
+-- index.php
+-- README.md
```

## Decisoes Tecnicas

- Site em pagina unica para reduzir custo e complexidade.
- PHP usado para organizar dados e reutilizar cabecalho/rodape.
- CSS proprio sem frameworks obrigatorios.
- JavaScript apenas para menu mobile e pequenas melhorias de navegacao.
- WhatsApp via link direto `wa.me`.
- Localizacao via link externo para mapa, sem dependencia de API.

## Restricoes

- Nao usar Node.js.
- Nao usar Next.js.
- Nao usar banco de dados.
- Nao depender de build step.
- Nao exigir VPS.
- Nao criar codigo antes da aprovacao do usuario.

## Seguranca

- Saidas dinamicas com `htmlspecialchars`.
- Links externos com `target="_blank"` e `rel="noopener"`.
- Sem armazenamento de dados sensiveis.
- Sem credenciais no codigo.

## Escopo Inicial

- Criar pagina institucional completa.
- Adaptar template para oficina mecanica.
- Destacar servicos principais.
- Criar chamada forte para WhatsApp.
- Incluir endereco, horario e link de localizacao.
- Criar documentacao do projeto.
- Executar QA apos o desenvolvimento.
- Criar orientacao de deploy em cPanel.
