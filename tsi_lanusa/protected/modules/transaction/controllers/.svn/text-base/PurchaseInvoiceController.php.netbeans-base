<?php

class PurchaseInvoiceController extends SelectionController
{

    public function filters()
	{
		return array(
			'access',
		);
	}

	public function filterAccess($filterChain)
	{
		if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxHtmlAddInvoice' || $filterChain->action->id === 'memo')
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
        $purchaseInvoice = $this->instantiate(null);
		
		$purchaseInvoice->header->admin_id = Yii::app()->user->id;
		
        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$purchaseHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $purchaseHeader->searchByPurchaseInvoice();
		$dataProvider->criteria->with = array(
			'supplier:resetScope',
		);
		
		$error = false;

        if (isset($_POST['Submit']))
		{
			$this->loadState($purchaseInvoice);
			$purchaseInvoice->generateCodeNumber($purchaseInvoice->header->branch_id, date('m'), date('y'));
			
			if ($purchaseInvoice->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseInvoiceMemoAllowed'] = true;
				$this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
			}
			else
				$error = true;
		}

        $this->render('create', array(
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseHeader' => $purchaseHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'error' => $error,
        ));
    }
	
	public function actionUpdate($id)
    {
        $purchaseInvoice = $this->instantiate($id);
		
		$purchaseInvoice->header->admin_id = Yii::app()->user->id;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$purchaseHeader->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $purchaseHeader->searchByPurchaseInvoice();
		$dataProvider->criteria->with = array(
			'supplier:resetScope',
		);
		
		$error = false;

        if (isset($_POST['Submit']))
		{
			$this->loadState($purchaseInvoice);
			$purchaseInvoice->generateCodeNumber($purchaseInvoice->header->branch_id, date('m'), date('y'));
			
			if ($purchaseInvoice->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseInvoiceMemoAllowed'] = true;
				$this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
			}
			else
				$error = true;
		}

        $this->render('update', array(
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseHeader' => $purchaseHeader,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'error' => $error,
        ));
    }
	
    public function actionAjaxJsonPurchase($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseInvoice = $this->instantiate($id);

            $this->loadState($purchaseInvoice);

			$purchaseData = $purchaseInvoice->header->purchaseHeader(array(
				'with' => array(
					'supplier:resetScope',
				),
			));

            $object = array(
                'purchase_header_codeNumber' => $purchaseData->getCodeNumber(PurchaseHeader::CN_CONSTANT),
                'supplier_company' => $purchaseData->supplier->company,
                'totalPurchase' => Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->totalPurchase),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionView($id)
    {
        $purchaseInvoice = $this->loadModel($id);
		
		$purchaseHeader = $purchaseInvoice->purchaseHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'supplier:resetScope',
		));
		$branch = $purchaseInvoice->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('purchase_invoice_id', $purchaseInvoice->id);
		
        $this->render('view', array(
            'purchaseInvoice' => $purchaseInvoice,
			'purchaseHeader' => $purchaseHeader,
			'branch' => $branch,
        ));
    }

    public function actionMemo($id)
    {
        if (!(Yii::app()->user->checkAccess('administrator')))
        {
            if (!(isset(Yii::app()->session['PurchaseInvoiceMemoAllowed']) && Yii::app()->session['PurchaseInvoiceMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('PurchaseInvoiceMemoAllowed');

        $purchaseInvoice = $this->loadModel($id);

		$branch = $purchaseInvoice->branch(array('scopes' => 'resetScope'));
		$purchaseHeader = $purchaseInvoice->purchaseHeader(array(
			'scopes' => 'resetScope', 
			'with'=>'supplier:resetScope',
		));
//        $purchaseInvoiceSupplier = ($purchaseInvoice->is_non_tax) ? $purchaseInvoice->purchaseHeader->supplier->name : $purchaseInvoice->purchaseHeader->supplier->company;
//        $purchaseInvoiceHeaderText = ($purchaseInvoice->is_non_tax) ? '' : 'PT. LANUSA';

        $this->render('memo', array(
            'purchaseInvoice' => $purchaseInvoice,
			'branch' => $branch,
			'purchaseHeader' => $purchaseHeader,
//            'purchaseInvoiceSupplier' => $purchaseInvoiceSupplier,
//            'purchaseInvoiceHeaderText' => $purchaseInvoiceHeaderText,
        ));
    }

    public function actionAdmin()
    {
        $purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseInvoice->normalizeCnMonthBy($cnMonth);
        
        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

        $dataProvider = $purchaseInvoice->search();
        //$dataProvider->criteria->join = "INNER JOIN tblla_purchase_header purchaseHeader ON (t.purchase_header_id = purchaseHeader.id) AND (purchaseHeader.is_inactive = 0)";
        $dataProvider->criteria->with = array(
			'purchaseHeader:resetScope'=> array(
				'with' => 'supplier:resetScope',
			),
		);
		$dataProvider->criteria->compare('supplier_id', $supplierId);

        $this->render('admin', array(
            'purchaseInvoice' => $purchaseInvoice,
            'dataProvider' => $dataProvider,
            'supplierId' => $supplierId,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }
    
    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $purchaseInvoice = $this->loadModel($id);
            if ($purchaseInvoice !== null)
            {
                $purchaseInvoice->is_inactive = ActiveRecord::INACTIVE;
                $purchaseInvoice->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$purchaseInvoice = $this->instantiate($id);

			$this->loadState($purchaseInvoice);
			
			$purchaseInvoice->generateCodeNumber($purchaseInvoice->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($purchaseInvoice->header->getCodeNumber(PurchaseInvoice::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}
    
     public function instantiate($id)
    {
        if (empty($id))
            $purchaseInvoice = new PurchaseInvoiceTransaction (new PurchaseInvoice(), array());
        else
        {
            $purchaseInvoice = $this->loadModel($id);
            $purchaseInvoice = new PurchaseInvoiceTransaction($purchaseInvoice);
        }

        return $purchaseInvoice;
    }
	
    public function loadModel($id)
    {
        $model = PurchaseInvoice::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }
 
    protected function loadState($purchaseInvoice)
    {
        if (isset($_POST['PurchaseInvoice']))
        {
            $purchaseInvoice->header->attributes = $_POST['PurchaseInvoice'];
        }
    }
}
