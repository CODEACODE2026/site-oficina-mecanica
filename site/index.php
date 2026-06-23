<?php
$site = [
    'name' => 'Oficina Mecanica',
    'phone' => '(00) 00000-0000',
    'email' => 'contato@oficinamecanica.com.br',
    'whatsapp' => '5500000000000',
    'address' => 'Rua Exemplo, 123 - Centro',
    'city' => 'Sua cidade - UF',
    'hours' => 'Seg a sex: 08h as 18h | Sab: 08h as 12h',
    'mapUrl' => 'https://www.google.com/maps/search/?api=1&query=Oficina+Mecanica',
];

$services = [
    [
        'title' => 'Troca de oleo',
        'description' => 'Substituicao de oleo e filtro com orientacao sobre a melhor manutencao para cada veiculo.',
    ],
    [
        'title' => 'Revisao preventiva',
        'description' => 'Inspecao geral para reduzir falhas, aumentar a vida util do carro e evitar surpresas na estrada.',
    ],
    [
        'title' => 'Freios',
        'description' => 'Analise e manutencao do sistema de freios para manter seguranca e resposta adequada na frenagem.',
    ],
    [
        'title' => 'Suspensao',
        'description' => 'Verificacao de amortecedores, buchas e componentes para corrigir ruidos e instabilidade.',
    ],
    [
        'title' => 'Injecao eletronica',
        'description' => 'Diagnostico e ajuste do sistema de injecao para recuperar desempenho e consumo adequado.',
    ],
    [
        'title' => 'Diagnostico automotivo',
        'description' => 'Leitura de falhas e analise tecnica para identificar a origem do problema com mais precisao.',
    ],
];

$highlights = [
    'Atendimento direto e sem enrolacao.',
    'Servicos para manutencao corretiva e preventiva.',
    'Orcamento rapido via WhatsApp.',
    'Estrutura simples para facilitar atualizacoes futuras.',
];

$pageTitle = $site['name'] . ' - Servicos automotivos e contato via WhatsApp';
include __DIR__ . '/includes/header.php';

$whatsappDigits = preg_replace('/\D+/', '', $site['whatsapp']);
$whatsappMessage = 'Ola, gostaria de solicitar um orcamento para meu veiculo.';
$whatsappLink = 'https://wa.me/' . $whatsappDigits . '?text=' . rawurlencode($whatsappMessage);
$phoneDigits = preg_replace('/\D+/', '', $site['phone']);
?>

