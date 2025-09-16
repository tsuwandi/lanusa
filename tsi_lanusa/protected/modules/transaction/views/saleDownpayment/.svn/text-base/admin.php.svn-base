<h1>Kelola Data Uang Muka Penjualan</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'saleDownpayment-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$saleDownpayment,
	'columns'=>array(
		array(
                    'name' => 'cn_ordinal',
                    'header' => 'Uang Muka #',
                    'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleDownpayment, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                    '<div style="display: inline-block"> &nbsp; /' . SaleDownpayment::CN_CONSTANT . '/ &nbsp; </div>' .
                                    '<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                    '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                    '<div style="display: inline-block">' . CHtml::activeTextField($saleDownpayment, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                    'value' => '$data->getCodeNumber(SaleDownpayment::CN_CONSTANT)',
                    'htmlOptions' => array('style' => 'width: 200px'),
                ),
		'date',
		array(
			'name' => 'customer_id',
			'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'name'),
			'value' => '$data->customer->company',
		),
		array(
			'name' => 'account_id',
			'filter' => CHtml::listData(Account::model()->findAll(), 'id', 'name'),
			'value' => '$data->account->name',
		),
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
