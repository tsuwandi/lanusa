<?php

class SaleReturnController extends Controller
{
	public function actionSummary()
	{
		$salesReturnHeader = Search::bind(new SaleReturnHeader('search'), isset($_GET['SaleReturnHeader']) ? $_GET['SaleReturnHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

		$saleReturnSummary = new SaleReturnSummary($salesReturnHeader->search());
		$saleReturnSummary->setupLoading();
		$saleReturnSummary->setupPaging($pageSize, $currentPage);
		$saleReturnSummary->setupSorting();
		$saleReturnSummary->setupFilter($startDate, $endDate, $customerId);
		
		$this->render('summary', array(
			'saleReturnHeader' => $salesReturnHeader,
			'saleReturnSummary' => $saleReturnSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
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
