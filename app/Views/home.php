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
                </nav>
            </div>
        </header>

        <section class="hero-section">
            <div class="hero-content">
                <h1>Encontre o veículo ideal para você</h1>
                <p>Confira ofertas atualizadas de carros, SUVs, sedãs e picapes selecionados.</p>

                <form method="GET" action="<?php echo base_url('/') ?>" class="filter-bar">
                    <div class="filter-field">
                        <input type="text" name="busca" placeholder="Buscar por modelo ou marca...">
                    </div>

                    <div class="filter-field">
                        <select name="marca_id">
                            <option value="">Todas as marcas</option>
                            <option value="1">Marca Teste 1</option>
                            <option value="2">Marca Teste 2</option>
                            <option value="3">Marca Teste 3</option>
                        </select>
                    </div>

                    <div class="filter-field">
                        <select name="categoria_id">
                            <option value="">Todas as categorias</option>
                            <option value="1">Categoria 1</option>
                            <option value="2">Categoria 2</option>
                            <option value="3">Categoria 3</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </div>
                </form>
            </div>
        </section>

        <main class="app-main">
            <div class="section-header">
                <h2>Veículos disponíveis (3)</h2>
            </div>

            <div class="vehicles-grid">
                <article class="vehicle-card">
                    <div class="vehicle-thumb">
                        <div class="vehicle-placeholder">Sem Foto</div>
                        <span class="vehicle-badge">Categoria 1</span>
                    </div>
                    <div class="vehicle-body">
                        <span class="vehicle-brand">Marca Teste 1</span>
                        <h3 class="vehicle-title">Carro Teste 1</h3>
                        <div class="vehicle-specs">
                            <span>2020</span>
                            <span>•</span>
                            <span>10.000 km</span>
                            <span>•</span>
                            <span>Manual</span>
                        </div>
                        <div class="vehicle-footer">
                            <strong class="vehicle-price">R$ 1.000,00</strong>
                            <a href="<?php echo base_url('veiculo/1') ?>" class="btn btn-primary btn-sm">Ver detalhes</a>
                        </div>
                    </div>
                </article>
            </div>
        </main>
    </body>
</html>