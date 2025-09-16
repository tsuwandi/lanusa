<?php

class SalePaymentController extends Controller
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
			if (!(Yii::app()->user->checkAccess('ntSalesPaymentCreate') || Yii::app()->user->checkAccess('ntSalesPaymentEdit') || Yii::app()->user->checkAccess('tSalesPaymentCreate') || Yii::app()->user->checkAccess('tSalesPaymentEdit') || Yii::app()->user->checkAccess('tsSalesPaymentCreate') || Yii::app()->user->checkAccess('tsSalesPaymentEdit')))
				$this->redirect(array('/site/login'));
		}
		if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin')
		{
			if (!(Yii::app()->user->checkAccess('ntSalesPaymentEdit') || Yii::app()->user->checkAccess('tSalesPaymentEdit') || Yii::app()->user->checkAccess('tsSalesPaymentEdit')))
				$this->redirect(array('/site/login'));
		}
		
		$filterChain->run();
	}


	
	public function actionCreate()
	{
		$salePayment = $this->instantiate(null);

        $salePayment->header->admin_id = Yii::app()->user->id;
		
		$saleReceiptHeader = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$saleReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$saleReceiptDataProvider = $saleReceiptHeader->searchBySalePayment();
		$saleReceiptDataProvider->criteria->with = array(
			'customer:resetScope',
		);
		
		$account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
		$accountDataProvider = $account->search();
		$accountDataProvider->criteria->with = array(
			'accountCategory:resetScope',
		);

		if (isset($_POST['Submit']))
        {
            $this->loadState($salePayment);
			$salePayment->generateCodeNumber($salePayment->header->branch_id, date('m'), date('y'));
			
            if ($salePayment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $salePayment->header->id));
        }
        
		$this->render('create', array(
			'salePayment' => $salePayment,
			'saleReceiptHeader' => $saleReceiptHeader,
			'account' => $account,
			'cnMonth' => strtoupper($cnMonth),
			'saleReceiptDataProvider' => $saleReceiptDataProvider, 
			'accountDataProvider' => $accountDataProvider,
		));
	}
	
	public function actionUpdate($id)
    {
        $salePayment = $this->instantiate($id);

        $salePayment->header->admin_id = Yii::app()->user->id;

		$saleReceiptHeader = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$saleReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$saleReceiptDataProvider = $saleReceiptHeader->searchBySalePayment();
		$saleReceiptDataProvider->criteria->with = array(
			'customer:resetScope',
		);
		
		$account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
		$accountDataProvider = $account->search();
		$accountDataProvider->criteria->with = array(
			'accountCategory:resetScope',
		);

		if (isset($_POST['Submit']))
        {
            $this->loadState($salePayment);
			$salePayment->generateCodeNumber($salePayment->header->branch_id, date('m'), date('y'));
			
            if ($salePayment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $salePayment->header->id));
        }
        
		$this->render('update', array(
			'salePayment' => $salePayment,
			'saleReceiptHeader' => $saleReceiptHeader,
			'account' => $account,
			'cnMonth' => strtoupper($cnMonth),
			'saleReceiptDataProvider' => $saleReceiptDataProvider, 
			'accountDataProvider' => $accountDataProvider,
		));
    }

	public function actionView($id)
    {
        $salePayment = $this->loadModel($id);
		
		$saleReceiptHeader = $salePayment->saleReceiptHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'customer:resetScope',
		));
		$branch = $salePayment->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('sale_payment_header_id', $salePayment->id);
		$detailsDataProvider = new CActiveDataProvider('SalePaymentDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'paymentType:resetScope',
			'account:resetScope',
		);

        $this->render('view', array(
            'salePayment'=>$salePayment,
			'saleReceiptHeader'=>$saleReceiptHeader,
			'branch'=>$branch,
			'detailsDataProvider'=>$detailsDataProvider,
        ));
    }

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$salePayment = SalePaymentHeader::model()->resetScope()->findByPk($id);
			if ($salePayment !== null)
			{
				$salePayment->is_inactive = ActiveRecord::INACTIVE;
                $salePayment->update(array('is_inactive'));
			}

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionAdmin()
	{
		$salePayment = Search::bind(new SalePaymentHeader('search'), isset($_GET['SalePaymentHeader']) ? $_GET['SalePaymentHeader'] : array());

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';
                
                $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
                $salePayment->normalizeCnMonthBy($cnMonth);
                
		$dataProvider = $salePayment->search();
		$dataProvider->criteria->with = array(
			'saleReceiptHeader:resetScope' => array(
				'with' => 'customer:resetScope',
			),
		);
		$dataProvider->criteria->compare('customer_id', $customerId);

		$this->render('admin', array(
			'salePayment' => $salePayment,
			'dataProvider' => $dataProvider,
			'customerId' => $customerId,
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

	public function actionAjaxJsonReceipt($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$salePayment = $this->instantiate($id);
			$this->loadState($salePayment);

			if (!isset($_POST['SalePaymentDetail']))
				$salePayment->details = array();
			
			$salePaymentReceipt = $salePayment->header->saleReceiptHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'customer:resetScope',
				),
			));
			
			$object = array(
				'sale_receipt_header_codeNumber' => $salePaymentReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
				'sale_receipt_header_date' => $salePaymentReceipt->date,
				'sale_receipt_header_customer' => $salePaymentReceipt->customer->company,
			);

			echo CJSON::encode($object);
		}
	}

	public function actionAjaxHtmlAddAccount($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			
			$salePayment = $this->instantiate($id);
			
			$this->loadState($salePayment);

			if (isset($_POST['AccountId']))
				$salePayment->addDetail($_POST['AccountId']);

			$this->renderPartial('_detail', array(
				'salePayment' => $salePayment,
			));
		}
	}

	public function actionAjaxJsonSummary($index,$id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$salePayment = $this->instantiate($id);
			
			$this->loadState($salePayment);

			$amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment->details[$index], 'amount')));
			$total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'totalInvoice')));
			$payment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'payment')));
			$remaining = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'remaining')));
			$total_payment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($salePayment, 'totalPayment')));

			echo CJSON::encode(array(
				'amount' => $amount,
				'total' => $total,
				'payment' => $payment,
				'remaining' => $remaining,
				'total_payment' => $total_payment,
			));
		}
	}

	public function actionAjaxHtmlRemovePayment($id, $index)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$salePayment = $this->instantiate($id);
			
			$this->loadState($salePayment);

			$salePayment->removeDetailAt($index);

			$this->renderPartial('_detail', array(
				'salePayment' => $salePayment,
			));
		}
	}
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$salePayment = $this->instantiate($id);

			$this->loadState($salePayment);
			
			$salePayment->generateCodeNumber($salePayment->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($salePayment->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

	public function instantiate($id)
    {
        if (empty($id))
            $salePayment = new SalePayment(new SalePaymentHeader(), array());
        else
        {
            $salePaymentHeader = $this->loadModel($id);
            $salePayment = new SalePayment($salePaymentHeader, $salePaymentHeader->salePaymentDetails);
        }

        return $salePayment;
    }
	
    public function loadModel($id)
    {
        $model = SalePaymentHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }
	

	protected function loadState($salePayment)
	{
		if (isset($_POST['SalePaymentHeader']))
		{
			$salePayment->header->attributes = $_POST['SalePaymentHeader'];
		}
		if (isset($_POST['SalePaymentDetail']))
		{
			foreach ($_POST['SalePaymentDetail'] as $i => $item)
			{

				if (isset($salePayment->details[$i]))
					$salePayment->details[$i]->attributes = $item;
				else
				{
					$detail = new SalePaymentDetail();
					$detail->attributes = $item;
					$salePayment->details[] = $detail;
				}
			}
			if (count($_POST['SalePaymentDetail']) < count($salePayment->details))
				array_splice($salePayment->details, $i + 1);
		}
		else
            $salePayment->details = array();
	}
}
