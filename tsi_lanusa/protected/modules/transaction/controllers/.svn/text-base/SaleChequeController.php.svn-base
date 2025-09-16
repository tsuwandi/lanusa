<?php

class SaleChequeController extends Controller
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxHtmlAddInvoice' || $filterChain->action->id === 'ajaxHtmlAmountData' || $filterChain->action->id === 'memo')
		{
			if (!(Yii::app()->user->checkAccess('ntAccountingCreate') || Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingCreate') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingCreate') || Yii::app()->user->checkAccess('tsAccountingEdit')))
				$this->redirect(array('/site/login'));
		}
		if ($filterChain->action->id === 'admin')
		{
			if (!(Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingEdit')))
				$this->redirect(array('/site/login'));
		}
		

		$filterChain->run();
	}

	public function actionCreate()
	{
		$saleCheque = $this->instantiate(null);

        $saleCheque->header->admin_id = Yii::app()->user->id;
		
		$saleReceiptHeader = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$saleReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $saleReceiptHeader->searchByReceipt();
		$dataProvider->criteria->with = array(
			'customer:resetScope',
		);
		$error = false;

		if (isset($_POST['Submit']))
        {
            $this->loadState($saleCheque);
			$saleCheque->generateCodeNumber($saleCheque->header->branch_id, date('m'), date('y'));
			
            if ($saleCheque->save(Yii::app()->db))
			{
				Yii::app()->session['SaleChequeMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleCheque->header->id));
			}
			else
                $error = true;
        }

        $this->render('create', array(
            'saleCheque'=>$saleCheque,
            'saleReceiptHeader'=>$saleReceiptHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'error'=>$error,
        ));
	}
	
	public function actionUpdate($id)
    {
        $saleCheque = $this->instantiate($id);

        $saleCheque->header->admin_id = Yii::app()->user->id;

        $saleReceiptHeader = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$saleReceiptHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $saleReceiptHeader->searchByReceipt();
		$dataProvider->criteria->with = array(
			'customer:resetScope',
		);
		$error = false;

		if (isset($_POST['Submit']))
        {
            $this->loadState($saleCheque);
			$saleCheque->generateCodeNumber($saleCheque->header->branch_id, date('m'), date('y'));
			
            if ($saleCheque->save(Yii::app()->db))
			{
				Yii::app()->session['SaleChequeMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleCheque->header->id));
			}
			else
                $error = true;
        }

        $this->render('update', array(
            'saleCheque'=>$saleCheque,
            'saleReceiptHeader'=>$saleReceiptHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'error'=>$error,
        ));
    }

	public function actionView($id)
    {
        $saleCheque = $this->loadModel($id);
		
		$saleReceiptHeader = $saleCheque->saleReceiptHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'customer:resetScope',
		));
		$branch = $saleCheque->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('sale_cheque_id', $saleCheque->id);
	

        $this->render('view', array(
            'saleCheque'=>$saleCheque,
			'saleReceiptHeader'=>$saleReceiptHeader,
			'branch'=>$branch,
        ));
    }

	public function actionMemo($id)
	{
		if (!(Yii::app()->user->checkAccess('administrator')))
		{
			if (!(isset(Yii::app()->session['SaleChequeMemoAllowed']) && Yii::app()->session['SaleChequeMemoAllowed'] === true))
				$this->redirect(array('admin'));
		}

		Yii::app()->session->remove('SaleChequeMemoAllowed');

		//$saleCheque = SaleCheque::model()->findByPk($id);
		$saleCheque = $this->loadModel($id);
		
		$saleReceiptHeader = $saleCheque->saleReceiptHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'customer:resetScope',
		));
		$branch = $saleCheque->branch(array('scopes' => 'resetScope'));

//		$saleChequeCustomer = ($saleCheque->is_non_tax) ? $saleCheque->saleReceiptHeader->customer->name : $saleCheque->saleReceiptHeader->customer->company;
//		$saleChequeHeaderText = ($saleCheque->is_non_tax) ? '' : 'PT. Lanusa';
		
		$this->render('memo', array(
			'saleCheque' => $saleCheque,
			'saleReceiptHeader'=>$saleReceiptHeader,
			'branch'=>$branch,
//			'saleChequeCustomer' => $saleChequeCustomer,
//			'saleChequeHeaderText' => $saleChequeHeaderText,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$saleCheque = $this->loadModel($id);
			if ($saleCheque !== null)
			{
				$saleCheque->is_inactive = ActiveRecord::INACTIVE;
                $saleCheque->update(array('is_inactive'));
			}

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionAdmin()
	{
		$saleCheque = Search::bind(new SaleCheque('search'), isset($_GET['SaleCheque']) ? $_GET['SaleCheque'] : array());

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';
                
                $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
                $saleCheque->normalizeCnMonthBy($cnMonth);
                
		$dataProvider = $saleCheque->search();
		//$dataProvider->criteria->join = "INNER JOIN tblla_sale_receipt_header receiptHeader ON (t.id = receiptHeader.id) AND (receiptHeader.is_inactive = 0)";
		$dataProvider->criteria->with = array(
			'saleReceiptHeader:resetScope' => array(
				'with' => 'customer:resetScope',
			),
		);
		$dataProvider->criteria->compare('customer_id', $customerId);

		$this->render('admin', array(
			'saleCheque' => $saleCheque,
			'dataProvider' => $dataProvider,
			'customerId' => $customerId,
                        'cnMonth' => strtoupper($cnMonth),
		));
	}

	public function actionAjaxHtmlAmountData($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleCheque = $this->instantiate($id);

			$this->loadState($saleCheque);

			$amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleCheque->header, 'amount')));

			echo CJSON::encode(array(
				'amount' => $amount,
			));
		}
	}

	public function actionAjaxHtmlReceiptData($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleCheque = $this->instantiate($id);

			$this->loadState($saleCheque);
			
			$saleChequeReceipt = $saleCheque->header->saleReceiptHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'customer:resetScope',
				),
			));
			
			$object = array(
				'sale_receipt_header_codeNumber' => $saleChequeReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
				'sale_receipt_header_date' => $saleChequeReceipt->date,
				'sale_receipt_header_customer' => $saleChequeReceipt->customer->company,
			);

		echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleCheque = $this->instantiate($id);

			$this->loadState($saleCheque);
			
			$saleCheque->generateCodeNumber($saleCheque->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($saleCheque->header->getCodeNumber(SaleCheque::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}
	
	public function instantiate($id)
    {
        if (empty($id))
            $saleCheque = new SaleChequeTransaction(new SaleCheque(), array());
        else
		{
			$saleCheque = $this->loadModel($id);
			$saleCheque = new SaleChequeTransaction($saleCheque);
		}

        return $saleCheque;
    }
	
    public function loadModel($id)
    {
        $model = SaleCheque::model()->findByPk($id);
		
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
		
        return $model;
    }

	protected function loadState($saleCheque)
	{
		if (isset($_POST['SaleCheque']))
		{
			$saleCheque->header->attributes = $_POST['SaleCheque'];
		}
	}
}
