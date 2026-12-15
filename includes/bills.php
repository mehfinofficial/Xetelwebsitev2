<?php /* Bill showcase: A4 invoice with its thermal receipt. Sample data only; totals are calculated. */
$bills = [
  ['shop'=>'Star Traders', 'city'=>'Connaught Place, Delhi', 'party'=>'Arnav Enterprises', 'place'=>'Jalandhar, Punjab', 'gst'=>18,
   'items'=>[['LED TV 32 inch','8528',5,11500],['Soundbar 2.1','8518',4,3200],['HDMI Cable','8544',20,140]]],
  ['shop'=>'CareWell Medicos', 'city'=>'Model Town, Ludhiana', 'party'=>'City Clinic', 'place'=>'Ludhiana, Punjab', 'gst'=>5,
   'items'=>[['Paracetamol 650','3004',40,32,'B1208','08/28'],['Cough Syrup 100ml','3004',12,118,'C0743','03/28'],['Vitamin D3','3004',20,145,'D4117','11/27']]],
  ['shop'=>'Metro Wholesale', 'city'=>'Karol Bagh, Delhi', 'party'=>'Gupta General Store', 'place'=>'Jaipur, Rajasthan', 'gst'=>5,
   'items'=>[['Basmati Rice 25kg','1006',8,2150],['Toor Dal 30kg','0713',5,3600],['Mustard Oil 15L','1514',6,2280]]],
  ['shop'=>'Spice Court', 'city'=>'Sector 17, Chandigarh', 'party'=>'Table 7', 'place'=>'Dine in', 'gst'=>5,
   'items'=>[['Paneer Tikka','9963',1,260],['Dal Makhani','9963',1,220],['Butter Naan','9963',4,45],['Fresh Lime Soda','9963',2,80]]],
  ['shop'=>'Meher Jewellers', 'city'=>'Hall Bazaar, Amritsar', 'party'=>'Simran Kaur', 'place'=>'Amritsar, Punjab', 'gst'=>3,
   'items'=>[['Gold Ring 22K','7113',1,56700,'4.200','12,500.00','4,200.00'],['Gold Earrings 22K','7113',1,91800,'6.800','12,500.00','6,800.00'],['Silver Anklet','7113',2,9400,'80.000','220.00','1,200.00']]],
  ['shop'=>'Northway Logistics', 'city'=>'Transport Nagar, Delhi', 'party'=>'Arnav Enterprises', 'place'=>'Jalandhar, Punjab', 'gst'=>5,
   'items'=>[['Freight, 18 cartons','9965',1,7800],['Loading charges','9965',1,600],['Door delivery','9965',1,450]]],
];
$m = fn($n) => number_format($n, 2);
?>
    <section class="bx" id="bills" aria-labelledby="billsTitle">
      <div class="feat-head">
        <h2 id="billsTitle">One sale. <em>Two perfect bills.</em></h2>
      </div>
      <div class="bx-track" tabindex="0" aria-label="Sample bills, swipe to see more">
<?php foreach ($bills as $n => $b):
  $sub = 0; $qty = 0; foreach ($b['items'] as $i) { $sub += $i[2] * $i[3]; $qty += $i[2]; }
  $tax = round($sub * $b['gst'] / 100, 2); $total = $sub + $tax; $no = 101 + $n;
?>
        <div class="bx-slide">
          <div class="bx-pair bx-v<?= $n ?>">
