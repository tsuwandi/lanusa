<h1>Kelola Data Tanda Terima Pembelian Barang</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'purchaseReceipt-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$purchaseReceipt,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Tanda Terima Pembelian #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseReceipt, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . PurchaseReceiptHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($purchaseReceipt, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		array(
			'name' => 'supplier_id',
			'filter' => CHtml::listData(Supplier::model()->findAll(), 'id', 'company'),
			'value' => '$data->supplier->company',
		),
		
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->Status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
