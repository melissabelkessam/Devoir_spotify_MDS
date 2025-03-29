<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Artists Controller
 *
 * @property \App\Model\Table\ArtistsTable $Artists
 */
class ArtistsController extends AppController
{
    public function index()
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $query = $this->Artists->find('all', [
            'contain' => ['Albums'],
            'conditions' => ['Artists.user_id' => $userId]
        ]);

        $artists = $this->paginate($query);
        $this->set(compact('artists'));
    }


    public function indexPublic()
    {
        $artists = $this->Artists->find('all', [
            'contain' => ['Albums']
        ]);

        $this->set(compact('artists'));
    }


    public function view($id = null)
    {
        $userId = $this->Authentication->getIdentity()->get('id');
        $artist = $this->Artists->get($id, [
            'contain' => ['Albums', 'Favorites'],
        ]);

        if ($artist->user_id !== $userId) {
            $this->Flash->error("Tu n’as pas accès à cet artiste.");
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('artist'));
    }


    public function add()
    {
        $artist = $this->Artists->newEmptyEntity();
        if ($this->request->is('post')) {
            $artist = $this->Artists->patchEntity($artist, $this->request->getData());
            $artist->user_id = $this->Authentication->getIdentity()->get('id');

            if ($this->Artists->save($artist)) {
                $this->Flash->success(__('Artiste ajouté avec succès.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de l’ajout.'));
        }
        $this->set(compact('artist'));
    }


    public function edit($id = null)
    {
        $userId = $this->Authentication->getIdentity()->get('id');
        $artist = $this->Artists->get($id);

        if ($artist->user_id !== $userId) {
            $this->Flash->error("Tu ne peux pas modifier cet artiste.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $artist = $this->Artists->patchEntity($artist, $this->request->getData());
            if ($this->Artists->save($artist)) {
                $this->Flash->success(__('Artiste modifié.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erreur lors de la modification.'));
        }

        $this->set(compact('artist'));
    }


    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $artist = $this->Artists->get($id);
        $userId = $this->Authentication->getIdentity()->get('id');

        if ($artist->user_id !== $userId) {
            $this->Flash->error("Tu ne peux pas supprimer cet artiste.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Artists->delete($artist)) {
            $this->Flash->success(__('Artiste supprimé.'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