<?php if ($n === 1): $half = $b['gst'] / 2; ?>
            <div class="bx-a4">
              <div class="p-head"><div><strong><?= $b['shop'] ?></strong><span><?= $b['city'] ?><br>GSTIN 00AAAAA0000A0Z0</span></div><div><b>Tax invoice</b><span>No. PH-<?= $no ?><br>15 Dec 2026</span></div></div>
              <div class="p-to"><div><span>Billed to</span><b><?= $b['party'] ?></b><span><?= $b['place'] ?></span></div><div><span>Amount due</span><em>₹<?= $m($total) ?></em></div></div>
              <table><thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>Rate</th><th>Amount</th></tr></thead>
                <tbody><?php foreach ($b['items'] as $i): ?><tr><td><?= $i[0] ?></td><td><?= $i[4] ?></td><td><?= $i[5] ?></td><td><?= $i[2] ?></td><td><?= $m($i[3]) ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?></tbody></table>
              <div class="p-sum"><div class="bx-row"><span>Subtotal</span><span><?= $m($sub) ?></span></div><div class="bx-row"><span>CGST <?= $half ?>%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row"><span>SGST <?= $half ?>%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row"><b>Total</b><b>₹<?= $m($total) ?></b></div></div>
              <div class="p-foot"><span>Wishing you good health.</span><span>Authorised Signatory</span></div>
            </div>
            <div class="bx-roll">
              <strong><?= $b['shop'] ?></strong><span>PH-<?= $no ?>, 15/12/2026</span>
              <em>₹<?= $m($total) ?></em>
              <?php foreach ($b['items'] as $i): ?><div class="p-line"><div class="bx-row"><b><?= $i[0] ?></b><span><?= $m($i[2]*$i[3]) ?></span></div><small><?= $i[2] ?> × <?= $m($i[3]) ?>, batch <?= $i[4] ?>, exp <?= $i[5] ?></small></div><?php endforeach; ?>
              <div class="bx-row"><span>GST <?= $b['gst'] ?>%</span><span><?= $m($tax) ?></span></div>
              <svg aria-hidden="true" shape-rendering="crispEdges"><use href="#i-qr"/></svg>
              <span>Get well soon</span>
            </div>
<?php elseif ($n === 2): ?>
            <div class="bx-a4 rb ws">
              <div class="bx-row ws-head"><div><strong><?= $b['shop'] ?></strong><br><?= $b['city'] ?><br>GSTIN 00AAAAA0000A0Z0</div><div class="ws-r"><b>Tax Invoice</b><br>WH-<?= $no ?><br>15/12/2026</div></div>
              <div><span>Billed to</span><br><b><?= $b['party'] ?></b><br><?= $b['place'] ?></div>
              <table><tr><th>Item</th><th>HSN</th><th>Qty</th><th>Rate</th><th>Amount</th></tr><?php foreach ($b['items'] as $i): ?><tr><td><?= $i[0] ?></td><td><?= $i[1] ?></td><td><?= $i[2] ?></td><td><?= $m($i[3]) ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?></table>
              <div class="rb-sum"><div class="bx-row"><span>Subtotal</span><span><?= $m($sub) ?></span></div><div class="bx-row"><span>IGST <?= $b['gst'] ?>%</span><span><?= $m($tax) ?></span></div><div class="bx-row ws-total"><b>Total</b><b>₹<?= $m($total) ?></b></div></div>
              <div class="bx-row rb-end"><span>Thank you for your business.</span><span>Authorised Signatory</span></div>
            </div>
            <div class="bx-roll rb-roll">
              <strong><?= $b['shop'] ?></strong><div>Delivery slip</div>
              <div class="rb-cut"><div class="bx-row"><span>WH-<?= $no ?></span><span>15/12/26</span></div></div>
              <?php foreach ($b['items'] as $i): ?><div class="bx-item"><span><?= $i[0] ?></span><span><?= $i[2] ?></span><span><?= $m($i[2]*$i[3]) ?></span></div><?php endforeach; ?>
              <div class="rb-cut"><div class="bx-row"><span>IGST <?= $b['gst'] ?>%</span><span><?= $m($tax) ?></span></div><div class="bx-row"><b>TOTAL</b><b>₹<?= $m($total) ?></b></div></div>
              <div class="rb-cut">Total packs: <?= $qty ?><br><br>Received by ____________</div>
            </div>
