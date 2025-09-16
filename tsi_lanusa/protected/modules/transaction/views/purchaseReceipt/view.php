<?php
$this->breadcrumbs = array(
    'PurchaseReceipt' => array('/transaction/purchaseReceipt/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseReceipt,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima Pembelian #',
            'value' => $purchaseReceipt->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => $purchaseReceipt->date,
        ),
        array(
            'label' => 'Supplier',
            'value' => $supplier->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => $purchaseReceipt->note,
        ),
        array(
            'label' => 'Branch',
            'value' => $branch->name,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchaseReceipt-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
			'name' => 'cn_ordinal',
			'header' => 'Invoice Pembelian #',
			'value' => '$data->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
        'purchaseInvoice.date: Tanggal',
        'purchaseInvoice.purchaseHeader.supplier.company: Supplier',
        array(
            'header' => 'Total',
            'value' => 'number_format($data->purchaseInvoice->totalPurchase, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'memo: Memo',
    ),
));
?>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseReceipt->id), array('target' => '_blank')); ?>
</div>