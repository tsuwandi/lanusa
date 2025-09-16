<?php

class PurchaseReturnController extends Controller
{
	public function actionSummary()
	{
		$purchaseReturnHeader = Search::bind(new PurchaseReturnHeader('search'), isset($_GET['PurchaseReturnHeader']) ? $_GET['PurchaseReturnHeader'] : array());	
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

		$purchaseReturnSummary = new PurchaseReturnSummary($purchaseReturnHeader->search());
		$purchaseReturnSummary->setupLoading();
		$purchaseReturnSummary->setupPaging($pageSize, $currentPage);
		$purchaseReturnSummary->setupSorting();
		$purchaseReturnSummary->setupFilter($startDate, $endDate, $supplierId);
		
		$this->render('summary', array(
			'purchaseReturnHeader' => $purchaseReturnHeader,
			'purchaseReturnSummary' => $purchaseReturnSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'supplierId' => $supplierId,
		));
	}

	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->grandTotal;

		return $grandTotal;
	}

}
