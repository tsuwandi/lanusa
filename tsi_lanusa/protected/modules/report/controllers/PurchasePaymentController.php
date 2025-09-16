<?php

class PurchasePaymentController extends Controller
{
	public function actionSummary()
	{
		$purchasePaymentHeader = Search::bind(new PurchasePaymentHeader('search'), isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : array());	
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$number= (isset($_GET['Number'])) ? $_GET['Number'] : '';
		$supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

		$purchasePaymentSummary = new PurchasePaymentSummary($purchasePaymentHeader->search());
		$purchasePaymentSummary->setupLoading();
		$purchasePaymentSummary->setupPaging($pageSize, $currentPage);
		$purchasePaymentSummary->setupSorting();
		$purchasePaymentSummary->setupFilter($startDate, $endDate, $supplierId);
		
		$this->render('summary', array(
			'purchasePaymentHeader' => $purchasePaymentHeader,
			'purchasePaymentSummary' => $purchasePaymentSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'number' => $number,
			'supplierId' => $supplierId,
		));
	}
	
	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->amountPaid;

		return $grandTotal;
	}
}
