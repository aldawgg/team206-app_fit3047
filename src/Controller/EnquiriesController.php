<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Client;

/**
 * Enquiries Controller
 *
 * @property \App\Model\Table\EnquiriesTable $Enquiries
 */
class EnquiriesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $user = $this->request->getAttribute('identity');
        if ($user->role === 'admin') {
            $query = $this->Enquiries->find('all')
            ->contain(['Users']);
            $enquiries = $this->paginate($query);

            $this->set(compact('enquiries'));
        }
    }

    /**
     * View method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $enquiry = $this->Enquiries->get($id, contain: ['Users']);

        if (!$enquiry->is_read) {
            $enquiry->is_read = true;
            $this->Enquiries->save($enquiry);
        }

        $this->set(compact('enquiry'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $enquiry = $this->Enquiries->newEmptyEntity();
        if ($this->request->is('post')) {
            $token = (string)($this->request->getData('g-recaptcha-response') ?? '');
            if (!$this->verifyRecaptcha($token)) {
                $this->Flash->error('Captcha verification failed. Please try again.');
                return;
            }
            $enquiry = $this->Enquiries->patchEntity($enquiry, $this->request->getData());
            $user = $this->request->getAttribute('identity');
            if ($user){
                $enquiry->user_id = $user->id;
                $enquiry->email = $user->email;
                $enquiry->full_name = $user->first_name . ' ' . $user->last_name;
            }

            if ($this->Enquiries->save($enquiry)) {
                $this->Flash->success(__('Enquiry has been sent successfully!'));
                // return $this->redirect(['action' => 'index']);
                return $this->redirect($this->referer());
            }
            $this->Flash->error(__('The enquiry could not be sent. Please, try again.'));
        }

        $users = $this->Enquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('enquiry', 'users'));
    }

    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
        $this->Authorization->skipAuthorization();
    }

    /**
     * Edit method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $enquiry = $this->Enquiries->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $enquiry = $this->Enquiries->patchEntity($enquiry, $this->request->getData());
            if ($this->Enquiries->save($enquiry)) {
                $this->Flash->success(__('The enquiry has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The enquiry could not be saved. Please, try again.'));
        }
        $users = $this->Enquiries->Users->find('list', limit: 200)->all();
        $this->set(compact('enquiry', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $enquiry = $this->Enquiries->get($id);
        if ($this->Enquiries->delete($enquiry)) {
            $this->Flash->success(__('The enquiry has been deleted.'));
        } else {
            $this->Flash->error(__('The enquiry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function messagePatient($patientId = null)
    {
        $user = $this->request->getAttribute('identity');
        $patient = $this->Enquiries->Users->get($patientId);
        $enquiry = $this->Enquiries->newEmptyEntity();

        if ($this->request->is('post')) {
            $enquiry = $this->Enquiries->patchEntity($enquiry, $this->request->getData());
            $enquiry->user_id = $user->id;
            $enquiry->recipient_id = $patientId;
            $enquiry->email = $user->email;
            $enquiry->full_name = $user->first_name . ' ' . $user->last_name;

            if ($this->Enquiries->save($enquiry)) {
                $this->Flash->success(__('Enquiry sent to patient.'));
                return $this->redirect($this->referer());
            }
            $this->Flash->error(__('Unable to send enquiry.'));
        }

        $this->set(compact('enquiry', 'patient'));
    }

    public function patientInbox()
    {
        $user = $this->request->getAttribute('identity');
        $query = $this->Enquiries->find()
            ->where(['recipient_id' => $user->id]);
        $enquiries = $this->paginate($query);
        $this->set(compact('enquiries'));
    }

     /**
     * Sets the view option for user and admins to use their respective dashboards (Global)
     */
    // public function beforeRender(\Cake\Event\EventInterface $event)
    // {
    //     parent::beforeRender($event);

    //     $user = $this->request->getAttribute('identity');
    //     if ($user) {
    //         if ($user->role === 'admin') {
    //             $this->viewBuilder()->setLayout('admin_dashboard');
    //         } else {
    //             $this->viewBuilder()->setLayout('patient_dashboard');
    //         }
    //     }

    //     else {
    //         $this->viewBuilder()->setLayout('landing_page');
    //     }
    // }

    private function verifyRecaptcha(string $token): bool
    {
        $secret = (string)(Configure::read('Security.recaptcha.secret') ?? '');
        if ($secret === '' || $token === '') {
            return false; // fail closed
        }

        $http = new Client(['timeout' => 5]);
        $response = $http->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $secret,
            'response' => $token,

        ]);

        if (!$response->isOk()) {
            return false;
        }

        $json = $response->getJson();
        return !empty($json['success']);
    }

    public function toggleRead($id = null)
    {
        $enquiry = $this->Enquiries->get($id, contain: ['Users']);

        if (!$enquiry->is_read) {
            $enquiry->is_read = true;
            $this->Enquiries->save($enquiry);
        }
            else{
                $enquiry->is_read = false;
                $this->Enquiries->save($enquiry);
            }

        return $this->redirect($this->referer());
    }

}
