<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Dispositivosiot Controller
 *
 * @property \App\Model\Table\DispositivosiotTable $Dispositivosiot
 */
class DispositivosiotController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Dispositivosiot->find();
        $dispositivosiot = $this->paginate($query);

        $this->set(compact('dispositivosiot'));
    }

    /**
     * View method
     *
     * @param string|null $id Dispositivosiot id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $dispositivosiotEntity = $this->Dispositivosiot->get($id, contain: []);
        $this->set(compact('dispositivosiotEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $dispositivosiotEntity = $this->Dispositivosiot->newEmptyEntity();
        if ($this->request->is('post')) {
            $dispositivosiotEntity = $this->Dispositivosiot->patchEntity($dispositivosiotEntity, $this->request->getData());
            if ($this->Dispositivosiot->save($dispositivosiotEntity)) {
                $this->Flash->success(__('The dispositivosiot has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dispositivosiot could not be saved. Please, try again.'));
        }
        $this->set(compact('dispositivosiotEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Dispositivosiot id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $dispositivosiotEntity = $this->Dispositivosiot->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $dispositivosiotEntity = $this->Dispositivosiot->patchEntity($dispositivosiotEntity, $this->request->getData());
            if ($this->Dispositivosiot->save($dispositivosiotEntity)) {
                $this->Flash->success(__('The dispositivosiot has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dispositivosiot could not be saved. Please, try again.'));
        }
        $this->set(compact('dispositivosiotEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Dispositivosiot id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $dispositivosiotEntity = $this->Dispositivosiot->get($id);
        if ($this->Dispositivosiot->delete($dispositivosiotEntity)) {
            $this->Flash->success(__('The dispositivosiot has been deleted.'));
        } else {
            $this->Flash->error(__('The dispositivosiot could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
