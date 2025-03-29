<h1>Créer un compte</h1>

<?= $this->Form->create($user) ?>

<?= $this->Form->control('name', ['label' => 'Nom']) ?>
<?= $this->Form->control('email', ['label' => 'Adresse email']) ?>
<?= $this->Form->control('password', ['label' => 'Mot de passe']) ?>

<?php if ($user->getErrors()): ?>
    <div style="color: red; margin-top: 10px;">
        <ul>
        <?php foreach ($user->getErrors() as $field => $validationErrors): ?>
            <?php foreach ($validationErrors as $error): ?>
                <li><?= h($field) ?> : <?= h($error) ?></li>
            <?php endforeach; ?>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?= $this->Form->button('S’inscrire') ?>
<?= $this->Form->end() ?>

<p>Déjà un compte ? <?= $this->Html->link('Se connecter', ['action' => 'login']) ?></p>
