<?php

class TransferController extends SelectionController
{
	public function actionSummary()
	{
		$transferHeader = Search::bind(new TransferHeader('search'), isset($_GET['TransferHeader']) ? $_GET['TransferHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$transferSummary = new TransferSummary($transferHeader->search());
		$transferSummary->setupLoading();
		$transferSummary->setupPaging($pageSize, $currentPage);
		$transferSummary->setupSorting();
		$transferSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'transferHeader' => $transferHeader,
			'transferSummary' => $transferSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
}
