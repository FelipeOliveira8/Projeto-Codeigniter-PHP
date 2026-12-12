<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo esc($veiculo->marca_nome . ' ' . $veiculo->modelo) ?> - AutoMotors</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('/') ?>" class="app-brand">AutoMotors</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('/') ?>" class="btn btn-outline">Voltar aos anúncios</a>
                    <?php if (service('session')->get('islogged')) : ?>
                        <a href="<?php echo base_url('admin') ?>" class="btn btn-primary">Painel Admin</a>
                    <?php else : ?>
                        <a href="<?php echo base_url('login') ?>" class="btn btn-primary">Área Restrita</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card detail-layout">
                <div class="detail-media">
                    <?php if (!empty($veiculo->imagem)) : ?>
                        <img src="<?php echo base_url($veiculo->imagem) ?>" alt="<?php echo esc($veiculo->marca_nome . ' ' . $veiculo->modelo) ?>">
                    <?php else : ?>
                        <div class="vehicle-placeholder detail-placeholder">Sem Foto Disponível</div>
                    <?php endif; ?>
                </div>

                <div class="detail-info">
                    <span class="status-badge"><?php echo esc($veiculo->categoria_nome) ?></span>
                    <p class="vehicle-brand"><?php echo esc($veiculo->marca_nome) ?></p>
                    <h1><?php echo esc($veiculo->modelo) ?></h1>
                    <div class="detail-price">R$ <?php echo number_format((float) $veiculo->preco, 2, ',', '.') ?></div>

                    <ul class="info-list detail-specs-grid">
                        <li><strong>Ano:</strong> <?php echo esc($veiculo->ano) ?></li>
                        <li><strong>Quilometragem:</strong> <?php echo number_format((int) $veiculo->quilometragem, 0, ',', '.') ?> km</li>
                        <li><strong>Combustível:</strong> <?php echo esc($veiculo->combustivel) ?></li>
                        <li><strong>Câmbio:</strong> <?php echo esc($veiculo->cambio) ?></li>
                        <li><strong>Cor:</strong> <?php echo esc($veiculo->cor) ?></li>
                        <li><strong>Categoria:</strong> <?php echo esc($veiculo->categoria_nome) ?></li>
                    </ul>

                    <?php if (!empty($veiculo->descricao)) : ?>
                        <div class="detail-description">
                            <h3>Descrição do veículo</h3>
                            <p><?php echo nl2br(esc($veiculo->descricao)) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </body>
</html>