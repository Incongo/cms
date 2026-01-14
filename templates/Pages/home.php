<?php
$user = $this->getRequest()->getAttribute('identity');
?>

<h1>Bienvenido</h1>
<p>Esta es la página de inicio de nuestro sitio web.</p>
<p>Explora nuestras características y servicios.</p>
<p>¡Gracias por visitarnos!</p>

<?php if ($user): ?>
    <p>¡Hola, <?= h($user->get('name')); ?>! Gracias por iniciar sesión.</p>
    <p><a href="<?= $this->Url->build('/users/logout'); ?>">Cerrar sesión</a></p>
<?php else: ?>
    <p>No has iniciado sesión. <a href="<?= $this->Url->build('/users/login'); ?>">Inicia sesión aquí</a>.</p>
    <p>¿No tienes cuenta? <a href="<?= $this->Url->build('/users/register'); ?>">Regístrate</a></p>
<?php endif; ?>