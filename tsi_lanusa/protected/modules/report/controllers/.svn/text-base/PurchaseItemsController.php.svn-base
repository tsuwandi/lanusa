<?php

class PurchaseItemsController extends Controller
{
	public function actionSummary()
	{
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$purchaseItemSummary = new PurchaseItemSummary($product->search());
		$purchaseItemSummary->setupLoading($startDate, $endDate);
		$purchaseItemSummary->setupPaging($pageSize, $currentPage);
		$purchaseItemSummary->setupSorting();
//		$purchaseItemSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'product' => $product,
			'purchaseItemSummary' => $purchaseItemSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
}
