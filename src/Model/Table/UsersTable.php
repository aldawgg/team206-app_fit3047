<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @property \App\Model\Table\EnquiriesTable&\Cake\ORM\Association\HasMany $Enquiries
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\User> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\User> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Enquiries', [
            'foreignKey' => 'user_id',
        ]);

        $this->belongsTo('Clinicians', [
            'className'    => 'Users',
            'foreignKey'   => 'clinician_id',
            'propertyName' => 'clinician',
            'joinType'     => 'LEFT',
            'conditions'   => ['Clinicians.role' => 'clinician'],
        ]);

        $this->hasMany('Patients', [
            'className'    => 'Users',
            'foreignKey'   => 'clinician_id',
            'propertyName' => 'patients',
            'conditions'   => ['Patients.role' => 'user'],
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        // Password: optional on update.
        $validator
            ->scalar('password')
            ->maxLength('password', 96)
            ->requirePresence('password', 'create')
            ->allowEmptyString('password', 'update')
            ->add('password', 'notBlankOnCreate', [
                'rule' => 'notBlank',
                'on' => function ($context) {
                    return $context['newRecord'];
                },
                'message' => 'Password is required',
            ])
            ->add('password', 'minLengthWhenProvided', [
                'rule' => ['minLength', 8],
                'message' => 'Password must have at least 8 characters',
                'on' => function ($context) {
                    return !empty($context['data']['password']); // only when changing password
                },
            ])
            ->add('password', 'mustContainNumber', [
                'rule' => function ($value) {
                    return (bool)preg_match('/\d/', (string)$value);
                },
                'message' => 'Password must contain at least 1 number',
                'on' => function ($context) {
                    return !empty($context['data']['password']);
                },
            ])
            ->add('password', 'mustContainLetter', [
                'rule' => function ($value) {
                    return (bool)preg_match('/[A-Za-z]/', (string)$value);
                },
                'message' => 'Password must have at least 1 character',
                'on' => function ($context) {
                    return !empty($context['data']['password']);
                },
            ]);

// Confirm password
        $validator
            ->requirePresence('password_confirm', 'create')
            ->allowEmptyString('password_confirm', 'update')
            ->add('password_confirm', 'match', [
                'rule' => ['compareWith', 'password'],
                'message' => 'Both passwords must match',
                'on' => function ($context) {
                    // run on create OR when a new password was submitted
                    return $context['newRecord'] || !empty($context['data']['password']);
                },
            ]);


        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 120)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 120)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->notEmptyString('role')
            ->requirePresence('role', 'create');

        $validator
            ->uuid('nonce')
            ->maxLength('nonce', 128)
            ->allowEmptyString('nonce');

        $validator
            ->dateTime('nonce_expiry')
            ->allowEmptyDateTime('nonce_expiry');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);
        $rules->add($rules->existsIn(['clinician_id'], 'Clinicians'));

        return $rules;
    }
}
