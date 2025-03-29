<?php
/**
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>: <?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
<nav class="top-nav">
    <div class="top-nav-title">
        <a href="<?= $this->Url->build('/') ?>"><span>Spoti</span>like</a>
    </div>
    <div class="top-nav-links">
        <?php if ($this->request->getAttribute('identity')): ?>
            <?= $this->Html->link('📊 Stats', ['controller' => 'Stats', 'action' => 'index']) ?>
            <?= $this->Html->link('🎤 Artistes', ['controller' => 'Artists', 'action' => 'index']) ?>
            <?= $this->Html->link('💿 Albums', ['controller' => 'Albums', 'action' => 'index']) ?>
            <?= $this->Html->link('⭐ Mes favoris', ['controller' => 'Favorites', 'action' => 'mesFavoris']) ?>
            <?= $this->Html->link('➕ Faire une demande', ['controller' => 'Requests', 'action' => 'add']) ?>

            <?php if ($this->request->getAttribute('identity')->role === 'admin'): ?>
                <?= $this->Html->link('📥 Gérer les demandes', ['controller' => 'Requests', 'action' => 'index']) ?>
            <?php endif; ?>

            <?= $this->Html->link('🚪 Déconnexion', ['controller' => 'Users', 'action' => 'logout']) ?>
        <?php else: ?>
            <?= $this->Html->link('🔐 Connexion', ['controller' => 'Users', 'action' => 'login']) ?>
            <?= $this->Html->link('📝 Inscription', ['controller' => 'Users', 'action' => 'register']) ?>
        <?php endif; ?>
    </div>
</nav>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>
<footer>
</footer>
</body>
</html>
