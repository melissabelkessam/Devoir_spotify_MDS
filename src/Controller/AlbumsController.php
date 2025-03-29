<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Albums Controller
 *
 * @property \App\Model\Table\AlbumsTable $Albums
 */
class AlbumsController extends AppController
{
    /**
     * Index method – affiche uniquement les albums du user connecté
     */
    public function index()
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $query = $this->Albums->find()
            ->where(['Albums.user_id' => $userId])
            ->contain(['Artists']);

        $albums = $this->paginate($query);
        $this->set(compact('albums'));
    }

    /**
     * View method – accès seulement si c’est à moi
     */
    public function view($id = null)
    {
        $album = $this->Albums->get($id, [
            'contain' => ['Artists', 'Favorites'],
        ]);

        $userId = $this->Authentication->getIdentity()->get('id');
        if ($album->user_id !== $userId) {
            $this->Flash->error("Tu ne peux pas voir cet album.");
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('album'));
    }

    /**
     * Add method – associer automatiquement l’utilisateur connecté
     */
    public function add()
    {
        $album = $this->Albums->newEmptyEntity();
        if ($this->request->is('post')) {
            $album = $this->Albums->patchEntity($album, $this->request->getData());
            $album->user_id = $this->Authentication->getIdentity()->get('id');

            if ($this->Albums->save($album)) {
                $this->Flash->success(__('Album ajouté avec succès.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de l’ajout.'));
        }

        $userId = $this->Authentication->getIdentity()->get('id');

        // On affiche seulement les artistes de l’utilisateur connecté
        $artists = $this->Albums->Artists->find('list', [
            'conditions' => ['Artists.user_id' => $userId]
        ])->all();

        $this->set(compact('album', 'artists'));
    }

    /**
     * Edit method – seulement si l’album est à moi
     */
    public function edit($id = null)
    {
        $album = $this->Albums->get($id);

        $userId = $this->Authentication->getIdentity()->get('id');
        if ($album->user_id !== $userId) {
            $this->Flash->error("Tu ne peux pas modifier cet album.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $album = $this->Albums->patchEntity($album, $this->request->getData());
            if ($this->Albums->save($album)) {
                $this->Flash->success(__('Album modifié.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de la modification.'));
        }

        // Afficher seulement les artistes de l'utilisateur
        $artists = $this->Albums->Artists->find('list', [
            'conditions' => ['Artists.user_id' => $userId]
        ])->all();

        $this->set(compact('album', 'artists'));
    }

    /**
     * Delete method – uniquement si c’est à moi
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $album = $this->Albums->get($id);

        $userId = $this->Authentication->getIdentity()->get('id');
        if ($album->user_id !== $userId) {
            $this->Flash->error("Tu ne peux pas supprimer cet album.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Albums->delete($album)) {
            $this->Flash->success(__('Album supprimé.'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
