<?php
$this->breadcrumbs=array(
	'Invoice'=>array('/transaction/saleInvoice/create'),
	'View',
);?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$saleInvoice,
	'attributes'=>array(
		array(
			'label'=>'Invoice #',
			'value'=>$saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>$saleInvoice->date,
		),
		array(
			'label'=>'Pengiriman #',
			'value'=>$deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Customer',
			'value'=>$deliveryHeader->customer->company,
		),
		array(
			'label'=>'Board',
			'value'=>$board->name,
		),
		array(
			'label'=>'Catatan',
			'value'=>$saleInvoice->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'invoice-detail-grid',
	'dataProvider'=>new CArrayDataProvider($saleInvoice->deliveryHeader->deliveryDetails),
	'columns'=>array(
		'product.name: Nama Barang',
		'product.size: Ukuran',
		'quantity: Jumlah',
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
	<?php echo CHtml::link('Print', array('memo', 'id'=>$saleInvoice->id), array('target'=>'_blank')); ?>
	<?php if (!TaxConnectionChecking::isCurrentConnectionSecondary()): ?>
		<?php echo CHtml::link('Print Faktur Pajak', array('taxform', 'id'=>$saleInvoice->id), array('target'=>'_blank')); ?>
	<?php endif; ?>
</div>