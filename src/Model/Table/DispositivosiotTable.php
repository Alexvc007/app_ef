<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Dispositivosiot Model
 *
 * @method \App\Model\Entity\Dispositivosiot newEmptyEntity()
 * @method \App\Model\Entity\Dispositivosiot newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Dispositivosiot> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Dispositivosiot get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Dispositivosiot findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Dispositivosiot patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Dispositivosiot> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Dispositivosiot|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Dispositivosiot saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Dispositivosiot>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Dispositivosiot>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Dispositivosiot>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Dispositivosiot> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Dispositivosiot>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Dispositivosiot>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Dispositivosiot>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Dispositivosiot> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DispositivosiotTable extends Table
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

        $this->setTable('dispositivosiot');
        $this->setDisplayField('tipo');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('tipo')
            ->maxLength('tipo', 50)
            ->requirePresence('tipo', 'create')
            ->notEmptyString('tipo');

        $validator
            ->scalar('ubicacion')
            ->maxLength('ubicacion', 100)
            ->requirePresence('ubicacion', 'create')
            ->notEmptyString('ubicacion');

        $validator
            ->scalar('estado')
            ->maxLength('estado', 20)
            ->requirePresence('estado', 'create')
            ->notEmptyString('estado');

        $validator
            ->scalar('mac_address')
            ->maxLength('mac_address', 17)
            ->requirePresence('mac_address', 'create')
            ->notEmptyString('mac_address')
            ->add('mac_address', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('ultima_conexion')
            ->allowEmptyDateTime('ultima_conexion');

        $validator
            ->scalar('descripcion')
            ->allowEmptyString('descripcion');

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
        $rules->add($rules->isUnique(['mac_address']), ['errorField' => 'mac_address']);

        return $rules;
    }
}
