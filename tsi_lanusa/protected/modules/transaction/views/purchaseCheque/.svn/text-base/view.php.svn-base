<?php
$this->breadcrumbs = array(
    'Purchase Cheque' => array('/transaction/purchaseCheque/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseCheque,
    'attributes' => array(
        array(
            'label' => 'Branch',
            'value' => $branch->name,
        ),
        array(
            'label' => 'Pengeluaran giro #',
            'value' => $purchaseCheque->getCodeNumber(PurchaseCheque::CN_CONSTANT),
        ),
        array(
            'label' => 'Issue Date',
            'value' => $purchaseCheque->issue_date,
        ),
        array(
            'label' => 'Due Date',
            'value' => $purchaseCheque->due_date,
        ),
		array(
            'label' => 'Supplier',
            'value' => $purchaseReceiptHeader->supplier->company,
        ),
		array(
            'label' => 'Faktur Pembelian #',
            'value' => $purchaseReceiptHeader->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Bank',
            'value' => $purchaseCheque->bank,
        ),
        array(
            'label' => 'Nomor Giro #',
            'value' => $purchaseCheque->cheque_number,
        ),
        array(
            'label' => 'Jumlah (Rp)',
            'value' => number_format($purchaseCheque->amount, 2),
        ),
        array(
            'label' => 'Catatan',
            'value' => $purchaseCheque->note,
        ),
        
    ),
));
?>

<br/>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id' => $purchaseCheque->id), array('target' => '_blank')); ?>
</div>