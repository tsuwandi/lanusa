<h1>Kelola Data Penerimaan Barang</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'receive-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$receive,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Penerimaan #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($receive, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . ReceiveHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($receive, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(ReceiveHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		'reference',
		array(
			'name' => 'warehouse_id',
			'filter' => CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'),
			'value' => '$data->warehouse->name',
		),
		array(
			'header' => 'Supplier',
			'filter' => CHtml::dropDownList('SupplierId', $supplierId, CHtml::listData(Supplier::model()->findAll(), 'id', 'company'), array('empty'=>'')),
			'value' => '$data->purchaseHeader->supplier->company',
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
