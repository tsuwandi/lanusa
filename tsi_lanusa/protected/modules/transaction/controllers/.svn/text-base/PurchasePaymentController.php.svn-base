<?php

class PurchasePaymentController extends SelectionController
{
    public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'create' || $filterChain->action->id === 'addPaymentAjax' || $filterChain->action->id === 'paymentAjaxData' || $filterChain->action->id === 'ajaxHtmlRemovePayment' || $filterChain->action->id === 'resetPaymentAjax' || $filterChain->action->id === 'ajaxJsonSummary' || $filterChain->action->id === 'view')
		{
			if (!(Yii::app()->user->checkAccess('ntPurchasePaymentCreate') || Yii::app()->user->checkAccess('ntPurchasePaymentEdit') || Yii::app()->user->checkAccess('tPurchasePaymentCreate') || Yii::app()->user->checkAccess('tPurchasePaymentEdit') || Yii::app()->user->checkAccess('tsPurchasePaymentCreate') || Yii::app()->user->checkAccess('tsPurchasePaymentEdit')))
				$this->redirect(array('/site/login'));
		}
		if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin')
		{
			if (!(Yii::app()->user->checkAccess('ntPurchasePaymentEdit') || Yii::app()->user->checkAccess('tPurchasePaymentEdit') || Yii::app()->user->checkAccess('tsPurchasePaymentEdit')))
				$this->redirect(array('/site/login'));
		}

		$filterChain->run();
	}

    public function actionCreate()
    {
        $purchasePayment = $this->instantiate(null);

        $purchasePayment->header->admin_id = Yii::app()->user->id;

        $purchaseReceiptHeader = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$purchaseReceiptDataProvider = $purchaseReceiptHeader->searchByPurchasePayment();
		$purchaseReceiptDataProvider->criteria->with = array(
			'supplier:resetScope',
		);
		
        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
		$accountDataProvider = $account->search();
		$accountDataProvider->criteria->with = array(
			'accountCategory:resetScope',
		);

        if (isset($_POST['Submit']))
        {
            $this->loadState($purchasePayment);
			$purchasePayment->generateCodeNumber($purchasePayment->header->branch_id, date('m'), date('y'));
			
			if ($purchasePayment->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $purchasePayment->header->id));
        }

        $this->render('create', array(
            'purchasePayment' => $purchasePayment,
            'purchaseReceiptHeader' => $purchaseReceiptHeader,
            'account' => $account,
			'cnMonth' => strtoupper($cnMonth),
			'purchaseReceiptDataProvider' => $purchaseReceiptDataProvider,
			'accountDataProvider' => $accountDataProvider,
        ));
    }
	
    public function actionUpdate($id)
    {
        $purchasePayment = $this->instantiate($id);

        $purchasePayment->header->admin_id = Yii::app()->user->id;

        $purchaseReceiptHeader = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$purchaseReceiptDataProvider = $purchaseReceiptHeader->searchByPurchasePayment();
		$purchaseReceiptDataProvider->criteria->with = array(
			'supplier:resetScope',
		);
		
        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
		$accountDataProvider = $account->search();
		$accountDataProvider->criteria->with = array(
			'accountCategory:resetScope',
		);

        if (isset($_POST['Submit']))
        {
            $this->loadState($purchasePayment);
			$purchasePayment->generateCodeNumber($purchasePayment->header->branch_id, date('m'), date('y'));
			
			if ($purchasePayment->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $purchasePayment->header->id));
        }

        $this->render('update', array(
            'purchasePayment' => $purchasePayment,
            'purchaseReceiptHeader' => $purchaseReceiptHeader,
            'account' => $account,
			'cnMonth' => strtoupper($cnMonth),
			'purchaseReceiptDataProvider' => $purchaseReceiptDataProvider,
			'accountDataProvider' => $accountDataProvider,
        ));
    }
	
    public function actionView($id)
    {
        $purchasePayment = $this->loadModel($id);
		
		$purchaseReceiptHeader = $purchasePayment->purchaseReceiptHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'supplier:resetScope',
		));
		$branch = $purchasePayment->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('purchase_payment_header_id', $purchasePayment->id);
		$detailsDataProvider = new CActiveDataProvider('PurchasePaymentDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'paymentType:resetScope',
			'account:resetScope',
		);

        $this->render('view', array(
            'purchasePayment' => $purchasePayment,
			'purchaseReceiptHeader' => $purchaseReceiptHeader,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $purchasePayment = $this->loadModel($id);
            if ($purchasePayment !== null)
            {
                $purchasePayment->is_inactive = ActiveRecord::INACTIVE;
                $purchasePayment->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin()
    {
        $purchasePayment = Search::bind(new PurchasePaymentHeader('search'), isset($_GET['PurchasePaymentHeader']) ? $_GET['PurchasePaymentHeader'] : array());

        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchasePayment->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $purchasePayment->search();
        //$dataProvider->criteria->join = "INNER JOIN tblla_purchase_receipt_header purchaseReceiptHeader ON (t.purchase_receipt_header_id = purchaseReceiptHeader.id) AND (purchaseReceiptHeader.is_inactive = 0)";
        //$dataProvider->criteria->compare('purchaseReceiptHeader.supplier_id', $supplierId);
		
		$dataProvider->criteria->with = array(
			'purchaseReceiptHeader:resetScope' => array(
				'with' => 'supplier:resetScope',
			),
		);
        $dataProvider->criteria->compare('supplier_id', $supplierId);

        $this->render('admin', array(
            'purchasePayment' => $purchasePayment,
            'dataProvider' => $dataProvider,
            'supplierId' => $supplierId,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    protected function reportGrandTotal($dataProvider)
    {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->amountPaid;

        return $grandTotal;
    }

    public function actionAjaxJsonPurchaseReceipt($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchasePayment = $this->instantiate($id);

            $this->loadState($purchasePayment);
			
			$purchasePaymentReceipt = $purchasePayment->header->purchaseReceiptHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'supplier:resetScope',
				),
			));
				
            $object = array(
                'purchase_receipt_header_codeNumber' => $purchasePaymentReceipt->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT),
                'purchase_receipt_header_date' => $purchasePaymentReceipt->date,
                'purchase_receipt_header_supplier' => $purchasePaymentReceipt->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonSummary($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchasePayment = $this->instantiate($id);
           
            $this->loadState($purchasePayment);

            $amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment->details[$index], 'amount')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'totalPurchase')));
            $payment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'payment')));
            $remaining = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchasePayment, 'remaining')));
			$total_payment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchasePayment, 'totalPayment')));

            echo CJSON::encode(array(
                'amount' => $amount,
                'total' => $total,
                'payment' => $payment,
                'remaining' => $remaining,
				'total_payment' => $total_payment,
            ));
        }
    }

    public function actionAjaxHtmlAddAccount($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchasePayment = $this->instantiate($id);

            $this->loadState($purchasePayment);

            if (isset($_POST['AccountId']))
                $purchasePayment->addDetail($_POST['AccountId']);

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }

    public function actionAjaxHtmlRemovePayment($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchasePayment = $this->instantiate($id);

            $this->loadState($purchasePayment);

            $purchasePayment->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchasePayment' => $purchasePayment,
            ));
        }
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$purchasePayment = $this->instantiate($id);

			$this->loadState($purchasePayment);
			
			$purchasePayment->generateCodeNumber($purchasePayment->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($purchasePayment->header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $purchasePayment = new PurchasePayment(new PurchasePaymentHeader(), array());
        else
        {
            $purchasePaymentHeader = $this->loadModel($id);
            $purchasePayment = new PurchasePayment($purchasePaymentHeader, $purchasePaymentHeader->purchasePaymentDetails);
        }

        return $purchasePayment;
    }
	
    public function loadModel($id)
    {
        $model = PurchasePaymentHeader::model()->findByPk($id);
		
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
		
        return $model;
    }
    
    protected function loadState(&$purchasePayment)
    {
        if (isset($_POST['PurchasePaymentHeader']))
        {
            $purchasePayment->header->attributes = $_POST['PurchasePaymentHeader'];
        }
        if (isset($_POST['PurchasePaymentDetail']))
        {
            foreach ($_POST['PurchasePaymentDetail'] as $i => $item)
            {
                if (isset($purchasePayment->details[$i]))
                    $purchasePayment->details[$i]->attributes = $item;
                else
                {
                    $detail = new PurchasePaymentDetail();
                    $detail->attributes = $item;
                    $purchasePayment->details[] = $detail;
                }
            }
            if (count($_POST['PurchasePaymentDetail']) < count($purchasePayment->details))
                array_splice($purchasePayment->details, $i + 1);
        }
         else
            $purchasePayment->details = array();
    }
}
