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

    .hcolumn1header { width: 55% }
    .hcolumn1value { width: 45% }
    .hcolumn2header { width: 35% }
    .hcolumn2value { width: 65% }

    .sig1 { width: 25% }
    .sig2 { width: 50% }
    .sig3 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: larger"><?php echo CHtml::encode(CHtml::value($branch, 'name')); ?></div>
    <div style="font-size: larger">PURCHASE RECEIPT ORDER</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanda Terima Pembelian #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseReceipt->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseReceipt, 'date')))); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($supplier, 'company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Catatan</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseReceipt, 'note')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th>Nomor Faktur</th>
        <th>Tanggal</th>
        <th>Supplier</th>
        <th>Total</th>
        <th>Memo</th>
    </tr>
    <?php foreach ($purchaseReceiptDetails as $i => $detail): ?>
        <tr class="titems">
            <td><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.cn_ordinal')); ?></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.date')); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoice.purchaseHeader.supplier.company')); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'purchaseInvoice.totalPurchase'))); ?></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td style="border-top: 2px solid"></td>
        <td style="border-top: 2px solid"></td>
        <td style="border-top: 2px solid;text-align: right">Total</td>
        <td style="border-top: 2px solid;text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($purchaseReceipt, 'totalPurchase')))); ?></td>
        <td style="border-top: 2px solid"></td>
    </tr>
</table>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Penerima,</div>
        </div>
        <div class="divtablecell sig2">
            &nbsp;
        </div>
        <div class="divtablecell sig3">
            <div>Hormat Kami,</div>
        </div>
    </div>
</div>