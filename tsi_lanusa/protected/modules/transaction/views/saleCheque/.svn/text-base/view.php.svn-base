<?php
$this->breadcrumbs = array(
    'Sale Cheque' => array('/transaction/saleCheque/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleCheque,
    'attributes' => array(
        array(
            'label' => 'Branch',
            'value' => $branch->name,
        ),
        array(
            'label' => 'Giro #',
            'value' => $saleCheque->getCodeNumber(SaleCheque::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal Terima',
            'value' => $saleCheque->receive_date,
        ),
        array(
            'label' => 'Tanggal Jatuh Tempo',
            'value' => $saleCheque->due_date,
        ),
        array(
            'label' => 'Customer',
            'value' => $saleReceiptHeader->customer->company,
        ),
        array(
            'label' => 'Penjualan #',
            'value' => $saleReceiptHeader->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal Penjualan',
            'value' => $saleReceiptHeader->date,
        ),
        array(
            'label' => 'Giro / Cek #',
            'value' => $saleCheque->cheque_number,
        ),
        array(
            'label' => 'Bank',
            'value' => $saleCheque->bank,
        ),
        array(
            'label' => 'Jumlah (Rp)',
            'value' => number_format($saleCheque->amount, 2),
        ),
        array(
            'label' => 'Catatan',
            'value' => $saleCheque->note,
        ),
    ),
));
?>

<br />

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print Cheque Order', array('memo', 'id' => $saleCheque->id), array('target' => '_blank')); ?>
</div>