<?php elseif ($n === 3): ?>
            <div class="bx-a4 rb">
              <div class="rb-c"><strong><?= $b['shop'] ?></strong><br><?= $b['city'] ?><br>GSTIN 00AAAAA0000A0Z0 | FSSAI 00000000000000<br><b>TAX INVOICE</b></div>
              <div class="rb-info"><span>Bill No: <?= $no ?></span><span>Date: 15/12/2026</span><span>Table: 7</span><span>Time: 20:42</span><span>KOT: 36, 38</span><span>Captain: Ravi</span></div>
              <table class="rb-shade"><tr><th>#</th><th>Item</th><th>SAC</th><th>Qty</th><th>Rate</th><th>Amount</th></tr><?php foreach ($b['items'] as $k => $i): ?><tr><td><?= $k+1 ?></td><td><?= $i[0] ?></td><td><?= $i[1] ?></td><td><?= $i[2] ?></td><td><?= $m($i[3]) ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?></table>
              <div class="rb-sum"><div class="bx-row"><span>Sub Total</span><span><?= $m($sub) ?></span></div><div class="bx-row"><span>CGST @ 2.5%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row"><span>SGST @ 2.5%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row rb-net"><b>Net Payable</b><b>₹ <?= $m($total) ?></b></div></div>
              <div>Payment mode: UPI<br>Total items: <?= count($b['items']) ?>, total qty: <?= $qty ?></div>
              <div class="bx-row rb-end"><span>E. &amp; O.E.</span><span>Cashier signature</span></div>
            </div>
            <div class="bx-roll rb-roll">
              <strong><?= $b['shop'] ?></strong><div><?= $b['city'] ?></div>
              <div class="rb-cut"><div class="bx-row"><span>Bill <?= $no ?></span><span>Table 7</span></div></div>
              <?php foreach ($b['items'] as $i): ?><div class="bx-item"><span><?= $i[0] ?></span><span><?= $i[2] ?></span><span><?= $m($i[2]*$i[3]) ?></span></div><?php endforeach; ?>
              <div class="rb-cut"><div class="bx-row"><span>Sub Total</span><span><?= $m($sub) ?></span></div><div class="bx-row"><span>GST 5%</span><span><?= $m($tax) ?></span></div><div class="bx-row"><b>TOTAL</b><b>₹<?= $m($total) ?></b></div></div>
              <div>Thank you, visit again</div>
            </div>
<?php elseif ($n === 4): ?>
            <div class="bx-a4 rb">
              <div class="bx-row"><span>GSTIN 00AAAAA0000A0Z0</span><span>Original for Recipient</span></div>
              <div class="rb-c"><strong><?= $b['shop'] ?></strong><br><?= $b['city'] ?><br><b>TAX INVOICE</b></div>
              <div class="bx-row rb-box"><span><b>Customer:</b> <?= $b['party'] ?><br><?= $b['place'] ?></span><span>Invoice No: MJ-<?= $no ?><br>Date: 15/12/2026</span></div>
              <table class="rb-grid"><tr><th>Description</th><th>HSN</th><th>Pcs</th><th>Net Wt (g)</th><th>Rate/g</th><th>Making</th><th>Amount</th></tr><?php foreach ($b['items'] as $i): ?><tr><td><?= $i[0] ?></td><td><?= $i[1] ?></td><td><?= $i[2] ?></td><td><?= $i[4] ?></td><td><?= $i[5] ?></td><td><?= $i[6] ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?></table>
              <div class="rb-sum"><div class="bx-row"><span>Taxable Value</span><span><?= $m($sub) ?></span></div><div class="bx-row"><span>CGST @ 1.5%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row"><span>SGST @ 1.5%</span><span><?= $m($tax/2) ?></span></div><div class="bx-row rb-net"><b>Invoice Total</b><b>₹ <?= $m($total) ?></b></div></div>
              <div class="rb-box">Payment: UPI / Card<br>Exchange and return as per shop policy. Please keep this bill.</div>
              <div class="bx-row rb-end"><span>Customer signature</span><span>For <?= $b['shop'] ?><br><br>Authorised Signatory</span></div>
            </div>
            <div class="bx-roll rb-roll">
              <strong><?= $b['shop'] ?></strong><div>MJ-<?= $no ?>, 15/12/2026</div>
              <?php foreach ($b['items'] as $i): ?><div class="rb-cut"><div><?= $i[0] ?></div><div class="bx-row"><span><?= $i[4] ?> g</span><span><?= $m($i[2]*$i[3]) ?></span></div></div><?php endforeach; ?>
              <div class="rb-cut"><div class="bx-row"><span>GST 3%</span><span><?= $m($tax) ?></span></div><div class="bx-row"><b>TOTAL</b><b>₹<?= $m($total) ?></b></div></div>
            </div>
