<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Dispositivosiot Entity
 *
 * @property int $id
 * @property string $tipo
 * @property string $ubicacion
 * @property string $estado
 * @property string $mac_address
 * @property \Cake\I18n\DateTime|null $ultima_conexion
 * @property string|null $descripcion
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class Dispositivosiot extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'tipo' => true,
        'ubicacion' => true,
        'estado' => true,
        'mac_address' => true,
        'ultima_conexion' => true,
        'descripcion' => true,
        'created' => true,
        'modified' => true,
    ];
}
