<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Ukuran</th>
		<?php if ($delivery->header->isNewRecord): ?>
			<th style="text-align: center">Stok</th>
		<?php endif; ?>
        <th style="text-align: center">Jumlah</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Diskon (%)</th>
        <th style="text-align: center">Total</th>
        <th></th>
    </tr>
    <?php foreach ($delivery->details as $i => $detail): ?>
		
		<?php $detailProduct = $detail->product(array('scopes' => 'resetScope', 'with' => 'unit:resetScope')); ?>
	
		<tr style="background-color: azure">
            <td style="width: auto">
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::activeTextField($detail, "[$i]product_name", array('size' => 30, 'maxLength' => 200)); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
            </td>
			<?php if ($delivery->header->isNewRecord): ?>
				<td style="text-align: center; width: 5%">
					<?php echo CHtml::hiddenField("current_stock_{$i}", ($currentStock = $detail->getCurrentStock($delivery->header->warehouse_id))); ?>
					<span><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $currentStock));  ?></span>
				</td>
			<?php endif; ?>
            <td style="text-align: center; width: 5%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 7, 'maxLength' => 20,
                    'onchange' => ($delivery->header->is_non_tax) ? '' : 'if (parseInt($(this).val()) > parseInt($("#current_stock_' . $i . '").val())) $(this).val($("#current_stock_' . $i . '").val());' .
                        CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('AjaxJsonTotal', array('id' => $delivery->header->id, 'index' => $i)),
                            'success' => 'function(data) {
							$("#unit_price_' . $i . '").html(data.unitPrice);
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
							$("#discount").html(data.discount);
							$("#tax").html(data.tax);
							$("#grand_total").html(data.grandTotal);
						}',
					)),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detailProduct, 'unit.name')); ?>
            </td>
            <td style="text-align: center; width: 15%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 10, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('AjaxJsonTotal', array('id' => $delivery->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#unit_price_' . $i . '").html(data.unitPrice);
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
							$("#discount").html(data.discount);
							$("#tax").html(data.tax);
							$("#grand_total").html(data.grandTotal);
						}',
                    )),
                ));
                ?>
                <div id="unit_price_<?php echo $i; ?>" style="text-align: left; font-size: smaller">
					<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                </div>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            <td style="text-align: center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]discount", array('size' => 3, 'maxLength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('AjaxJsonTotal', array('id' => $delivery->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
							$("#discount").html(data.discount);
							$("#tax").html(data.tax);
							$("#grand_total").html(data.grandTotal);
						}',
                    )),
                ));
                ?>
				<?php echo CHtml::error($detail, 'discount'); ?>
            </td>
            <td style="text-align: right; width: 15%">
                <span id="total_<?php echo $i; ?>">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('AjaxHtmlRemoveProduct', array('id' => $delivery->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    ));
                    ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
            </td>
        </tr>
	<?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->subTotal)); ?>
            </span>
        </td>
        <?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2">
            Diskon
            <?php echo CHtml::activeTextField($delivery->header, 'discount', array('size' => 2, 'maxlength' => 2,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('AjaxJsonDiscountTaxTotal', array('id' => $delivery->header->id)),
                    'success' => 'function(data) {
						$("#discount").html(data.discount);
						$("#tax").html(data.tax);
						$("#grand_total").html(data.grandTotal);
					}',
                )),
            ));
            ?>
			<?php echo '%'; ?>
        </td>
        <td style="text-align: right">
            <span id="discount">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedDiscount)); ?>
            </span>
        </td>
        <?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2">Uang Muka:</td>
        <td style="text-align: right">
			<?php echo CHtml::activeDropDownList($delivery->header, 'sale_downpayment_id', CHtml::listData(SaleDownpayment::model()->findAllByAttributes(array('customer_id' => $delivery->header->customer_id), array('condition' => "id NOT IN (SELECT COALESCE(sale_downpayment_id, 0) FROM " . DeliveryHeader::model()->tableName() . " WHERE sale_downpayment_id <> ALL (SELECT COALESCE(sale_downpayment_id, 0) FROM " . DeliveryHeader::model()->tableName() . " WHERE id = :id))", 'params' => array(':id' => $delivery->header->id))), 'id', 'amount'), array('empty' => '',
				'onchange' => CHtml::ajax(array(
					'type' => 'POST',
					'dataType' => 'JSON',
					'url' => CController::createUrl('AjaxJsonTaxTotal', array('id' => $delivery->header->id)),
					'success' => 'function(data) {
						$("#tax").html(data.tax);
						$("#grand_total").html(data.grandTotal);
					}',
				)),
			));
			?>
        </td>
		<?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2">
            PPN
			<?php
			echo CHtml::activeTextField($delivery->header, 'tax', array('size' => 2, 'maxlength' => 2,
				'onchange' => CHtml::ajax(array(
					'type' => 'POST',
					'dataType' => 'JSON',
					'url' => CController::createUrl('AjaxJsonTaxTotal', array('id' => $delivery->header->id)),
					'success' => 'function(data) {
						$("#tax").html(data.tax);
						$("#grand_total").html(data.grandTotal);
					}',
				)),
			));
			?>
			<?php echo '%'; ?>
        </td>
        <td style="text-align: right">
            <span id="tax">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->calculatedTax)); ?>
            </span>
        </td>
		<?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2">Ongkos Kirim:</td>
        <td style="text-align: right">
			<?php
			echo CHtml::activeTextField($delivery->header, 'shipping_fee', array('size' => 10, 'maxLength' => 20,
				'onchange' => CHtml::ajax(array(
					'type' => 'POST',
					'dataType' => 'JSON',
					'url' => CController::createUrl('AjaxJsonGrandTotal', array('id' => $delivery->header->id)),
					'success' => 'function(data) {
									$("#grand_total").html(data.grandTotal);
								}',
				)),
			));
			?>
			<?php echo CHtml::error($delivery->header, 'shipping_fee'); ?>
        </td>
		<?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="5"></td>
        <td colspan="2" style="font-weight: bold">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $delivery->grandTotal)); ?>
            </span>
        </td>
		<?php if ($delivery->header->isNewRecord): ?>
			<td></td>
		<?php endif; ?>
    </tr>
</table>
