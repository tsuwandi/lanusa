<?php

class PurchaseReceiptController extends Controller
{
	public function actionSummary()
	{
		$purchaseReceipt = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());	
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

		$purchaseReceiptSummary = new PurchaseReceiptSummary($purchaseReceipt->search());
		$purchaseReceiptSummary->setupLoading();
		$purchaseReceiptSummary->setupPaging($pageSize, $currentPage);
		$purchaseReceiptSummary->setupSorting();
		$purchaseReceiptSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'purchaseReceipt' => $purchaseReceipt,
			'purchaseReceiptSummary' => $purchaseReceiptSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'supplierId'=>$supplierId,
		));
	}
}
