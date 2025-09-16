<?php
$this->breadcrumbs=array(
	'Input Data Deposit'=>array('create'),
	'Manage',
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('indent-header-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Deposit</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'indent-header-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$deposit,
	'columns'=>array(
		array(
                    'name' => 'cn_ordinal',
                    'header' => 'Pemasukan #',
                    'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($deposit, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                    '<div style="display: inline-block"> &nbsp; /' . DepositHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                                    '<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                    '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                    '<div style="display: inline-block">' . CHtml::activeTextField($deposit, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                    'value' => '$data->getCodeNumber(DepositHeader::CN_CONSTANT)',
                    'htmlOptions' => array('style' => 'width: 200px'),
                ),
		'date',
		array(
			'name' => 'account_id',
			'filter' => CHtml::listData(Account::model()->findAll(), 'id', 'name'),
			'value' => '$data->account->name',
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