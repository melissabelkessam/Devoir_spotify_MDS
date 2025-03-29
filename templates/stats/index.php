<h1>📊 Statistiques générales</h1>

<h2>🎤 Top 5 artistes les plus suivis</h2>
<ul>
    <?php foreach ($topArtists as $artist): ?>
        <li><?= h($artist->name) ?> (<?= $artist->total ?> favoris)</li>
    <?php endforeach; ?>
</ul>

<h2>🎤 Top 5 artistes les moins suivis</h2>
<ul>
    <?php foreach ($leastArtists as $artist): ?>
        <li><?= h($artist->name) ?> (<?= $artist->total ?> favoris)</li>
    <?php endforeach; ?>
</ul>

<h2>💿 Top 5 albums les plus suivis</h2>
<ul>
    <?php foreach ($topAlbums as $album): ?>
        <li><?= h($album->title) ?> (<?= $album->total ?> favoris)</li>
    <?php endforeach; ?>
</ul>

<h2>💿 Top 5 albums les moins suivis</h2>
<ul>
    <?php foreach ($leastAlbums as $album): ?>
        <li><?= h($album->title) ?> (<?= $album->total ?> favoris)</li>
    <?php endforeach; ?>
</ul>

<h2>👤 Top 5 utilisateurs avec le plus de favoris</h2>
<ul>
    <?php foreach ($topUsers as $user): ?>
        <li><?= h($user->email) ?> (<?= $user->total ?> favoris)</li>
    <?php endforeach; ?>
</ul>
