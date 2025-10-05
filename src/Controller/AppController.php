<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {

        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Authorization.Authorization');
        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/5/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        // for all controllers in our application, make index and view
        // actions public, skipping the authentication check
        $this->Authentication->addUnauthenticatedActions(['index', 'view', 'forgotPassword']);
    }

    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);

        $user = $this->request->getAttribute('identity');
        if ($user) {

            $this->set('authUser', $user);

            if ($user->role === 'admin') {
                $this->viewBuilder()->setLayout('admin_dashboard');
            } else if ($user->role === 'clinician') {
                $this->viewBuilder()->setLayout('clinician_dashboard');
            } else if ($user->role === 'user') {
                $this->viewBuilder()->setLayout('patient_dashboard');

                // Check patient's last health readings, send notif if longer than 3 days
                $patientId = $user->get('id');
                $lastReading = $this->fetchTable('HealthReadings')
                    ->find()
                    ->where(['user_id' => $patientId])
                    ->orderBy(['created' => 'DESC'])
                    ->first();

                $needsReminder = false;
                $timeNow = new \DateTime();

                if (!$lastReading) {
                    $needsReminder = true;
                } else {
                    $diff = $timeNow->diff($lastReading->created);
                    if ($diff->days >= 3) {
                        $needsReminder = true;
                    }
                }

                $this->set('needsReminder', $needsReminder);
            } else {
                $this->set('needsReminder', false);
            }
        } else {
            $this->viewBuilder()->setLayout('landing_page');
            $this->set('needsReminder', false);
        }
    }
}
