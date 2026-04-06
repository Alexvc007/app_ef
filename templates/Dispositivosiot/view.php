<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Dispositivosiot $dispositivosiotEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Dispositivosiot'), ['action' => 'edit', $dispositivosiotEntity->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Dispositivosiot'), ['action' => 'delete', $dispositivosiotEntity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dispositivosiotEntity->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Dispositivosiot'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Dispositivosiot'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="dispositivosiot view content">
            <h3><?= h($dispositivosiotEntity->tipo) ?></h3>
            <table>
                <tr>
                    <th><?= __('Tipo') ?></th>
                    <td><?= h($dispositivosiotEntity->tipo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ubicacion') ?></th>
                    <td><?= h($dispositivosiotEntity->ubicacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= h($dispositivosiotEntity->estado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mac Address') ?></th>
                    <td><?= h($dispositivosiotEntity->mac_address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($dispositivosiotEntity->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ultima Conexion') ?></th>
                    <td><?= h($dispositivosiotEntity->ultima_conexion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($dispositivosiotEntity->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($dispositivosiotEntity->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Descripcion') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($dispositivosiotEntity->descripcion)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>