<?php

class AdjustmentController extends SelectionController
{
	public function actionSummary()
	{
		$adjustmentHeader = Search::bind(new AdjustmentHeader('search'), isset($_GET['AdjustmentHeader']) ? $_GET['AdjustmentHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);

		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$adjustmentSummary = new AdjustmentSummary($adjustmentHeader->search());
		$adjustmentSummary->setupLoading();
		$adjustmentSummary->setupPaging($pageSize, $currentPage);
		$adjustmentSummary->setupSorting();
		$adjustmentSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'adjustmentHeader' => $adjustmentHeader,
			'adjustmentSummary' => $adjustmentSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
}
