<?php
$this->breadcrumbs=array(
	'Receipt'=>array('/transaction/saleReceipt/create'),
	'View',
);?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$saleReceipt,
	'attributes'=>array(
		array(
			'label'=>'Tanda Terima Penjualan #',
			'value'=>$saleReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>$saleReceipt->date,
		),
		array(
			'label'=>'Customer',
			'value'=>$customer->company,
		),
		array(
			'label'=>'Catatan',
			'value'=>$saleReceipt->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'receipt-detail-grid',
	'dataProvider'=>$detailsDataProvider,
	'columns'=>array(
		array(
			'header'=>'Invoice #',
			'value'=>'$data->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)',
		),
		'saleInvoice.date: Tanggal',
		'saleInvoice.deliveryHeader.customer.company: Customer',
		array(
			'header'=>'Total(Rp)',
			'value'=>'number_format($data->saleInvoice->totalInvoice, 2)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		'memo: Memo',
	),
)); ?>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$saleReceipt->id), array('target'=>'_blank')); ?>
</div>
