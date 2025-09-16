<?php

class AgingScheduleController extends Controller
{
	public function actionSummary()
	{
		$invoiceHeader = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

		$agingScheduleSummary = new AgingScheduleSummary($invoiceHeader->search());
		$agingScheduleSummary->setupLoading();
		$agingScheduleSummary->setupPaging($pageSize, $currentPage);
		$agingScheduleSummary->setupSorting();
		$agingScheduleSummary->setupFilter($startDate, $endDate, $customerId);
		
		$this->render('summary', array(
			'invoiceHeader' => $invoiceHeader,
			'agingScheduleSummary' => $agingScheduleSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
		));
	}
	
	public function reportTotalReceivable($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->totalInvoice;

		return $grandTotal;
	}
}
