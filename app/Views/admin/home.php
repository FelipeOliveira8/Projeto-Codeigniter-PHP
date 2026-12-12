<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Painel Administrativo - AutoMotors</title>
        <link rel="stylesheet" href="<?php echo base_url('style.css') ?>">
    </head>
    <body>
        <header class="app-header">
            <div class="app-header-content">
                <a href="<?php echo base_url('admin') ?>" class="app-brand">AutoMotors Admin</a>
                <nav class="app-nav">
                    <a href="<?php echo base_url('admin') ?>" class="nav-link active">Início</a>
                    <a href="<?php echo base_url('admin/veiculos') ?>" class="nav-link">Veículos</a>
                    <a href="<?php echo base_url('admin/marcas') ?>" class="nav-link">Marcas</a>
                    <a href="<?php echo base_url('admin/categorias') ?>" class="nav-link">Categorias</a>
                    <a href="<?php echo base_url('/') ?>" class="btn btn-outline btn-sm">Ver Site</a>
                    <span class="user-greeting">Olá, <strong><?php echo service('session')->get('nome') ?></strong></span>
                    <a href="<?php echo base_url('logout') ?>" class="btn btn-outline btn-sm">Sair</a>
                </nav>
            </div>
        </header>

        <main class="app-main">
            <section class="dashboard-card">
                <span class="status-badge">Autenticado</span>
                <h1>Painel de Administração</h1>
                <p>Gerencie os anúncios de veículos, marcas e categorias exibidos no portal público.</p>

                <div class="stats-grid">
                    <div class="stat-box">
                        <span class="stat-label">Veículos Anunciados</span>
                        <strong class="stat-value"><?php echo $totalVeiculos ?></strong>
                        <a href="<?php echo base_url('admin/veiculos') ?>">Gerenciar veículos</a>
                    </div>

                    <div class="stat-box">
                        <span class="stat-label">Marcas Cadastradas</span>
                        <strong class="stat-value"><?php echo $totalMarcas ?></strong>
                        <a href="<?php echo base_url('admin/marcas') ?>">Gerenciar marcas</a>
                    </div>

                    <div class="stat-box">
                        <span class="stat-label">Categorias Cadastradas</span>
                        <strong class="stat-value"><?php echo $totalCategorias ?></strong>
                        <a href="<?php echo base_url('admin/categorias') ?>">Gerenciar categorias</a>
                    </div>
                </div>

                <div class="admin-actions-row">
                    <a href="<?php echo base_url('admin/veiculos/novo') ?>" class="btn btn-primary">+ Novo Veículo</a>
                    <a href="<?php echo base_url('admin/marcas/novo') ?>" class="btn btn-outline">+ Nova Marca</a>
                    <a href="<?php echo base_url('admin/categorias/novo') ?>" class="btn btn-outline">+ Nova Categoria</a>
                </div>
            </section>
        </main>
    </body>
</html>