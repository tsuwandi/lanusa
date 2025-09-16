<?php

class PurchaseReturnController extends Controller
{
    public function filters()
    {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain)
    {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxHtmlAddProduct' || $filterChain->action->id === 'ajaxHtmlRemoveProduct' || $filterChain->action->id === 'ajaxHtmlReturnData' || $filterChain->action->id === 'ajaxJsonTotal' || $filterChain->action->id === 'memo')
        {
            if (!(Yii::app()->user->checkAccess('ntPurchaseReturnCreate') || Yii::app()->user->checkAccess('ntPurchaseReturnEdit') || Yii::app()->user->checkAccess('tPurchaseReturnCreate') || Yii::app()->user->checkAccess('tPurchaseReturnEdit') || Yii::app()->user->checkAccess('tsPurchaseReturnCreate') || Yii::app()->user->checkAccess('tsPurchaseReturnEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin')
        {
            if (!(Yii::app()->user->checkAccess('ntPurchaseReturnEdit') || Yii::app()->user->checkAccess('tPurchaseReturnEdit') || Yii::app()->user->checkAccess('tsPurchaseReturnEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate()
    {
        $purchaseReturn = $this->instantiate(null);

        $purchaseReturn->header->admin_id = Yii::app()->user->id;
		
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		
        $purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseInvoice->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $purchaseInvoice->searchByPurchaseReturn();
		$dataProvider->criteria->with = array(
			'purchaseHeader:resetScope' => array(
				'with' => 'supplier:resetScope'
			),
		);
		
        if (isset($_POST['Submit']))
        {
            $this->loadState($purchaseReturn);
			$purchaseReturn->generateCodeNumber($purchaseReturn->header->branch_id, date('m'), date('y'));
			
            if ($purchaseReturn->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseReturnMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $purchaseReturn->header->id));
			}
        }

        $this->render('create', array(
            'purchaseReturn' => $purchaseReturn,
            'purchaseInvoice' => $purchaseInvoice,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'product' => $product,
        ));
    }

    public function actionUpdate($id)
    {
        $purchaseReturn = $this->instantiate($id);

        $purchaseReturn->header->admin_id = Yii::app()->user->id;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		
		$purchaseInvoice = Search::bind(new PurchaseInvoice('search'), isset($_GET['PurchaseInvoice']) ? $_GET['PurchaseInvoice'] : array());
		
		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseInvoice->normalizeCnMonthBy($cnMonth);
		
		$dataProvider = $purchaseInvoice->searchByPurchaseReturn();
		$dataProvider->criteria->with = array(
			'purchaseHeader:resetScope' => array(
				'with' => 'supplier:resetScope'
			),
		);
		
        if (isset($_POST['Submit']))
        {
            $this->loadState($purchaseReturn);
			$purchaseReturn->generateCodeNumber($purchaseReturn->header->branch_id, date('m'), date('y'));
			
            if ($purchaseReturn->save(Yii::app()->db))
			{
				Yii::app()->session['PurchaseReturnMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $purchaseReturn->header->id));
			}
        }

        $this->render('update', array(
            'purchaseReturn' => $purchaseReturn,
            'purchaseInvoice' => $purchaseInvoice,
			'cnMonth' => strtoupper($cnMonth),
			'dataProvider' => $dataProvider,
            'product' => $product,
        ));
    }

    public function actionView($id)
    {
        $purchaseReturn = $this->loadModel($id);
		
		$purchaseInvoice = $purchaseReturn->purchaseInvoice(array(
			'scopes' => 'resetScope',
			'with' => array(
				'purchaseHeader:resetScope' => array(
					'with' => 'supplier:resetScope',
				),
			),
		));
		$warehouse = $purchaseReturn->warehouse(array('scopes' => 'resetScope'));
		$branch = $purchaseReturn->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('purchase_return_header_id', $purchaseReturn->id);
		$detailsDataProvider = new CActiveDataProvider('PurchaseReturnDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'product:resetScope'=>array(
				'with'=>array('unit:resetScope'),
			),
		);

        $this->render('view', array(
			'purchaseReturn' => $purchaseReturn,
			'purchaseInvoice' => $purchaseInvoice,
			'warehouse' => $warehouse,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id)
    {
        if (!(Yii::app()->user->checkAccess('administrator')))
        {
            if (!(isset(Yii::app()->session['PurchaseReturnMemoAllowed']) && Yii::app()->session['PurchaseReturnMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('PurchaseReturnMemoAllowed');

        $purchaseReturn = $this->loadModel($id);
		
		$purchaseInvoice = $purchaseReturn->purchaseInvoice(array(
			'scopes' => 'resetScope',
			'with' => array(
				'purchaseHeader:resetScope' => array(
					'with' => 'supplier:resetScope',
				),
			),
		));
		$warehouse = $purchaseReturn->warehouse(array('scopes' => 'resetScope'));
		$branch = $purchaseReturn->branch(array('scopes' => 'resetScope'));
		
		$purchaseReturnDetails = $purchaseReturn->purchaseReturnDetails(array(
			'with' => array(
				'product:resetScope' => array(
					'with' => 'unit:resetScope',
				),
			),
		));

//        $purchaseReturnSupplier = ($purchaseReturn->is_non_tax) ? $purchaseReturn->purchaseInvoice->purchaseHeader->supplier->name : $purchaseReturn->purchaseInvoice->purchaseHeader->supplier->company;
//        $purchaseReturnHeaderText = ($purchaseReturn->is_non_tax) ? '' : 'PT. Lanusa';

        $this->render('memo', array(
            'purchaseReturn' => $purchaseReturn,
			'purchaseInvoice' => $purchaseInvoice,
			'warehouse' => $warehouse,
			'branch' => $branch,
			'purchaseReturnDetails' => $purchaseReturnDetails,
//            'purchaseReturnSupplier' => $purchaseReturnSupplier,
//            'purchaseReturnHeaderText' => $purchaseReturnHeaderText,
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $purchaseReturn = $this->loadModel($id);
            if ($purchaseReturn !== null)
            {
                $purchaseReturn->is_inactive = !$purchaseReturn->is_inactive;
                $purchaseReturn->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin()
    {
        $purchaseReturn = Search::bind(new PurchaseReturnHeader('search'), isset($_GET['PurchaseReturnHeader']) ? $_GET['PurchaseReturnHeader'] : array());
        
        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';
        $warehouseId = (isset($_GET['WarehouseId'])) ? $_GET['WarehouseId'] : '';
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseReturn->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $purchaseReturn->search();
        //$dataProvider->criteria->with = array('purchaseInvoice.purchaseHeader');
		$dataProvider->criteria->with = array(
			'purchaseInvoice:resetScope' => array(
				'with' => array(
					'purchaseHeader:resetScope' => array( 
						'with' => 'supplier:resetScope',
					),
				),
			),
			'warehouse:resetScope',
		);
        $dataProvider->criteria->compare('purchaseHeader.supplier_id', $supplierId);
        $dataProvider->criteria->compare('warehouse_id', $warehouseId);

        $this->render('admin', array(
            'purchaseReturn' => $purchaseReturn,
            'dataProvider' => $dataProvider,
            'supplierId' => $supplierId,
            'warehouseId' => $warehouseId,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlAddProduct($id, $nt)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            if (isset($_POST['PurchaseReturnHeader']['purchase_invoice_id']))
                $purchaseReturn->addDetail($_POST['PurchaseReturnHeader']['purchase_invoice_id']);

            $this->renderPartial('_detail', array(
                'purchaseReturn' => $purchaseReturn,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            $purchaseReturn->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseReturn' => $purchaseReturn,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);
			
			$returnInvoice = $purchaseReturn->header->purchaseInvoice(array(
				'scopes' => 'resetScope',
				'with' => array(
					'purchaseHeader:resetScope' => array(
						'with' => 'supplier:resetScope',
					),
				),
			));
            $object = array(
                'purchase_invoice_codeNumber' => $returnInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT),
                'supplier_company' => $returnInvoice->purchaseHeader->supplier->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($index, $id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            if (isset($_POST['PurchaseReturnHeader']['purchase_invoice_id']))
            {
                $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->details[$index]->getTotal($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
                $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->getSubTotal($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
                $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->getCalculatedTax($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
                $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->getGrandTotal($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
            }
            else
            {
                $total = 0.00;
                $subTotal = 0.00;
                $tax = 0.00;
                $grandTotal = 0.00;
            }

            echo CJSON::encode(array(
                'total' => $total,
                'tax' => $tax,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            if (isset($_POST['PurchaseReturnHeader']['purchase_invoice_id']))
            {
                $tax = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->getCalculatedTax($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
                $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReturn->getGrandTotal($_POST['PurchaseReturnHeader']['purchase_invoice_id'])));
            }
            else
            {
                $tax = 0.00;
                $grandTotal = 0.00;
            }

            echo CJSON::encode(array(
                'tax' => $tax,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    protected function reportGrandTotal($dataProvider)
    {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

        return $grandTotal;
    }

	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$purchaseReturn = $this->instantiate($id);

			$this->loadState($purchaseReturn);
			
			$purchaseReturn->generateCodeNumber($purchaseReturn->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($purchaseReturn->header->getCodeNumber(PurchaseReturnHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}
	
    public function instantiate($id)
    {
        if (empty($id))
            $purchaseReturn = new PurchaseReturn(new PurchaseReturnHeader(), array());
        else
        {
            $purchaseReturnHeader = $this->loadModel($id);
            $purchaseReturn = new PurchaseReturn($purchaseReturnHeader, $purchaseReturnHeader->purchaseReturnDetails);
        }

        return $purchaseReturn;
    }

    public function loadModel($id)
    {
        $model = PurchaseReturnHeader::model()->findByPk($id);
		
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
		
        return $model;
    }

    protected function loadState($purchaseReturn)
    {
        if (isset($_POST['PurchaseReturnHeader']))
        {
            $purchaseReturn->header->attributes = $_POST['PurchaseReturnHeader'];
        }
        if (isset($_POST['PurchaseReturnDetail']))
        {
            foreach ($_POST['PurchaseReturnDetail'] as $i => $item)
            {
                if (isset($purchaseReturn->details[$i]))
                    $purchaseReturn->details[$i]->attributes = $item;
                else
                {
                    $detail = new PurchaseReturnDetail();
                    $detail->attributes = $item;
                    $purchaseReturn->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseReturnDetail']) < count($purchaseReturn->details))
                array_splice($purchaseReturn->details, $i + 1);
        }
        else
            $purchaseReturn->details = array();
    }
}
