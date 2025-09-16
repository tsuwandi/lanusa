<?php
$this->pageTitle = Yii::app()->name . ' - Lanusa';
$this->breadcrumbs = array(
    'Lanusa',
);
Yii::app()->clientScript->registerScript('transaction', "
    if (!document.getElementById('purchase-ul').getElementsByTagName('li').length)
        document.getElementById('purchase-fieldset').style.display = 'none';
    if (!document.getElementById('warehouse-ul').getElementsByTagName('li').length)
        document.getElementById('warehouse-fieldset').style.display = 'none';
    if (!document.getElementById('sales-ul').getElementsByTagName('li').length)
        document.getElementById('sales-fieldset').style.display = 'none';
    if (!document.getElementById('accounting-ul').getElementsByTagName('li').length)
        document.getElementById('accounting-fieldset').style.display = 'none';
");
?>
<h1>Laporan Transaksi</h1>

<?php //$this->renderPartial('/site/_mode', array('view' => 'report')); ?>

<div class="form">        
    <fieldset id="purchase-fieldset">
        <legend>Pembelian</legend>
        <ul id="purchase-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tPurchaseReport') || Yii::app()->user->checkAccess('tsPurchaseReport')): ?>
                <li> <?php echo CHtml::link('Pemesanan Pembelian', array('/report/purchase/summary')); ?><br/><br/></li>
            <?php endif; ?> 	
            <?php if (Yii::app()->user->checkAccess('tReceiveReport') || Yii::app()->user->checkAccess('tsReceiveReport')): ?>
                <li> <?php echo CHtml::link('Penerimaan Barang', array('/report/receive/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tPurchaseReturnReport') || Yii::app()->user->checkAccess('tsPurchaseReturnReport')): ?>
                <li> <?php echo CHtml::link('Retur Pembelian', array('/report/purchaseReturn/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tPurchasePaymentReport') || Yii::app()->user->checkAccess('tsPurchasePaymentReport')): ?>
                <li> <?php echo CHtml::link('Pembayaran Pembelian', array('/report/purchasePayment/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <li><?php echo CHtml::link('Tanda Terima Pembelian', array('/report/purchaseReceipt/summary')); ?><br/><br/></li>
            <li><?php echo CHtml::link('Pengeluaran Giro Pembelian', array('/report/purchaseCheque/summary')); ?><br/><br/></li>
            <li><?php echo CHtml::link('Pembelian Barang per Item (Summary)', array('/report/purchaseItems/summary')); ?><br/><br/></li>
            <li><?php echo CHtml::link('Penerimaan Barang per Item (Summary)', array('/report/receiveItem/summary')); ?><br/><br/></li>
<!--            <li><?php //echo CHtml::link('History(Summary)', array('/report/history/summary')); ?><br/><br/></li>-->
        </ul>
    </fieldset>

    <fieldset id="warehouse-fieldset">
        <legend>Gudang</legend>
        <ul id="warehouse-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tWarehouseReport') || Yii::app()->user->checkAccess('tsWarehouseReport')): ?>
                <li><?php echo CHtml::link('Stok Adjustment', array('/report/adjustment/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stok per Gudang', array('/report/stockLocal/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stok Gudang Global', array('/report/stockGlobal/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stok Gudang Summary', array('/report/stock/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stok', array('/report/inventory/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (TaxConnectionChecking::isCurrentConnectionSecondary() && Yii::app()->user->checkAccess('tsWarehouseReport')): ?>
                <li><?php echo CHtml::link('Stok Transfer', array('/report/transfer/summary')); ?><br/><br/></li>
            <?php endif; ?>
        </ul>
    </fieldset>

    <fieldset id="sales-fieldset">
        <legend>Penjualan</legend>
        <ul id="sales-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tInvoiceReport') || Yii::app()->user->checkAccess('tsInvoiceReport')): ?>
                <li><?php echo CHtml::link('Inden Barang Penjualan', array('/report/indent/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tSalesDownpaymentReport') || Yii::app()->user->checkAccess('tsSalesDownpaymentReport')): ?>
                <li><?php echo CHtml::link('Uang Muka Penjualan', array('/report/saleDownpayment/summary')); ?><br/><br/></li>
            <?php endif; ?>  
            <?php if (Yii::app()->user->checkAccess('tDeliveryReport') || Yii::app()->user->checkAccess('tsDeliveryReport')): ?>
                <li><?php echo CHtml::link('Pengiriman Barang', array('/report/delivery/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tSalesReturnReport') || Yii::app()->user->checkAccess('tsSalesReturnReport')): ?>
                <li><?php echo CHtml::link('Retur Penjualan', array('/report/saleReturn/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tAccountingReport') || Yii::app()->user->checkAccess('tsAccountingReport')): ?>
                <li><?php echo CHtml::link('Rekap Tanda Terima Penjualan', array('/report/saleReceipt/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Rekap Giro Penjualan', array('/report/saleCheque/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Pembayaran Penjualan', array('/report/salePayment/summary')); ?><br/><br/></li>
            <?php endif; ?>
            <?php if (Yii::app()->user->checkAccess('tInvoiceReport') || Yii::app()->user->checkAccess('tsInvoiceReport')): ?>
                <li><?php echo CHtml::link('Penjualan Barang', array('/report/saleInvoice/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Penjualan Barang per Pelanggan (Summary)', array('/report/saleCustomer/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Penjualan Barang per Item (Summary)', array('/report/saleItem/summary')); ?><br/><br/></li>
            <?php endif; ?>
        </ul>
    </fieldset>

    <fieldset id="accounting-fieldset">
        <legend>Keuangan</legend>
        <ul id="accounting-ul" style="display: table-cell">
            <?php if (Yii::app()->user->checkAccess('tAccountingReport') || Yii::app()->user->checkAccess('tsAccountingReport')): ?>
                <li><?php echo CHtml::link('Pengiriman Barang (dengan harga)', array('/report/deliveryPrice/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Daftar Piutang Pelanggan', array('/report/agingSchedule/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Daftar Hutang Supplier', array('/report/agingPayable/summary')); ?><br/><br/></li>
                <!-- <li><?php //echo CHtml::link('Buku Kas / Bank', array('/report/bankbook/summary')); ?><br/><br/></li>
                <li><?php //echo CHtml::link('Journal Voucher', array('/report/journalVoucher/summary')); ?><br/><br/></li>
                <li><?php //echo CHtml::link('Balance Sheet', array('/report/balanceSheet/summary')); ?><br/><br/></li>
                <li><?php //echo CHtml::link('Harga Pokok Penjualan', array('/report/hpp/summary')); ?><br/><br/></li>
                <li><?php //echo CHtml::link('Laba/Rugi', array('/report/profitLoss/summary')); ?><br/><br/></li> -->
            <?php endif; ?>
        </ul>
    </fieldset>
</div>
