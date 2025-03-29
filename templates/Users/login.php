<h1>Connexion</h1>

<?= $this->Form->create() ?>

<?= $this->Form->control('email', ['label' => 'Adresse email']) ?>
<?= $this->Form->control('password', ['label' => 'Mot de passe']) ?>

<?= $this->Form->button('Se connecter') ?>

<?= $this->Form->end() ?>

<p>Pas encore de compte ? <?= $this->Html->link("Créer un compte", ['action' => 'register']) ?></p>
