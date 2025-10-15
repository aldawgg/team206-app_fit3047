<?php

declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\Event\EventInterface;
use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;
use Cake\Utility\Security;

use function PHPUnit\Framework\isEmpty;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{

    //Use patient_dashboard.php as layout
    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {

        parent::initialize();
        $this->Authentication->allowUnauthenticated(['login','forgotPassword', 'resetPassword']);
        $this->Authorization->skipAuthorization();
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Users->find()->where(['role' => 'user']); //finds all users
        $users = $this->paginate($query);
        $clinicianQuery = $this->Users->find()->where(['role' => 'clinician']); //finds all clinicians
        $clinicians = $this->paginate($clinicianQuery);

        $this->set(compact('users', 'clinicians'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: ['Enquiries']);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect($this->referer());
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            
            if (empty($data['password'])) {
                unset($data['password']);
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Authentication->setIdentity($user);
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'dashboard']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('User has successfully been deleted.', [
            ]));
        } else {
            $this->Flash->error(__('User could not be deleted. Please try again.'));
        }
        return $this->redirect($this->referer());
    }

    //Prevents infinite redirect issue
    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login', 'add','forgotPassword', 'resetPassword']); //add any actions that do not require authentication here
    }

    /**
     * Login method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful login, renders view otherwise.
     */
    public function login()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('landing_page');
        $this->request->allowMethod(['get', 'post']);
        if ($this->request->is('post')) {
            // 1) Verify reCAPTCHA BEFORE attempting auth
            $token = (string)($this->request->getData('g-recaptcha-response') ?? '');
            if (!$this->verifyRecaptcha($token)) {
                $this->Flash->error('Captcha verification failed. Please try again.');
                $this->Authentication->logout();
                return $this->redirect(['action' => 'login']);
            }
        }

        // 2) Only try to authenticate after captcha passes
        $result = $this->Authentication->getResult();
        if ($this->request->is('post') && $result->isValid()) {
            $user = $this->request->getAttribute('identity');
            if ($user && $user->role === 'user') {
                $target = ['controller' => 'Users', 'action' => 'patientDashboard', $user->id];
            }

            if ($user && $user->role === 'admin') {
                $target = ['controller' => 'Users', 'action' => 'adminDashboard', $user->id];
            }

             if($user && $user->role === 'clinician'){
                $target = ['controller' => 'Users', 'action' => 'clinicianDashboard', $user->id];
            }

            return $this->redirect($target);
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error('Invalid email or password');
        }
    }

    public function logout()
    {
        $this->Authorization->skipAuthorization();
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result && $result->isValid()) {
            $this->Authentication->logout();

            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
    }

    public function forgotPassword()
    {
        $this->Authorization->skipAuthorization();
        if ($this->request->is('post')) {
            $user = $this->Users->findByEmail($this->request->getData('email'))->first();
            if ($user) {
                $user->nonce = Security::randomString(128);
                $user->nonce_expiry = new DateTime('7 days');
                if ($this->Users->save($user)) {
                    $mailer = new Mailer('default');
                    $mailer->setSender('zenith.telehealth@email.com');

                    $mailer
                        ->setEmailFormat('both')
                        ->setTo($user->email)
                        ->setSubject('Reset your password');

                    $mailer
                        ->viewBuilder()
                        ->setTemplate('reset_password');

                    $mailer
                        ->setViewVars([
                            'first_name' => $user->first_name,
                            'last_name' => $user->last_name,
                            'nonce' => $user->nonce,
                            'email' => $user->email,
                        ]);

                    if (!$mailer->deliver()) {
                        $this->Flash->error('Error encountered with email verification. Please try again. ');

                        return $this->render();

                    }
                    $this->Flash->success('A verification message has been sent to your email.');
                    return $this->redirect(['action' => 'login']);
                }

                if (!$user) {
                    $this->Flash->error('Email not found');
                }
            }
        }
    }

    /**
     * Reset Password method
     *
     * @param string|null $nonce Reset password nonce
     * @return \Cake\Http\Response|null|void Redirects on successful password reset, renders view otherwise.
     */
    public function resetPassword(?string $nonce = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Users->findByNonce($nonce)->first();

        // If nonce cannot find the user, or nonce is expired, prompt for re-reset password
        if (!$user || $user->nonce_expiry < DateTime::now()) {
            $this->Flash->error('Your link is invalid or expired. Please try again.');

            return $this->redirect(['action' => 'forgotPassword']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            // Used a different validation set in Model/Table file to ensure both fields are filled
            $user = $this->Users->patchEntity($user, $this->request->getData());

            // Also clear the nonce-related fields on successful password resets.
            // This ensures that the reset link can't be used a second time.
            $user->nonce = null;
            $user->nonce_expiry = null;

            if ($this->Users->save($user)) {
                $this->Flash->success('Your password has been successfully reset. Please login with new password. ');

                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error('The password cannot be reset. Please try again.');
        }

        $this->set(compact('user'));
    }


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
    //         }
    //         else if ($user->role === 'clinician') {
    //             $this->viewBuilder()->setLayout('clinician_dashboard');
    //         } else {
    //             $this->viewBuilder()->setLayout('patient_dashboard');
    //         }
    //     }
    // }

    /**
     * Method to show enquiry related to the user
     */
    public function showEnquiry()
    {
        $identity = $this->request->getAttribute('identity');
        $user = $this->Users->get($identity->id, contain: ['Enquiries']);
        //Passes enquiry data to view
        $this->set('enquiries', $user->enquiries);
    }

    /**
     * Method to show enquiries assigned to a clinician
     */
    public function patientEnquiries()
    {
        $identity = $this->request->getAttribute('identity');
        $clinicianId = $identity->id;

        $enquiries = $this->fetchTable('Enquiries')->find()
            ->contain('Users')
            ->where(['Users.clinician_id' => $clinicianId])
            ;
        $enquiries = $this->paginate($enquiries);
        $this->set(compact('enquiries'));
    }

    /**
     * Method to access patient dashboard
     */
    public function patientDashboard($id = null)
    {
        $this->Authorization->authorize($this->Users->newEmptyEntity());
        $this->viewBuilder()->setLayout('patient_dashboard');
        $user = $this->request->getAttribute('identity');
        $this->set(compact('user'));
    }

    /**
     * Method to access admin dashboard
     */
    public function adminDashboard($id = null)
    {
        $this->Authorization->authorize($this->Users->newEmptyEntity());
        $this->viewBuilder()->setLayout('admin_dashboard');
        $user = $this->request->getAttribute('identity');
        if ($user->role !== 'admin') {
            $this->Flash->error('You are not authorized to access this page');
            return $this->redirect($this->referer());
        }

        $totalUsers = $this->Users->find()->count();
        $this->set(compact('user', 'totalUsers'));
    }

    /**
     * Method to access clinician dashboard
     */
    public function clinicianDashboard($id = null)
    {
        // for assigned patients
        $this->Authorization->authorize($this->Users->newEmptyEntity());
        $this->viewBuilder()->setLayout('clinician_dashboard');

        $identity = $this->request->getAttribute('identity');
        if (!$identity || $identity->role !== 'clinician') {
            throw new \Cake\Http\Exception\ForbiddenException('Clinicians only.');
        }

        $userForView = method_exists($identity, 'getOriginalData') ? $identity->getOriginalData() : $identity;
        $this->set('user', $userForView);


        $query = $this->Users->find()
            ->where([
                'Users.role' => 'user',
                'Users.clinician_id' => $identity->id,   // same style you used elsewhere
            ])
            ->order(['Users.first_name' => 'ASC', 'Users.last_name' => 'ASC']);

        $patients = $this->paginate($query);
        $this->set(compact('patients'));
    }


    public function dashboard($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->request->getAttribute('identity');
        if ($user->role === 'admin') {
            return $this->redirect(['action' => 'adminDashboard']);
        } elseif ($user->role === 'clinician') {
            return $this->redirect(['action' => 'clinicianDashboard']);
        } else {
            return $this->redirect(['action' => 'patientDashboard']);
        }

        $this->set(compact('user'));
    }

    /**
     * Method to show all clinicians in the database
     */
    public function allClinicians(){
        $query = $this->Users->find()->where(['role' => 'clinician']); //finds all clinicians
        $clinicians = $this->paginate($query);
        $this->set(compact('clinicians'));
    }

    /**
     * Method to show all patients in the database
     */
    public function allPatients(){
        $query = $this->Users->find()->where(['role' => 'user']); //finds all patients
        $users = $this->paginate($query);
        $this->set(compact('users'));
    }

    /**
     * This method allows an admin to assign a clinician to a patient
     */
    public function assign(string $id)
    {
       // admin onlt
        $identity = $this->request->getAttribute('identity');
        if (!$identity || $identity->get('role') !== 'admin') {
            throw new \Cake\Http\Exception\ForbiddenException('Admins only.');
        }

        // Load the udser
        $user = $this->Users->get($id, ['contain' => ['Clinicians']]);
        if ($user->role !== 'user') {
            $this->Flash->error(__('Only patients can be assigned a clinician.'));
            return $this->redirect(['action' => 'allPatients']);
        }

        $clinicians = $this->Users->find('list', [
            'keyField'   => 'id',
            'valueField' => function ($row) {
                $name = trim(($row->first_name ?? '') . ' ' . ($row->last_name ?? ''));
                return $name !== '' ? "{$name} ({$row->email})" : $row->email;
            },
        ])
            ->where(['role' => 'clinician'])
            ->order(['first_name' => 'ASC', 'last_name' => 'ASC']);

        if ($this->request->is(['post', 'patch', 'put'])) {
            // only accept clinician_id from form
            $data = $this->request->getData();
            $user = $this->Users->patchEntity($user, $data, ['fields' => ['clinician_id']]);

            if ($this->Users->save($user)) {
                $this->Flash->success(__('Clinician assigned successfully.'));
                return $this->redirect(['action' => 'allPatients']);
            }
            $this->Flash->error(__('Could not assign clinician. Please try again.'));
        }

        $this->set(compact('user', 'clinicians'));
    }


    public function assignedPatients()
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity || $identity->role !== 'clinician') {
            throw new \Cake\Http\Exception\ForbiddenException('Clinicians only.');
        }

        $query = $this->Users->find()
            ->where([
                'Users.role' => 'user',
                'Users.clinician_id' => $identity->id,
            ])
            ->order(['Users.first_name' => 'ASC', 'Users.last_name' => 'ASC']);

        $patients = $this->paginate($query);
        $this->set(compact('patients'));
        $this->viewBuilder()->setTemplate('assigned_patients');
    }


}
