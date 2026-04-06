<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'idUsuarios' => 1,
                'nombre' => 'Lorem ipsum dolor sit amet',
                'apellido' => 'Lorem ipsum dolor ',
                'correo' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-04-02 13:06:43',
                'modified' => '2026-04-02 13:06:43',
                'password' => 'Lorem ipsum dolor sit amet',
                'language' => 'Lorem ip',
                'ci' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
