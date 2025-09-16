<?php

class SaleChequeController extends Controller
{
	public function actionSummary()
	{
		$saleCheque = Search::bind(new SaleCheque('search'), isset($_GET['SaleCheque']) ? $_GET['SaleCheque'] : array());	
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';
	
		$saleChequeSummary = new SaleChequeSummary($saleCheque->search());
		$saleChequeSummary->setupLoading();
		$saleChequeSummary->setupPaging($pageSize, $currentPage);
		$saleChequeSummary->setupSorting();
		$saleChequeSummary->setupFilter($startDate, $endDate, $customerId);
		
		$this->render('summary', array(
			'saleCheque' => $saleCheque,
			'saleChequeSummary' => $saleChequeSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
		));
	}
}
