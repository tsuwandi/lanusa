<h1>Kelola Data Penerimaan Giro</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'cheque-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$saleCheque,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Penerimaan Giro #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleCheque, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . SaleCheque::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($saleCheque, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(SaleCheque::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'receive_date',
		'due_date',
		array(
			'header' => 'Customer',
			'filter' => CHtml::dropDownList('CustomerId', $customerId, CHtml::listData(Customer::model()->findAll(), 'id', 'name'), array('empty'=>'')),
			'value' => '$data->saleReceiptHeader->customer->company',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
