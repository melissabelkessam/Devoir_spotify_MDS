<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Album $album
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading">🎛️ Actions</h4>
            <?= $this->Html->link('✏️ Modifier l’album', ['action' => 'edit', $album->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink('🗑️ Supprimer', ['action' => 'delete', $album->id], [
                'confirm' => "Supprimer l’album #{$album->id} ?",
                'class' => 'side-nav-item'
            ]) ?>
            <?= $this->Html->link('📚 Tous les albums', ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link('➕ Nouvel album', ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>

    <div class="column column-80">
        <div class="albums view content">
            <h1><?= h($album->title) ?></h1>

            <?php if ($this->request->getAttribute('identity')): ?>
                <div style="margin-bottom: 15px;">
                    <?= $this->Html->link('💖 Ajouter / Retirer des favoris', [
                        'controller' => 'Favorites',
                        'action' => 'toggle',
                        'album',
                        $album->id
                    ], ['class' => 'button']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($album->player)): ?>
                <h4>🎧 Écouter sur Spotify :</h4>
                <iframe src="<?= h($album->player) ?>"
                        width="100%" height="152" frameborder="0"
                        allowtransparency="true"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        loading="lazy">
                </iframe>
            <?php else: ?>
                <p><em>Aucun lecteur Spotify disponible.</em></p>
            <?php endif; ?>

            <table>
                <tr>
                    <th>Titre</th>
                    <td><?= h($album->title) ?></td>
                </tr>
                <tr>
                    <th>Artiste</th>
                    <td>
                        <?php if ($album->hasValue('artist')): ?>
                            <?= $this->Html->link(h($album->artist->name), ['controller' => 'Artists', 'action' => 'view', $album->artist->id]) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Année</th>
                    <td><?= h($album->year) ?></td>
                </tr>
                <tr>
                    <th>Créé le</th>
                    <td><?= h($album->created) ?></td>
                </tr>
                <tr>
                    <th>Modifié le</th>
                    <td><?= h($album->modified) ?></td>
                </tr>
            </table>

            <div class="related">
                <h4>💖 Utilisateurs ayant ajouté cet album en favori</h4>

                <?php if (!empty($album->favorites)) : ?>
                    <div class="table-responsive">
                        <table>
                            <tr>
                                <th>ID</th>
                                <th>Utilisateur</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                            <?php foreach ($album->favorites as $favorite) : ?>
                                <tr>
                                    <td><?= h($favorite->id) ?></td>
                                    <td><?= h($favorite->user_id) ?></td>
                                    <td><?= h($favorite->created) ?></td>
                                    <td class="actions">
                                        <?= $this->Html->link('🔍 Voir', ['controller' => 'Favorites', 'action' => 'view', $favorite->id]) ?>
                                        <?= $this->Html->link('✏️ Modifier', ['controller' => 'Favorites', 'action' => 'edit', $favorite->id]) ?>
                                        <?= $this->Form->postLink('🗑️ Supprimer', ['controller' => 'Favorites', 'action' => 'delete', $favorite->id], [
                                            'confirm' => "Supprimer ce favori ?",
                                            'method' => 'delete'
                                        ]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php else: ?>
                    <p><em>Aucun utilisateur n’a encore mis cet album en favori.</em></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
