<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

class StatsController extends AppController
{
    public function index()
    {
        // Top 5 artistes les plus suivis
        $artistsTable = $this->fetchTable('Artists');
        $topArtists = $artistsTable->find()
            ->select(['id', 'name', 'total' => 'COUNT(Favorites.id)'])
            ->leftJoinWith('Favorites')
            ->group(['Artists.id'])
            ->orderDesc('total')
            ->limit(5)
            ->all();

        // Top 5 artistes les moins suivis
        $leastArtists = $artistsTable->find()
            ->select(['id', 'name', 'total' => 'COUNT(Favorites.id)'])
            ->leftJoinWith('Favorites')
            ->group(['Artists.id'])
            ->orderAsc('total')
            ->limit(5)
            ->all();

        // Top 5 albums les plus suivis
        $albumsTable = $this->fetchTable('Albums');
        $topAlbums = $albumsTable->find()
            ->select(['id', 'title', 'total' => 'COUNT(Favorites.id)'])
            ->leftJoinWith('Favorites')
            ->group(['Albums.id'])
            ->orderDesc('total')
            ->limit(5)
            ->all();

        // Top 5 albums les moins suivis
        $leastAlbums = $albumsTable->find()
            ->select(['id', 'title', 'total' => 'COUNT(Favorites.id)'])
            ->leftJoinWith('Favorites')
            ->group(['Albums.id'])
            ->orderAsc('total')
            ->limit(5)
            ->all();

        // Top 5 utilisateurs avec le plus de favoris
        $usersTable = $this->fetchTable('Users');
        $topUsers = $usersTable->find()
            ->select(['id', 'email', 'total' => 'COUNT(Favorites.id)'])
            ->leftJoinWith('Favorites')
            ->group(['Users.id'])
            ->orderDesc('total')
            ->limit(5)
            ->all();

        $this->set(compact('topArtists', 'leastArtists', 'topAlbums', 'leastAlbums', 'topUsers'));
    }
}
