<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carro Teste 1 - AutoMotors</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('/') ?>" class="app-brand">AutoMotors</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('/') ?>" class="btn btn-outline">Voltar aos anúncios</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card detail-layout">
                <div class="detail-media">
                    <div class="vehicle-placeholder detail-placeholder">Sem Foto Disponível</div>
                </div>

                <div class="detail-info">
                    <span class="status-badge">Categoria 1</span>
                    <p class="vehicle-brand">Marca Teste 1</p>
                    <h1>Carro Teste 1</h1>
                    <div class="detail-price">R$ 1.000,00</div>

                    <ul class="info-list detail-specs-grid">
                        <li><strong>Ano:</strong> 2020</li>
                        <li><strong>Quilometragem:</strong> 10.000 km</li>
                        <li><strong>Combustível:</strong> Flex</li>
                        <li><strong>Câmbio:</strong> Manual</li>
                        <li><strong>Cor:</strong> Branco</li>
                        <li><strong>Categoria:</strong> Categoria 1</li>
                    </ul>

                    <div class="detail-description">
                        <h3>Descrição do veículo</h3>
                        <p>teste123</p>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>