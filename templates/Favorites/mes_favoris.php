<h1>⭐ Mes favoris</h1>

<?php if ($favorites->isEmpty()): ?>
    <p>Tu n’as encore rien mis en favori.</p>
<?php else: ?>
    <ul>
        <?php foreach ($favorites as $fav): ?>
            <li>
                <?php if ($fav->artist): ?>
                    🎤 <?= $this->Html->link($fav->artist->name, ['controller' => 'Artists', 'action' => 'view', $fav->artist->id]) ?>
                <?php endif; ?>

                <?php if ($fav->album): ?>
                    💿 <?= $this->Html->link($fav->album->title, ['controller' => 'Albums', 'action' => 'view', $fav->album->id]) ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
