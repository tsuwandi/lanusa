<?php

class BalanceSheetController extends Controller
{
	public function actionSummary()
	{
		$accountCategoryTypes = AccountCategoryType::model()->findAll("id IN ( 1, 2)");

		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');

		$this->render('summary', array(
			'accountCategoryTypes' => $accountCategoryTypes,
			'startDate' => $startDate,
			'endDate' => $endDate,
		));
	}
}