<main>
    <section class="hero" id="inicio">
        <div class="container hero__grid">
            <div class="hero__content">
                <p class="eyebrow">Oficina mecanica de confiança</p>
                <h1>Manutencao automotiva com atendimento rapido e contato facil pelo WhatsApp.</h1>
                <p class="hero__text">
                    A <?php echo htmlspecialchars($site['name']); ?> atende clientes que precisam de servicos
                    de manutencao, revisao e diagnostico automotivo com foco em clareza, agilidade e boa orientacao.
                </p>
                <div class="hero__actions">
                    <a class="button button--whatsapp" href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" rel="noopener" aria-label="Chamar a oficina pelo WhatsApp">
                        <span class="button__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M5 19.1l1.2-3.1A7.7 7.7 0 0 1 4.9 12a7.1 7.1 0 1 1 3.1 5.9L5 19.1z" />
                                <path d="M9.1 8.5c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.7 1.6c.1.2.1.4 0 .6l-.4.5c-.1.1-.2.3 0 .5.5.9 1.3 1.7 2.3 2.2.2.1.3.1.5-.1l.6-.7c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.3.4.5 0 .4-.2 1.1-.6 1.5-.5.5-1.3.7-2.2.4-2.6-.8-4.7-2.8-5.6-5.3-.3-.8 0-1.6.5-2.4z" />
                            </svg>
                        </span>
                        <span>Pedir orcamento no WhatsApp</span>
                    </a>
                    <a class="button button--secondary" href="#servicos">Ver servicos</a>
                </div>
            </div>
            <div class="hero__panel" aria-label="Resumo de atendimento">
                <strong>Atendimento completo</strong>
                <span>Servicos pensados para manter seu veiculo seguro e em bom funcionamento.</span>
                <div class="panel-grid">
                    <div class="panel-chip">
                        <span class="meta-label">Contato</span>
                        <strong><?php echo htmlspecialchars($site['phone']); ?></strong>
                    </div>
                    <div class="panel-chip">
                        <span class="meta-label">Horario</span>
                        <strong><?php echo htmlspecialchars($site['hours']); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="sobre">
        <div class="container split">
            <div>
                <p class="eyebrow">Sobre a oficina</p>
                <h2>Uma estrutura simples para apresentar servicos e gerar contato.</h2>
            </div>
            <div class="info-grid">
                <article class="info-card">
                    <h3>Atendimento direto</h3>
                    <p>O cliente encontra rapidamente o que a oficina faz e como entrar em contato.</p>
                </article>
                <article class="info-card">
                    <h3>Escopo objetivo</h3>
                    <p>O site foi pensado para ser leve, facil de manter e adequado a hospedagem compartilhada.</p>
                </article>
                <article class="info-card">
                    <h3>Conversao simples</h3>
                    <p>WhatsApp e localizacao ficam em destaque para reduzir atrito no primeiro contato.</p>
                </article>
                <article class="info-card">
                    <h3>Conteudo editavel</h3>
                    <p>Telefone, endereco, horario e mensagens podem ser ajustados rapidamente no arquivo principal.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--muted" id="servicos">
        <div class="container">
            <div class="section__header">
                <p class="eyebrow">Servicos</p>
                <h2>O que a oficina faz</h2>
                <p>Lista clara dos principais servicos para facilitar a consulta e a tomada de decisao do cliente.</p>
            </div>
            <div class="cards">
                <?php foreach ($services as $service): ?>
                    <article class="card">
                        <div class="service-tag">Servico automotivo</div>
                        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p><?php echo htmlspecialchars($service['description']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="localizacao">
        <div class="container location">
            <div>
                <p class="eyebrow">Localizacao</p>
                <h2>Encontre a oficina com facilidade.</h2>
                <p>
                    <?php echo htmlspecialchars($site['address']); ?><br>
                    <?php echo htmlspecialchars($site['city']); ?>
                </p>
                <div class="contact-links">
                    <a href="<?php echo htmlspecialchars($site['mapUrl']); ?>" target="_blank" rel="noopener">Abrir no mapa</a>
                    <a href="tel:<?php echo htmlspecialchars($phoneDigits); ?>"><?php echo htmlspecialchars($site['phone']); ?></a>
                </div>
            </div>
            <div class="location-box">
                <span class="meta-label">Ponto de referencia</span>
                <h3>Atendimento presencial e orientacao tecnica</h3>
                <p>
                    Atualize este espaco com a descricao real da regiao, estacionamento, facil acesso ou ponto de referencia.
                </p>
                <div class="cta">
                    <a class="button button--whatsapp" href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" rel="noopener" aria-label="Falar com a oficina pelo WhatsApp">
                        <span class="button__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M5 19.1l1.2-3.1A7.7 7.7 0 0 1 4.9 12a7.1 7.1 0 1 1 3.1 5.9L5 19.1z" />
                                <path d="M9.1 8.5c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.7 1.6c.1.2.1.4 0 .6l-.4.5c-.1.1-.2.3 0 .5.5.9 1.3 1.7 2.3 2.2.2.1.3.1.5-.1l.6-.7c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.3.4.5 0 .4-.2 1.1-.6 1.5-.5.5-1.3.7-2.2.4-2.6-.8-4.7-2.8-5.6-5.3-.3-.8 0-1.6.5-2.4z" />
                            </svg>
                        </span>
                        <span>Falar pelo WhatsApp</span>
                    </a>
                    <a class="button button--secondary" href="<?php echo htmlspecialchars($site['mapUrl']); ?>" target="_blank" rel="noopener">
                        Ver mapa
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--muted" id="contato">
        <div class="container contact">
            <div>
                <p class="eyebrow">Contato</p>
                <h2>Entre em contato para orcamento ou agendamento.</h2>
                <p>
                    O canal principal do site e o WhatsApp, com contato telefonico e e-mail como apoio.
                </p>
                <div class="contact-links">
                    <a href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" rel="noopener">WhatsApp</a>
                    <a href="mailto:<?php echo htmlspecialchars($site['email']); ?>"><?php echo htmlspecialchars($site['email']); ?></a>
                    <a href="tel:<?php echo htmlspecialchars($phoneDigits); ?>"><?php echo htmlspecialchars($site['phone']); ?></a>
                </div>
            </div>
            <div class="contact-box">
                <span class="meta-label">Horario de atendimento</span>
                <h3><?php echo htmlspecialchars($site['hours']); ?></h3>
                <p>
                    Ajuste os dados acima conforme o horario real da oficina e mantenha o site sempre coerente com o atendimento.
                </p>
                <div class="cta">
                    <a class="button button--whatsapp" href="<?php echo htmlspecialchars($whatsappLink); ?>" target="_blank" rel="noopener" aria-label="Pedir orcamento pelo WhatsApp">
                        <span class="button__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M5 19.1l1.2-3.1A7.7 7.7 0 0 1 4.9 12a7.1 7.1 0 1 1 3.1 5.9L5 19.1z" />
                                <path d="M9.1 8.5c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.7 1.6c.1.2.1.4 0 .6l-.4.5c-.1.1-.2.3 0 .5.5.9 1.3 1.7 2.3 2.2.2.1.3.1.5-.1l.6-.7c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.3.4.5 0 .4-.2 1.1-.6 1.5-.5.5-1.3.7-2.2.4-2.6-.8-4.7-2.8-5.6-5.3-.3-.8 0-1.6.5-2.4z" />
                            </svg>
                        </span>
                        <span>Pedir orcamento pelo WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section__header">
                <p class="eyebrow">Diferenciais</p>
                <h2>Motivos para o cliente escolher a oficina.</h2>
            </div>
            <ul class="list">
                <?php foreach ($highlights as $highlight): ?>
                    <li><?php echo htmlspecialchars($highlight); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
