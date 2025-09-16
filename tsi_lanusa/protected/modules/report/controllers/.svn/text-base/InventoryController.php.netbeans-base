<?php

class InventoryController extends Controller
{
	public function actionSummary()
	{
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
		$branch = Branch::model()->findByPk(Yii::app()->user->branch_id);
		
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$inventorySummary = new InventorySummary($product->search());
		$inventorySummary->setupLoading();
		$inventorySummary->setupPaging($pageSize, $currentPage);
		$inventorySummary->setupSorting();
//		$inventorySummary->setupFilter($startDate, $endDate);
		
		$this->render('summary', array(
			'product' => $product,
			'inventorySummary' => $inventorySummary,
			'branch' => $branch,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
		));
	}
	
	protected function saveToExcel($dataProvider, array $options = array())
	{
		spl_autoload_unregister(array('YiiBase', 'autoload'));
		include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
		spl_autoload_register(array('YiiBase', 'autoload'));

		$objPHPExcel = new PHPExcel();

		$documentProperties = $objPHPExcel->getProperties();
		$documentProperties->setCreator('Galatech');
		$documentProperties->setTitle('Laporan Gudang');

		$worksheet = $objPHPExcel->setActiveSheetIndex(0);
		$worksheet->setTitle('Gudang');

		$worksheet->getColumnDimension('A')->setAutoSize(true);
		$worksheet->getColumnDimension('B')->setAutoSize(true);
		$worksheet->getColumnDimension('C')->setAutoSize(true);
		$worksheet->getColumnDimension('D')->setAutoSize(true);
		$worksheet->getColumnDimension('E')->setAutoSize(true);
		$worksheet->getColumnDimension('F')->setAutoSize(true);
		$worksheet->getColumnDimension('G')->setAutoSize(true);

		$worksheet->mergeCells('A1:G1');
		$worksheet->mergeCells('A2:G2');
		$worksheet->mergeCells('A3:G3');
		$worksheet->mergeCells('A5:B5');
		$worksheet->mergeCells('C5:D5');
		$worksheet->mergeCells('E5:F5');

		$worksheet->getStyle('A1:G5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$worksheet->getStyle('A1:G5')->getFont()->setBold(true);

		$worksheet->setCellValue('A1', 'Galatech');
		$worksheet->setCellValue('A2', 'Laporan Gudang');
		$worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

		$worksheet->setCellValue('A5', 'Kategori');
		$worksheet->setCellValue('C5', 'Nama Produk');
		$worksheet->setCellValue('E5', 'Ukuran');
		$worksheet->setCellValue('G5', 'Stok');

		$worksheet->getStyle('A5:G6')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
		$worksheet->getStyle('A5:G6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		$worksheet->setCellValue('A6', 'Transaksi #');
		$worksheet->setCellValue('B6', 'Tanggal');
		$worksheet->setCellValue('C6', 'Jenis');
		$worksheet->setCellValue('D6', 'Pelaksana');
		$worksheet->setCellValue('E6', 'Jumlah Masuk');
		$worksheet->setCellValue('F6', 'Jumlah Keluar');
		$worksheet->setCellValue('G6', 'Gudang');

		$counter = 8;
		foreach ($dataProvider->data as $header)
		{
			$worksheet->getStyle("A{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			$worksheet->getStyle("E{$counter}")->getNumberFormat()->setFormatCode('#,##0');

			$worksheet->setCellValue("A{$counter}", $header->category->name);
			$worksheet->setCellValue("C{$counter}", $header->name);
			$worksheet->setCellValue("E{$counter}", $header->size);
			$worksheet->setCellValue("G{$counter}", $header->getCurrentStock());

			$counter++;
			foreach ($header->inventories as $detail)
			{
				$worksheet->getStyle("I{$counter}:J{$counter}")->getNumberFormat()->setFormatCode('#,##0');
				$worksheet->setCellValue("A{$counter}", $detail->transaction_number);
				$worksheet->setCellValue("B{$counter}", Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->date)));
				$worksheet->setCellValue("C{$counter}",  $detail->transactionType);
				$worksheet->setCellValue("D{$counter}", $detail->transaction_subject);
				$worksheet->setCellValue("E{$counter}", $detail->quantity_in);
				$worksheet->setCellValue("F{$counter}", $detail->quantity_out);
				$worksheet->setCellValue("G{$counter}", $detail->warehouse->name);
				
				$counter++;
			}
			$counter++;
		}
		

		header('Content-Type: application/xlsx');
		header('Content-Disposition: attachment;filename="laporan gudang.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');

		Yii::app()->end();
	}
}
