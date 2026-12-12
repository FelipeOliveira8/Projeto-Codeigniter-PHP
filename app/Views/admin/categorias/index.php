<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gerenciar Categorias - AutoMotors Admin</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('admin') ?>" class="app-brand">AutoMotors Admin</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('admin') ?>" class="nav-link">Início</a>
                    <a href="<?php echo base_url('admin/veiculos') ?>" class="nav-link">Veículos</a>
                    <a href="<?php echo base_url('admin/marcas') ?>" class="nav-link">Marcas</a>
                    <a href="<?php echo base_url('admin/categorias') ?>" class="nav-link active">Categorias</a>
                    <a href="<?php echo base_url('/') ?>" class="btn btn-outline btn-sm">Ver Site</a>
                    <a href="<?php echo base_url('logout') ?>" class="btn btn-outline btn-sm">Sair</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card">
                <div class="page-header-row">
                    <div>
                        <h1>Categorias de Veículos</h1>
                        <p>Cadastre e gerencie os tipos de carroceria disponíveis.</p>
                    </div>
                    <a href="<?php echo base_url('admin/categorias/novo') ?>" class="btn btn-primary">+ Nova Categoria</a>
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
                                <th>Nome da Categoria</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categorias)) : ?>
                                <tr>
                                    <td colspan="3">Nenhuma categoria cadastrada.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($categorias as $categoria) : ?>
                                    <tr>
                                        <td>#<?php echo $categoria->id ?></td>
                                        <td><strong><?php echo esc($categoria->nome) ?></strong></td>
                                        <td class="table-actions">
                                            <a href="<?php echo base_url('admin/categorias/editar/' . $categoria->id) ?>" class="btn btn-outline btn-sm">Editar</a>
                                            <a href="<?php echo base_url('admin/categorias/excluir/' . $categoria->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir esta categoria?')">Excluir</a>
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