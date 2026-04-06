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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dispositivosiotEntity->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dispositivosiotEntity->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Dispositivosiot'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="dispositivosiot form content">
            <?= $this->Form->create($dispositivosiotEntity) ?>
            <fieldset>
                <legend><?= __('Edit Dispositivosiot') ?></legend>
                <?php
                    echo $this->Form->control('tipo');
                    echo $this->Form->control('ubicacion');
                    echo $this->Form->control('estado');
                    echo $this->Form->control('mac_address');
                    echo $this->Form->control('ultima_conexion', ['empty' => true]);
                    echo $this->Form->control('descripcion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
