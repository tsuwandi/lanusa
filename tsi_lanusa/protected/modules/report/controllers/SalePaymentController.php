<?php

class SalePaymentController extends Controller
{
	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->amountPaid;

		return $grandTotal;
	}

	public function actionSummary()
	{
		$salePaymentHeader = Search::bind(new SalePaymentHeader('search'), isset($_GET['SalePaymentHeader']) ? $_GET['SalePaymentHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

		$salePaymentSummary = new SalePaymentSummary($salePaymentHeader->search());
		$salePaymentSummary->setupLoading();
		$salePaymentSummary->setupPaging($pageSize, $currentPage);
		$salePaymentSummary->setupSorting();
		$salePaymentSummary->setupFilter($startDate, $endDate, $customerId);
		
		$this->render('summary', array(
			'salePaymentHeader' => $salePaymentHeader,
			'salePaymentSummary' => $salePaymentSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
		));
	}
}
