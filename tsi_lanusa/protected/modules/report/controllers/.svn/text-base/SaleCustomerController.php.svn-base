<?php

class SaleCustomerController extends Controller
{
	public function actionSummary()
	{
		$customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$saleCustomerSummary = new SaleCustomerSummary($customer->search());
		$saleCustomerSummary->setupLoading();
		$saleCustomerSummary->setupPaging($pageSize, $currentPage);
		$saleCustomerSummary->setupSorting();
		$saleCustomerSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'customer' => $customer,
			'saleCustomerSummary' => $saleCustomerSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
}
