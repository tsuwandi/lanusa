<?php

class StockController extends Controller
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

		$stockSummary = new StockSummary($product->search());
		$stockSummary->setupLoading();
		$stockSummary->setupPaging($pageSize, $currentPage);
		$stockSummary->setupSorting();
//		$stockSummary->setupFilter($startDate, $endDate);
		if (isset($_GET['SaveExcel']))
			$this->saveToExcel($stockSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));
		
		$this->render('summary', array(
			'product' => $product,
			'stockSummary' => $stockSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
//            'warehouseId'=>$warehouseId,
		));
	}

	protected function reportStockBeginning($dataProvider, $startDate)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->getStockBeginning($startDate);

		return $grandTotal;
	}

	protected function reportStockEnding($dataProvider, $endDate)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->getStockEnding($endDate);

		return $grandTotal;
	}

	protected function reportStockIn($dataProvider, $startDate, $endDate)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->getStockIn($startDate, $endDate);

		return $grandTotal;
	}

	protected function reportStockOut($dataProvider, $startDate, $endDate)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->getStockOut($startDate, $endDate);

		return $grandTotal;
	}
}
