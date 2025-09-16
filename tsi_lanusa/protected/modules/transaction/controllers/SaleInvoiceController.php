<?php

class SaleInvoiceController extends Controller
{
	public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxJsonDelivery' || $filterChain->action->id === 'ajaxHtmlShowDelivery' || $filterChain->action->id === 'taxForm' || $filterChain->action->id === 'memo')
		{
			if (!(Yii::app()->user->checkAccess('ntInvoiceCreate') || Yii::app()->user->checkAccess('ntInvoiceEdit') || Yii::app()->user->checkAccess('tInvoiceCreate') || Yii::app()->user->checkAccess('tInvoiceEdit') || Yii::app()->user->checkAccess('tsInvoiceCreate') || Yii::app()->user->checkAccess('tsInvoiceEdit')))
				$this->redirect(array('/site/login'));
		}
		$filterChain->run();
	}

	public function actionCreate()
	{
		$saleInvoice = $this->instantiate(null);

        $saleInvoice->header->admin_id = Yii::app()->user->id;

		$deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$deliveryHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $deliveryHeader->searchByInvoice($saleInvoice->header->is_non_tax);
		$dataProvider->criteria->with = array(
			'saleDownpayment:resetScope',
			'customer:resetScope',
		);
		
		if (isset($_POST['Submit']))
        {
            $this->loadState($saleInvoice);
			$saleInvoice->generateCodeNumber($saleInvoice->header->branch_id, date('m'), date('y'));
			
            if ($saleInvoice->save(Yii::app()->db))
			{
				Yii::app()->session['SaleInvoiceMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
			}
        }

        $this->render('create', array(
            'saleInvoice'=>$saleInvoice,
            'deliveryHeader'=>$deliveryHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
        ));
	}
	
	public function actionUpdate($id)
	{
		$saleInvoice = $this->instantiate($id);

        $saleInvoice->header->admin_id = Yii::app()->user->id;

		$deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$deliveryHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $deliveryHeader->searchByInvoice($saleInvoice->header->is_non_tax);
		$dataProvider->criteria->with = array(
			'saleDownpayment:resetScope',
			'customer:resetScope',
		);
		
		if (isset($_POST['Submit']))
        {
            $this->loadState($saleInvoice);
			$saleInvoice->generateCodeNumber($saleInvoice->header->branch_id, date('m'), date('y'));
			
            if ($saleInvoice->save(Yii::app()->db))
			{
				Yii::app()->session['SaleInvoiceMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
			}
        }

        $this->render('update', array(
            'saleInvoice'=>$saleInvoice,
            'deliveryHeader'=>$deliveryHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
        ));
	}
	
	public function actionView($id)
    {
        $saleInvoice = $this->loadModel($id);
		
		$deliveryHeader = $saleInvoice->deliveryHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'customer:resetScope',
		));
		$board = $saleInvoice->board(array('scopes' => 'resetScope'));
		$branch = $saleInvoice->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('sale_invoice_id', $saleInvoice->id);

        $this->render('view', array(
			'saleInvoice'=>$saleInvoice,
			'deliveryHeader'=>$deliveryHeader,
			'board'=>$board,
			'branch'=>$branch,
        ));
    }

	public function actionAdmin()
	{
		$saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());
		
		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';
		
                $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
                $saleInvoice->normalizeCnMonthBy($cnMonth);
        
		$dataProvider = $saleInvoice->search();
		$dataProvider->criteria->with = array(
			'deliveryHeader:resetScope' => array(
				'with' => 'customer:resetScope',
			),
		);
		$dataProvider->criteria->compare('customer_id', $customerId);
		
		$this->render('admin', array(
			'saleInvoice' => $saleInvoice,
			'dataProvider' => $dataProvider,
			'customerId' => $customerId,
			'cnMonth' => strtoupper($cnMonth),
		));
	}

	public function actionMemo($id)
	{
		if (!(Yii::app()->user->checkAccess('administrator')))
		{
			if (!(isset(Yii::app()->session['SaleInvoiceMemoAllowed']) && Yii::app()->session['SaleInvoiceMemoAllowed'] === true))
				$this->redirect(array('admin'));
		}

		Yii::app()->session->remove('SaleInvoiceMemoAllowed');

		$saleInvoice = $this->loadModel($id);
		
		$deliveryHeader = $saleInvoice->deliveryHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'customer:resetScope',
		));
		$branch = $saleInvoice->branch(array('scopes' => 'resetScope'));

