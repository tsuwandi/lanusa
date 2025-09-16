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

    .hcolumn1header { width: 40% }
    .hcolumn1value { width: 60% }
    .hcolumn2header { width: 40% }
    .hcolumn2value { width: 60% }

    .sig1 { width: 25% }
    .sig2 { width: 25% }
    .sig3 { width: 25% }
    .sig4 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: larger"><?php echo CHtml::encode(CHtml::value($branch, 'name')); ?></div>
    <div style="font-size: larger">Pengeluaran Giro Pembelian</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Giro Pembelian #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseCheque->getCodeNumber(PurchaseCheque::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Issue Date</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseCheque, 'issue_date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Due Date</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseCheque, 'due_date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchaseReceiptHeader, 'supplier.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Catatan</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchaseCheque, 'note')); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
				<div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Faktur Pembelian #</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode($purchaseReceiptHeader->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Tanggal Faktur</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseReceiptHeader, 'date')); ?></div>
                </div>
				<div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Giro #</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseCheque, 'cheque_number')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Bank</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseCheque, 'bank')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">jumlah Rp</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseCheque, 'amount'))); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Tanda Terima,</div>
        </div>
        <div class="divtablecell sig2">
            <div>Disiapkan oleh,</div>
        </div>
        <div class="divtablecell sig3">
            <div>Diperiksa oleh,</div>
        </div>
        <div class="divtablecell sig4">
            <div>Hormat kami,</div>
        </div>
    </div>
</div>