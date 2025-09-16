<?php

class PurchaseReceiptController extends Controller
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
        $purchaseReceipt = $this->instantiate(null);

        $purchaseReceipt->header->admin_id = Yii::app()->user->id;

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();
//		$supplierdataProvider->criteria->with = array(
//			'account:resetScope',
//		);
		
		$purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$purchaseInvoice->normalizeCnMonthBy($cnMonth);
		
		$purchaseInvoiceDataProvider = $purchaseInvoice->searchByPurchaseReceipt();
		$purchaseInvoiceDataProvider->criteria->with = array(
			'purchaseHeader:resetScope' => array(
				'with' => 
				'supplier:resetScope',
			),
		);
		
        if (isset($_POST['Submit']))
        {
            $this->loadState($purchaseReceipt);
			$purchaseReceipt->generateCodeNumber($purchaseReceipt->header->branch_id, date('m'), date('y'));
			
            if ($purchaseReceipt->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseReceiptMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $purchaseReceipt->header->id));
			}
        }
        $this->render('create', array(
            'purchaseReceipt' => $purchaseReceipt,
            'purchaseInvoice' => $purchaseInvoice,
            'supplier' => $supplier,
			'cnMonth' => strtoupper($cnMonth),
			'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider, 
			'supplierDataProvider' => $supplierDataProvider,
        ));
    }
	
	public function actionUpdate($id)
    {
        $purchaseReceipt = $this->instantiate($id);

        $purchaseReceipt->header->admin_id = Yii::app()->user->id;

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();
		$supplierdataProvider->criteria->with = array(
			'account:resetScope',
		);
		
		$purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
		$purchaseInvoice->normalizeCnMonthBy($cnMonth);
		
		$purchaseInvoiceDataProvider = $purchaseInvoice->searchByPurchaseReceipt();
		$purchaseInvoiceDataProvider->criteria->with = array(
			'purchaseHeader:resetScope' => array(
				'with' => 
				'supplier:resetScope',
			),
		);
		
        if (isset($_POST['Submit']))
        {
            $this->loadState($purchaseReceipt);
			$purchaseReceipt->generateCodeNumber($purchaseReceipt->header->branch_id, date('m'), date('y'));
			
            if ($purchaseReceipt->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseReceiptMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $purchaseReceipt->header->id));
			}
        }
        $this->render('update', array(
            'purchaseReceipt' => $purchaseReceipt,
            'purchaseInvoice' => $purchaseInvoice,
            'supplier' => $supplier,
			'cnMonth' => strtoupper($cnMonth),
			'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider, 
			'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionView($id)
    {
        $purchaseReceipt = $this->loadModel($id);
		
		$supplier = $purchaseReceipt->supplier(array('scopes' => 'resetScope'));
		$branch = $purchaseReceipt->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('purchase_receipt_header_id', $purchaseReceipt->id);
		$detailsDataProvider = new CActiveDataProvider('PurchaseReceiptDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'purchaseInvoice:resetScope'=>array(
				'with'=>array(
					'purchaseHeader:resetScope'=> array(
						'with' => 'supplier:resetScope',
				),
			),
		));

        $this->render('view', array(
            'purchaseReceipt' => $purchaseReceipt,
			'supplier' => $supplier,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id)
    {
        if (!(Yii::app()->user->checkAccess('administrator')))
        {
            if (!(isset(Yii::app()->session['PurchaseReceiptMemoAllowed']) && Yii::app()->session['PurchaseReceiptMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('PurchaseReceiptMemoAllowed');

        $purchaseReceipt = $this->loadModel($id);
		
		$supplier = $purchaseReceipt->supplier(array('scopes' => 'resetScope'));
		$branch = $purchaseReceipt->branch(array('scopes' => 'resetScope'));
		
		$purchaseReceiptDetails = $purchaseReceipt->purchaseReceiptDetails(array(
			'with' => array(
				'purchaseInvoice:resetScope'=>array(
				'with'=>array(
					'purchaseHeader:resetScope'=> array(
						'with' => 'supplier:resetScope',
					),
				),
			)),
		));

//        $purchaseReceiptSupplier = ($purchaseReceipt->is_non_tax) ? $purchaseReceipt->supplier->name : $purchaseReceipt->supplier->company;
//        $purchaseReceiptHeaderText = ($purchaseReceipt->is_non_tax) ? '' : 'PT. Lanusa';

        $this->render('memo', array(
            'purchaseReceipt' => $purchaseReceipt,
			'supplier' => $supplier,
			'branch' => $branch,
			'purchaseReceiptDetails' => $purchaseReceiptDetails,
//            'purchaseReceiptSupplier' => $purchaseReceiptSupplier,
//            'purchaseReceiptHeaderText' => $purchaseReceiptHeaderText,
        ));
    }

    public function actionAdmin()
    {
        $purchaseReceipt = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseReceipt->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $purchaseReceipt->search();
		$dataProvider->criteria->with = array(
			'supplier:resetScope',
		);

        $this->render('admin', array(
            'purchaseReceipt' => $purchaseReceipt,
            'dataProvider' => $dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $purchaseReceiptHeader = $this->loadModel($id);

            if ($purchaseReceiptHeader !== null)
            {
                $purchaseReceiptHeader->is_inactive = ActiveRecord::INACTIVE;
                $purchaseReceiptHeader->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonSupplier($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReceipt = $this->instantiate($id);

            $this->loadState($purchaseReceipt);
			
			$purchaseReceiptSupplier = $purchaseReceipt->header->supplier(array('scopes' => 'resetScope'));

            $object = array(
                'supplier_id' => $purchaseReceiptSupplier->company,
                'supplier_name' => $purchaseReceiptSupplier->name,
                'supplier_address' => $purchaseReceiptSupplier->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlResetDetail($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReceipt = $this->instantiate($id);

            $this->loadState($purchaseReceipt);

            if (isset($_POST['PurchaseReceiptHeader']['supplier_id']))
                $purchaseReceipt->resetDetail($_POST['PurchaseReceiptHeader']['supplier_id']);

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReceipt = $this->instantiate($id);

            $this->loadState($purchaseReceipt);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseReceipt->details[$index], 'total')));

            echo CJSON::encode(array(
                'total' => $total,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReceipt = $this->instantiate($id);

            $this->loadState($purchaseReceipt);

            $purchaseReceipt->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }

    public function actionAjaxHtmlAddPurchaseInvoice($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReceipt = $this->instantiate($id);

            $this->loadState($purchaseReceipt);

            if (isset($_POST['PurchaseInvoiceId']))
                $purchaseReceipt->addDetail($_POST['PurchaseInvoiceId']);
			
            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$purchaseReceipt = $this->instantiate($id);

			$this->loadState($purchaseReceipt);
			
			$purchaseReceipt->generateCodeNumber($purchaseReceipt->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($purchaseReceipt->header->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $purchaseReceipt = new PurchaseReceipt(new PurchaseReceiptHeader(), array());
        else
        {
            $purchaseReceiptHeader = $this->loadModel($id);
            $purchaseReceipt = new PurchaseReceipt($purchaseReceiptHeader, $purchaseReceiptHeader->purchaseReceiptDetails);
        }

        return $purchaseReceipt;
    }

    public function loadModel($id)
    {
        $model = PurchaseReceiptHeader::model()->findByPk($id);
		
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
		
        return $model;
    }

    protected function loadState($purchaseReceipt)
    {
        if (isset($_POST['PurchaseReceiptHeader']))
        {
            $purchaseReceipt->header->attributes = $_POST['PurchaseReceiptHeader'];
        }
        if (isset($_POST['PurchaseReceiptDetail']))
        {
            foreach ($_POST['PurchaseReceiptDetail'] as $i => $item)
            {
                if (isset($purchaseReceipt->details[$i]))
                    $purchaseReceipt->details[$i]->attributes = $item;
                else
                {
                    $detail = new PurchaseReceiptDetail();
                    $detail->attributes = $item;
                    $purchaseReceipt->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseReceiptDetail']) < count($purchaseReceipt->details))
                array_splice($purchaseReceipt->details, $i + 1);
        }
        else
            $purchaseReceipt->details = array();
    }
}
