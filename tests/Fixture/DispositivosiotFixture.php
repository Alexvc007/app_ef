<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DispositivosiotFixture
 */
class DispositivosiotFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'dispositivosiot';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'tipo' => 'Lorem ipsum dolor sit amet',
                'ubicacion' => 'Lorem ipsum dolor sit amet',
                'estado' => 'Lorem ipsum dolor ',
                'mac_address' => 'Lorem ipsum dol',
                'ultima_conexion' => '2026-04-05 21:21:43',
                'descripcion' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => '2026-04-05 21:21:43',
                'modified' => '2026-04-05 21:21:43',
            ],
        ];
        parent::init();
    }
}
