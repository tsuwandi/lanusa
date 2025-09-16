<?php
$this->breadcrumbs=array(
    'Purchase' => array('/transaction/purchase/create'),
    'View',
);?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data'=>$purchase,
    'attributes'=>array(
		array(
            'label' => 'Branch',
            'value'=>$branch->name,
        ),
        array(
            'label'=>'Pembelian #',
            'value'=>$purchase->getCodeNumber(PurchaseHeader::CN_CONSTANT),
        ),
        array(
            'label'=>'Tanggal',
            'value'=>$purchase->date,
        ),
        array(
            'label'=>'Supplier',
            'value'=>$supplier->company,
        ),
        array(
            'label'=>'Catatan',
            'value'=>$purchase->note,
        ),
    ),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id'=>'purchase-detail-grid',
    'dataProvider'=>$detailsDataProvider,
    'columns'=>array(
        'product.name: Nama Barang',
        'product.size: Ukuran',
        array(
            'header'=>'Jumlah',
            'value'=>'number_format($data->quantity, 0)',
            'htmlOptions'=>array(
                'style'=>'text-align: right',
            ),
        ),
        'product.unit.name: Satuan',
        array(
            'header'=>'Harga Satuan',
            'value'=>'number_format($data->unit_price, 2)',
            'htmlOptions'=>array(
                'style'=>'text-align: right',
            ),
        ),
        array(
            'header'=>'Diskon (%)',
            'value'=>'number_format($data->discount, 2)',
            'htmlOptions'=>array(
                'style'=>'text-align: center',
            ),
        ),
        array(
            'header'=>'Total',
            'value'=>'number_format($data->total, 2)',
            'htmlOptions'=>array(
                'style'=>'text-align: right',
            ),
        ),
    ),
)); ?>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$purchase->id), array('target'=>'_blank')); ?>
</div>