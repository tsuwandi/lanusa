<?php

class IndentController extends SelectionController
{
	public function actionSummary()
	{
		$indentHeader = Search::bind(new IndentHeader('search'), isset($_GET['IndentHeader']) ? $_GET['IndentHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$indentSummary = new IndentSummary($indentHeader->search());
		$indentSummary->setupLoading();
		$indentSummary->setupPaging($pageSize, $currentPage);
		$indentSummary->setupSorting();
		$indentSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'indentHeader' => $indentHeader,
			'indentSummary' => $indentSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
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
