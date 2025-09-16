<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
    .hcolumn1 { width: 50% }
    .hcolumn2 { width: 50% }

    .hcolumn1header { width: 35% }
    .hcolumn1value { width: 65% }
    .hcolumn2header { width: 35% }
    .hcolumn2value { width: 65% }
		
    .theader1 { width: 43%}
    .theader2 { width: 11%}
    .theader3 { width: 7%}
    .theader4 { width: 7%}
    .theader5 { width: 12%}
    .theader6 { width: 5%}
    .theader7 { width: 15%}
        
    .sig1 { width: 25% }
    .sig2 { width: 50% }
    .sig3 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: 16px"><?php echo CHtml::encode(CHtml::value($branch, 'name')); ?></div>
    <div style="font-size: 16px">INVOICE</div>
</div>

<br /><br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Invoice #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($deliveryHeader, 'date')))); ?></div>
                </div>

            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Customer</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($deliveryHeader, 'customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Pengiriman #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th class="theader1" style="font-size:14px">Nama Barang</th>
        <th class="theader2" style="font-size:14px">Size</th>
        <th class="theader3" style="font-size:14px">Qty</th>
        <th class="theader4" style="font-size:14px">Unit</th>
        <th class="theader5" style="font-size:14px">Price</th>
        <?php if ($saleInvoice->is_non_tax): ?>
            <th class="theader6" style="font-size:14px">Disc</th>
        <?php endif; ?>
        <th class="theader7" style="font-size:14px">Amt</th>
    </tr>
    <?php foreach ($deliveryHeader->deliveryDetails as $i => $detail): ?>
        <tr class="titems">
            <td style="font-size:14px"><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
            <td style="text-align: center; font-size:14px" ><?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?></td>
            <td style="text-align: center; font-size:14px"><?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?></td>
            <td style="text-align: center; font-size:14px"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
            <td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
            <?php if ($saleInvoice->is_non_tax): ?>
                <td style="text-align: center; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount'))); ?></td>
            <?php endif; ?>
            <td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($detail, 'total')))); ?></td>
        </tr>
    <?php endforeach; ?>
    <?php for ($j = 25, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td colspan ="5" style="border-top: 2px solid; font-weight: bold; font-size:14px">Sub Total</td>
        <?php if ($saleInvoice->is_non_tax): ?><td style="border-top: 2px solid">&nbsp;</td><?php endif; ?>
        <td style="border-top: 2px solid; font-weight: bold; text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleInvoice, 'deliveryHeader.subTotal'))); ?></td>
    </tr>
    <tr>
        <td colspan ="5" style="font-size:14px">Diskon</td>
        <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
        <td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice, 'deliveryHeader.calculatedDiscount'))); ?></td>
    </tr>
    <tr>
        <td colspan ="5" style="font-size:14px">Uang Muka</td>
        <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
        <td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleInvoice, 'deliveryHeader.saleDownpayment.amount'))); ?></td>
    </tr>
    <tr>
        <td colspan ="5" style="font-size:14px">PPN</td>
        <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
		<td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleInvoice, 'deliveryHeader.calculatedTax'))); ?></td>
<!--        <td style="text-align: right; font-size:14px"><?php //echo $saleInvoiceTaxValue; ?></td>-->
    </tr>
    <tr>
        <td colspan ="5" style="font-size:14px">Ongkos Kirim</td>
        <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
        <td style="text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleInvoice, 'deliveryHeader.shipping_fee'))); ?></td>
    </tr>
    <tr>
        <td colspan ="5" style="font-weight: bold; font-size:14px">Grand Total</td>
        <?php if ($saleInvoice->is_non_tax): ?><td>&nbsp;</td><?php endif; ?>
        <td style="font-weight: bold; text-align: right; font-size:14px"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'deliveryHeader.grandTotal')))); ?></td>
    </tr>
</table>

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($saleInvoice, 'deliveryHeader.grandTotal')))); ?>
    rupiah
</div>

<br />

<div style="font-weight: bold">Catatan: <?php echo CHtml::encode(CHtml::value($saleInvoice, 'note')); ?></div>

<br />
<br />
<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div style="font-size: 12px">Penerima,</div>
        </div>
        <div class="divtablecell sig2">
            &nbsp;
        </div>
        <div class="divtablecell sig3">
            <div style="font-size: 12px">Hormat Kami,</div>
        </div>
    </div>
</div>