<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $veiculo ? 'Editar Veículo' : 'Novo Veículo' ?> - AutoMotors Admin</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('admin') ?>" class="app-brand">AutoMotors Admin</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('admin') ?>" class="nav-link">Início</a>
                    <a href="<?php echo base_url('admin/veiculos') ?>" class="nav-link active">Veículos</a>
                    <a href="<?php echo base_url('admin/marcas') ?>" class="nav-link">Marcas</a>
                    <a href="<?php echo base_url('admin/categorias') ?>" class="nav-link">Categorias</a>
                    <a href="<?php echo base_url('logout') ?>" class="btn btn-outline btn-sm">Sair</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card">
                <div class="page-header-row">
                    <div>
                        <h1><?php echo $veiculo ? 'Editar Veículo' : 'Cadastrar Novo Veículo' ?></h1>
                        <p>Preencha as informações técnicas e comerciais do anúncio.</p>
                    </div>
                    <a href="<?php echo base_url('admin/veiculos') ?>" class="btn btn-outline">Voltar</a>
                </div>

                <?php if ($msg) : ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo $msg ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="marca_id">Marca</label>
                            <select id="marca_id" name="marca_id" required>
                                <option value="">Selecione a marca</option>
                                <?php foreach ($marcas as $marca) : ?>
                                    <option value="<?php echo $marca->id ?>" <?php echo (($veiculo->marca_id ?? '') == $marca->id) ? 'selected' : '' ?>>
                                        <?php echo esc($marca->nome) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="categoria_id">Categoria</label>
                            <select id="categoria_id" name="categoria_id" required>
                                <option value="">Selecione a categoria</option>
                                <?php foreach ($categorias as $categoria) : ?>
                                    <option value="<?php echo $categoria->id ?>" <?php echo (($veiculo->categoria_id ?? '') == $categoria->id) ? 'selected' : '' ?>>
                                        <?php echo esc($categoria->nome) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="modelo">Modelo / Versão</label>
                            <input
                                type="text"
                                id="modelo"
                                name="modelo"
                                placeholder="Ex: Civic EXL 2.0"
                                value="<?php echo esc($veiculo->modelo ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="ano">Ano</label>
                            <input
                                type="number"
                                id="ano"
                                name="ano"
                                min="1950"
                                max="2027"
                                placeholder="Ex: 2023"
                                value="<?php echo esc($veiculo->ano ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="preco">Preço (R$)</label>
                            <input
                                type="number"
                                id="preco"
                                name="preco"
                                step="0.01"
                                min="0"
                                placeholder="Ex: 85900.00"
                                value="<?php echo esc($veiculo->preco ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="quilometragem">Quilometragem (km)</label>
                            <input
                                type="number"
                                id="quilometragem"
                                name="quilometragem"
                                min="0"
                                placeholder="Ex: 35000"
                                value="<?php echo esc($veiculo->quilometragem ?? '0') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="combustivel">Combustível</label>
                            <select id="combustivel" name="combustivel" required>
                                <?php $combustivelAtual = $veiculo->combustivel ?? ''; ?>
                                <option value="Flex" <?php echo $combustivelAtual === 'Flex' ? 'selected' : '' ?>>Flex</option>
                                <option value="Gasolina" <?php echo $combustivelAtual === 'Gasolina' ? 'selected' : '' ?>>Gasolina</option>
                                <option value="Etanol" <?php echo $combustivelAtual === 'Etanol' ? 'selected' : '' ?>>Etanol</option>
                                <option value="Diesel" <?php echo $combustivelAtual === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="Híbrido" <?php echo $combustivelAtual === 'Híbrido' ? 'selected' : '' ?>>Híbrido</option>
                                <option value="Elétrico" <?php echo $combustivelAtual === 'Elétrico' ? 'selected' : '' ?>>Elétrico</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cambio">Câmbio</label>
                            <select id="cambio" name="cambio" required>
                                <?php $cambioAtual = $veiculo->cambio ?? ''; ?>
                                <option value="Manual" <?php echo $cambioAtual === 'Manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="Automático" <?php echo $cambioAtual === 'Automático' ? 'selected' : '' ?>>Automático</option>
                                <option value="CVT" <?php echo $cambioAtual === 'CVT' ? 'selected' : '' ?>>CVT</option>
                                <option value="Automatizado" <?php echo $cambioAtual === 'Automatizado' ? 'selected' : '' ?>>Automatizado</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cor">Cor</label>
                            <input
                                type="text"
                                id="cor"
                                name="cor"
                                placeholder="Ex: Preto"
                                value="<?php echo esc($veiculo->cor ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="imagem">Foto do Veículo</label>
                            <input type="file" id="imagem" name="imagem" accept="image/*">
                        </div>
                    </div>

                    <?php if (!empty($veiculo->imagem)) : ?>
                        <div class="form-group">
                            <label>Imagem atual</label>
                            <img src="<?php echo base_url($veiculo->imagem) ?>" alt="Imagem atual" class="form-image-preview">
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="descricao">Descrição e Opcionais</label>
                        <textarea
                            id="descricao"
                            name="descricao"
                            rows="4"
                            placeholder="Informe opcionais, estado de conservação, histórico de revisões..."
                        ><?php echo esc($veiculo->descricao ?? '') ?></textarea>
                    </div>

                    <div class="admin-actions-row">
                        <button type="submit" class="btn btn-primary">Salvar Veículo</button>
                        <a href="<?php echo base_url('admin/veiculos') ?>" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>