<h1>Kelola Data Tanda Terima Penjualan</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'receipt-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$saleReceipt,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Tanda Terima Penjualan #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleReceipt, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . SaleReceiptHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($saleReceipt, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		array(
			'name' => 'customer_id',
			'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'company'),
			'value' => '$data->customer->company',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
