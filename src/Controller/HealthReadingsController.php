<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * HealthReadings Controller
 *
 * @property \App\Model\Table\HealthReadingsTable $HealthReadings
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class HealthReadingsController extends AppController
{
    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authorization.Authorization');
        $this->Authorization->skipAuthorization();

    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->HealthReadings->find()
            ->contain(['Users']);
        $this->Authorization->skipAuthorization();
        $healthReadings = $this->paginate($query);

        $this->set(compact('healthReadings'));
    }

    /**
     * View method
     *
     * @param string|null $id Health Reading id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $healthReading = $this->HealthReadings->get($id, contain: ['Users']);
        $this->Authorization->skipAuthorization();
        $this->set(compact('healthReading'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $healthReading = $this->HealthReadings->newEmptyEntity();
        $this->Authorization->skipAuthorization();
        if ($this->request->is('post')) {
            $healthReading = $this->HealthReadings->patchEntity($healthReading, $this->request->getData());

            $user = $this->request->getAttribute('identity');
            if ($user) {
                $healthReading->user_id = $user->id;
            }

            if ($this->HealthReadings->save($healthReading)) {
                $this->Flash->success(__('The health reading has been saved.'));

                return $this->redirect(['action' => 'patientReadings', 'id' => $healthReading->id]);
            }
            $this->Flash->error(__('The health reading could not be saved. Please, try again.'));
        }
        $users = $this->HealthReadings->Users->find('list', limit: 200)->all();
        $this->set(compact('healthReading', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Health Reading id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $healthReading = $this->HealthReadings->get($id, contain: []);
        $this->Authorization->skipAuthorization();
        if ($this->request->is(['patch', 'post', 'put'])) {
            $healthReading = $this->HealthReadings->patchEntity($healthReading, $this->request->getData());
            if ($this->HealthReadings->save($healthReading)) {
                $this->Flash->success(__('The health reading has been saved.'));

                return $this->redirect(['action' => 'patientReadings', 'id' => $healthReading->id]);
            }
            $this->Flash->error(__('The health reading could not be saved. Please, try again.'));
        }
        $users = $this->HealthReadings->Users->find('list', limit: 200)->all();
        $this->set(compact('healthReading', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Health Reading id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $healthReading = $this->HealthReadings->get($id);
        $this->Authorization->skipAuthorization();
        if ($this->HealthReadings->delete($healthReading)) {
            $this->Flash->success(__('The health reading has been deleted.'));
        } else {
            $this->Flash->error(__('The health reading could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'patientReadings', 'id' => $healthReading->id]);
    }


    public function patientReadings($id = null)
    {

        $user = $this->request->getAttribute('identity');

        $query = $this->HealthReadings->find()
            ->where(['user_id' => $user->id]);

        $healthReadings = $this->paginate($query);

        $this->set(compact('healthReadings'));
    }

    /**
     * Sets the view option for user and admins to use their respective dashboards (Global)
     */
    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);

        $user = $this->request->getAttribute('identity');
        if ($user) {
            if ($user->role === 'clinician') {
                $this->viewBuilder()->setLayout('clinician_dashboard');
            } else {
                $this->viewBuilder()->setLayout('patient_dashboard');
            }
        }
    }
}

