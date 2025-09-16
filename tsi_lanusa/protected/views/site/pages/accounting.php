<?php
$this->pageTitle = Yii::app()->name . ' - Lanusa';
$this->breadcrumbs = array(
    'Lanusa',
);
Yii::app()->clientScript->registerScript('transaction', "
	if (!document.getElementById('accounting-ul').getElementsByTagName('li').length)
		document.getElementById('accounting-fieldset').style.display = 'none';
");
?>
<h1>Transaksi Akuntansi</h1>

<div class="form">  
    <fieldset id="accounting-fieldset">
        <legend>Keuangan Pembelian</legend>
        <ul id="accounting-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tAccountingCreate')): ?>
                <li><?php echo CHtml::link('Penerimaan Faktur Pembelian', array('/transaction/purchaseInvoice/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Tanda Terima Pembelian', array('/transaction/purchaseReceipt/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Pengeluaran Giro Pembelian', array('/transaction/purchaseCheque/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Pembayaran Pembelian', array('/transaction/purchasePayment/create')); ?><br/><br/></li>
            <?php endif; ?>
        </ul>
    </fieldset>
    <fieldset>
        <legend>Keuangan Penjualan</legend>
        <ul id="accounting-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tInvoiceCreate')): ?>
                <li><?php echo CHtml::link('Invoice', array('/transaction/saleInvoice/create')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tAccountingCreate')): ?>
                <li><?php echo CHtml::link('Penerimaan Tanda Terima Penjualan', array('/transaction/saleReceipt/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Penerimaan Giro', array('/transaction/saleCheque/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Pelunasan Penjualan', array('/transaction/salePayment/create')); ?><br/><br/></li>
            <?php endif; ?>
        </ul>
    </fieldset>
    <!-- <fieldset>
        <legend>Akuntansi</legend>
        <ul id="accounting-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tAccountingCreate')): ?>
                <li><?php echo CHtml::link('Pengeluaran Kas', array('/transaction/expense/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Penerimaan Kas', array('/transaction/deposit/create')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Pengeluaran Bank', array('/transaction/expense/create', 'bank' => 1)); ?><br/><br/></li>
                <li><?php echo CHtml::link('Penerimaan Bank', array('/transaction/deposit/create', 'bank' => 1)); ?><br/><br/></li>
                <li><?php echo CHtml::link('Jurnal Penyesuaian', array('/transaction/journalVoucher/create')); ?><br/><br/></li>
            <?php endif; ?>
        </ul>
    </fieldset> -->
</div>
