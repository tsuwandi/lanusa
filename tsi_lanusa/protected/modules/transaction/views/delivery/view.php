<?php
$this->breadcrumbs = array(
    'Delivery' => array('/transaction/delivery/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $delivery,
    'attributes' => array(
        array(
            'label' => 'Pengiriman #',
            'value' => $delivery->getCodeNumber(DeliveryHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => $delivery->date,
        ),
        array(
            'label' => 'Gudang',
            'value' => $warehouse->name,
        ),
        array(
            'label' => 'Pengirim',
            'value' => $delivery->driver,
        ),
        array(
            'label' => 'No. Kendaraan',
            'value' => $delivery->plate_number,
        ),
        array(
            'label' => 'Customer',
            'value' => $customer->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => $delivery->note,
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
    'id' => 'delivery-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'product_name: Nama Barang',
        'product.size: Ukuran',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'product.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'discount: Diskon (%)',
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>


	<div id="link">
		<?php echo CHtml::link('Create', array('create')); ?>
		<?php echo CHtml::link('Manage', array('admin')); ?>
		<?php echo CHtml::link('Print', array('memo', 'id' => $delivery->id), array('target' => '_blank')); ?>
	</div>