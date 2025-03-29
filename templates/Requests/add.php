<h1>Demander l’ajout d’un artiste ou album</h1>

<?= $this->Form->create($request) ?>

<?= $this->Form->control('type', [
    'label' => 'Type de demande',
    'options' => ['artist' => 'Artiste', 'album' => 'Album']
]) ?>

<?= $this->Form->control('content', [
    'label' => 'Nom de l’artiste ou de l’album demandé'
]) ?>

<?= $this->Form->button('Envoyer la demande') ?>
<?= $this->Form->end() ?>
