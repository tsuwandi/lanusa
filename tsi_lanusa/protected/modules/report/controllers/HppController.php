<?php

class HppController extends Controller
{
	public function actionSummary()
	{
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);

		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

//		$dataProvider = $product->search();
////                $dataProvider->criteria->join = "INNER JOIN (".SqlViewGenerator::globalStock().") v ON t.id = v.product_id";
//		$dataProvider->criteria->with = array('category');
////                $dataProvider->criteria->addCondition("v.quantity_current > 0");
//
//		$page = array('size' => $pageSize, 'current' => $currentPage);
//
//		$sort = new CSort(get_class($product));
//		$sort->attributes = array('t.name', 'category.name');
//
//		$dataProvider = ReportHelper::finalizeDataProvider($dataProvider, $page, $sort);

//                $warehouseId = (isset($_GET['WarehouseId'])) ? $_GET['WarehouseId'] : 1;
		$hppSummary = new HppSummary($product->search());
		$hppSummary->setupLoading();
		$hppSummary->setupPaging($pageSize, $currentPage);
		$hppSummary->setupSorting();
		
		$this->render('summary', array(
			'product' => $product,
			'hppSummary' => $hppSummary,
			'branch' => $branch,
			'currentSort' => $currentSort,
//                        'warehouseId'=>$warehouseId,
		));
	}
}
