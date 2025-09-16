<?php

class DeliveryPriceController extends SelectionController
{
	public function actionSummary()
	{
		$deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$deliveryPriceSummary = new DeliveryPriceSummary($deliveryHeader->search());
		$deliveryPriceSummary->setupLoading();
		$deliveryPriceSummary->setupPaging($pageSize, $currentPage);
		$deliveryPriceSummary->setupSorting();
		$deliveryPriceSummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'deliveryHeader' => $deliveryHeader,
			'deliveryPriceSummary' => $deliveryPriceSummary,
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
?>
