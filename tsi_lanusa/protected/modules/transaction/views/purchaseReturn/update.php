<?php
$this->breadcrumbs = array(
	'Purchase Return'=>array('admin'),
	'Create',
);

?>

<h1>Revisi Retur Pembelian Barang</h1>

<?php echo $this->renderPartial('_form', array('purchaseReturn' => $purchaseReturn, 'purchaseInvoice' => $purchaseInvoice, 'cnMonth' => strtoupper($cnMonth), 'dataProvider' => $dataProvider, 'product' => $product)); ?>