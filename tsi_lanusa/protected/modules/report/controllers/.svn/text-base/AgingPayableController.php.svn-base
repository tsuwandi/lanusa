<?php

class AgingPayableController extends Controller
{
	public function actionSummary()
	{
		$purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

		$agingPayableSummary = new AgingPayableSummary($purchaseInvoice->search());
		$agingPayableSummary->setupLoading();
		$agingPayableSummary->setupPaging($pageSize, $currentPage);
		$agingPayableSummary->setupSorting();
		$agingPayableSummary->setupFilter($startDate, $endDate, $supplierId);
		
		$this->render('summary', array(
			'purchaseInvoice' => $purchaseInvoice,
			'agingPayableSummary' => $agingPayableSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'supplierId' => $supplierId,
		));
	}
	
	public function reportTotalPayable($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->totalPurchase;

		return $grandTotal;
	}
}
