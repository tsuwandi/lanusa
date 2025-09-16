<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="language" content="en" />

	<!-- blueprint CSS framework -->
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />
	<!--[if lt IE 8]>
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
	<![endif]-->

	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />

	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
</head>

<body>

<div class="container" id="page">

	<div id="header">
		<div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>
	</div><!-- header -->

	<div id="mainmenu">
		<?php $this->widget('zii.widgets.CMenu',array(
			'items'=>array(
				array('label'=>'Master', 'url'=>array('/site/page', 'view'=>'master'), 'visible'=>Yii::app()->user->checkAccess('master')),
				array('label'=>'User Account', 'url'=>array('/admin/admin/admin'), 'visible'=>Yii::app()->user->checkAccess('administrator')),
                array('label'=>'Transaksi', 'url'=>array('/site/page', 'view'=>'transaction'), 'visible'=>Yii::app()->user->checkAccess('tPurchaseCreate')||Yii::app()->user->checkAccess('tsPurchaseCreate')||Yii::app()->user->checkAccess('tReceiveCreate')||Yii::app()->user->checkAccess('tsReceiveCreate')||Yii::app()->user->checkAccess('tPurchaseReturnCreate')||Yii::app()->user->checkAccess('tsPurchaseReturnCreate')||Yii::app()->user->checkAccess('tWarehouseCreate')||Yii::app()->user->checkAccess('tsWarehouseCreate')||Yii::app()->user->checkAccess('tInvoiceCreate')||Yii::app()->user->checkAccess('tsInvoiceCreate')||Yii::app()->user->checkAccess('tSalesReturnCreate')||Yii::app()->user->checkAccess('tsSalesReturnCreate')||Yii::app()->user->checkAccess('tSalesDownpaymentCreate')||Yii::app()->user->checkAccess('tsSalesDownpaymentCreate')||Yii::app()->user->checkAccess('tDeliveryCreate')||Yii::app()->user->checkAccess('tsDeliveryCreate')),
				array('label'=>'Keuangan', 'url'=>array('/site/page', 'view'=>'accounting'), 'visible'=>Yii::app()->user->checkAccess('tInvoiceCreate')||Yii::app()->user->checkAccess('tsInvoiceCreate')||Yii::app()->user->checkAccess('tAccountingCreate')||Yii::app()->user->checkAccess('tsAccountingCreate')),
				array('label'=>'Laporan', 'url'=>array('/site/page', 'view'=>'report') , 'visible'=>Yii::app()->user->checkAccess('tPurchaseReport')||Yii::app()->user->checkAccess('tsPurchaseReport')||Yii::app()->user->checkAccess('tReceiveReport')||Yii::app()->user->checkAccess('tsReceiveReport')||Yii::app()->user->checkAccess('tPurchaseReturnReport')||Yii::app()->user->checkAccess('tsPurchaseReturnReport') ||Yii::app()->user->checkAccess('tPurchasePaymentReport')||Yii::app()->user->checkAccess('tsPurchasePaymentReport')||Yii::app()->user->checkAccess('tWarehouseReport')||Yii::app()->user->checkAccess('tsWarehouseReport')||Yii::app()->user->checkAccess('tinvoiceReport')||Yii::app()->user->checkAccess('tsinvoiceReport')||Yii::app()->user->checkAccess('tSalesDownpaymentReport')||Yii::app()->user->checkAccess('tsSalesDownpaymentReport')||Yii::app()->user->checkAccess('tDeliveryReport')||Yii::app()->user->checkAccess('tsDeliveryReport')||Yii::app()->user->checkAccess('tSalesReturnReport')||Yii::app()->user->checkAccess('tsSalesReturnReport')||Yii::app()->user->checkAccess('tAccountingReport')||Yii::app()->user->checkAccess('tsAccountingReport')||Yii::app()->user->checkAccess('tinvoiceReport')||Yii::app()->user->checkAccess('tsinvoiceReport')),
				array('label'=>'Revisi', 'url'=>array('/site/page', 'view'=>'edit'), 'visible'=>Yii::app()->user->checkAccess('tPurchaseEdit')||Yii::app()->user->checkAccess('tsPurchaseEdit')||Yii::app()->user->checkAccess('tReceiveEdit')||Yii::app()->user->checkAccess('tsReceiveEdit')||Yii::app()->user->checkAccess('tPurchaseReturnEdit')||Yii::app()->user->checkAccess('tsPurchaseReturnEdit')||Yii::app()->user->checkAccess('tPurchasePaymentEdit')||Yii::app()->user->checkAccess('tsPurchasePaymentEdit')||Yii::app()->user->checkAccess('tInvoiceEdit')||Yii::app()->user->checkAccess('tsInvoiceEdit')||Yii::app()->user->checkAccess('tDeliveryEdit')||Yii::app()->user->checkAccess('tsDeliveryEdit')||Yii::app()->user->checkAccess('tsDeliveryEdit')||Yii::app()->user->checkAccess('tSalesReturnEdit')||Yii::app()->user->checkAccess('tsSalesReturnEdit')||Yii::app()->user->checkAccess('tSalesPaymentEdit')||Yii::app()->user->checkAccess('tsSalesPaymentEdit')||Yii::app()->user->checkAccess('tAccountingEdit')||Yii::app()->user->checkAccess('tsAccountingEdit')),
				array('label'=>'Login', 'url'=>array('/site/login'), 'visible'=>Yii::app()->user->isGuest),
				array('label'=>'Logout ('.Yii::app()->user->name.')', 'url'=>array('/site/logout'), 'visible'=>!Yii::app()->user->isGuest, 'itemOptions'=>array('style'=>'float: right'))
			),
		)); ?>
	</div><!-- mainmenu -->
	<?php if(isset($this->breadcrumbs)):?>
		<?php $this->widget('zii.widgets.CBreadcrumbs', array(
			'links'=>$this->breadcrumbs,
		)); ?><!-- breadcrumbs -->
	<?php endif?>

	<?php echo $content; ?>

	<div id="footer">
		Copyright &copy; <?php echo date('Y'); ?> by PT. Lanusa.<br/>
		All Rights Reserved.<br/>
		Powered by <?php echo CHtml::link('Timotius Suwandi', '#'); ?>
	</div><!-- footer -->

</div><!-- page -->

</body>
</html>