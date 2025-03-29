<h1><?= h($artist->name) ?></h1>

<?php if ($this->request->getAttribute('identity')): ?>
    <div style="margin-bottom: 15px;">
        <?= $this->Html->link(
            '💖 Ajouter / Retirer des favoris',
            ['controller' => 'Favorites', 'action' => 'toggle', 'artist', $artist->id],
            ['class' => 'button']
        ) ?>
    </div>
<?php endif; ?>

<?php if (!empty($artist->bio)): ?>
    <p><strong>Biographie :</strong> <?= h($artist->bio) ?></p>
<?php endif; ?>

<?php if (!empty($artist->player)): ?>
    <h3>🎧 Écouter sur Spotify :</h3>
    <iframe src="<?= h($artist->player) ?>" width="100%" height="152" frameborder="0"
        allowtransparency="true"
        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
        loading="lazy"></iframe>
<?php endif; ?>

<?php if (!empty($artist->albums)): ?>
    <h3>💿 Albums :</h3>
    <ul>
        <?php foreach ($artist->albums as $album): ?>
            <li>
                <?= $this->Html->link(
                    h($album->title) . ' (' . h($album->year) . ')',
                    ['controller' => 'Albums', 'action' => 'view', $album->id]
                ) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p><em>Aucun album pour l’instant.</em></p>
<?php endif; ?>
