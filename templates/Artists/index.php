<h1>🎤 Mes artistes et leurs albums</h1>

<div class="button" style="margin-bottom: 20px;">
    <?= $this->Html->link('➕ Ajouter un artiste', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
</div>

<?php if ($artists->isEmpty()): ?>
    <p style="font-style: italic; color: gray;">Aucun artiste ajouté pour le moment.</p>
<?php else: ?>
    <?php foreach ($artists as $artist): ?>
        <div style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 8px; background-color: #f9f9f9;">
            <h2 style="color: #500263;">
                <?= $this->Html->link($artist->name, ['action' => 'view', $artist->id], ['style' => 'color: #500263; text-decoration: none']) ?>
            </h2>

            <?php if (!empty($artist->albums)): ?>
                <h4 style="margin-top: 10px;">🎵 Albums :</h4>
                <ul>
                    <?php foreach ($artist->albums as $album): ?>
                        <li>
                            <?= $this->Html->link($album->title, ['controller' => 'Albums', 'action' => 'view', $album->id]) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p style="font-style: italic;">Aucun album pour cet artiste.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
