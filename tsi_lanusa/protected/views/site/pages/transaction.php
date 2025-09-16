<?php
$this->pageTitle = Yii::app()->name . ' - Lanusa';
$this->breadcrumbs = array(
	'Lanusa',
);
?>
<h1>Transaksi</h1>

<div class="form">        
	<fieldset>
		<legend>Pembelian</legend>
		<ul style="display: table-cell">
			<?php if (Yii::app()->user->checkAccess('tPurchaseCreate') || Yii::app()->user->checkAccess('tsPurchaseCreate')): ?>
				<li><?php echo CHtml::link('Pemesanan Pembelian', array('/transaction/purchase/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tReceiveCreate') || Yii::app()->user->checkAccess('tsReceiveCreate')): ?>
				<li><?php echo CHtml::link('Penerimaan Barang', array('/transaction/receive/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tPurchaseReturnCreate') || Yii::app()->user->checkAccess('tsPurchaseReturnCreate')): ?>
				<li><?php echo CHtml::link('Retur Pembelian', array('/transaction/purchaseReturn/create')); ?><br/><br/></li>
			<?php endif; ?>
		</ul>
	</fieldset>

	<fieldset>
		<legend>Gudang</legend>
		<ul style="display: table-cell">
			<?php if (Yii::app()->user->checkAccess('tWarehouseCreate') || Yii::app()->user->checkAccess('tsWarehouseCreate')): ?>
				<li><?php echo CHtml::link('Stok Adjustment', array('/transaction/adjustment/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tWarehouseCreate') || Yii::app()->user->checkAccess('tsWarehouseCreate')): ?>
				<li><?php echo CHtml::link('Transfer', array('/transaction/transfer/create')); ?><br/><br/></li>
			<?php endif; ?>
		</ul>
	</fieldset>

	<fieldset>
		<legend>Penjualan</legend>
		<ul style="display: table-cell">
			<?php if (Yii::app()->user->checkAccess('tDeliveryCreate') || Yii::app()->user->checkAccess('tsDeliveryCreate')): ?>
				<li><?php echo CHtml::link('Inden Barang', array('/transaction/indent/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tSalesDownpaymentCreate') || Yii::app()->user->checkAccess('tsSalesDownpaymentCreate')): ?>
				<li><?php echo CHtml::link('Uang Muka Penjualan', array('/transaction/saleDownpayment/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tDeliveryCreate') || Yii::app()->user->checkAccess('tsDeliveryCreate')): ?>
				<li><?php echo CHtml::link('Pengiriman Barang', array('/transaction/delivery/create')); ?><br/><br/></li>
			<?php endif; ?>
			<?php if (Yii::app()->user->checkAccess('tSalesReturnCreate') || Yii::app()->user->checkAccess('tsSalesReturnCreate')): ?>
				<li><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/create')); ?><br/><br/></li>
			<?php endif; ?>

		</ul>
	</fieldset>
</div>
