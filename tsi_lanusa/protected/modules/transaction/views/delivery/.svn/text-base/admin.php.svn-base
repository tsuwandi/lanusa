<h1>Kelola Data Pengiriman Barang</h1>
	<div id="link">
		<?php echo CHtml::link('Create', array('create')); ?>
	</div>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'delivery-grid',
    'dataProvider' => $dataProvider,
    'filter' => $delivery,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Pengiriman #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($delivery, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . DeliveryHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($delivery, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(DeliveryHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        'date',
        array(
            'name' => 'warehouse_id',
            'filter' => CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'),
            'value' => '$data->warehouse->name',
        ),
        array(
            'name' => 'customer_id',
            'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'name'),
            'value' => '$data->customer->name',
        ),
		
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
        array(
            'class' => 'CButtonColumn',
			'template'=>'{view}{update}{delete}',
        ),
    ),
));
?>
