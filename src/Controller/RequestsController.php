<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Requests Controller
 *
 * @property \App\Model\Table\RequestsTable $Requests
 */
class RequestsController extends AppController
{
    public function index()
    {
        $user = $this->request->getAttribute('identity');

        if ($user->role === 'admin') {
            $requests = $this->Requests->find('all', [
                'conditions' => ['status' => 'pending'],
                'contain' => ['Users']
            ])->all();
        } else {
            $requests = $this->Requests->find('all', [
                'conditions' => ['user_id' => $user->id],
                'contain' => ['Users']
            ])->all();
        }

        $this->set(compact('requests'));
    }

    public function view($id = null)
    {
        $request = $this->Requests->get($id, ['contain' => ['Users']]);
        $userId = $this->request->getAttribute('identity')->id;

        if ($request->user_id !== $userId) {
            $this->Flash->error("Tu n'as pas accès à cette demande.");
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('request'));
    }

    public function add()
    {
        $request = $this->Requests->newEmptyEntity();
        if ($this->request->is('post')) {
            $request = $this->Requests->patchEntity($request, $this->request->getData());
            $request->user_id = $this->request->getAttribute('identity')->id;
            $request->status = 'pending';

            if ($this->Requests->save($request)) {
                $this->Flash->success('Ta demande a été envoyée à l’admin !');
                return $this->redirect(['controller' => 'Artists', 'action' => 'index']);
            }
            $this->Flash->error('Erreur lors de l’envoi de la demande.');
        }

        $this->set(compact('request'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $request = $this->Requests->get($id);
        $userId = $this->request->getAttribute('identity')->id;

        if ($request->user_id !== $userId) {
            $this->Flash->error("Tu n'as pas le droit de supprimer cette demande.");
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Requests->delete($request)) {
            $this->Flash->success(__('La demande a été supprimée.'));
        } else {
            $this->Flash->error(__('La demande n’a pas pu être supprimée.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function validate($id = null)
    {
        $request = $this->Requests->get($id);
        $request->status = 'validated';

        if ($this->Requests->save($request)) {
            $this->Flash->success('Demande validée.');
        } else {
            $this->Flash->error('Erreur lors de la validation.');
        }

        return $this->redirect(['action' => 'index']);
    }

    public function reject($id = null)
    {
        $request = $this->Requests->get($id);
        $request->status = 'rejected';

        if ($this->Requests->save($request)) {
            $this->Flash->success('Demande rejetée.');
        } else {
            $this->Flash->error('Erreur lors du rejet.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
