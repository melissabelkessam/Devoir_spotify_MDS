<h1>📥 Demandes d’ajout en attente</h1>

<?php if ($requests->isEmpty()): ?>
    <p>Aucune demande en attente.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Type</th>
                <th>Contenu</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requests as $request): ?>
                <tr>
                    <td><?= h($request->user->name ?? '—') ?></td>
                    <td><?= ucfirst(h($request->type)) ?></td>
                    <td><?= h($request->content) ?></td>
                    <td>
                        <?= $this->Html->link('✅ Valider', ['action' => 'validate', $request->id], ['class' => 'btn']) ?>
                        <?= $this->Html->link('❌ Rejeter', ['action' => 'reject', $request->id], ['class' => 'btn']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
