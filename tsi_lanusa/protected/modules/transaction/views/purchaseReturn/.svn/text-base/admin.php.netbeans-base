<h1>Kelola Data Retur Pembelian Barang</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'return-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$purchaseReturn,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Retur #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseReturn, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . PurchaseReturnHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($purchaseReturn, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(PurchaseReturnHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		array(
			'name' => 'warehouse_id',
			'filter' => CHtml::dropDownList('WarehouseId', $warehouseId, CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty'=>'')),
			'value' => '$data->warehouse->name',
		),
		array(
			'header' => 'Supplier',
			'filter' => CHtml::dropDownList('SupplierId', $supplierId, CHtml::listData(Supplier::model()->findAll(), 'id', 'name'), array('empty'=>'')),
			'value' => '$data->purchaseInvoice->purchaseHeader->supplier->name',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
