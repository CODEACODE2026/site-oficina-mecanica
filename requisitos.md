# Requisitos - Site Oficina Mecanica

## Resumo do Projeto

Criar um site institucional simples para uma oficina mecanica apresentar seus servicos, informar localizacao e gerar contatos comerciais pelo WhatsApp.

## Objetivo

Disponibilizar uma presenca online clara e responsiva para que clientes encontrem rapidamente os servicos da oficina, saibam onde ela fica e possam solicitar atendimento ou orcamento pelo WhatsApp.

## Usuarios

- Donos de veiculos que precisam de manutencao ou diagnostico automotivo.
- Clientes recorrentes da oficina buscando contato rapido.
- Novos clientes pesquisando oficina mecanica na regiao.
- Equipe da oficina, que podera divulgar o site como canal institucional.

## Funcionalidades

- Pagina inicial com apresentacao direta da oficina.
- Secao de servicos:
  - Troca de oleo.
  - Revisao preventiva.
  - Freios.
  - Suspensao.
  - Injecao eletronica.
  - Diagnostico automotivo.
- Chamada principal para contato via WhatsApp.
- Secao de localizacao com endereco e link para mapa.
- Secao de horario de atendimento.
- Secao de diferenciais da oficina.
- Rodape com telefone, WhatsApp, endereco e dados institucionais.
- Navegacao por ancora na mesma pagina.
- Layout responsivo para desktop e celular.

## Regras de Negocio

- O projeto deve ser classificado como Nivel 1.
- Usar PHP, HTML, CSS e JavaScript.
- Usar o template oficial `templates/site-simples-php` como base.
- Rodar em hospedagem compartilhada/cPanel.
- Nao usar Node.js.
- Nao usar Next.js.
- Nao usar banco de dados.
- O principal canal de conversao deve ser WhatsApp.
- Links de WhatsApp devem abrir em nova aba.
- O link de localizacao deve abrir mapa externo em nova aba.

## Telas Necessarias

- Pagina inicial unica (`index.php`) com secoes:
  - Inicio.
  - Sobre.
  - Servicos.
  - Diferenciais.
  - Localizacao.
  - Contato.
  - Rodape.

## Banco de Dados

Nao ha banco de dados neste projeto.

## Integracoes

- WhatsApp por link `https://wa.me/`.
- Mapa externo por link do Google Maps ou servico equivalente.

## Relatorios

Nao ha relatorios administrativos ou operacionais.

## Escalabilidade

Projeto de baixa complexidade, focado em apresentacao institucional e geracao de contato. Pode evoluir futuramente para:

- Formulario com envio por PHP `mail()`.
- Paginas individuais por servico.
- Agendamento online.
- Galeria de fotos da oficina.
- Blog com dicas de manutencao.
- Analytics e eventos de conversao.

## Observacoes

- Dados finais de telefone, WhatsApp, endereco, horario e nome fantasia da oficina devem ser revisados antes da publicacao.
- O site deve permanecer simples para facilitar manutencao em cPanel.