//		$saleInvoiceText = ($saleInvoice->is_non_tax) ? '' : 'PT. Lanusa';
//		$saleInvoiceCustomer = ($saleInvoice->is_non_tax) ? $saleInvoice->deliveryHeader->customer->name : $saleInvoice->deliveryHeader->customer->company;
//		$saleInvoiceTaxText = ($saleInvoice->is_non_tax) ? '' : 'PPN';
//		$saleInvoiceTaxValue = ($saleInvoice->is_non_tax) ? '' : CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice, 'deliveryHeader.calculatedTax')));

		$this->render('memo', array(
			'saleInvoice' => $saleInvoice,
			'deliveryHeader'=>$deliveryHeader,
			'branch'=>$branch,
//			'saleInvoiceText' => $saleInvoiceText,
//			'saleInvoiceCustomer' => $saleInvoiceCustomer,
//			'saleInvoiceTaxText' => $saleInvoiceTaxText,
//			'saleInvoiceTaxValue' => $saleInvoiceTaxValue,
		));
	}
        
        public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$saleInvoice= $this->loadModel($id);
			if ($saleInvoice !== null)
			{
				$saleInvoice->is_inactive = ActiveRecord::INACTIVE;
				$saleInvoice->update(array('is_inactive'));
			}

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionTaxform($id)
	{
		$saleInvoice = $this->loadModel($id);

		$this->render('taxform', array(
			'saleInvoice' => $saleInvoice,
		));
	}

	public function actionAjaxHtmlShowDelivery($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleInvoice = $this->instantiate($id);

			$this->loadState($saleInvoice);

			$delivery = DeliveryHeader::model()->findByPk(isset($_POST['SaleInvoice']['delivery_header_id']) ? $_POST['SaleInvoice']['delivery_header_id'] : '');
			if ($delivery === null)
				$delivery = DeliveryHeader::model();

			$this->renderPartial('_detail', array(
				'saleInvoice' => $saleInvoice,
				'delivery' => $delivery,
			));
		}
	}

	public function actionAjaxJsonDelivery($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleInvoice = $this->instantiate($id);

			$this->loadState($saleInvoice);
			
			$saleInvoiceDelivery = $saleInvoice->header->deliveryHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'customer:resetScope',
				),
			));
			
			$object = array(
				'delivery_header_codeNumber' => $saleInvoiceDelivery->getCodeNumber(DeliveryHeader::CN_CONSTANT),
				'codeNumber' => $saleInvoice->header->codeNumber,
				'customer_company' => $saleInvoiceDelivery->customer->company,
			);

			echo CJSON::encode($object);
		}
	}

	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->deliveryHeader->grandTotal;

		return $grandTotal;
	}
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$saleInvoice = $this->instantiate($id);

			$this->loadState($saleInvoice);
			
			$saleInvoice->generateCodeNumber($saleInvoice->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($saleInvoice->header->getCodeNumber(SaleInvoice::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}
	
	public function instantiate($id)
    {
        if (empty($id))
            $saleInvoice = new SaleInvoiceTransaction(new SaleInvoice());
        else
		{
			$saleInvoice = $this->loadModel($id);
			$saleInvoice = new SaleInvoiceTransaction($saleInvoice);
		}

        return $saleInvoice;
    }
	
    public function loadModel($id)
    {
        $model = SaleInvoice::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

	protected function loadState($saleInvoice)
	{
		if (isset($_POST['SaleInvoice']))
		{
			$saleInvoice->header->attributes = $_POST['SaleInvoice'];
		}
	}
}
