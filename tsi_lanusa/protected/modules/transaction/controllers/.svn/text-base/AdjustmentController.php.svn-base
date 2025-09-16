<?php

class AdjustmentController extends SelectionController
{

	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'create' || $filterChain->action->id === 'view' || $filterChain->action->id === 'ajaxHtmlAddProduct' || $filterChain->action->id === 'ajaxHtmlUpdateAllProduct' || $filterChain->action->id === 'ajaxHtmlRemoveProduct')
		{
			if (!(Yii::app()->user->checkAccess('ntWarehouseCreate') || Yii::app()->user->checkAccess('tWarehouseCreate') || Yii::app()->user->checkAccess('tsWarehouseCreate')))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

	public function actionCreate()
	{
		$adjustment = $this->instantiate(null);

		$adjustment->header->admin_id = Yii::app()->user->id;

		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$dataProvider = $product->search();
		$dataProvider->criteria->with = array(
			'category:resetScope',
			'type:resetScope',
			'brand:resetScope',
			'material:resetScope',
			'discMaterial:resetScope',
			'bodyType:resetScope',
			'connection:resetScope',
			'grade:resetScope',
			'classification:resetScope',
			'thickness:resetScope',
			'variety:resetScope',
			'connectionMaterial:resetScope',
			'parameter:resetScope',
			'range:resetScope',
			'handling:resetScope',
			'bellow:resetScope',
			'unit:resetScope',
		);

		if (isset($_POST['Submit']))
		{
			$this->loadState($adjustment);
			$adjustment->generateCodeNumber($adjustment->header->branch_id, date('m'), date('y'));
			
			if ($adjustment->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $adjustment->header->id));
		}

		$this->render('create', array(
			'adjustment' => $adjustment,
			'product' => $product,
			'dataProvider' => $dataProvider,
		));
	}

	public function actionView($id)
	{
		$adjustment = $this->loadModel($id);

		$warehouse = $adjustment->warehouse(array('scopes' => 'resetScope'));
		$branch = $adjustment->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('adjustment_header_id', $adjustment->id);
		$detailsDataProvider = new CActiveDataProvider('AdjustmentDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'product:resetScope'=>array(
				'with'=>array('unit:resetScope'),
			),
		);
		
		$this->render('view', array(
			'adjustment' => $adjustment,
			'warehouse' => $warehouse,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
		));
	}

	public function actionAjaxHtmlAddProduct($nt, $id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$adjustment = $this->instantiate($id);

			$this->loadState($adjustment);

			if (isset($_POST['ProductId']))
			{
				$adjustment->addDetail($_POST['ProductId']);
			}

			$this->renderPartial('_detail', array(
				'adjustment' => $adjustment,
			));
		}
	}
	
	public function actionAjaxJsonDifference($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$adjustment = $this->instantiate($id);

			$this->loadState($adjustment);
			
			$quantityDifference = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $adjustment->details[$index]->getQuantityDifference($_POST['AdjustmentHeader']['warehouse_id'])));

			echo CJSON::encode(array(
				'quantityDifference'=>$quantityDifference,
			));
		}
	}

	public function actionAjaxHtmlRemoveProduct($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$adjustment = $this->instantiate($id);

			$this->loadState($adjustment);

			$adjustment->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'adjustment' => $adjustment,
			));
		}
	}

	public function actionAjaxHtmlUpdateAllProduct($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$adjustment = $this->instantiate($id);

			$this->loadState($adjustment);

			$adjustment->updateProducts();

			$this->renderPartial('_detail', array(
				'adjustment' => $adjustment,
			));
		}
	}
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$adjustment = $this->instantiate($id);

			$this->loadState($adjustment);
			
			$adjustment->generateCodeNumber($adjustment->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($adjustment->header->getCodeNumber(AdjustmentHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

	public function instantiate($id)
	{
		if (empty($id))
			$adjustment = new Adjustment(new AdjustmentHeader(), array());
		else
		{
			$adjustmentHeader = $this->loadModel($id);
			$adjustment = new Adjustment($adjustmentHeader, $adjustmentHeader->adjustmentDetails);
		}

		return $adjustment;
	}

	public function loadModel($id)
	{
		$model = AdjustmentHeader::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	protected function loadState($adjustment)
	{
		if (isset($_POST['AdjustmentHeader']))
		{
			$adjustment->header->attributes = $_POST['AdjustmentHeader'];
		}
		if (isset($_POST['AdjustmentDetail']))
		{
			foreach ($_POST['AdjustmentDetail'] as $item)
			{
				$detail = new AdjustmentDetail();
				$detail->attributes = $item;
				$adjustment->details[] = $detail;
			}
		}
		else
			$adjustment->details = array();
	}
}
