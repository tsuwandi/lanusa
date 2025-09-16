<h1>Kelola Data Pembayaran Penjualan Barang</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id' => 'sale-payment-grid',
	'dataProvider' => $dataProvider,
	'filter' => $salePayment,
	'columns' => array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Pembayaran #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($salePayment, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . SalePaymentHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($salePayment, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(SalePaymentHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 200px'),
		),
		'date',
		array(
			'header' => 'Customer',
			'filter' => CHtml::dropDownList('CustomerId', $customerId, CHtml::listData(Customer::model()->resetScope()->findAll(), 'id', 'company'), array('empty'=>'')),
			'value' => '($data->saleReceiptHeader->customer === null) ? "" : $data->saleReceiptHeader->customer->company',
		),
		array(
			'name' => 'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive'),
			'value' => '$data->Status',
		),
		array(
			'class' => 'CButtonColumn',
			'template' => '{view}{update}{delete}',
		),
	),
)); ?>