<?php elseif ($n === 5): ?>
            <div class="bx-a4 rb">
              <div class="bx-row"><span>GSTIN 00AAAAA0000A0Z0</span><span>Consignor copy</span></div>
              <div class="rb-c"><strong><?= $b['shop'] ?></strong><br><?= $b['city'] ?><br><b>CONSIGNMENT NOTE (BILTY)</b></div>
              <table class="rb-grid rb-left"><tr><td>GR No: <b><?= $no ?></b></td><td>Date: 15/12/2026</td></tr><tr><td>From: <b>Delhi</b></td><td>To: <b>Jalandhar</b></td></tr><tr><td>Consignor<br><b>Star Traders</b><br>Delhi</td><td>Consignee<br><b><?= $b['party'] ?></b><br>Jalandhar</td></tr><tr><td>Vehicle: DL 00 AB 0000</td><td>Invoice value: ₹86,258.00</td></tr></table>
              <table class="rb-grid"><tr><th>Packages</th><th>Said to contain</th><th>Actual Wt</th><th>Charged Wt</th></tr><tr><td>18 cartons</td><td>Electronic goods</td><td>412 kg</td><td>420 kg</td></tr></table>
              <table class="rb-grid"><tr><th>Charges</th><th>Amount (₹)</th></tr><?php foreach ($b['items'] as $i): ?><tr><td><?= $i[0] ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?><tr><td>IGST @ 5%</td><td><?= $m($tax) ?></td></tr><tr><td><b>Grand Total (To Pay)</b></td><td><b><?= $m($total) ?></b></td></tr></table>
              <div>Goods carried at owner’s risk. Claims must be reported at delivery.</div>
              <div class="bx-row rb-end"><span>Consignor</span><span>Receiver</span><span>Booking clerk</span></div>
            </div>
            <div class="bx-roll rb-roll">
              <strong><?= $b['shop'] ?></strong><div>Booking receipt</div>
              <div class="rb-cut"><div class="bx-row"><span>GR <?= $no ?></span><span>15/12/26</span></div><div>Delhi to Jalandhar</div></div>
              <div class="bx-row"><span>Packages</span><span>18</span></div><div class="bx-row"><span>Charged Wt</span><span>420 kg</span></div>
              <div class="rb-cut"><div class="bx-row"><b>TO PAY</b><b>₹<?= $m($total) ?></b></div></div>
              <svg aria-hidden="true" shape-rendering="crispEdges"><use href="#i-qr"/></svg>
            </div>
