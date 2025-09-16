<?php

class PurchaseController extends SelectionController
{
    public function filters()
    {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain)
    {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'ajaxJsonShippingTotal' || $filterChain->action->id === 'ajaxHtmlAddProduct' || $filterChain->action->id === 'ajaxHtmlRemoveProduct' || $filterChain->action->id === 'ajaxJsonDiscountTotal' || $filterChain->action->id === 'ajaxJsonTotal' || $filterChain->action->id === '/completion/supplier' || $filterChain->action->id === 'ajaxJsonTaxTotal')
        {
            if (!(Yii::app()->user->checkAccess('ntPurchaseCreate') || Yii::app()->user->checkAccess('ntPurchaseEdit') || Yii::app()->user->checkAccess('tPurchaseCreate') || Yii::app()->user->checkAccess('tPurchaseEdit') || Yii::app()->user->checkAccess('tsPurchaseCreate') || Yii::app()->user->checkAccess('tsPurchaseEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin')
        {
            if (!(Yii::app()->user->checkAccess('ntPurchaseEdit') ||Yii::app()->user->checkAccess('tPurchaseEdit') || Yii::app()->user->checkAccess('tsPurchaseEdit')))
                $this->redirect(array('/site/login'));
        }
        

        $filterChain->run();
    }
	
    public function actionCreate()
    {
        $purchase = $this->instantiate(null);

        $purchase->header->admin_id = Yii::app()->user->id;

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
            $this->loadState($purchase);
			$purchase->generateCodeNumber($purchase->header->branch_id, date('m'), date('y'));
			
            if ($purchase->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseMemoAllowed'] = true;
				$this->redirect(array('view', 'id' => $purchase->header->id));
			}
          }

        $this->render('create', array(
            'purchase'=>$purchase,
            'product'=>$product,
			'dataProvider' => $dataProvider,
        ));
    }
	
    public function actionUpdate($id)
    {
        $purchase = $this->instantiate($id);

        $purchase->header->admin_id = Yii::app()->user->id;
		
		$supplier = $purchase->header->supplier(array('scopes' => 'resetScope'));
		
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
			$this->loadState($purchase);
			if ($purchase->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $purchase->header->id));
        }

        $this->render('update', array(
            'purchase'=>$purchase,
            'product'=>$product,
			'supplier'=>$supplier,
			'dataProvider' => $dataProvider,
        ));
    }

    public function actionView($id)
    {
        $purchase = $this->loadModel($id);
		
		$supplier = $purchase->supplier(array('scopes' => 'resetScope'));
		$branch = $purchase->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('purchase_header_id', $purchase->id);
		$detailsDataProvider = new CActiveDataProvider('PurchaseDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'product:resetScope'=>array(
				'with'=>array('unit:resetScope'),
			),
		);

        $this->render('view', array(
            'purchase'=>$purchase,
			'supplier'=>$supplier,
			'branch'=>$branch,
			'detailsDataProvider'=>$detailsDataProvider,
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $purchaseHeader = $this->loadModel($id);
            if ($purchaseHeader !== null)
            {
                $purchaseHeader->is_inactive = ActiveRecord::INACTIVE;
                $purchaseHeader->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionMemo($id)
    {
        if (!(Yii::app()->user->checkAccess('administrator')))
        {
            if (!(isset(Yii::app()->session['PurchaseMemoAllowed']) && Yii::app()->session['PurchaseMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('PurchaseMemoAllowed');

        $purchase = $this->loadModel($id);
		
		$supplier = $purchase->supplier(array('scopes' => 'resetScope'));
		$branch = $purchase->branch(array('scopes' => 'resetScope'));
		
		$purchaseDetails = $purchase->purchaseDetails(array(
			'with' => array(
				'product:resetScope' => array(
					'with' => 'unit:resetScope',
				),
			),
		));


//        $purchaseHeaderText = ($purchase->is_non_tax) ? '' : 'PT. Galatech';
//        $purchaseSupplier = ($purchase->is_non_tax) ? $purchase->supplier->name : $purchase->supplier->company;

        $this->render('memo', array(
            'purchase'=>$purchase,
			'supplier'=>$supplier,
			'branch'=>$branch,
			'purchaseDetails'=>$purchaseDetails,
//            'purchaseSupplier'=>$purchaseSupplier,
//            'purchaseHeaderText'=>$purchaseHeaderText,
        ));
    }

    public function actionAdmin()
    {
        $purchase = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchase->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $purchase->search();
		$dataProvider->criteria->with = array(
			'supplier:resetScope',
		);

        $this->render('admin', array(
            'purchase'=>$purchase,
            'dataProvider'=>$dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlAddProduct($id, $nt)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            if (isset($_POST['ProductId']))
                $purchase->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'purchase' => $purchase,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $purchase->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchase' => $purchase,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $unitPrice = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchase->details[$index], 'unit_price')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchase->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->subTotal));
            $discount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->calculatedDiscount));
            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->grandTotal));

            echo CJSON::encode(array(
                'unitPrice'=>$unitPrice,
                'total'=>$total,
                'subTotal'=>$subTotal,
                'discount'=>$discount,
                'tax'=>$tax,
                'grandTotal'=>$grandTotal,
            ));
        }
    }

    public function actionAjaxJsonDiscountTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $discount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->calculatedDiscount));
            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->grandTotal));

            echo CJSON::encode(array(
                'discount'=>$discount,
                'tax'=>$tax,
                'grandTotal'=>$grandTotal,
            ));
        }
    }

    public function actionAjaxJsonTaxTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->grandTotal));

            echo CJSON::encode(array(
                'tax'=>$tax,
                'grandTotal'=>$grandTotal,
            ));
        }
    }

	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$purchase = $this->instantiate($id);

			$this->loadState($purchase);
			
			$purchase->generateCodeNumber($purchase->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($purchase->header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}
	
    public function actionAjaxJsonShippingTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->grandTotal));

            echo CJSON::encode(array(
                'grandTotal'=>$grandTotal,
            ));
        }
    }
	
    public function instantiate($id)
    {
        if (empty($id))
            $purchase = new Purchase(new PurchaseHeader(), array());
        else
        {
            $purchaseHeader = $this->loadModel($id);
            $purchase = new Purchase($purchaseHeader, $purchaseHeader->purchaseDetails);
        }

        return $purchase;
    }
	
    public function loadModel($id)
    {
        $model = PurchaseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }
	
    public function loadState($purchase)
    {
        if (isset($_POST['PurchaseHeader']))
        {
            $purchase->header->attributes = $_POST['PurchaseHeader'];
        }
        if (isset($_POST['PurchaseDetail']))
        {
            foreach ($_POST['PurchaseDetail'] as $i => $item)
            {
                if (isset($purchase->details[$i]))
                    $purchase->details[$i]->attributes = $item;
                else
                {
                    $detail = new PurchaseDetail();
                    $detail->attributes = $item;
                    $purchase->details[] = $detail;
                }
            }
        if (count($_POST['PurchaseDetail']) < count($purchase->details))
            array_splice($purchase->details, $i + 1);
        }
        else
            $purchase->details = array();
    }
}
