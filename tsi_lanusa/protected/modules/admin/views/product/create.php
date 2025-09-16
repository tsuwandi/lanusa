<?php
$this->breadcrumbs = array(
	'Products'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List Product', 'url'=>array('index')),
	array('label'=>'Manage Product', 'url'=>array('admin')),
);
?>

<h1>Create Product</h1>

<div id="form_div">
	<?php echo $this->renderPartial('_form', array(
		'model'=>$model,
		'specificationList'=>$specificationList,
		'listData'=>$listData,
		'action'=>CHtml::normalizeUrl(array('create')),
	)); ?>
</div>