<?php

class DeliveryController extends SelectionController
{

    public function filters()
    {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain)
    {
        if ($filterChain->action->id === 'create' || $filterChain->action->id === '/completion/customer' || $filterChain->action->id === 'ajaxHtmlAddProduct' || $filterChain->action->id === 'ajaxJsonDiscountTaxTotal' || $filterChain->action->id === 'ajaxJsonDownpaymentTaxTotal' || $filterChain->action->id === 'ajaxJsonGrandTotal' || $filterChain->action->id === 'ajaxHtmlRemoveProduct' || $filterChain->action->id === 'ajaxJsonTaxTotal' || $filterChain->action->id === 'ajaxJsonTotal' || $filterChain->action->id === 'ajaxHtmlUpdateAllProduct' || $filterChain->action->id === 'memo' || $filterChain->action->id === 'view')
        {
            if (!(Yii::app()->user->checkAccess('ntDeliveryCreate') || Yii::app()->user->checkAccess('ntDeliveryEdit') || Yii::app()->user->checkAccess('tDeliveryCreate') || Yii::app()->user->checkAccess('tDeliveryEdit') || Yii::app()->user->checkAccess('tsDeliveryCreate') || Yii::app()->user->checkAccess('tsDeliveryEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin')
        {
            if (!(Yii::app()->user->checkAccess('ntDeliveryEdit') || Yii::app()->user->checkAccess('tDeliveryEdit') || Yii::app()->user->checkAccess('tsDeliveryEdit')))
                $this->redirect(array('/site/login'));
        }
        $filterChain->run();
    }

    public function actionCreate()
    {
        $delivery = $this->instantiate(null);

        $delivery->header->admin_id = Yii::app()->user->id;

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
            $this->loadState($delivery);
			$delivery->generateCodeNumber($delivery->header->branch_id, date('m'), date('y'));
			
            if ($delivery->save(Yii::app()->db))
			{
				Yii::app()->session['DeliveryMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $delivery->header->id));
			}
        }

        $this->render('create', array(
            'delivery' => $delivery,
            'product' => $product,
			'dataProvider' => $dataProvider,
        ));
    }
	
	public function actionUpdate($id)
    {
        $delivery = $this->instantiate($id);

        $delivery->header->admin_id = Yii::app()->user->id;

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
            $this->loadState($delivery);
            if ($delivery->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $delivery->header->id));
        }

        $this->render('update', array(
            'delivery' => $delivery,
            'product' => $product,
			'dataProvider' => $dataProvider,
        ));
    }
	
    public function actionView($id)
    {
        $delivery = $this->loadModel($id);
		
		$customer = $delivery->customer(array('scopes' => 'resetScope'));
		$warehouse = $delivery->warehouse(array('scopes' => 'resetScope'));
		$branch = $delivery->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('delivery_header_id', $delivery->id);
		$detailsDataProvider = new CActiveDataProvider('DeliveryDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'product:resetScope'=>array(
				'with'=>array('unit:resetScope'),
			),
		);

        $this->render('view', array(
            'delivery' => $delivery,
			'customer' => $customer,
			'warehouse' => $warehouse,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $deliveryHeader = $this->loadModel($id);
            if ($deliveryHeader !== null)
            {
                $deliveryHeader->is_inactive = ActiveRecord::INACTIVE;
                $deliveryHeader->update(array('is_inactive'));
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
            if (!(isset(Yii::app()->session['DeliveryMemoAllowed']) && Yii::app()->session['DeliveryMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('DeliveryMemoAllowed');

        $delivery = $this->loadModel($id);
		
		$customer = $delivery->customer(array('scopes' => 'resetScope'));
		$warehouse = $delivery->warehouse(array('scopes' => 'resetScope'));
		$branch = $delivery->branch(array('scopes' => 'resetScope'));
		$admin = $delivery->admin(array('scopes' => 'resetScope'));
		
		$deliveryDetails = $delivery->deliveryDetails(array(
			'with' => array(
				'product:resetScope' => array(
					'with' => 'unit:resetScope',
				),
			),
		));

//        $deliveryHeaderText = ($delivery->is_non_tax) ? '' : 'PT. LANUSA';
//        $deliveryCustomer = ($delivery->is_non_tax) ? $delivery->customer->name : $delivery->customer->company;

        $this->render('memo', array(
            'delivery' => $delivery,
			'branch' => $branch,
			'admin' => $admin,
			'customer' => $customer,
			'warehouse' => $warehouse,
			'deliveryDetails' => $deliveryDetails,
//            'deliveryHeaderText' => $deliveryHeaderText,
//            'deliveryCustomer' => $deliveryCustomer,
        ));
    }

    public function actionAdmin()
    {
        $delivery = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $delivery->normalizeCnMonthBy($cnMonth);
                
        $dataProvider = $delivery->search();
		$dataProvider->criteria->with = array(
			'customer:resetScope',
			'warehouse:resetScope',
		);

        $this->render('admin', array(
            'delivery' => $delivery,
            'dataProvider' => $dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlAddProduct($id, $nt)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            if (isset($_POST['ProductId']))
                $delivery->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'delivery' => $delivery,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $delivery->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'delivery' => $delivery,
            ));
        }
    }

    public function actionAjaxHtmlUpdateAllProduct($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $this->renderPartial('_detail', array(
                'delivery' => $delivery,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $unitPrice = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery->details[$index], 'unit_price')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->subTotal));
            $discount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedDiscount));
            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal));

            echo CJSON::encode(array(
                'unitPrice' => $unitPrice,
                'total' => $total,
                'subTotal' => $subTotal,
                'discount' => $discount,
                'tax' => $tax,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonDiscountTaxTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $discount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedDiscount));
            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal));

            echo CJSON::encode(array(
                'discount' => $discount,
                'tax' => $tax,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonTaxTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal));

            echo CJSON::encode(array(
                'tax' => $tax,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonDownpaymentTaxTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $downpayment = CHtml::listOptions('', CHtml::listData(SaleDownpayment::model()->findAllByAttributes(array('customer_id' => $delivery->header->customer_id), array('condition' => "id NOT IN (SELECT COALESCE(sale_downpayment_id, 0) FROM " . DeliveryHeader::model()->tableName() . " WHERE sale_downpayment_id <> ALL (SELECT COALESCE(sale_downpayment_id, 0) FROM " . DeliveryHeader::model()->tableName() . " WHERE id = :id))", 'params' => array(':id' => $delivery->header->id))), 'id', 'amount'), array('empty' => ''));
            $delivery->header->sales_downpayment_id = '';
            $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedTax));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal));

            echo CJSON::encode(array(
                'downpayment' => $downpayment,
                'tax' => $tax,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $delivery = $this->instantiate($id);

            $this->loadState($delivery);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
            ));
        }
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$delivery = $this->instantiate($id);

			$this->loadState($delivery);
			
			$delivery->generateCodeNumber($delivery->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($delivery->header->getCodeNumber(DeliveryHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $delivery = new Delivery(new DeliveryHeader(), array());
        else
        {
            $deliveryHeader = $this->loadModel($id);
            $delivery = new Delivery($deliveryHeader, $deliveryHeader->deliveryDetails);
        }

        return $delivery;
    }

    public function loadModel($id)
    {
        $model = DeliveryHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState($delivery)
    {
        if (isset($_POST['DeliveryHeader']))
        {
            $delivery->header->attributes = $_POST['DeliveryHeader'];
        }
        if (isset($_POST['DeliveryDetail']))
        {
            foreach ($_POST['DeliveryDetail'] as $i => $item)
            {
                if (isset($delivery->details[$i]))
                    $delivery->details[$i]->attributes = $item;
                else
                {
                    $detail = new DeliveryDetail();
                    $detail->attributes = $item;
                    $delivery->details[] = $detail;
                }
            }
            if (count($_POST['DeliveryDetail']) < count($delivery->details))
                array_splice($delivery->details, $i + 1);
        }
        else
            $delivery->details = array();
    }
}
