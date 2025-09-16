<?php

class SaleInvoiceController extends Controller
{
	public function actionSummary()
	{
		$invoiceHeader = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

		$dataProvider = $invoiceHeader->search();
		$dataProvider->criteria->compare('deliveryHeader.customer_id', $customerId);
		$dataProvider->criteria->join = "INNER JOIN " . DeliveryHeader::model()->tableName() . " deliveryHeader ON deliveryHeader.id = t.delivery_header_id INNER JOIN " . Customer::model()->tableName() . " customer ON deliveryHeader.customer_id = customer.id";

		$page = array('size' => $pageSize, 'current' => $currentPage);
		$date = array('attribute' => 't.date', 'start' => $startDate, 'end' => $endDate);

		$sort = new CSort(get_class($invoiceHeader));
		$sort->attributes = array('t.date', 'customer.name');

		$dataProvider = ReportHelper::finalizeDataProvider($dataProvider, $page, $sort, $date);
		
		$saleInvoiceSummary = new SaleInvoiceSummary($invoiceHeader->search());
		$saleInvoiceSummary->setupLoading();
		$saleInvoiceSummary->setupPaging($pageSize, $currentPage);
		$saleInvoiceSummary->setupSorting();
		$saleInvoiceSummary->setupFilter($startDate, $endDate, $customerId);
		
		if (isset($_GET['SaveExcel']))
			$this->saveToExcel($dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));

		$this->render('summary', array(
			'invoiceHeader' => $invoiceHeader,
			'saleInvoiceSummary' => $saleInvoiceSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'customerId' => $customerId,
		));
	}
	
	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->deliveryHeader->grandTotal;

		return $grandTotal;
	}
	
	protected function saveToExcel($dataProvider, array $options = array())
	{
		spl_autoload_unregister(array('YiiBase', 'autoload'));
		include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
		spl_autoload_register(array('YiiBase', 'autoload'));

		$objPHPExcel = new PHPExcel();

		$documentProperties = $objPHPExcel->getProperties();
		$documentProperties->setCreator('Galatech');
		$documentProperties->setTitle('Laporan Penjualan Barang');

		$worksheet = $objPHPExcel->setActiveSheetIndex(0);
		$worksheet->setTitle('Pembelian');

		$worksheet->getColumnDimension('A')->setAutoSize(true);
		$worksheet->getColumnDimension('B')->setAutoSize(true);
		$worksheet->getColumnDimension('C')->setAutoSize(true);
		$worksheet->getColumnDimension('D')->setAutoSize(true);
		$worksheet->getColumnDimension('E')->setAutoSize(true);
		$worksheet->getColumnDimension('F')->setAutoSize(true);
		$worksheet->getColumnDimension('G')->setAutoSize(true);
		$worksheet->getColumnDimension('H')->setAutoSize(true);
		$worksheet->getColumnDimension('I')->setAutoSize(true);
		$worksheet->getColumnDimension('J')->setAutoSize(true);
		$worksheet->getColumnDimension('K')->setAutoSize(true);

		$worksheet->mergeCells('A1:K1');
		$worksheet->mergeCells('A2:K2');
		$worksheet->mergeCells('A3:K3');

		$worksheet->getStyle('A1:K5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$worksheet->getStyle('A1:K5')->getFont()->setBold(true);

		$worksheet->setCellValue('A1', 'Galatech');
		$worksheet->setCellValue('A2', 'Penjualan Barang');
		$worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

		$worksheet->setCellValue('A5', 'Invoice #');
		$worksheet->setCellValue('B5', 'Tanggal');
		$worksheet->setCellValue('C5', 'Pengiriman #');
		$worksheet->setCellValue('D5', 'Customer');

		$worksheet->getStyle('A5:K5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

		$worksheet->setCellValue('E5', 'Nama Barang');
		$worksheet->setCellValue('F5', 'Ukuran');
		$worksheet->setCellValue('G5', 'Jumlah');
		$worksheet->setCellValue('H5', 'Satuan');
		$worksheet->setCellValue('I5', 'Harga Satuan');
		$worksheet->setCellValue('J5', 'Diskon');
		$worksheet->setCellValue('K5', 'Total');

		$counter = 8;
		foreach ($dataProvider->data as $header)
		{	
			$worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			foreach ($header->deliveryHeader->deliveryDetails as $detail)
			{   
				$worksheet->getStyle("G{$counter}:K{$counter}")->getNumberFormat()->setFormatCode('#,##0');
				$worksheet->setCellValue("A{$counter}", $detail->deliveryHeader->saleInvoices[0]->getCodeNumber(SaleInvoice::CN_CONSTANT));
				$worksheet->setCellValue("B{$counter}", Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->deliveryHeader->saleInvoices[0]->date)));
				$worksheet->setCellValue("C{$counter}", $detail->deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT));
				$worksheet->setCellValue("D{$counter}", $detail->deliveryHeader->customer->company);
				$worksheet->setCellValue("E{$counter}", $detail->product->name);
				$worksheet->setCellValue("F{$counter}", $detail->product->size);
				$worksheet->setCellValue("G{$counter}", $detail->quantity);
				$worksheet->setCellValue("H{$counter}",  $detail->product->unit->name);
				$worksheet->setCellValue("I{$counter}", $detail->unit_price);
				$worksheet->setCellValue("J{$counter}", $detail->discount);
				$worksheet->setCellValue("K{$counter}", $detail->total);

				$counter++;
			}
		}

		header('Content-Type: application/xlsx');
		header('Content-Disposition: attachment;filename="penjualan.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');

		Yii::app()->end();
	}
}
