<?php

class StockGlobalController extends Controller
{
	public function actionSummary()
	{
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$stockGlobalSummary = new StockGlobalSummary($product->search());
		$stockGlobalSummary->setupLoading();
		$stockGlobalSummary->setupPaging($pageSize, $currentPage);
		$stockGlobalSummary->setupSorting();
		
		$this->render('summary', array(
			'product' => $product,
			'stockGlobalSummary' => $stockGlobalSummary,
			'branch' => $branch,
			'currentSort' => $currentSort,
		));
	}
}
