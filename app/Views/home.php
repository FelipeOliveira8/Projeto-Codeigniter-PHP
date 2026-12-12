<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>AutoMotors - Classificados de Veículos</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('/') ?>" class="app-brand">AutoMotors</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('/') ?>" class="nav-link active">Veículos</a>
                    <?php if (service('session')->get('islogged')) : ?>
                        <a href="<?php echo base_url('admin') ?>" class="btn btn-primary">Painel Admin</a>
                    <?php else : ?>
                        <a href="<?php echo base_url('login') ?>" class="btn btn-outline">Área Restrita</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>

        <section class="hero-section">
            <div class="hero-content">
                <h1>Encontre o veículo ideal para você</h1>
                <p>Confira ofertas atualizadas de carros, SUVs, sedãs e picapes selecionados.</p>

                <form method="GET" action="<?php echo base_url('/') ?>" class="filter-bar">
                    <div class="filter-field">
                        <input
                            type="text"
                            name="busca"
                            placeholder="Buscar por modelo ou marca..."
                            value="<?php echo esc($filtros['busca'] ?? '') ?>"
                        >
                    </div>

                    <div class="filter-field">
                        <select name="marca_id">
                            <option value="">Todas as marcas</option>
                            <?php foreach ($marcas as $marca) : ?>
                                <option value="<?php echo $marca->id ?>" <?php echo (($filtros['marca_id'] ?? '') == $marca->id) ? 'selected' : '' ?>>
                                    <?php echo esc($marca->nome) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-field">
                        <select name="categoria_id">
                            <option value="">Todas as categorias</option>
                            <?php foreach ($categorias as $categoria) : ?>
                                <option value="<?php echo $categoria->id ?>" <?php echo (($filtros['categoria_id'] ?? '') == $categoria->id) ? 'selected' : '' ?>>
                                    <?php echo esc($categoria->nome) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        <?php if (!empty($filtros['busca']) || !empty($filtros['marca_id']) || !empty($filtros['categoria_id'])) : ?>
                            <a href="<?php echo base_url('/') ?>" class="btn btn-outline">Limpar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

        <main class="app-main">
            <div class="section-header">
                <h2>Veículos disponíveis (<?php echo count($veiculos) ?>)</h2>
            </div>

            <?php if (empty($veiculos)) : ?>
                <div class="dashboard-card">
                    <p>Nenhum veículo encontrado com os filtros selecionados.</p>
                    <a href="<?php echo base_url('/') ?>" class="btn btn-primary">Ver todos os anúncios</a>
                </div>
            <?php else : ?>
                <div class="vehicles-grid">
                    <?php foreach ($veiculos as $veiculo) : ?>
                        <article class="vehicle-card">
                            <div class="vehicle-thumb">
                                <?php if (!empty($veiculo->imagem)) : ?>
                                    <img src="<?php echo base_url($veiculo->imagem) ?>" alt="<?php echo esc($veiculo->marca_nome . ' ' . $veiculo->modelo) ?>">
                                <?php else : ?>
                                    <div class="vehicle-placeholder">Sem Foto</div>
                                <?php endif; ?>
                                <span class="vehicle-badge"><?php echo esc($veiculo->categoria_nome) ?></span>
                            </div>

                            <div class="vehicle-body">
                                <span class="vehicle-brand"><?php echo esc($veiculo->marca_nome) ?></span>
                                <h3 class="vehicle-title"><?php echo esc($veiculo->modelo) ?></h3>

                                <div class="vehicle-specs">
                                    <span><?php echo esc($veiculo->ano) ?></span>
                                    <span>•</span>
                                    <span><?php echo number_format((int) $veiculo->quilometragem, 0, ',', '.') ?> km</span>
                                    <span>•</span>
                                    <span><?php echo esc($veiculo->cambio) ?></span>
                                </div>

                                <div class="vehicle-footer">
                                    <strong class="vehicle-price">R$ <?php echo number_format((float) $veiculo->preco, 2, ',', '.') ?></strong>
                                    <a href="<?php echo base_url('veiculo/' . $veiculo->id) ?>" class="btn btn-primary btn-sm">Ver detalhes</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </body>
</html>