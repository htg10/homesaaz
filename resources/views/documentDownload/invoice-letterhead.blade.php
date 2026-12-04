@php
    $pageW = $tpl['page'][0];
    $pageH = $tpl['page'][1];
@endphp
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $docTypeLabel }} - {{ $docKey }}</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8pt;
            color: #222;
        }

        .page {
            position: relative;
            width: {{ $pageW }}mm;
            height: {{ $pageH }}mm;
            overflow: hidden;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .bg {
            position: absolute;
            left: 0;
            top: 0;
            width: {{ $pageW }}mm;
            height: {{ $pageH }}mm;
        }

        .abs {
            position: absolute;
        }

        .cell {
            position: absolute;
            overflow: hidden;
            white-space: nowrap;
            font-size: 7.5pt;
            padding: 0 1mm;
            box-sizing: border-box;
        }

        .cell.r {
            padding-right: 2mm;
        }

        .it td {
            padding: 0 1mm;
            font-size: 7.5pt;
            white-space: nowrap;
            overflow: hidden;
            vertical-align: middle;
        }

        .c {
            text-align: center;
        }

        .l {
            text-align: left;
        }

        .r {
            text-align: right;
        }

        .box {
            font-size: 8pt;
            line-height: 1.35;
        }

        .cmp {
            font-size: 6.8pt;
            line-height: 1.12;
        }

        .lbl {
            color: #555;
            font-size: 7pt;
        }

        /* Document-details box on the slips: ~25mm wide and ~10mm tall of clear artwork
           above the pre-printed item header. Everything inside, labels included, follows
           this size — .lbl's own 7pt would otherwise blow the box open. */
        .box.narrow {
            font-size: 5pt;
            line-height: 0.95;
        }

        .box.narrow .lbl {
            font-size: 5pt;
        }

        .tot {
            position: absolute;
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }

        .tot td {
            padding: 0.35mm 1mm;
        }

        .tot .net td {
            font-weight: bold;
            font-size: 8.5pt;
            border-top: 0.4mm solid #333;
        }

        .tot.gst td {
            padding: 0.2mm 1mm;
            font-size: 6.8pt;
            text-align: left;
            white-space: nowrap;
        }

        .tot.gst .net td {
            font-size: 7.3pt;
        }

        /* GST DETAILS table: Rate / Taxable Value / CGST / SGST (or IGST), one row per GST rate
           in the document, plus a bold TOTAL row — matches the reference "GST DETAILS:" box. */
        .gstdet {
            position: absolute;
            border-collapse: collapse;
            font-size: 5pt;
            line-height: 1.05;
        }

        .gstdet td {
            padding: 0mm 0.9mm;
            text-align: right;
            white-space: nowrap;
        }

        .gstdet td:first-child {
            text-align: left;
        }

        .gstdet .cap td {
            font-weight: bold;
            font-style: italic;
            text-align: left;
            padding-bottom: 0.25mm;
        }

        .gstdet .hdr td {
            font-weight: bold;
            border-bottom: 0.25mm solid #333;
            padding-bottom: 0.25mm;
        }

        .gstdet .net td {
            font-weight: bold;
            border-top: 0.3mm solid #333;
        }

        /* plain details page (after the letterhead pages) */
        .plain {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8pt;
            color: #222;
            padding: 12mm;
        }

        .plain h3 {
            font-size: 10pt;
            margin: 4mm 0 2mm;
            background: #eee;
            padding: 2mm;
        }

        .kv {
            width: 100%;
            border-collapse: collapse;
        }

        .kv td {
            border-bottom: 0.2mm solid #ddd;
            padding: 1mm;
            font-size: 7.5pt;
            word-wrap: break-word;
        }

        .kv .k {
            width: 22%;
            color: #7A1430;
            font-weight: bold;
        }

        .grid {
            width: 100%;
            border-collapse: collapse;
        }

        .grid th,
        .grid td {
            border: 0.2mm solid #ddd;
            padding: 1mm;
            font-size: 7pt;
        }

        .grid th {
            background: #f3f3f3;
            text-align: left;
        }
    </style>
</head>

<body>

    @php
        // Only the party fields this sheet actually has (config: party_fields). Default: all.
        $partyFields = $tpl['party_fields'] ?? ['name', 'address', 'city', 'cell', 'gstin'];
        $pageW = $tpl['page'][0];
        $pageH = $tpl['page'][1];
        $it = $tpl['items'];
        $cols = $it['columns'];
        $rowH = $it['row_h'];
        $top = $it['top'];
        $bottom = $it['bottom'];
        $perPage = max(1, (int) floor(($bottom - $top) / $rowH));

        // Credit note (and other docs) use different column aliases than the cash memo / invoice keys.
        // Map them onto the keys this sheet reads, without overriding values that already exist.
        $items = array_map(function ($r) {
            $r['Quantity'] = $r['Quantity'] ?? ($r['Qty'] ?? null);
            $r['TaxPrate'] = $r['TaxPrate'] ?? ($r['TaxPRate'] ?? ($r['TaxRate'] ?? null));
            $r['Amount'] = $r['Amount'] ?? ($r['Amt'] ?? null);
            $r['HSNCODE'] = $r['HSNCODE'] ?? ($r['HsnCode'] ?? null);
            return $r;
        }, $items);
        if (empty($header['AccName']) && !empty($header['CustName'])) {
            $header['AccName'] = $header['CustName'];
        }
        if (empty($header['CMDate']) && !empty($header['CrDate'])) {
            $header['CMDate'] = $header['CrDate'];
        }
        if (!isset($header['NetAmt']) && isset($header['CrNetAmt'])) {
            $header['NetAmt'] = $header['CrNetAmt'];
        }
        // Credit note header discount (SplDiscamt) is shown as the Discount row.
        if (empty($header['AddDiscAmt']) && !empty($header['SplDiscamt'])) {
            $header['AddDiscAmt'] = $header['SplDiscamt'];
        }
        // Show the user-facing document number (CrNo / CMNo), not the internal key (CrId).
        // Debit Note: $docKey (the Cheque.ChequeID used to fetch this document) is the real "Doc No"
        // shown in the Document Download list — verified live (Doc No 91614, Cheque No 688, both for
        // the same row): header['ChequeNo'] is a DIFFERENT, unrelated reference number (cheque no.),
        // not a document number, so it must never be printed as "No." — $docKey takes priority.
        $displayNo = $header['CMNo'] ?? ($header['CrNo'] ?? ($docKey ?: ($header['ChequeNo'] ?? null)));
        // Document prefix: "<LocationCode>/<DocTypeCode>-<number>", e.g. "HS-RGN/INV-8746".
        // LocationCode comes from config ('doc_initial' per template — the real
        // HOMESAAZ.dbo.CompanyRule.DocInitial for 'hse', auto uppercase of the template key for
        // every other location). DocTypeCode is a fixed short form per document type below.
        // Only prefixed when both the config value and the number itself are present;
        // templates with no 'doc_initial' print the bare number as before.
        if (!empty($tpl['doc_initial']) && $displayNo !== null && $displayNo !== '') {
            $docTypeCodes = [
                'INVOICE' => 'INV',
                'CREDIT CARD INVOICE' => 'CCI',
                'CASH MEMO' => 'CM',
                'QUOTATION' => 'QUO',
                'BOOK RECEIPT' => 'BR',
                'RECEIPT' => 'RCT',
                'DEBIT NOTE' => 'DN',
                'CREDIT NOTE' => 'CN',
                'PERFORMA' => 'PRO',
            ];
            $docTypeCode = $docTypeCodes[strtoupper((string) $docTypeLabel)] ?? null;
            $prefix = rtrim((string) $tpl['doc_initial'], '/-');
            $displayNo = $docTypeCode
                ? $prefix . '/' . $docTypeCode . '-' . $displayNo
                : $prefix . '/' . $displayNo;
        }
        if (empty($header['CMDate']) && !empty($header['ChequeDate'])) {
            $header['CMDate'] = $header['ChequeDate'];
        }
        // Debit notes carry only a header amount (CAmount) and no item lines: show it as one line.
        $hasItemAmount = count(array_filter(array_column($items, 'Amount'), fn($v) => $v !== null && $v !== '')) > 0;
        if (!$hasItemAmount && isset($header['CAmount']) && $header['CAmount'] !== null && $header['CAmount'] !== '') {
            $items = [['ItemName' => 'Debit Note', 'Amount' => $header['CAmount']]];
            if (!isset($header['NetAmt'])) {
                $header['NetAmt'] = $header['CAmount'];
            }
        }

        // Does the line Amount already contain GST?
        // - Credit notes carry TaxType (INC/EX) and keep their own rule.
        // - Invoice-type rows (cash memo, invoice, quotation, performa) carry IncTax / ExTax flags.
        //   Those flags describe the RATE only. The line Amount always includes GST: verified on live
        //   data, Amount = Qty*Rate + TaxAmt for both flag values. So GST must NOT be added again on top.
        $taxType = null;
        foreach ($items as $r) {
            if (!empty($r['TaxType'])) {
                $taxType = strtoupper(trim((string) $r['TaxType'])) === 'INC' ? 'INC' : 'EX';
                break;
            }
        }
        $usesFlags = false;
        foreach ($items as $r) {
            if (array_key_exists('IncTax', $r) || array_key_exists('ExTax', $r)) {
                $usesFlags = true;
                break;
            }
        }
        // ExTax = 1 marks a tax-exclusive bill (same rule as FloorWiseSalesService). With flags and no ExTax = 1, the bill is inclusive.
        $exFlag = false;
        foreach ($items as $r) {
            if (array_key_exists('ExTax', $r) && (int) $r['ExTax'] === 1) {
                $exFlag = true;
                break;
            }
        }
        // Decide the mode from the amounts themselves: Amount = Qty x Rate less discount (no GST) means exclusive;
        // Amount = that x (1 + GST) means inclusive. Flags are used only when the amounts do not decide it.
        $exVotes = 0;
        $incVotes = 0;
        foreach ($items as $r) {
            $q = (float) ($r['Quantity'] ?? 0);
            $rt = (float) (!empty($r['ORate']) ? $r['ORate'] : ($r['Rate'] ?? 0));
            $dp = (float) ($r['DiscPct'] ?? 0);
            $tp = (float) ($r['TaxPrate'] ?? 0);
            $amt = (float) ($r['Amount'] ?? 0);
            if ($q <= 0 || $rt <= 0 || $amt <= 0) {
                continue;
            }
            $taxable = $q * $rt * (1 - $dp / 100);
            if (abs($amt - $taxable) <= 0.05) {
                // Amount = Qty x ORate (less discount) can mean GST is inside ORate: the IncTax flag decides here.
                if (array_key_exists('IncTax', $r) && (int) $r['IncTax'] === 1) {
                    $incVotes++;
                } else {
                    $exVotes++;
                }
            } elseif (abs($amt - $taxable * (1 + $tp / 100)) <= 0.05) {
                $incVotes++;
            }
        }
        $amountDecides = ($exVotes + $incVotes) > 0;
        $amountHasGst = $taxType !== null
            ? $taxType === 'INC'
            : ($amountDecides ? $incVotes > $exVotes : ($usesFlags && !$exFlag));
        $isInvoiceExclusive = $taxType === null
            && ($amountDecides ? $exVotes > $incVotes : ($usesFlags && $exFlag));
        // Tax-exclusive bill: each line = Qty x Rate, less Discount, plus Tax.
        // Table mode: when the saved header NetAmt equals the saved line amounts (+ round off), print the table values as they are.
        // Cash memo, tax-exclusive lines (ExTax = 1): Gross = Qty x Rate, Discount, GST row, Round Off, Net.
        // Used only when that calculation matches the saved Net Amount.
        $cmExclOk = false;
        if ($items && array_key_exists('CmItemLabel', $items[0]) && isset($header['NetAmt']) && $header['NetAmt'] !== null && $header['NetAmt'] !== '') {
            $allEx = true;
            $cmNet = 0.0;
            foreach ($items as $r) {
                if ((int) ($r['ExTax'] ?? 0) !== 1 || (int) ($r['IncTax'] ?? 0) === 1) {
                    $allEx = false;
                    break;
                }
                $q = (float) ($r['Quantity'] ?? 0);
                $rt = (float) (!empty($r['ORate']) ? $r['ORate'] : ($r['Rate'] ?? 0));
                $dp = (float) ($r['DiscPct'] ?? 0);
                $tp = (float) ($r['TaxPrate'] ?? 0);
                $tx = round($q * $rt * (1 - $dp / 100), 2);
                $cmNet += $tx + round($tx * $tp / 100, 2);
            }
            if ($allEx && abs($cmNet + (float) ($header['RoundDisc'] ?? 0) - (float) $header['NetAmt']) <= 0.05) {
                $cmExclOk = true;
                $amountHasGst = false;
                $isInvoiceExclusive = true;
            }
        }
        $tableMode = false;
        if (!$cmExclOk && isset($header['NetAmt']) && $header['NetAmt'] !== null && $header['NetAmt'] !== '') {
            $sumAmt = (float) array_sum(array_column($items, 'Amount'));
            $sumTax = (float) array_sum(array_column($items, 'TaxAmt'));
            $roundT = (float) ($header['RoundDisc'] ?? 0);
            $netT = (float) $header['NetAmt'];
            if (abs($netT - ($sumAmt + $roundT)) <= 1) {
                $tableMode = true;      // line Amount already has GST
                $amountHasGst = true;
                $isInvoiceExclusive = false;
            } elseif (abs($netT - ($sumAmt + $sumTax + $roundT)) <= 1) {
                $tableMode = true;      // line Amount is without GST, GST is added on top
                $amountHasGst = false;
                $isInvoiceExclusive = false;
            }
        }
        $exclTotals = null;
        if ($isInvoiceExclusive) {
            $gSum = 0.0;
            $dSum = 0.0;
            $tSum = 0.0;
            $nSum = 0.0;
            $items = array_map(function ($r) use (&$gSum, &$dSum, &$tSum, &$nSum) {
                $qty = (float) ($r['Quantity'] ?? 0);
                $rate = (float) (!empty($r['ORate']) ? $r['ORate'] : ($r['Rate'] ?? 0));
                $gross = round($qty * $rate, 2);
                $disc = round($gross * (float) ($r['DiscPct'] ?? 0) / 100, 2);
                $taxable = $gross - $disc;
                $tax = round($taxable * (float) ($r['TaxPrate'] ?? 0) / 100, 2);
                $gSum += $gross;
                $dSum += $disc;
                $tSum += $tax;
                $nSum += $taxable + $tax;
                $r['Amount'] = $taxable;
                $r['DiscAmt'] = $disc;
                $r['TaxAmt'] = $tax;
                return $r;
            }, $items);
            $exclTotals = ['gross' => $gSum, 'disc' => $dSum, 'tax' => $tSum, 'net' => $nSum];
        }
        // Amount includes GST: back-calculate TaxAmt when the stored value is missing.
        if ($amountHasGst) {
            $items = array_map(function ($r) {
                $rt = (float) ($r['TaxPrate'] ?? 0);
                if (empty($r['TaxAmt']) && $rt > 0 && isset($r['Amount'])) {
                    $r['TaxAmt'] = round(((float) $r['Amount'] * $rt) / (100 + $rt), 2);
                }
                return $r;
            }, $items);
        }

        // Receipts have no item lines: put the payment details (pay mode, cheque no, cheque date) in the description cell.
        if (isset($header['RecNo'])) {
            $recParts = array_filter([
                trim((string) ($header['PayMode'] ?? '')),
                !empty($header['CheqNo']) ? 'No ' . trim((string) $header['CheqNo']) : null,
                !empty($header['CheqDate']) ? \Carbon\Carbon::parse($header['CheqDate'])->format('d-M-y') : null,
            ]);
            $recText = $recParts ? implode(' | ', $recParts) : 'Receipt';
            if (!count($items)) {
                $items = [['Amount' => $header['Amount'] ?? null]];
            }
            foreach ($items as $i => $row) {
                if (empty($row['ItemName'])) {
                    $items[$i]['ItemName'] = $recText;
                }
            }
            if (!isset($header['NetAmt']) && isset($header['Amount'])) {
                $header['NetAmt'] = $header['Amount'];
            }
        }

        $lineTotal = array_sum(array_column($items, 'Amount'));
        // Direct row-wise check: Gross = sum(Quantity x Rate) across every line, same Rate as the
        // printed Rate column (ORate first, Rate as fallback). Only usable when EVERY line actually
        // has a Quantity and Rate (receipts / header-only debit notes don't, so they skip this and
        // keep the header-reconciliation logic below).
        $rowWiseGross = null;
        if (count($items) > 0) {
            $allHaveQtyRate = true;
            $sumQR = 0.0;
            foreach ($items as $r) {
                $q = (float) ($r['Quantity'] ?? 0);
                $rt = (float) (!empty($r['ORate']) ? $r['ORate'] : ($r['Rate'] ?? 0));
                if ($q <= 0 || $rt <= 0) {
                    $allHaveQtyRate = false;
                    break;
                }
                $sumQR += $q * $rt;
            }
            if ($allHaveQtyRate) {
                $rowWiseGross = round($sumQR, 2);
            }
        }
        // AddDiscAmt 0 ho to DiscAmt try karo (?? 0 par nahi rukta); dono 0 ho to 0.
        $discAmt = (float) ($header['AddDiscAmt'] ?? 0) ?: ((float) ($header['DiscAmt'] ?? 0) ?: null);
        // Line-level discount (CashMemoDet.DiscAmt): line Amount is already net of it, so when header discount is 0,
        // show Discount = sum of line DiscAmt and Gross = Amount + DiscAmt.
        $lineDiscSum = (float) array_sum(array_column($items, 'DiscAmt'));
        // Line DiscAmt is stored ex-GST; add each line's GST so Gross/Discount are GST-inclusive like the line Amounts.
        $lineDiscIncl = 0.0;
        foreach ($items as $r) {
            $lineDiscIncl += (float) ($r['DiscAmt'] ?? 0) * (1 + (float) ($r['TaxPrate'] ?? 0) / 100);
        }
        $lineDiscUsed = $amountHasGst && $lineDiscSum > 0;
        // Special (header) discount on top of line discounts, e.g. 5% spl disc: kept separate unless it equals the line discount.
        $splDisc = 0.0;
        if ($lineDiscUsed) {
            $hdrDiscVal = (float) ($discAmt ?? 0);
            $splDisc = abs($hdrDiscVal - $lineDiscSum) > 0.01 ? $hdrDiscVal : 0.0;
            $discAmt = $lineDiscIncl + $splDisc;
        }
        $taxAmt = array_sum(array_column($items, 'TaxAmt'));
        $roundDisc = $header['RoundDisc'] ?? null;
        // Gross shown = taxable value (ex-GST). When Amount already has GST, take it out of the line total.
        // Gross = sum of line amounts (GST already inside for inclusive documents). GST shown below is inside the net.
        $grossAmount = $lineDiscUsed ? $lineTotal + $lineDiscIncl : $lineTotal;
        // Net = line total (GST already inside) without adding GST again; otherwise gross + GST.
        $baseNet = $amountHasGst ? $lineTotal : $lineTotal + $taxAmt;
        // Inclusive documents: net = gross - discount + round off (computed from the lines, so it always matches the printed totals).
        $netAmt = $amountHasGst
            ? ($lineDiscUsed ? $lineTotal - $splDisc : $lineTotal - (float) ($discAmt ?? 0)) + (float) ($roundDisc ?? 0)
            : $header['NetAmt'] ?? $baseNet - (float) ($discAmt ?? 0);
        if ($exclTotals !== null) {
            // Tax-exclusive: Gross Amount = Taxable + GST, before Round Off (matches the same
            // basis Net Payable uses, just without the round-off nudge) — not the pre-discount
            // list price. Discount is shown as an informational row only (each item's own
            // "Less : Disc" line already carries it); it is not subtracted again here.
            $grossAmount = $exclTotals['net'];
            $discAmt = $exclTotals['disc'];
            $netAmt = $exclTotals['net'] + (float) ($roundDisc ?? 0);
        }
        if ($tableMode) {
            // Print exactly what the table holds: GrossAmt, AddDiscAmt / DiscAmt, RoundDisc, NetAmt.
            $grossAmount = isset($header['GrossAmt']) && $header['GrossAmt'] !== null ? (float) $header['GrossAmt'] : $grossAmount;
            // Discount must make the printed totals add up: Gross - Discount + Round Off = Net.
            // 1) Header discount (AddDiscAmt) if saved.
            // 2) Lines already net of their discount (GrossAmt = sum of line Amounts): discount row shows 0.
            // 3) Gross is before line discounts (GrossAmt = sum of Amounts + line discounts): show the sum of line discounts.
            // 4) Anything else: the difference that makes the table add up.
            $sumLineAmt = (float) array_sum(array_column($items, 'Amount'));
            $lineDiscTable = (float) array_sum(array_column($items, 'DiscAmt'));
            $lineDiscInclTable = 0.0;
            foreach ($items as $r) {
                $lineDiscInclTable += (float) ($r['DiscAmt'] ?? 0) * ($amountHasGst ? 1 + (float) ($r['TaxPrate'] ?? 0) / 100 : 1);
            }
            $roundT2 = (float) ($header['RoundDisc'] ?? 0);
            $hdrDisc = (float) ($header['AddDiscAmt'] ?? 0);
            $cmOk = false;
            if ($cmOk) {
                // Already set from the ORate totals above.
            } elseif ($hdrDisc > 0) {
                $discAmt = $hdrDisc;
            } elseif ($lineDiscTable > 0 && abs($grossAmount - $sumLineAmt) <= 1) {
                // Line amounts are already net of line discounts: show the discount and add it back to Gross, so Gross - Discount + Round Off = Net.
                $discAmt = $lineDiscTable;
                $grossAmount = $grossAmount + $lineDiscTable;
            } elseif ($lineDiscTable > 0 && abs($grossAmount - ($sumLineAmt + $lineDiscInclTable)) <= 1) {
                $discAmt = $lineDiscTable;
            } elseif (abs($grossAmount - $sumLineAmt) <= 1) {
                $discAmt = 0.0;
            } else {
                $discAmt = max(0.0, round($grossAmount + $roundT2 - (float) $header['NetAmt'], 2));
            }
            $roundDisc = $header['RoundDisc'] ?? null;
            $netAmt = (float) $header['NetAmt'];
        }
        // Row-wise Qty x Rate takes final priority over every heuristic above, whenever it's usable
        // (every line has Quantity + Rate — see $rowWiseGross above) and this isn't an exclusive-tax
        // document (that branch's $exclTotals is already its own row-wise Qty x Rate calculation).
        if ($rowWiseGross !== null && !$isInvoiceExclusive) {
            $grossAmount = $rowWiseGross;
            $discAmt = max(0.0, round($rowWiseGross - $lineTotal, 2));
            $netAmt = $lineTotal + (float) ($roundDisc ?? 0);
        }
        // Final override: the system's own stored GrossAmt / NetAmt, whenever both are present,
        // take priority over every heuristic above (table mode, row-wise Qty x Rate, etc.).
        // Verified on two different documents (CMNo 8437, CMNo 1591) with different Gross
        // semantics — one taxable+GST, the other sum-of-line-Amount — the row-wise Rate x Qty
        // figure doesn't reliably match either, but the header's own GrossAmt/NetAmt always does.
        if (isset($header['GrossAmt']) && $header['GrossAmt'] !== null && $header['GrossAmt'] !== ''
            && isset($header['NetAmt']) && $header['NetAmt'] !== null && $header['NetAmt'] !== '') {
            $grossAmount = (float) $header['GrossAmt'];
            $netAmt = (float) $header['NetAmt'];
        }

        // Per-item breakdown for the "Less: Disc" / "GST x%" sub-lines printed under each row.
        // RowGross = Rate x Qty (list price — same figure already shown in the row's own Amount
        // cell, see the 'amount' cellMap below). ORate is preferred for Rate/Amount display across
        // ALL PDFs (explicit user decision, even on documents like CMNo 8477 where ORate and Rate
        // differ) — Rate is kept only as a fallback for rows where ORate itself is missing/empty.
        // Discount prefers the DB's own DiscPct/DiscAmt fields directly when present — verified
        // more reliable on CMNo 8476 item 3, where deriving the discount from RowGross vs Amount
        // (after stripping GST back out) gave 33.33% / -1,133.00, but the row's own stored
        // DiscPct/DiscAmt said 30% / -1,019.70 (its Amount/TaxAmt pair doesn't cleanly separate
        // into taxable+GST for that one row). Falls back to deriving it from RowGross vs the
        // taxable value only when DiscPct isn't usable. RowGstAmt = the GST portion already
        // inside the stored Amount (TaxAmt — back-calculated above for GST-inclusive docs, or
        // set directly in the exclusive-tax branch).
        $items = array_map(function ($r) use ($amountHasGst) {
            $rt = (float) (!empty($r['ORate']) ? $r['ORate'] : ($r['Rate'] ?? 0));
            $q = (float) ($r['Quantity'] ?? 0);
            $rowGross = round($rt * $q, 2);
            // Per-ROW inclusive/exclusive GST (not just the whole-document $amountHasGst): a
            // single bill can mix inclusive and exclusive lines (confirmed live — a document
            // with some items at "***" (GST baked into Rate, no sub-line) and one item printing
            // its own "GST 5%" sub-line). Explicit user decision: the row's own IncTax/ExTax
            // DB flag decides this, taking priority over the Amount arithmetic — verified live
            // (Invoice 8685, TOOTH PICK row): ExTax=1 but Amount(107.10) numerically already
            // equals Taxable(102.00)+GST(5.10), which the old amount-only test read as
            // "inclusive"; the flag is trusted instead, so this row now prints its own GST line.
            // Falls back to the amount-arithmetic test, then to the whole document's decision,
            // only when a row has neither flag set at all (e.g. Debit Note/Receipt/Credit Note,
            // which carry no IncTax/ExTax columns to begin with).
            $rowDp = (float) ($r['DiscPct'] ?? 0);
            $rowTp = (float) ($r['TaxPrate'] ?? 0);
            $rowAmt = (float) ($r['Amount'] ?? 0);
            $rowTaxable = $q * $rt * (1 - $rowDp / 100);
            $rowHasGst = null;
            if (array_key_exists('IncTax', $r) && (int) $r['IncTax'] === 1) {
                $rowHasGst = true;
            } elseif (array_key_exists('ExTax', $r) && (int) $r['ExTax'] === 1) {
                $rowHasGst = false;
            }
            if ($rowHasGst === null && $q > 0 && $rt > 0 && $rowAmt > 0) {
                if (abs($rowAmt - $rowTaxable) <= 0.05) {
                    $rowHasGst = false;
                } elseif (abs($rowAmt - $rowTaxable * (1 + $rowTp / 100)) <= 0.05) {
                    $rowHasGst = true;
                }
            }
            $r['RowHasGst'] = $rowHasGst ?? $amountHasGst;
            $taxAmt = (float) ($r['TaxAmt'] ?? 0);
            // A 0%-GST line can never carry real tax: force it to 0 instead of trusting
            // whatever is in the stored TaxAmt column. Verified live ("37 Avenue" invoice,
            // items AVA16/AVA152): TaxPrate printed "0.0000" / "GST 0%" on both rows, yet
            // CashMemoDet.TaxAmt still held a leftover non-zero value (111.15 / 221.64) from
            // the source data, which was printing as a GST sub-line under a 0% item and
            // getting folded into the "GST DETAILS" grouping logic below. The GST DETAILS
            // table itself already skips TaxPrate <= 0 rows (see $byRate below), so without
            // this the per-item sub-line was the only place the stale figure leaked through.
            if ((float) ($r['TaxPrate'] ?? 0) <= 0) {
                $taxAmt = 0.0;
            }
            // DiscPct present-but-zero means "genuinely no discount on this row" and must be
            // trusted as such — NOT treated the same as DiscPct being entirely absent. Verified
            // on a Quotation document (TblQutationDet, CMNo 112): DiscPct=0 and DiscountAmount=0
            // for every row (no real per-item discount anywhere), yet the derive-from-Amount
            // fallback below produced a fake "discount" that was mathematically always identical
            // to the row's own TaxAmt — because Amount there already equals RowGross exactly (no
            // discount baked in), so RowGross - (Amount - TaxAmt) reduces to TaxAmt itself. The
            // derive-from-Amount fallback is only correct for doc types (Cash Memo/Invoice) whose
            // Amount is genuinely the post-discount stored total; it must not run just because
            // DiscPct happens to be the valid value 0. It still runs when the DiscPct key is
            // missing/null outright (field not selected at all for that doctype).
            $discPctPresent = array_key_exists('DiscPct', $r) && $r['DiscPct'] !== null;
            $discPctField = $discPctPresent ? (float) $r['DiscPct'] : 0.0;
            if ($discPctField > 0) {
                $discPct = $discPctField;
                $discAmtField = (float) ($r['DiscAmt'] ?? 0);
                $disc = $discAmtField > 0 ? round($discAmtField, 2) : round($rowGross * $discPct / 100, 2);
            } elseif ($discPctPresent) {
                // DiscPct field exists and is validly 0 — no discount on this row, full stop.
                $disc = 0.0;
                $discPct = 0.0;
            } else {
                $amt = (float) ($r['Amount'] ?? 0);
                // Taxable (pre-GST) value: strip GST out of Amount for inclusive docs; exclusive
                // docs already have Amount reassigned to the taxable value in $exclTotals above.
                $taxableAmt = $amountHasGst ? $amt - $taxAmt : $amt;
                $disc = max(0.0, round($rowGross - $taxableAmt, 2));
                $discPct = $rowGross > 0 ? round($disc / $rowGross * 100, 2) : 0.0;
            }
            $r['RowGross'] = $rowGross;
            $r['RowDiscAmt'] = $disc;
            $r['RowDiscPct'] = $discPct;
            $r['RowGstAmt'] = round($taxAmt, 2);
            return $r;
        }, $items);

        // Intra-state -> CGST + SGST (half each); inter-state (TaxName has IGST) -> IGST. Computed
        // here (before the item rows are printed) so the per-item "GST x%" / "IGST x%" sub-line
        // label — and the GST DETAILS totals table further below — agree with each other; both
        // read this same $isIgst flag rather than each guessing it separately.
        $taxNamesForIgst = array_unique(
            array_filter(array_map(fn($r) => strtoupper((string) ($r['TaxName'] ?? '')), $items)),
        );
        $isIgst = count($taxNamesForIgst) && str_contains(implode(' ', $taxNamesForIgst), 'IGST');

        // Place-of-supply override: if the line item's own TaxName was recorded wrong at data
        // entry (e.g. CGST+SGST picked for an inter-state sale), fall back to comparing the
        // PARTY's state (header.State, already used for the address block below) against the
        // selling location's own state (tpl.state, set per template/location in config). This
        // is the legally correct test and takes priority over TaxName whenever both states are
        // known; if either is missing/unset, the TaxName-based result above is kept as-is.
        $locState = strtoupper(trim((string) ($tpl['state'] ?? '')));
        $partyState = strtoupper(trim((string) ($header['State'] ?? '')));
        if ($locState !== '' && $partyState !== '') {
            $isIgst = $partyState !== $locState;
        }

        // Whether the GST legend/table/markers show AT ALL: originally gated on GST-EXCLUSIVE
        // rows only, so a fully GST-inclusive document (e.g. Invoice 3804/Kirti Nagar) printed no
        // summary at all. Changed per explicit request — the summary now prints whenever the
        // document carries GST of ANY kind, inclusive or exclusive (see $taxAmtAny below), so a
        // 100%-inclusive invoice like 3804 gets its own "GST DETAILS" table too.
        $byRate = [];
        $gstMarker = [];
        // Keyed by "{rate}|{incl|excl}", not just rate — an 18% exclusive row and an 18%
        // inclusive row are kept as two separate GST-DETAILS rows (one marked "(Excl.)", one
        // "(Incl.)") instead of being summed into a single, misleading 18% line. $hasBothTypes
        // decides whether that label is printed at all: a document with only exclusive rows
        // (the common case, already verified against the client's reference PDF) keeps the
        // plain unlabeled look.
        foreach ($items as $r) {
            $rt = (float) ($r['TaxPrate'] ?? 0);
            if ($rt <= 0) {
                continue;
            }
            $type = !empty($r['RowHasGst']) ? 'incl' : 'excl';
            $k = $rt . '|' . $type;
            $byRate[$k] = [
                'rate' => $rt,
                'type' => $type,
                'amt' => ($byRate[$k]['amt'] ?? 0) + (float) ($r['TaxAmt'] ?? 0),
            ];
        }
        uasort($byRate, fn($a, $b) => $a['rate'] <=> $b['rate'] ?: $a['type'] <=> $b['type']);
        // One marker per row, in that same order: 5% -> *, 18% -> **, etc.
        $mi = 0;
        foreach ($byRate as $k => $g) {
            $mi++;
            $gstMarker[$k] = str_repeat('*', $mi);
        }
        // Summary shows once there's GST of any kind in the document (sum of every row's own
        // TaxAmt) — this is the new visibility gate, replacing the exclusive-only $taxAmtExcl.
        $taxAmtAny = array_sum(array_column($byRate, 'amt'));
        $gstTypes = array_unique(array_column($byRate, 'type'));
        $hasBothTypes = count($gstTypes) > 1;
        $gstTypeLabel = fn($type) => $type === 'incl' ? ' (Incl.)' : ' (Excl.)';
        // Marker on every row with a real GST rate (matching the reference print: even the
        // inclusive "***" rows carry a marker) — empty when the document has no exclusive row
        // at all, since then there's no legend/table below for a marker to point to.
        $items = array_map(function ($r) use ($gstMarker) {
            $rt = (float) ($r['TaxPrate'] ?? 0);
            $type = !empty($r['RowHasGst']) ? 'incl' : 'excl';
            $k = $rt . '|' . $type;
            $r['GstMarker'] = $gstMarker[$k] ?? '';
            return $r;
        }, $items);

        // Overall "Spl. Discount %" shown in the totals box: always against the real list price
        // (sum of each item's Rate x Qty), never against the Gross Amount row above — that row
        // can itself be the post-discount+GST figure (exclusive-tax docs), which would otherwise
        // make this percentage meaningless.
        $listGross = (float) array_sum(array_column($items, 'RowGross'));
        $splDiscPct = $listGross > 0 ? round(((float) ($discAmt ?? 0)) / $listGross * 100, 2) : 0.0;

        // Amount in words, from the final Net Payable (Net Amount) figure.
        if (!function_exists('hs_number_to_words_indian')) {
            function hs_number_to_words_indian(int $num): string
            {
                if ($num === 0) {
                    return 'RUPEES ZERO ONLY';
                }
                $ones = ['', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN',
                    'ELEVEN', 'TWELVE', 'THIRTEEN', 'FOURTEEN', 'FIFTEEN', 'SIXTEEN', 'SEVENTEEN', 'EIGHTEEN', 'NINETEEN'];
                $tens = ['', '', 'TWENTY', 'THIRTY', 'FORTY', 'FIFTY', 'SIXTY', 'SEVENTY', 'EIGHTY', 'NINETY'];
                $twoDigits = function (int $n) use ($ones, $tens): string {
                    if ($n < 20) {
                        return $ones[$n];
                    }
                    $t = intdiv($n, 10);
                    $o = $n % 10;
                    return trim($tens[$t] . ($o ? ' ' . $ones[$o] : ''));
                };
                $threeDigits = function (int $n) use ($ones, $twoDigits): string {
                    $h = intdiv($n, 100);
                    $r = $n % 100;
                    $parts = [];
                    if ($h) {
                        $parts[] = $ones[$h] . ' HUNDRED';
                    }
                    if ($r) {
                        $parts[] = $twoDigits($r);
                    }
                    return implode(' ', $parts);
                };
                $crore = intdiv($num, 10000000);
                $num %= 10000000;
                $lakh = intdiv($num, 100000);
                $num %= 100000;
                $thousand = intdiv($num, 1000);
                $num %= 1000;
                $hundred = $num;
                $parts = [];
                if ($crore) {
                    $parts[] = $threeDigits($crore) . ' CRORES';
                }
                if ($lakh) {
                    $parts[] = $threeDigits($lakh) . ' LAKHS';
                }
                if ($thousand) {
                    $parts[] = $threeDigits($thousand) . ' THOUSAND';
                }
                if ($hundred) {
                    $parts[] = $threeDigits($hundred);
                }
                return 'RUPEES ' . implode(' ', $parts) . ' ONLY';
            }
        }
        $amountWords = hs_number_to_words_indian((int) round($netAmt));
        $fmtPct = fn($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        // Each item now occupies 1 to 3 printed lines (main row, plus "Less: Disc" and "GST x%"
        // when they apply) instead of always exactly one row, so pages are filled by cumulative
        // height rather than a fixed item count.
        $subH = max(2.6, round($rowH * 0.58, 2));
        $itemLineCounts = [];
        foreach ($items as $idx => $r) {
            $n = 1;
            if ($r['RowDiscAmt'] > 0.004) {
                $n += 1; // "Less: Disc" line
            }
            if ($r['RowGstAmt'] > 0.004 && !$r['RowHasGst']) {
                $n += 1; // "GST x%" line — exclusive-tax rows only (per-row), see $hasGstLine below
            }
            $itemLineCounts[$idx] = $n;
        }
        $itemHeight = fn($idx) => $rowH + ($itemLineCounts[$idx] - 1) * $subH;
        $areaH = $bottom - $top;
        $chunks = [];
        $cur = [];
        $curH = 0.0;
        foreach ($items as $idx => $r) {
            $h = $itemHeight($idx);
            if ($curH + $h > $areaH && !empty($cur)) {
                $chunks[] = $cur;
                $cur = [];
                $curH = 0.0;
            }
            $cur[$idx] = $r;
            $curH += $h;
        }
        if (!empty($cur) || empty($chunks)) {
            $chunks[] = $cur;
        }
        // Running serial number across pages (chunks no longer hold a fixed item count each).
        $chunkStartIdx = [];
        $running = 0;
        foreach ($chunks as $ci => $ch) {
            $chunkStartIdx[$ci] = $running;
            $running += count($ch);
        }
        $lastChunk = end($chunks);
        $lastH = 0.0;
        foreach ($lastChunk as $idx => $r) {
            $lastH += $itemHeight($idx);
        }
        $totalsY = $tpl['totals'][1];
        $totalsOwnPage = $top + $lastH > $totalsY - 2;
        if ($totalsOwnPage) {
            $chunks[] = [];
        }

        $fmt = fn($v) => $v === null || $v === '' ? '-' : number_format((float) $v, 2);
        $shortDate = !empty($header['CMDate']) ? \Carbon\Carbon::parse($header['CMDate'])->format('d-M-Y') : '-';
        // Cash memo customer name/address can sit in TCustName / TCustAdd when no account is linked.
        $partyName = !empty($header['AccName'])
            ? $header['AccName']
            : (!empty($header['TCustName'])
                ? $header['TCustName']
                : $header['PartyName'] ?? '');
        $partyAddr = !empty($header['Address']) ? $header['Address'] : $header['TCustAdd'] ?? '';
        $cityLine = trim(($header['CityName'] ?? '') . ' ' . ($header['State'] ?? '') . ' ' . ($header['PIN'] ?? ''));

        // Salesman code + name (S.M. Code): SalManID is the salesman's own raw code. The name
        // against it comes back under EmpName for Cash Memo / Book Receipt, but under
        // SiteManName for Invoice / Credit Card Invoice (an old, pre-existing SQL alias that
        // was never actually the site manager there — it's the salesman via SalManID either
        // way). Quotation and Performa never had a separate salesman field at all, so both
        // stay blank there rather than show the site manager twice.
        $salesCode = trim((string) ($header['SalManID'] ?? ''));
        $salesMan = in_array($docTypeLabel, ['INVOICE', 'CREDIT CARD INVOICE'], true)
            ? trim((string) ($header['SiteManName'] ?? ''))
            : trim((string) ($header['EmpName'] ?? ''));
        // Manager name: always a genuinely separate field from the salesman, sourced from
        // SiteManID — via the new ManagerName join (Cash Memo / Invoice / Credit Card Invoice),
        // or SiteManName itself where that was already the only person field on the document
        // (Quotation / Performa). Blank where the underlying table has neither (Receipt / Debit
        // Note / Credit Note / Book Receipt).
        // Manager: only Quotation and Performa carry the manager under the old SiteManName
        // alias (they join Employee on their own SiteManID). Everywhere else SiteManName is
        // the SALESMAN (joined on SalManID), so a blanket "ManagerName ?? SiteManName" printed
        // the salesman's name again under "Manager" whenever a document had no site manager
        // set. Scope the fallback by document type so that can't happen.
        $managerName = in_array($docTypeLabel, ['QUOTATION', 'PERFORMA'], true)
            ? trim((string) ($header['SiteManName'] ?? ''))
            : trim((string) ($header['ManagerName'] ?? ''));
        $pktNo = null;
        foreach ($items as $r) {
            $bs = trim((string) ($r['BookSlipNum'] ?? ''));
            if ($bs !== '' && $bs !== '0') {
                $pktNo = $bs;
                break;
            }
        }
        // PKT No. now only ever prints on Cash Memo, Credit Note and Credit Card Invoice.
        $showPktNo = in_array($docTypeLabel, ['CASH MEMO', 'CREDIT NOTE', 'CREDIT CARD INVOICE'], true);
        // A template can switch PKT No. and the Item Code values off entirely
        // ('show_pkt_no' / 'show_item_code' in config/invoice_letterheads.php). The Item Code
        // COLUMN stays in place when it is switched off, because the artwork has the label
        // pre-printed — only the values stop being filled in, like the reference bill.
        if (array_key_exists('show_pkt_no', $tpl)) {
            $showPktNo = $showPktNo && (bool) $tpl['show_pkt_no'];
        }
        // Item Code values are not printed on ANY document. On the full-page sheets the
        // "Item Code" COLUMN stays where it is, because the artwork has that label
        // pre-printed — only the values are left blank. On the slips, which have no such
        // column, this also drops the code that used to be prefixed to the description.
        // A template can put them back with 'show_item_code' => true.
        $showItemCode = (bool) ($tpl['show_item_code'] ?? false);
        // Most full-page templates (ljp, rjc, fbd, noida, hse, av) have a tall 'invoice' box
        // (25-36mm) with plenty of room to print Manager / S.M. Code on their own full-size,
        // clearly labelled lines. 'hsd' (14mm) and every landscape slip (8-14.5mm) don't — there
        // the same lines would run into the item table header, so they fall back to a single
        // tightly-spaced small-font line instead.
        $roomyInvoiceBox = ($tpl['invoice'][3] ?? 0) >= 20;
        // The slips leave only ~25mm of clear artwork for this box, between the party block
        // and the logo. There "No. <number>  Date <date>" cannot share a line at any readable
        // size, so a narrow box gets its own tighter type scale (see the .narrow rule) and
        // puts the number, the date and the salesman each on a line of their own.
        // Narrow OR short: the hsd slip, for instance, is 52mm wide but only 8.5mm tall,
        // which is just as tight. Either one switches on the compact type scale.
        $narrowBox = ($tpl['invoice'][2] ?? 60) < 45 || ($tpl['invoice'][3] ?? 20) < 12;

        $shownHeader = [
            'AccName',
            'PartyName',
            'Address',
            'CityName',
            'State',
            'PIN',
            'Cell',
            'CSTNO',
            'CMDate',
            'EWAYBILL',
            'QRImage',
        ];
        $shownItem = [
            'ItemCode',
            'MasterItemCode',
            'HSNCODE',
            'ItemName',
            'ItemCatName',
            'TaxPrate',
            'Quantity',
            'UnitName',
            'UnitName2',
            'UnitName1',
            'Rate',
            'ORate',
            'Amount',
            'TaxAmt',
            'QRImage',
        ];
        $extraHeader = array_filter(
            $header,
            fn($v, $k) => !in_array($k, $shownHeader, true) && $v !== null && $v !== '' && !is_object($v),
            ARRAY_FILTER_USE_BOTH,
        );
        $extraItemKeys = [];
        foreach ($items as $row) {
            foreach (array_keys($row) as $k) {
                if (!in_array($k, $shownItem, true) && !in_array($k, $extraItemKeys, true) && $k !== 'QRImage') {
                    $extraItemKeys[] = $k;
                }
            }
        }
        $prettyLabel = function (string $k) {
            $l = preg_replace('/([a-z0-9])([A-Z])/', '$1 $2', $k);
            return trim(preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1 $2', $l));
        };
    @endphp

    {{-- ===================== LETTERHEAD PAGES ===================== --}}
    @foreach ($chunks as $pageNo => $chunk)
        <div class="page">
            <img class="bg" src="{{ $bg }}" alt="">

            {{-- "Since <year>" mark in the letterhead's top corner. Per template, because
                 each artwork has its own free spot and Rajco carries a different year:
                 'since' => [year, x mm, y mm, font pt] in config/invoice_letterheads.php.
                 Leave the key out of a template to print nothing on it. --}}
            @if (!empty($tpl['since']))
                <div class="abs"
                    style="left: {{ $tpl['since'][1] }}mm; top: {{ $tpl['since'][2] }}mm;
                           font-family: 'Times New Roman', Times, serif; font-style: italic;
                           font-size: {{ $tpl['since'][3] ?? 10 }}pt; color: #3c3c3c;
                           white-space: nowrap;">
                    Since {{ $tpl['since'][0] }}
                </div>
            @endif

            {{-- Column titles for sheets whose artwork has the table header band but no printed labels --}}
            @foreach ($tpl['header_labels'] ?? [] as $hl)
                <div class="cell {{ $hl[3] === 'center' ? 'c' : ($hl[3] === 'right' ? 'r' : 'l') }}"
                    style="left: {{ $hl[1] }}mm; width: {{ $hl[2] - $hl[1] }}mm; top: {{ $tpl['header_labels_y'] ?? 49 }}mm; height: 3mm; line-height: 3mm; font-size: 7pt; font-weight: bold;">
                    {{ $hl[0] }}</div>
            @endforeach

            @if (true)
                {{-- Party and document details: shown on every page of a long document --}}
                <div class="abs box {{ !empty($tpl['compact']) || !empty($tpl['party_compact']) ? 'cmp' : '' }}"
                    style="left: {{ $tpl['party'][0] }}mm; top: {{ $tpl['party'][1] }}mm; width: {{ $tpl['party'][2] }}mm; height: {{ $tpl['party'][3] }}mm;">
                    @if (empty($tpl['compact']) && empty($tpl['party_no_label']))
                        <span class="lbl">{{ $docTypeLabel }} To</span><br>
                    @endif
                    @if (in_array('name', $partyFields))
                        <strong>{{ $partyName }}</strong><br>
                    @endif
                    @if (in_array('address', $partyFields) && !empty($partyAddr))
                        {{ $partyAddr }}<br>
                    @endif
                    @if (in_array('city', $partyFields) && $cityLine !== '')
                        {{ $cityLine }}<br>
                    @endif
                    @if (in_array('cell', $partyFields) && !empty($header['Cell']))
                        Ph: {{ $header['Cell'] }}<br>
                    @endif
                    @if (in_array('gstin', $partyFields) && !empty($header['CSTNO']))
                        GSTIN: {{ $header['CSTNO'] }}
                    @endif
                </div>

                {{-- Document details --}}
                @if (!empty($tpl['invoice']))
                    <div class="abs box {{ !empty($tpl['compact']) ? 'cmp' : '' }} {{ $narrowBox ? 'narrow' : '' }}"
                        {{-- overflow:hidden is a hard guard: the slips leave only ~10mm of clear
                             artwork above the pre-printed item header bar, so if a long document
                             number or name ever grows this block it gets clipped instead of
                             printing across the bar. --}}
                        style="left: {{ $tpl['invoice'][0] }}mm; top: {{ $tpl['invoice'][1] }}mm; width: {{ $tpl['invoice'][2] }}mm; height: {{ $tpl['invoice'][3] }}mm; overflow: hidden; font-weight: bold; color: #000; {{ $roomyInvoiceBox || $narrowBox ? '' : 'font-size: 7pt;' }}">
                        {{-- Line clarifies which document number this is (Cash Memo No. /
                             Invoice No. / etc., from $docTypeLabel) instead of a bare "No." --}}
                        {{-- Whole box bold/black throughout (No./Date too), on every template;
                             bold text is wider, so the cramped (non-roomy) boxes drop to 7pt here
                             to stop "No. / Date" wrapping any worse than before. --}}
                        {{-- No./Date is one line at a slightly smaller size so "30-Nov-2026"
                             fits beside the document number instead of dropping the year onto
                             its own line. Each half is nowrap, so if a very long number still
                             forces a break, the whole "Date 30-Nov-2026" moves down together
                             and the date itself is never split. --}}
                        <span style="{{ $narrowBox ? '' : 'font-size: ' . ($roomyInvoiceBox ? '6.8pt' : '6.2pt') . ';' }}">
                            <span style="white-space: nowrap;"><span class="lbl" style="color: inherit;">{{ $docTypeLabel }} No.</span>
                                <strong>{{ $displayNo }}</strong></span>{!! $narrowBox ? '<br>' : '&nbsp; ' !!}<span style="white-space: nowrap;"><span class="lbl" style="color: inherit;">Date</span>
                                {{ $shortDate }}</span>
                        </span><br>
                        @if ($roomyInvoiceBox)
                            {{-- Enough room here for full-size, clearly labelled, separate lines,
                                 set fully bold/black to match the reference printout. --}}
                            @if ($showPktNo)
                                <span class="lbl" style="color: inherit;">PKT No. :</span> {{ $pktNo ?? '-' }}<br>
                            @endif
                            <span class="lbl" style="color: inherit;">S.M. Code :</span>
                            {{ $salesCode !== '' ? $salesCode : '-' }}{{ $salesMan !== '' ? ' - '.$salesMan : '' }}<br>
                            <span class="lbl" style="color: inherit;">Manager :</span> {{ $managerName !== '' ? $managerName : '-' }}
                            @if (!empty($header['EWAYBILL']))
                                <br><span class="lbl" style="color: inherit;">E-Way Bill :</span> {{ $header['EWAYBILL'] }}
                            @endif
                        @else
                            {{-- This box (and every slip) was never sized for the extra rows
                                 these add, so they're set in a smaller font with tight spacing
                                 to avoid bleeding into the item table header below. --}}
                            <span style="{{ $narrowBox ? '' : 'font-size: 5pt; line-height: 0.95;' }} font-weight: bold; color: #000;">
                                @if ($showPktNo)
                                    <span class="lbl" style="color: inherit;">PKT:</span> {{ $pktNo ?? '-' }}&nbsp;
                                @endif
                                {{-- Salesman first, then manager - same order as the roomy branch
                                     above. Each gets a line of its own: run together they read as
                                     one name ("S.M.Code: 3266/SIMRAN Mgr: RENU CHOPRA"). --}}
                                <span class="lbl" style="color: inherit;">S.M.Code:</span>
                                {{ $salesCode !== '' ? $salesCode : '-' }}{{ $salesMan !== '' ? '/'.$salesMan : '' }}<br>
                                <span class="lbl" style="color: inherit;">Mgr:</span> {{ $managerName !== '' ? $managerName : '-' }}
                                @if (!empty($header['EWAYBILL']))
                                    &nbsp;<span class="lbl" style="color: inherit;">EWB:</span> {{ $header['EWAYBILL'] }}
                                @endif
                            </span>
                        @endif
                    </div>
                @endif

                {{-- Templates with values printed beside labels (Live n Style) --}}
                @foreach ($tpl['header_values'] ?? [] as $hv)
                    <div class="abs box"
                        style="left: {{ $hv['x'] }}mm; top: {{ $hv['y'] }}mm; width: 60mm;">
                        {{ $hv['key'] === 'CMDate' ? $shortDate : (($header[$hv['key']] ?? '') !== '' ? (string) $header[$hv['key']] : '-') }}
                    </div>
                @endforeach
            @endif

            {{-- Items: each cell is absolutely positioned on the sheet's own columns --}}
            @php $cursorY = $top; @endphp
            @foreach ($chunk as $idx => $item)
                @php
                    $serial = $chunkStartIdx[$pageNo] + $loop->index + 1;
                    // Rate column always shows the list rate (ORate) across all PDFs — explicit user
                    // decision; falls back to Rate only if ORate is missing/empty.
                    $rateVal = !empty($item['ORate']) ? $item['ORate'] : ($item['Rate'] ?? null);
                    $unitVal = $item['UnitName'] ?? ($item['UnitName2'] ?? ($item['UnitName1'] ?? '-'));
                    // Item name shown in Description: category name first (ItemCatName), then the
                    // alias item's own name (ItemName), then the master item's name (ItemName1 —
                    // AliasItem_1.ItemName, the same fallback already used for HSN/unit columns).
                    // Added because ItemCatName/ItemName both come back NULL for some lines even
                    // though the item does have a real name via ItemName1.
                    $descVal = !empty($item['ItemCatName'])
                        ? $item['ItemCatName']
                        : (!empty($item['ItemName'])
                            ? $item['ItemName']
                            : ($item['ItemName1'] ?? '-'));
                    // When the only name we have is the HSN code itself, don't repeat it as the description.
                    if (
                        $descVal !== '-' &&
                        (string) $descVal === (string) ($item['HSNCODE'] ?? ($item['HsnCode'] ?? ''))
                    ) {
                        $descVal = '-';
                    }
                    // HSN: database value first. If missing and the item name is only a 6-8 digit number (e.g. 630419), that number is the HSN.
                    $hsnVal = trim((string) ($item['HSNCODE'] ?? ''));
                    if ($hsnVal === '' && preg_match('/^\d{6,8}$/', trim((string) $descVal))) {
                        $hsnVal = trim((string) $descVal);
                        $descVal = '-';
                    }
                    // Item code, computed early so it can stand in for the description below
                    // (Templates without an Item Code column print it in front of the description too).
                    $hasItemCodeCol = in_array('item_code', array_column($cols, 0), true);
                    $itemCodeVal = trim((string) ($item['ItemCode'] ?? ''));
                    if (in_array($itemCodeVal, ['', '0'], true)) {
                        $itemCodeVal = trim((string) ($item['MasterItemCode'] ?? ''));
                    }
                    if ($itemCodeVal === '0') {
                        $itemCodeVal = '';
                    }
                    // No name found anywhere (ItemCatName / ItemName / ItemName1 all empty — the item
                    // has no AliasID/ItemDetID link at all in the source data): fall back to the item
                    // code itself so the cell isn't left blank.
                    if ($descVal === '-' && $itemCodeVal !== '') {
                        $descVal = $itemCodeVal;
                    }
                    // Book slip number of this line (cash memo), printed inside the description cell.
                    $bookSlip = trim((string) ($item['BookSlipNum'] ?? ''));
                    if ($bookSlip !== '' && $bookSlip !== '0') {
                        $descVal = ($descVal === '-' ? '' : $descVal . ' ') . '[Book Slip: ' . $bookSlip . ']';
                    }
                    // Templates without an Item Code column (slips): print the item code in front of
                    // the description too — but not if it's already shown there as the name fallback above.
                    if (!$hasItemCodeCol && $showItemCode && $itemCodeVal !== '' && $itemCodeVal !== '0'
                        && !str_starts_with((string) $descVal, $itemCodeVal)) {
                        $descVal = $itemCodeVal . ($descVal === '-' ? '' : ' ' . $descVal);
                    }
                    // Reference-bill number layout, opt-in per template via 'rate_ext':
                    //   Rate column  -> "@ <rate>"
                    //   Ext column   -> "= <qty x rate>"   (the line extension, before discount)
                    //   Amount column-> the line's NET (extension less its own discount)
                    // On a line that carries a discount the net is printed on the "Less Disc"
                    // sub-line instead of the item row, exactly like the reference bill, so the
                    // extension and the net never sit on the same row.
                    $rateExt = !empty($tpl['rate_ext']);
                    $rowExt =
                        $rateVal !== null
                            ? (float) $rateVal * (float) ($item['Quantity'] ?? 0)
                            : (float) ($item['Amount'] ?? 0);
                    $rowDisc = (float) ($item['RowDiscAmt'] ?? 0);
                    $rowNet = $rowExt - $rowDisc;
                    $cellMap = [
                        'sno' => $serial,
                        'item_code' => trim((string) ($item['CmItemLabel'] ?? '')) !== '' ? $item['CmItemLabel'] : ($itemCodeVal !== '' ? $itemCodeVal : '-'),
                        'hsn' => $hsnVal !== '' ? $hsnVal : '-',
                        'desc' => $descVal,
                        // "*"/"**"/"***" prefix marks which exclusive-rate group this row belongs
                        // to, matching the compact GST legend near the totals (see $gstMarker
                        // above) — inclusive rows carry no marker, same as before.
                        'gst' => ($item['TaxPrate'] ?? null) !== null && $item['TaxPrate'] !== ''
                            ? trim((!empty($item['GstMarker']) ? $item['GstMarker'] . ' ' : '') . $item['TaxPrate'])
                            : '-',
                        'qty' => trim((string) ($item['CmQtyLabel'] ?? '')) !== ''
                            ? trim(rtrim(rtrim(number_format((float) ($item['Quantity'] ?? 0), 4, '.', ''), '0'), '.') . ' ' . $item['CmQtyLabel'])
                            : ($item['Quantity'] ?? '-'),
                        'unit' => $unitVal,
                        'rate' => $rateExt && $rateVal !== null ? '@ ' . $fmt($rateVal) : $fmt($rateVal),
                        'ext' => $rateExt ? '= ' . $fmt($rowExt) : $fmt($rowExt),
                        // Amount cell shown as ORate x Qty (list price, discount ignored) — the row's
                        // actual (discounted) Amount is still used for the Discount/Net totals below,
                        // only this printed cell is undiscounted. When this document's rate is
                        // GST-inclusive (ORate already has GST baked in), that's all that's shown
                        // here — no separate line. When the rate is GST-exclusive, the "GST x%"
                        // sub-line below shows the tax separately/on top (see $hasGstLine below).
                        'amount' => $rateExt
                            ? ($rowDisc > 0.004 ? '' : $fmt($rowNet))
                            : $fmt(
                                $rateVal !== null
                                    ? (float) $rateVal * (float) ($item['Quantity'] ?? 0)
                                    : ($item['Amount'] ?? null),
                            ),
                    ];
                    $rowTop = $cursorY;
                    // Long descriptions wrap onto a second line inside the same row (smaller font),
                    // so nothing is cut off. Two lines fit in one row of ~6mm.
                    // Width-based: how many characters fit the description column at normal size (~1.7mm per char).
                    $descColW = 0;
                    $descColX = 0;
                    $amtColX = 0;
                    $amtColW = 0;
                    $extColX = 0;
                    $extColW = 0;
                    foreach ($cols as $dc) {
                        if ($dc[0] === 'desc') {
                            $descColX = $dc[2];
                            $descColW = $dc[3] - $dc[2];
                        }
                        if ($dc[0] === 'amount') {
                            $amtColX = $dc[2];
                            $amtColW = $dc[3] - $dc[2];
                        }
                        if ($dc[0] === 'ext') {
                            $extColX = $dc[2];
                            $extColW = $dc[3] - $dc[2];
                        }
                    }
                    $descCap = (int) floor(max(1, $descColW - 2) / 1.7);
                    $descLen = mb_strlen((string) $cellMap['desc']);
                    $descWrap =
                        $descLen > $descCap
                            ? ' font-size: 5pt; white-space: normal; word-break: break-word; line-height: 2.4mm; padding-top: 0.6mm; height: ' .
                                number_format($rowH, 2, '.', '') .
                                'mm;'
                            : '';
                @endphp
                @foreach ($cols as $c)
                    @if ($c[0] === 'item_code' && !$showItemCode)
                        @continue
                    @endif
                    <div class="cell {{ $c[4] === 'center' ? 'c' : ($c[4] === 'right' ? 'r' : 'l') }}"
                        style="left: {{ $c[2] }}mm; width: {{ $c[3] - $c[2] }}mm; top: {{ $rowTop }}mm; height: {{ $rowH }}mm; line-height: {{ $rowH - 0.8 }}mm;{{ $c[0] === 'desc' ? $descWrap : '' }}">
                        {{ isset($cellMap[$c[0]]) ? $cellMap[$c[0]] : '' }}</div>
                @endforeach
                @php
                    // Discount / GST breakdown sub-lines, printed under the main row within the
                    // Description and Amount columns only (matching the reference invoice format):
                    // "Less : Disc x%" (red) with the discount amount, then "GST x%" — printed
                    // ONLY for GST-EXCLUSIVE rows (explicit user decision), where the Amount cell
                    // above has no GST baked into it and this line is the actual tax added on top.
                    // For GST-INCLUSIVE rows, the Rate/Amount cells above already carry the GST,
                    // so no separate GST line is printed at all. Decided per ROW ($item['RowHasGst']),
                    // not per document — a single bill can mix inclusive and exclusive lines.
                    $subY = $rowTop + $rowH;
                    $hasDiscLine = $item['RowDiscAmt'] > 0.004 && $descColW > 0;
                    $hasGstLine = $item['RowGstAmt'] > 0.004 && $descColW > 0 && !$item['RowHasGst'];
                @endphp
                @if ($hasDiscLine)
                    @if ($rateExt && $extColW > 0)
                        {{-- Reference-bill layout: "Less Disc x %" sits to the LEFT of the Ext
                             column (so it reads straight into the "- discount" figure), the
                             discount itself goes in Ext, and the line's net lands in Amount —
                             the same row the reference prints 39,900.00 on. --}}
                        <div class="cell r" style="left: {{ $descColX }}mm; width: {{ $extColX - $descColX - 1 }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt;">
                            Less Disc {{ number_format((float) $item['RowDiscPct'], 2) }} %</div>
                        <div class="cell r" style="left: {{ $extColX }}mm; width: {{ $extColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt;">
                            - {{ $fmt($item['RowDiscAmt']) }}</div>
                        <div class="cell r" style="left: {{ $amtColX }}mm; width: {{ $amtColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt;">
                            {{ $fmt($rowNet) }}</div>
                    @else
                        <div class="cell l" style="left: {{ $descColX }}mm; width: {{ $descColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt; color: #b00020;">
                            Less : Disc {{ $fmtPct($item['RowDiscPct']) }}%</div>
                        <div class="cell r" style="left: {{ $amtColX }}mm; width: {{ $amtColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt; color: #b00020;">
                            -{{ $fmt($item['RowDiscAmt']) }}</div>
                    @endif
                    @php $subY += $subH; @endphp
                @endif
                @if ($hasGstLine)
                    <div class="cell l" style="left: {{ $descColX }}mm; width: {{ $descColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt;">
                        {{ $isIgst ? 'IGST' : 'GST' }} {{ $fmtPct($item['TaxPrate'] ?? 0) }}%</div>
                    <div class="cell r" style="left: {{ $amtColX }}mm; width: {{ $amtColW }}mm; top: {{ $subY }}mm; height: {{ $subH }}mm; line-height: {{ $subH }}mm; font-size: 6.5pt;">
                        {{ $fmt($item['RowGstAmt']) }}</div>
                @endif
                @php $cursorY += $itemHeight($idx); @endphp
            @endforeach

            {{-- Quantity total, printed under the Quantity column directly below the last item
                 row (reference-bill templates only). The reference prints it on the Gross
                 Amount line, but several of these sheets start their totals table inside the
                 Quantity column's own x-range, so it is anchored to the column instead — same
                 column, no overlap with the totals block. --}}
            @if (!empty($tpl['rate_ext']) && $pageNo === count($chunks) - 1)
                @php
                    $qtyColX = 0;
                    $qtyColW = 0;
                    foreach ($cols as $qc) {
                        if ($qc[0] === 'qty') {
                            $qtyColX = $qc[2];
                            $qtyColW = $qc[3] - $qc[2];
                        }
                    }
                    $qtyTotal = 0.0;
                    foreach ($items as $qi) {
                        $qtyTotal += (float) ($qi['Quantity'] ?? 0);
                    }
                @endphp
                @if ($qtyColW > 0 && $qtyTotal > 0)
                    <div class="cell c" style="left: {{ $qtyColX }}mm; width: {{ $qtyColW }}mm; top: {{ $cursorY + 0.4 }}mm; height: {{ $rowH }}mm; line-height: {{ $rowH }}mm; font-weight: bold; border-top: 0.25mm solid #333;">
                        {{ number_format($qtyTotal, 2) }}</div>
                @endif
            @endif

            {{-- Totals on the last letterhead page --}}
            @if ($pageNo === count($chunks) - 1)
                <table class="tot"
                    style="left: {{ $tpl['totals'][0] }}mm; top: {{ $tpl['totals'][1] }}mm; width: {{ $tpl['totals'][2] }}mm;">
                    <tr>
                        <td>Gross Amount</td>
                        <td class="r">{{ $fmt($grossAmount) }}</td>
                    </tr>
                    @if (isset($header['AddDiscAmt']) && (float) $header['AddDiscAmt'] != 0)
                        <tr>
                            <td>Spl. Discount</td>
                            <td class="r">{{ $fmt($header['AddDiscAmt']) }}</td>
                        </tr>
                    @endif
                    @if (isset($header['CartAmt']) && (float) $header['CartAmt'] != 0)
                        <tr>
                            <td>Cart Amt</td>
                            <td class="r">{{ $fmt($header['CartAmt']) }}</td>
                        </tr>
                    @endif
                    @if ($roundDisc !== null)
                        <tr>
                            <td>Round Off</td>
                            <td class="r">{{ $fmt($roundDisc) }}</td>
                        </tr>
                    @endif
                    <tr class="net">
                        <td>Net Payable</td>
                        <td class="r">{{ $fmt($netAmt) }}</td>
                    </tr>
                </table>

                {{-- GST legend + GST DETAILS table, printed on the left of the totals (like the
                     printed bills) — shown whenever the document has GST of any kind, inclusive
                     or exclusive ($taxAmtAny, decided above), and once shown, both cover EVERY
                     GST-rate group in the document ($byRate, already built that way above), matching the
                     client's own software PDF (Invoice 8685/HSD-LJP/TI) exactly: a compact line
                     "* SGST x%=amt  * CGST x%=amt  ** SGST y%=amt  ** CGST y%=amt" (or
                     "* IGST x%=amt" for inter-state), followed by a boxed Rate/Taxable/CGST/SGST
                     table with a TOTAL row. --}}
                @php
                    // Box anchor: each template's own 'gst_box' (falls back to 'totals' Y) is the
                    // verified-safe starting row — it's the same row the plain totals table starts
                    // on, which every template already keeps clear of the item rows above it.
                    //
                    // NOTE: an earlier version of this block tried to nudge the Y *up* per artwork
                    // via a lookup keyed by background filename (e.g. 'hsd_full'). That lookup was
                    // silently never matching on real data — the actual files are named
                    // 'hsd_inv_full.jpg' / 'hsd_cm_full.jpg' etc. (not 'hsd_full.jpg'), so every
                    // "fix" to that table had zero effect, which is why the overlap looked
                    // unchanged across several tries. Verified by rendering this exact blade file
                    // with dompdf against the real hsd_inv_full.jpg artwork and measuring pixels —
                    // confirmed the Y was always silently falling back to the default 206mm.
                    // Replaced with the tpl-driven anchor below, and made the block itself short
                    // enough (see CSS + heights below) to fit the real ~26mm gap between the totals
                    // row and the pre-printed footer rule on that artwork.
                    $fmtRate = fn($r) => rtrim(rtrim(number_format($r, 2, '.', ''), '0'), '.');
                    $gstBoxX = $tpl['gst_box'][0] ?? 4;
                    // "Your Saving" (reference-bill templates only) is printed above the GST
                    // legend, so the whole legend / GST DETAILS / amount-in-words stack slides
                    // down by exactly one line when it is shown and stays put when it is not.
                    $savingTotal = (float) array_sum(array_column($items, 'RowDiscAmt'));
                    $showSaving = !empty($tpl['rate_ext']) && $savingTotal > 0.004;
                    $savingH = $showSaving ? 3.2 : 0.0;
                    $savingY = $tpl['gst_box'][1] ?? $tpl['totals'][1];
                    $gstBoxY = $savingY + $savingH;
                    $gstColCount = $isIgst ? 3 : 4;
                    // A touch wider when rows carry a "(Incl.)"/"(Excl.)" label in the Rate
                    // column (mixed document — see $hasBothTypes below) so that label never wraps.
                    $gstBoxW = ($isIgst ? 62 : 82) + ($hasBothTypes ? 14 : 0);
                    // Legend width: the gap between the GST box's own left edge and the totals
                    // box's left edge (same fallback clearance the table below uses).
                    $gstLegendW = max(70, $tpl['totals'][0] - $gstBoxX - 6);
                    // One "<marker> SGST x%=amt  <marker> CGST x%=amt" pair per rate group (half
                    // the stored full GST rate/amount each way), or a single
                    // "<marker> IGST x%=amt" for inter-state — built from $byRate/$gstMarker.
                    $gstLegendParts = [];
                    foreach ($byRate as $k => $g) {
                        $m = $gstMarker[$k] ?? '';
                        $lbl = $hasBothTypes ? $gstTypeLabel($g['type']) : '';
                        if ($isIgst) {
                            $gstLegendParts[] = trim("{$m} IGST " . $fmtRate($g['rate']) . '% = ' . $fmt($g['amt']) . $lbl);
                        } else {
                            $half = $g['amt'] / 2;
                            $halfRate = $fmtRate($g['rate'] / 2);
                            $gstLegendParts[] = trim("{$m} SGST {$halfRate}% = " . $fmt($half) . $lbl);
                            $gstLegendParts[] = trim("{$m} CGST {$halfRate}% = " . $fmt($half) . $lbl);
                        }
                    }
                    $gstLegend = implode('    ', $gstLegendParts);
                    // GST DETAILS table: one row per GST rate, columns Rate / Taxable Value / CGST /
                    // SGST (or IGST). Taxable Value back-calculated from the rate's own GST amount
                    // (amt / (rate/100)) — same formula already verified earlier in this project.
                    $taxAmtAll = array_sum(array_column($byRate, 'amt'));
                    $taxableByRate = [];
                    $taxableSum = 0.0;
                    foreach ($byRate as $k => $g) {
                        $tv = $g['rate'] > 0 ? round($g['amt'] / ($g['rate'] / 100), 2) : 0.0;
                        $taxableByRate[$k] = $tv;
                        $taxableSum += $tv;
                    }
                    // Heights below were measured by actually rendering this file with dompdf
                    // against the real hsd_inv_full.jpg artwork (2 rate groups) and reading pixel
                    // positions back off the output PDF — not estimated. The gap between the
                    // totals row and the pre-printed footer rule on that artwork is only ~26mm, so
                    // the block has to stay compact (see the tightened .gstdet/legend CSS below)
                    // rather than assume generous room.
                    // Legend can wrap onto a 2nd line on a narrow box — a fixed "part count"
                    // threshold isn't reliable here: the SAME 4-part legend string fit on one
                    // line on hsd_inv_full's ~114mm-wide box but WRAPPED on av_slip's ~96mm box
                    // (verified by rendering both — av_slip genuinely overlapped the table header
                    // below it with the old threshold). So estimate the legend's rendered width
                    // directly (≈1.05mm/char at this 5.8pt font — a deliberately generous
                    // per-char estimate) and compare it to the box's actual available width,
                    // instead of guessing from how many rate groups there are.
                    // Include the bold "GST DETAILS :" prefix in the estimate — it's printed on
                    // the SAME line as $gstLegend (see the div below), so leaving it out
                    // understated the real line width and missed exactly this wrap (av_slip).
                    // Scaled by actual line count (not just "1 or 2") — a mixed incl/excl
                    // document with 3+ rate groups adds a "(Excl.)"/"(Incl.)" suffix to every
                    // part and can wrap to 2 lines even after that; a flat 2-line cap understated
                    // it and still overlapped the footer on the tightest artwork (fbd_full).
                    $gstLegendEstW = (strlen('GST DETAILS : ' . $gstLegend)) * 0.92;
                    $gstLegendLines = $taxAmtAny > 0.004 ? max(1, (int) ceil($gstLegendEstW / $gstLegendW)) : 0;
                    $legendH = $gstLegendLines * 2.3;
                    // Real rendered row pitch (header border → net-row border), measured off the
                    // actual PDF, not the CSS padding sum — dompdf's line-height adds more than
                    // the padding alone suggests. 2.8mm was an optimistic guess that still ran the
                    // amount-words line into the table's own TOTAL row; 3.55mm is what it actually
                    // renders at with the tightened CSS above.
                    $gstRowH = 2.55;
                    // The "GST DETAILS :" caption is folded into the legend line itself (below)
                    // instead of its own table row, to save a full row's height — the ~26mm gap
                    // on hsd_inv_full-style artwork doesn't have room for a caption row too.
                    $gstRows = $taxAmtAny > 0.004 ? 2 + count($byRate) : 0; // header + total + one row/rate
                    $gstTableH = $gstRows > 0 ? $gstRows * $gstRowH + 0.2 : 0;
                    $gstTableY = $gstBoxY + $legendH + ($legendH > 0 ? 0.3 : 0);
                    // Amount-in-words sits directly under the legend + table (whichever showed),
                    // so it never lands on top of Net Payable or the pre-printed footer below it.
                    // Measured against the real footer-rule position on hsd_inv_full.jpg
                    // (~231.8mm): this leaves a verified clear gap above it rather than a guess.
                    $wordsY = $gstTableY + $gstTableH + ($gstTableH > 0 ? 0.5 : ($legendH > 0 ? 0.5 : 0));
                    $wordsW = max(60, ($tpl['totals'][0] + $tpl['totals'][2]) - $gstBoxX);
                @endphp
                @php
                    // Bank strip: this location's bankers, printed low on the sheet, on the
                    // four document types that are actually paid against. 'bank_box' =>
                    // [x mm, y mm, width mm] per template, because every artwork has its own
                    // clear band between the amount-in-words line and the pre-printed footer.
                    $bankDocTypes = ['INVOICE', 'QUOTATION', 'PERFORMA', 'RECEIPT'];
                    // Laid out like the printed bill: bank name and A/C No. on the first
                    // line, then IFSC / branch / account name indented underneath.
                    $bankLine1 = [];
                    if (! empty($bank['BankName'])) {
                        $bankLine1[] = $bank['BankName'];
                    }
                    if (! empty($bank['BankAccNo'])) {
                        $bankLine1[] = 'A/C NO. ' . $bank['BankAccNo'];
                    }
                    $bankLine2 = [];
                    if (! empty($bank['BankIFSC'])) {
                        $bankLine2[] = 'IFSC Code : ' . $bank['BankIFSC'];
                    }
                    foreach (['BankBranch', 'BankHolder'] as $bankKey) {
                        if (! empty($bank[$bankKey])) {
                            $bankLine2[] = $bank[$bankKey];
                        }
                    }
                    $showBank = ($bankLine1 !== [] || $bankLine2 !== [])
                        && !empty($tpl['bank_box'])
                        && in_array($docTypeLabel, $bankDocTypes, true);
                    // The amount-in-words line above this one is positioned dynamically (it
                    // follows however many GST rate rows the document has), so the configured
                    // y is only a floor: the strip always clears the words line as well.
                    $bankY = max((float) ($tpl['bank_box'][1] ?? 0), $wordsY + 1.9);
                @endphp
                @if ($showBank)
                    @php
                        // Second line sits under the bank name, where the printed bill indents
                        // it — measured off "Our Bankers " at this font size.
                        $bankFs = $tpl['bank_box'][3] ?? 5.6;
                        $bankIndent = round($bankFs * 2.4, 1);
                    @endphp
                    <div class="abs"
                        style="left: {{ $tpl['bank_box'][0] }}mm; top: {{ $bankY }}mm; width: {{ $tpl['bank_box'][2] }}mm; font-size: {{ $bankFs }}pt; line-height: 1.1; color: #111;">
                        <span class="lbl" style="color: inherit; font-size: inherit; font-weight: bold; font-style: italic;">Our Bankers</span>
                        &nbsp;{!! implode('&nbsp; &nbsp; &nbsp;', array_map('e', $bankLine1)) !!}
                        @if ($bankLine2 !== [])
                            <br><span style="padding-left: {{ $bankIndent }}mm;">{!! implode('&nbsp; &nbsp; &nbsp;', array_map('e', $bankLine2)) !!}</span>
                        @endif
                    </div>
                @endif

                @if ($showSaving)
                    {{-- Total of every line's own discount, printed on the left exactly like the
                         reference bill ("Your Saving = 17100.00"), above the GST DETAILS block. --}}
                    <div class="abs" style="left: {{ $gstBoxX }}mm; top: {{ $savingY }}mm; font-size: 7pt; font-weight: bold; white-space: nowrap;">
                        Your Saving &nbsp;= {{ $fmt($savingTotal) }}
                    </div>
                @endif
                @if ($taxAmtAny > 0.004)
                <div class="abs" style="left: {{ $gstBoxX }}mm; top: {{ $gstBoxY }}mm; width: {{ $gstLegendW }}mm; font-size: 5pt; line-height: 1.1;">
                    <strong style="font-style: italic;">GST DETAILS :</strong> {{ $gstLegend }}
                </div>
                <table class="gstdet" style="left: {{ $gstBoxX }}mm; top: {{ $gstTableY }}mm; width: {{ $gstBoxW }}mm;">
                    <tr class="hdr">
                        <td>Rate</td>
                        <td>Taxable<  /td>
                        @if ($isIgst)
                            <td>IGST</td>
                        @else
                            <td>CGST</td>
                            <td>SGST</td>
                        @endif
                    </tr>
                    @foreach ($byRate as $k => $g)
                        <tr>
                            <td>{{ $fmtRate($g['rate']) }}%{{ $hasBothTypes ? $gstTypeLabel($g['type']) : '' }}</td>
                            <td>{{ $fmt($taxableByRate[$k]) }}</td>
                            @if ($isIgst)
                                <td>{{ $fmt($g['amt']) }}</td>
                            @else
                                <td>{{ $fmt($g['amt'] / 2) }}</td>
                                <td>{{ $fmt($g['amt'] / 2) }}</td>
                            @endif
                        </tr>
                    @endforeach
                    <tr class="net">
                        <td>TOTAL</td>
                        <td>{{ $fmt($taxableSum) }}</td>
                        @if ($isIgst)
                            <td>{{ $fmt($taxAmtAll) }}</td>
                        @else
                            <td>{{ $fmt($taxAmtAll / 2) }}</td>
                            <td>{{ $fmt($taxAmtAll / 2) }}</td>
                        @endif
                    </tr>
                </table>
                @endif
                <div class="abs" style="left: {{ $gstBoxX }}mm; top: {{ $wordsY }}mm; width: {{ $wordsW }}mm; font-size: 6pt; font-style: italic;">
                    {{ $amountWords }}
                </div>
            @endif
        </div>
    @endforeach

</body>

</html>