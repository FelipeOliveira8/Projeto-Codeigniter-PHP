<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gerenciar Veículos - AutoMotors Admin</title>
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
                    <a href="<?php echo base_url('/') ?>" class="btn btn-outline btn-sm">Ver Site</a>
                    <a href="<?php echo base_url('logout') ?>" class="btn btn-outline btn-sm">Sair</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card">
                <div class="page-header-row">
                    <div>
                        <h1>Veículos Cadastrados</h1>
                        <p>Adicione, edite ou remova os veículos anunciados no site.</p>
                    </div>
                    <a href="<?php echo base_url('admin/veiculos/novo') ?>" class="btn btn-primary">+ Novo Veículo</a>
                </div>

                <?php if ($msg) : ?>
                    <div class="alert alert-<?php echo $tipoMsg ?>" role="alert">
                        <?php echo $msg ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Veículo</th>
                                <th>Categoria</th>
                                <th>Ano</th>
                                <th>KM</th>
                                <th>Preço</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($veiculos)) : ?>
                                <tr>
                                    <td colspan="7">Nenhum veículo cadastrado.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($veiculos as $veiculo) : ?>
                                    <tr>
                                        <td>#<?php echo $veiculo->id ?></td>
                                        <td><strong><?php echo esc($veiculo->marca_nome) ?></strong> <?php echo esc($veiculo->modelo) ?></td>
                                        <td><?php echo esc($veiculo->categoria_nome) ?></td>
                                        <td><?php echo esc($veiculo->ano) ?></td>
                                        <td><?php echo number_format((int) $veiculo->quilometragem, 0, ',', '.') ?> km</td>
                                        <td>R$ <?php echo number_format((float) $veiculo->preco, 2, ',', '.') ?></td>
                                        <td class="table-actions">
                                            <a href="<?php echo base_url('admin/veiculos/editar/' . $veiculo->id) ?>" class="btn btn-outline btn-sm">Editar</a>
                                            <a href="<?php echo base_url('admin/veiculos/excluir/' . $veiculo->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir este veículo?')">Excluir</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </body>
</html>