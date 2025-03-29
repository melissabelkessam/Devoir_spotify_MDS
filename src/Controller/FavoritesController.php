<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Favorites Controller
 *
 * @property \App\Model\Table\FavoritesTable $Favorites
 */
class FavoritesController extends AppController
{
    public function index()
    {
        $userId = $this->request->getAttribute('identity')->id;

        $query = $this->Favorites->find()
            ->where(['Favorites.user_id' => $userId])
            ->contain(['Users', 'Albums', 'Artists']);

        $favorites = $this->paginate($query);
        $this->set(compact('favorites'));
    }

    public function view($id = null)
    {
        $favorite = $this->Favorites->get($id, contain: ['Users', 'Albums', 'Artists']);

        if ($favorite->user_id !== $this->request->getAttribute('identity')->id) {
            $this->Flash->error("Accès interdit à ce favori.");
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('favorite'));
    }

    public function add()
    {
        $favorite = $this->Favorites->newEmptyEntity();
        if ($this->request->is('post')) {
            $favorite = $this->Favorites->patchEntity($favorite, $this->request->getData());
            $favorite->user_id = $this->request->getAttribute('identity')->id;
            if ($this->Favorites->save($favorite)) {
                $this->Flash->success(__('The favorite has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The favorite could not be saved. Please, try again.'));
        }
        $albums = $this->Favorites->Albums->find('list', limit: 200)->all();
        $artists = $this->Favorites->Artists->find('list', limit: 200)->all();
        $this->set(compact('favorite', 'albums', 'artists'));
    }

    public function edit($id = null)
    {
        $favorite = $this->Favorites->get($id, contain: []);

        if ($favorite->user_id !== $this->request->getAttribute('identity')->id) {
            $this->Flash->error("Accès interdit à ce favori.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $favorite = $this->Favorites->patchEntity($favorite, $this->request->getData());
            if ($this->Favorites->save($favorite)) {
                $this->Flash->success(__('The favorite has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The favorite could not be saved. Please, try again.'));
        }
        $albums = $this->Favorites->Albums->find('list', limit: 200)->all();
        $artists = $this->Favorites->Artists->find('list', limit: 200)->all();
        $this->set(compact('favorite', 'albums', 'artists'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $favorite = $this->Favorites->get($id);

        if ($favorite->user_id !== $this->request->getAttribute('identity')->id) {
            $this->Flash->error("Tu ne peux pas supprimer ce favori.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Favorites->delete($favorite)) {
            $this->Flash->success(__('The favorite has been deleted.'));
        } else {
            $this->Flash->error(__('The favorite could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function toggle($type, $id)
    {
        $userId = $this->request->getAttribute('identity')->id;

        if ($type === 'artist') {
            $exists = $this->Favorites->find()
                ->where(['user_id' => $userId, 'artist_id' => $id])
                ->first();

            if ($exists) {
                $this->Favorites->delete($exists);
                $this->Flash->success('Artiste retiré des favoris.');
            } else {
                $favorite = $this->Favorites->newEmptyEntity();
                $favorite->user_id = $userId;
                $favorite->artist_id = $id;
                $this->Favorites->save($favorite);
                $this->Flash->success('Artiste ajouté aux favoris.');
            }

            return $this->redirect(['controller' => 'Artists', 'action' => 'view', $id]);
        }

        if ($type === 'album') {
            $exists = $this->Favorites->find()
                ->where(['user_id' => $userId, 'album_id' => $id])
                ->first();

            if ($exists) {
                $this->Favorites->delete($exists);
                $this->Flash->success('Album retiré des favoris.');
            } else {
                $favorite = $this->Favorites->newEmptyEntity();
                $favorite->user_id = $userId;
                $favorite->album_id = $id;
                $this->Favorites->save($favorite);
                $this->Flash->success('Album ajouté aux favoris.');
            }

            return $this->redirect(['controller' => 'Albums', 'action' => 'view', $id]);
        }

        $this->Flash->error('Type invalide.');
        return $this->redirect($this->referer());
    }

    public function mesFavoris()
    {
        $userId = $this->request->getAttribute('identity')->id;

        $favorites = $this->Favorites->find()
            ->where(['Favorites.user_id' => $userId])
            ->contain(['Artists', 'Albums'])
            ->all();

        $this->set(compact('favorites'));
    }
}
