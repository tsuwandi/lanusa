<?php

class SaleDownpaymentController extends Controller
{
	public function actionSummary()
	{
		$saleDownpayment = Search::bind(new SaleDownpayment('search'), isset($_GET['SaleDownpayment']) ? $_GET['SaleDownpayment'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$saleDownpaymentSummary = new SaleDownpaymentSummary($saleDownpayment->search());
		$saleDownpaymentSummary->setupLoading();
		$saleDownpaymentSummary->setupPaging($pageSize, $currentPage);
		$saleDownpaymentSummary->setupSorting();
		$saleDownpaymentSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'saleDownpayment' => $saleDownpayment,
			'saleDownpaymentSummary' => $saleDownpaymentSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
}
