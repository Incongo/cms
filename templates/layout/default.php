<?php

/**
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
$user = $this->getRequest()->getAttribute('identity');
?>
<!DOCTYPE html>
<html>

<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $cakeDescription ?>: <?= $this->fetch('title') ?></title>

    <?= $this->Html->meta('icon') ?>

    <!-- Tus estilos -->
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'sidebar']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>

<body>

    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>"><span>Cake</span>PHP</a>
        </div>

        <div class="top-nav-links">
            <?php if ($user): ?>

                <span><?= h($user->name) ?></span>
                <a href="<?= $this->Url->build('/users/logout'); ?>">Cerrar sesión</a>
            <?php else: ?>
                <a href="<?= $this->Url->build('/users/login'); ?>">Iniciar sesión</a>
                <a href="<?= $this->Url->build('/users/register'); ?>">Registrarse</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="main">

        <?php if ($user): ?>
            <!-- Botón hamburguesa -->
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

            <!-- Sidebar -->
            <aside class="side-nav">
                <h4 class="heading"><?= __('Menú') ?></h4>
                <ul class="side-nav-links">
                    <li><?= $this->Html->link(__('Inicio'), ['controller' => 'Pages', 'action' => 'display', 'home']) ?></li>
                    <li><?= $this->Html->link(__('Artículos'), ['controller' => 'Articles', 'action' => 'index']) ?></li>
                    <li><?= $this->Html->link(__('Usuarios'), ['controller' => 'Users', 'action' => 'index']) ?></li>
                    <li><?= $this->Html->link(__('Tags'), ['controller' => 'Tags', 'action' => 'index']) ?></li>
                </ul>
            </aside>
        <?php endif; ?>

        <!-- CONTENIDO PRINCIPAL -->
        <section class="main-content">
            <div class="container">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </section>

    </main>

    <footer></footer>

    <!-- JS externo -->
    <?= $this->Html->script('sidebar') ?>

</body>

</html>