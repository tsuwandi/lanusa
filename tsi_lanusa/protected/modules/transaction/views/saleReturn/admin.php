<h1>Kelola Data Retur Penjualan Barang</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'return-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$saleReturn,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Retur #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleReturn, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . SaleReturnHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($saleReturn, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(SaleReturnHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		array(
			'name' => 'warehouse_id',
			'filter' => CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'),
			'value' => '$data->warehouse->name',
		),
		array(
			'header' => 'Customer',
			'filter' => CHtml::dropDownList('CustomerId', $customerId, CHtml::listData(Customer::model()->findAll(), 'id', 'name'), array('empty'=>'')),
			'value' => '$data->saleInvoice->deliveryHeader->customer->name',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
