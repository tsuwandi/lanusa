<?php

class StockLocalController extends Controller
{
	public function actionSummary()
	{
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$warehouseId = (isset($_GET['WarehouseId'])) ? $_GET['WarehouseId'] : 1;

		$stockLocalSummary = new StockLocalSummary($product->search());
		$stockLocalSummary->setupLoading();
		$stockLocalSummary->setupPaging($pageSize, $currentPage);
		$stockLocalSummary->setupSorting();
		
		$this->render('summary', array(
			'product' => $product,
			'stockLocalSummary' => $stockLocalSummary,
			'branch' => $branch,
			'currentSort' => $currentSort,
			'warehouseId' => $warehouseId,
		));
	}
}
