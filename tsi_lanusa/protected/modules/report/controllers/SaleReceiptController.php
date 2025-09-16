<?php

class SaleReceiptController extends Controller
{
	public function actionSummary()
	{
		$saleReceipt = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

//		$dataProvider = $receipt->search();
//		$dataProvider->criteria->compare('customer_id', $customerId);
//		$dataProvider->criteria->with = array('customer');
//
//		$page = array('size' => $pageSize, 'current' => $currentPage);
//		$date = array('attribute' => 't.date', 'start' => $startDate, 'end' => $endDate);
//
//		$sort = new CSort(get_class($receipt));
//		$sort->attributes = array('date');
//			$sort->attributes = array('date', 'customer.name');
//
//		$dataProvider = ReportHelper::finalizeDataProvider($dataProvider, $page, $sort, $date);
		$saleReceiptSummary = new SaleReceiptSummary($saleReceipt->search());
		$saleReceiptSummary->setupLoading();
		$saleReceiptSummary->setupPaging($pageSize, $currentPage);
		$saleReceiptSummary->setupSorting();
		$saleReceiptSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'saleReceipt' => $saleReceipt,
			'saleReceiptSummary' => $saleReceiptSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
		));
	}
}
