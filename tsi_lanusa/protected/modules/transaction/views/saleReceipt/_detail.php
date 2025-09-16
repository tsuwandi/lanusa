<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center; width: 20%">Invoice #</th>
		<th style="text-align: center; width: 25%">Tanggal</th>
		<th style="text-align: center; width: 25%">Total(Rp)</th>
		<th style="text-align: center; width: 30%">Memo</th>
		<th></th>
	</tr>
	<?php foreach ($saleReceipt->details as $i=>$detail): ?>

		<tr style="background-color: azure">
			<td>
				<?php echo CHtml::activeHiddenField($detail, "[$i]sale_invoice_id"); ?>
				<?php echo CHtml::encode($detail->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?>
			</td>
			<td style="text-align: center">
				<?php echo CHtml::encode(CHtml::value($detail, 'saleInvoice.date')); ?>
			</td>
			
			<td style="text-align: right">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'saleInvoice.totalInvoice'))); ?>
			</td>
			<td>
				<?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 30, 'maxLength' => 100)); ?>
			</td>
			<td style="width: 5%">
				<?php if ($detail->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $saleReceipt->header->id, 'index' => $i)),
							'update'=>'#detail_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	<tr style="background-color: aquamarine">
		<td></td>
		<td style="text-align: right; font-weight: bold">Total</td>
		<td style="text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleReceipt->totalInvoice)); ?></td>
		<td></td>
		<td></td>
	</tr>
</table>
