<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Http\Client\Message;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HealthReadings Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\HealthReading newEmptyEntity()
 * @method \App\Model\Entity\HealthReading newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\HealthReading> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HealthReading get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\HealthReading findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\HealthReading patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\HealthReading> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\HealthReading|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\HealthReading saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\HealthReading>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HealthReading>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HealthReading>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HealthReading> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HealthReading>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HealthReading>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HealthReading>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HealthReading> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HealthReadingsTable extends Table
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

        $this->setTable('health_readings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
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
            ->decimal('forced_vital_capacity')
            ->requirePresence('forced_vital_capacity', 'create')
            ->notEmptyString('forced_vital_capacity')
            ->add('forced_vital_capacity', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 10) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->decimal('forced_expiratory_volume')
            ->requirePresence('forced_expiratory_volume', 'create')
            ->notEmptyString('forced_expiratory_volume')
            ->add('forced_expiratory_volume', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 10) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->nonNegativeInteger('oxygen_saturation_level')
            ->requirePresence('oxygen_saturation_level', 'create')
            ->notEmptyString('oxygen_saturation_level')
            ->add('oxygen_saturation_level', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 100) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);
        $validator
            ->nonNegativeInteger('respiratory_rate')
            ->requirePresence('respiratory_rate', 'create')
            ->notEmptyString('respiratory_rate')
            ->add('respiratory_rate', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 70) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->nonNegativeInteger('blood_pressure')
            ->requirePresence('blood_pressure', 'create')
            ->notEmptyString('blood_pressure')
            ->add('blood_pressure', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 300) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->nonNegativeInteger('blood_oxygen_saturation')
            ->requirePresence('blood_oxygen_saturation', 'create')
            ->notEmptyString('blood_oxygen_saturation')
            ->add('blood_oxygen_saturation', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 100) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->nonNegativeInteger('heart_rate')
            ->requirePresence('heart_rate', 'create')
            ->notEmptyString('heart_rate')
            ->add('heart_rate', 'custom', [
                'rule' => function($value, $context) {
                    if ($value > 160) {
                        return 'Value exceeds the limit';
                    }
                    return true;
                },
            ]);

        $validator
            ->boolean('fatigue')
            ->allowEmptyString('fatigue');

        $validator
            ->boolean('chest_tightness')
            ->allowEmptyString('chest_tightness');

        $validator
            ->boolean('wheezing')
            ->allowEmptyString('wheezing');

        $validator
            ->boolean('trouble_breathing')
            ->allowEmptyString('trouble_breathing');

        $validator
            ->uuid('user_id')
            ->notEmptyString('user_id');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
