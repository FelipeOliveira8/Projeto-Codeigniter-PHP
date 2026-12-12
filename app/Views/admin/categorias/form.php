<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $categoria ? 'Editar Categoria' : 'Nova Categoria' ?> - AutoMotors Admin</title>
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
                    <a href="<?php echo base_url('logout') ?>" class="btn btn-outline btn-sm">Sair</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card">
                <div class="page-header-row">
                    <div>
                        <h1><?php echo $categoria ? 'Editar Categoria' : 'Cadastrar Nova Categoria' ?></h1>
                        <p>Informe o nome da categoria de veículo.</p>
                    </div>
                    <a href="<?php echo base_url('admin/categorias') ?>" class="btn btn-outline">Voltar</a>
                </div>

                <?php if ($msg) : ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo $msg ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="nome">Nome da Categoria</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Ex: Utilitário"
                            value="<?php echo esc($categoria->nome ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="admin-actions-row">
                        <button type="submit" class="btn btn-primary">Salvar Categoria</button>
                        <a href="<?php echo base_url('admin/categorias') ?>" class="btn btn-outline">Cancelar</a>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>