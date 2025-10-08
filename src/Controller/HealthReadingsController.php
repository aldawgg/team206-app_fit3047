<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\UnauthorizedException;
use Cake\ORM\TableRegistry;

/**
 * HealthReadings Controller
 *
 * @property \App\Model\Table\HealthReadingsTable $HealthReadings
 * @property \App\Model\Table\UsersTable $Users
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class HealthReadingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authorization.Authorization');
        $this->Authorization->skipAuthorization();

        // Table locator (avoids loadModel())
        $this->HealthReadings = TableRegistry::getTableLocator()->get('HealthReadings');
        $this->Users          = TableRegistry::getTableLocator()->get('Users');
    }

    /**
     * PATIENT: view their own readings (preferred URL for patients)
     */
    public function index()
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new \Cake\Http\Exception\UnauthorizedException('Please sign in.');
        }

        $query = $this->HealthReadings->find()
            ->where(['HealthReadings.user_id' => $identity->id])
            ->order(['HealthReadings.created' => 'DESC']);

        $healthReadings = $this->paginate($query);
        $this->set(compact('healthReadings'));

        // use your existing view file
        return $this->render('patient_readings');
    }

    /**
     * View a single reading (optional)
     */
    public function view($id = null)
    {
        $healthReading = $this->HealthReadings->get($id, contain: ['Users']);
        $this->set(compact('healthReading'));
    }

    /**
     * PATIENT: add a new reading
     */
    public function add()
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new UnauthorizedException('Please sign in.');
        }

        $healthReading = $this->HealthReadings->newEmptyEntity();

        if ($this->request->is('post')) {
            $healthReading = $this->HealthReadings->patchEntity($healthReading, $this->request->getData());
            $healthReading->user_id = $identity->id;

            if ($this->HealthReadings->save($healthReading)) {
                $this->Flash->success(__('The health reading has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The health reading could not be saved. Please, try again.'));
        }

        $users = $this->Users->find('list', limit: 200)->all();
        $this->set(compact('healthReading', 'users'));
    }

    /**
     * PATIENT: edit their own reading
     */
    public function edit($id = null)
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new UnauthorizedException('Please sign in.');
        }

        $healthReading = $this->HealthReadings->get($id);


        if ($this->request->is(['patch', 'post', 'put'])) {
            $healthReading = $this->HealthReadings->patchEntity($healthReading, $this->request->getData());
            if ($this->HealthReadings->save($healthReading)) {
                $this->Flash->success(__('The health reading has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The health reading could not be saved. Please, try again.'));
        }

        $users = $this->Users->find('list', limit: 200)->all();
        $this->set(compact('healthReading', 'users'));
    }

    /**
     * PATIENT: delete their own reading
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new UnauthorizedException('Please sign in.');
        }

        $healthReading = $this->HealthReadings->get($id);

        if ($this->HealthReadings->delete($healthReading)) {
            $this->Flash->success(__('The health reading has been deleted.'));
        } else {
            $this->Flash->error(__('The health reading could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * CLINICIAN: view readings for a specific patient
     * PATIENT: if they land here, allow only when $patientId is them (or null)
     */
    public function patientReadings($patientId = null)
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new UnauthorizedException('Please sign in.');
        }

        $role = $identity->role ?? 'user';


        if ($role !== 'clinician') {
            $targetId = $patientId ?? $identity->id;
            if ((int)$targetId !== (int)$identity->id) {
                throw new ForbiddenException('You can only view your own readings.');
            }

            $patient = $this->Users->get($identity->id, fields: ['id', 'first_name', 'last_name', 'email']);
            $query = $this->HealthReadings->find()
                ->where(['HealthReadings.user_id' => $identity->id])
                ->order(['HealthReadings.created' => 'DESC']);

            $healthReadings = $this->paginate($query);

            $this->set(compact('healthReadings', 'patient'));
            return $this->render('patient_readings');
        }

        // Clinician flow
        if ($patientId === null) {
            throw new NotFoundException('Patient id is required.');
        }

        $patient = $this->Users->find()
            ->select(['id', 'first_name', 'last_name', 'email', 'clinician_id'])
            ->where(['Users.id' => $patientId])
            ->firstOrFail();

        // Only allow clinicians assigned to this patient
        if ((int)$patient->clinician_id !== (int)$identity->id) {
            throw new ForbiddenException('You are not assigned to this patient.');
        }

        $query = $this->HealthReadings->find()
            ->where(['HealthReadings.user_id' => $patient->id])
            ->order(['HealthReadings.created' => 'DESC']);

        $healthReadings = $this->paginate($query);

        $this->set(compact('healthReadings', 'patient'));
        return $this->render('patient_readings');
    }

    /**
     * Global layout switching
     */
    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);

        $user = $this->request->getAttribute('identity');
        if ($user) {
            if (($user->role ?? null) === 'clinician') {
                $this->viewBuilder()->setLayout('clinician_dashboard');
            } else {
                $this->viewBuilder()->setLayout('patient_dashboard');
            }
        }
    }
}