<?php else: ?>
            <div class="bx-a4">
              <div class="bx-frame">
                <div class="bx-top"><span>GSTIN : 00AAAAA0000A0Z0</span><i>Original Copy</i></div>
                <div class="bx-title"><u>TAX INVOICE</u><strong><?= $b['shop'] ?></strong><span><?= $b['city'] ?></span></div>
                <div class="bx-party">
                  <div><b><i>Party Details :</i></b><br><?= $b['party'] ?><br><?= $b['place'] ?></div>
                  <div>Invoice No. : <?= $no ?><br>Dated : 15-12-2026<br>Reverse Charge : N</div>
                </div>
                <table>
                  <thead><tr><th>S.N.</th><th>Description of Goods</th><th>HSN</th><th>Qty.</th><th>Price</th><th>Amount (₹)</th></tr></thead>
                  <tbody><?php foreach ($b['items'] as $k => $i): ?><tr><td><?= $k+1 ?>.</td><td><?= $i[0] ?></td><td><?= $i[1] ?></td><td><?= $i[2] ?></td><td><?= $m($i[3]) ?></td><td><?= $m($i[2]*$i[3]) ?></td></tr><?php endforeach; ?>
                    <tr class="bx-fill"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td>Add : IGST @ <?= $b['gst'] ?>%</td><td></td><td></td><td></td><td><?= $m($tax) ?></td></tr></tbody>
                </table>
                <div class="bx-total"><b>Grand Total</b><span><?= $qty ?> Units</span><b>₹ <?= $m($total) ?></b></div>
                <div class="bx-end">
                  <div><b><u>Terms &amp; Conditions</u></b><br>1. Goods once sold will not be taken back.<br>2. Subject to local jurisdiction only.</div>
                  <div>Receiver’s Signature :<br><br><b>for <?= $b['shop'] ?></b><br><br>Authorised Signatory</div>
                </div>
              </div>
            </div>
            <div class="bx-roll">
              <strong><?= $b['shop'] ?></strong>
              <div class="bx-row"><span>Date 15/12/2026</span><span>No. <?= $no ?></span></div>
              <p>Sales Invoice</p>
              <div class="bx-item bx-head"><span>Item</span><span>Qty</span><span>Total</span></div>
              <?php foreach ($b['items'] as $i): ?><div class="bx-item"><span><?= $i[0] ?></span><span><?= $i[2] ?></span><span><?= $m($i[2]*$i[3]) ?></span></div><?php endforeach; ?>
              <div class="bx-sum">
                <div class="bx-row"><span>Sub-Total</span><span><?= $m($sub) ?></span></div>
                <div class="bx-row"><span>Tax (<?= $b['gst'] ?>%)</span><span><?= $m($tax) ?></span></div>
                <div class="bx-row"><b>Grand Total</b><b><?= $m($total) ?></b></div>
              </div>
              <p><em>Thank you for your business.</em></p>
              <svg aria-hidden="true" shape-rendering="crispEdges"><use href="#i-qr"/></svg>
            </div>
<?php endif; ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
      <div class="bx-dots"><?php foreach ($bills as $n => $b): ?><button type="button" aria-label="Show bill <?= $n+1 ?>"></button><?php endforeach; ?></div>
      <ul class="bx-points">
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 6h24v36l-4-3-4 3-4-3-4 3-4-3-4 3z"/><path class="hi" d="M19 27l10-12"/><circle class="hi" cx="19.5" cy="17" r="2.5"/><circle class="hi" cx="28.500" cy="25" r="2.500"/></svg><h3>GST ready</h3><p>HSN codes, tax and totals are worked out for you.</p></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="7" width="24" height="34" rx="2"/><path d="M13 15h12M13 21h12M13 27h6"/><path class="hi bg" d="M26 22h15v21l-2.500-2-2.500 2-2.500-2-2.500 2-2.500-2-2.500 2z"/><path class="hi" d="M30 28h7M30 33h7"/></svg><h3>A4 and thermal</h3><p>Print whichever the moment needs, or both.</p></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M34 20V8a2 2 0 00-2-2H12a2 2 0 00-2 2v32a2 2 0 002 2h14"/><path d="M16 14h12M16 21h9M16 28h5"/><path class="hi" d="M25 39l1-6 13-13 5 5-13 13z"/></svg><h3>Made your way</h3><p>We customise the bill format to suit your business.</p></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 39l2.500-8A17 17 0 1117 37z"/><path class="hi" d="M16 24l16-8-5 17-4-7zM23 26l9-10"/></svg><h3>Share on WhatsApp</h3><p>Send the bill to your customer right after the sale.</p></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M28 14V8H8v32h20v-3M13 16h10M13 23h7"/><path class="hi" d="M19 28h15v-8h5l5 6v8h-4M19 28v6h4M29 34h6"/><circle class="hi" cx="26" cy="34" r="3"/><circle class="hi" cx="38" cy="34" r="3"/></svg><h3>E-way bill with the invoice</h3><p>No typing the same details again on the portal.</p></li>
        <li><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 17V8h9M31 8h9v9M40 31v9h-9M17 40H8v-9"/><path class="hi" d="M15 15h7v7h-7zM26 15h7v7h-7zM15 26h7v7h-7zM26 26h2M33 26v7h-7M31 30h2"/></svg><h3>UPI QR on the bill</h3><p>Customers scan and pay.</p></li>
      </ul>
    </section>