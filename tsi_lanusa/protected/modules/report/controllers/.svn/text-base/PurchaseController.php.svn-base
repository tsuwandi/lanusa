<?php

class PurchaseController extends Controller
{
	public function actionSummary()
	{
		$purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
		$supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

		$purchaseSummary = new PurchaseSummary($purchaseHeader->search());
		$purchaseSummary->setupLoading();
		$purchaseSummary->setupPaging($pageSize, $currentPage);
		$purchaseSummary->setupSorting();
		$purchaseSummary->setupFilter($startDate, $endDate);
		
		if (isset($_GET['SaveExcel']))
			$this->saveToExcel($purchaseSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));
		
		$this->render('summary', array(
			'purchaseHeader' => $purchaseHeader,
			'purchaseSummary' => $purchaseSummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'supplierId' => $supplierId,
		));
	}
	
	protected function saveToExcel($dataProvider, array $options = array())
	{
		spl_autoload_unregister(array('YiiBase', 'autoload'));
		include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
		spl_autoload_register(array('YiiBase', 'autoload'));

		$objPHPExcel = new PHPExcel();

		$documentProperties = $objPHPExcel->getProperties();
		$documentProperties->setCreator('Lanusa');
		$documentProperties->setTitle('Laporan Pembelian Barang');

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

		$worksheet->mergeCells('A1:J1');
		$worksheet->mergeCells('A2:J2');
		$worksheet->mergeCells('A3:J3');

		$worksheet->getStyle('A1:J5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$worksheet->getStyle('A1:J5')->getFont()->setBold(true);

		$worksheet->setCellValue('A1', 'Lanusa');
		$worksheet->setCellValue('A2', 'Pembelian Barang');
		$worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

		$worksheet->setCellValue('A5', 'Pembelian #');
		$worksheet->setCellValue('B5', 'Tanggal');
		$worksheet->setCellValue('C5', 'Supplier');

		$worksheet->getStyle('A5:J5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

		$worksheet->setCellValue('D5', 'Nama Barang');
		$worksheet->setCellValue('E5', 'Ukuran');
		$worksheet->setCellValue('F5', 'Jumlah');
		$worksheet->setCellValue('G5', 'Satuan');
		$worksheet->setCellValue('H5', 'Harga Satuan');
		$worksheet->setCellValue('I5', 'Diskon');
		$worksheet->setCellValue('J5', 'Total');

		$counter = 8;
		foreach ($dataProvider->data as $header)
		{
			$worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			foreach ($header->purchaseDetails as $detail)
			{
				$worksheet->getStyle("F{$counter}:J{$counter}")->getNumberFormat()->setFormatCode('#,##0');
				$worksheet->setCellValue("A{$counter}", $detail->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT));
				$worksheet->setCellValue("B{$counter}", Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->purchaseHeader->date)));
				$worksheet->setCellValue("C{$counter}", $detail->purchaseHeader->supplier->company);
				$worksheet->setCellValue("D{$counter}", $detail->product->name);
				$worksheet->setCellValue("E{$counter}", $detail->product->size);
				$worksheet->setCellValue("F{$counter}", $detail->quantity);
				$worksheet->setCellValue("G{$counter}", $detail->product->unit->name);
				$worksheet->setCellValue("H{$counter}", $detail->unit_price);
				$worksheet->setCellValue("I{$counter}", $detail->discount);
				$worksheet->setCellValue("J{$counter}", $detail->total);

				$counter++;
			}
		}

		header('Content-Type: application/xlsx');
		header('Content-Disposition: attachment;filename="pembelian.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');

		Yii::app()->end();
	}
	
	protected function reportGrandTotal($dataProvider)
	{
		$grandTotal = 0.00;

		foreach ($dataProvider->data as $data)
			$grandTotal += $data->grandTotal;

		return $grandTotal;
	}
}
