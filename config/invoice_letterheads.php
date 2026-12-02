<?php

/*
|--------------------------------------------------------------------------
| Document letterheads (built from the 5 template PDFs)
|--------------------------------------------------------------------------
| Each location has two artworks taken from its own template PDF:
|   full  : full A4 letterhead  -> Invoice, Credit Card Invoice,
|           Quotation, Debit Note, Performa
|   slip  : landscape slip       -> Cash Memo / Retail Invoice slip
| Background images live in public/assets/letterheads/.
| All values are mm, origin = top-left of the page.
|   items : table. top = first row, bottom = last row limit, row_h = row height.
|           columns = [key, label, x_from, x_to, align]
|   party / invoice : [x, y, width, height] boxes
|   totals : [x, y, width]
|   compact : smaller text for tight boxes (slips)
*/

return [

    // LocationID => key in 'full' / 'slip' below
    'location_map' => [
        8  => 'ljp',   // HOME SAAZ LJP
        10 => 'rjc',   // RAJCO HANDLOOM HOUSE
        11 => 'fbd',   // HOME SAAZ ( FBD ) — shared NCR letterhead (GSTIN 09ACHFM3646B1ZB)
        14 => 'hse',   // HOMESAAZ (KRN) — Kirti Nagar, shared HomeSaaz Enterprises letterhead
        17 => 'ls',    // LIVE n STYLE
        26 => 'hsd',   // HOMESAAZ DECORATORS
        27 => 'noida', // HOMESAAZ NOIDA — was wrongly sharing the 'fbd' key (that artwork is
                        // actually Noida's, GSTIN 09ACHFM3646B1ZB); moved to its own key below.
        28 => 'hse',   // HOMESAAZ MG — Mansarovar Garden, shared HomeSaaz Enterprises letterhead
        29 => 'av',    // 37 AVENUE
    ],
    'default' => 'ljp',

    'slip_map' => [
        8  => 'ljp',
        10 => 'rjc',
        11 => 'fbd',
        17 => 'ls',
        26 => 'hsd',
        27 => 'noida',
        29 => 'av',
    ],
    'slip_default' => 'ljp',

    // Doc types printed on the A4 sheet instead of the slip.
    // LocationID => [docType => key in 'templates'].
    'full_page_map' => [
        26 => [                       // HOMESAAZ DECORATORS
            'cashMemo'    => 'hsd',   // same A4 layout as the Retail Invoice (Item Code + HSN + Description columns)
            'bookReceipt' => 'hsd',   // format not in sample PDF: invoice layout used until sample is shared
            'receipt'     => 'hsd',   // format not in sample PDF: invoice layout used until sample is shared
        ],
        // KRN + MG: only one artwork (A4 portrait) was supplied, no landscape slip sample —
        // every slip-type doc type is routed onto the same full-page 'hse' template until a
        // slip artwork is shared. Remove these two blocks (and add to slip_map instead) once one is.
        14 => [
            'cashMemo'          => 'hse',
            'creditCardInvoice' => 'hse',
            'bookReceipt'       => 'hse',
            'receipt'           => 'hse',
            'creditNote'        => 'hse',
        ],
        28 => [
            'cashMemo'          => 'hse',
            'creditCardInvoice' => 'hse',
            'bookReceipt'       => 'hse',
            'receipt'           => 'hse',
            'creditNote'        => 'hse',
        ],
    ],

    'templates' => [

        'ljp' => [
            'name' => 'HomeSaaz (Lajpat Nagar)',
            'state' => 'DELHI',
            'doc_initial' => 'LJP',
            'background' => 'images/letterheads/ljp_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 130, 15.5, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 91.0, 'bottom' => 240.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 4.6, 13.5, 'center'],
                    ['item_code', 'Item Code', 13.5, 36.1, 'left'],
                    ['hsn', 'HSN Code', 36.1, 57.1, 'center'],
                    ['desc', 'Description', 57.1, 98.5, 'left'],
                    ['gst', 'GST%', 98.5, 114.3, 'center'],
                    ['qty', 'Quantity', 114.3, 135.6, 'center'],
                    ['unit', 'Unit', 135.6, 144.6, 'center'],
                    ['rate', 'Rate', 144.6, 164.7, 'right'],
                    ['ext', '', 164.7, 182.7, 'right'],
                    ['amount', 'Amount', 182.7, 197.5, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [7.6, 44.0, 94, 36],
            'invoice' => [119.4, 44.0, 86, 36],
            'invoice_pkt_sales' => true,
            // Moved up 28mm total from the original 189.0 (10mm, then 6mm, then 12mm more on
            // request): the Net Payable row was still landing on the pre-printed divider line
            // above "E. & O.E." / "Customer's Signature", so the block needed to clear well above it.
            'totals' => [122, 161.0, 74],
            'gst_box' => [7.6, 172.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 229.5, 190.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        'rjc' => [
            'name' => 'Rajco Handloom House',
            'state' => 'DELHI',
            'doc_initial' => 'RJC',
            'background' => 'images/letterheads/rjc_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1967, 11, 7.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 88.6, 'bottom' => 248.5, 'row_h' => 6.2,
                'columns' => [
                    ['sno', 'S.No.', 6.3, 19.0, 'center'],
                    ['item_code', 'Item Code', 19.0, 39.9, 'left'],
                    ['hsn', 'HSN Code', 39.9, 61.7, 'center'],
                    ['desc', 'Description', 61.7, 101.3, 'left'],
                    ['gst', 'GST%', 101.3, 116.6, 'center'],
                    ['qty', 'Quantity', 116.6, 136.9, 'center'],
                    ['unit', 'Unit', 136.9, 146.7, 'center'],
                    ['rate', 'Rate', 146.7, 164.4, 'right'],
                    // Right edge kept inside the printed table border (about 194mm), so amounts do not spill out.
                    ['ext', '', 164.4, 180.3, 'right'],
                    ['amount', 'Amount', 180.3, 193.4, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [10.2, 44.5, 96, 33],
            'invoice' => [121.9, 44.5, 81, 33],
            'invoice_pkt_sales' => true,
            'totals' => [136, 222, 68],
            // This full-page (A4) template was missing 'gst_box', so the GST DETAILS box fell
            // back to invoice-letterhead.blade.php's `$tpl['totals'][0] - 56` formula:
            // 136 - 56 = 80 for X, and the totals table's own Y (222) for Y. That put the GST
            // box's top-left corner at (80, 222) — same Y as "Gross Amount" and, since the box
            // can be up to 82mm wide (CGST/SGST layout), it reached X 80-162, well past the
            // totals table's own left edge at X=136 — so "GST DETAILS" / rate rows visually sat
            // on top of "Gross Amount" / "Round Off" / "Net Payable" (seen live on Invoice
            // No. 65575, NARESH INTER NATIONAL). Fixed by giving it its own position, same Y as
            // totals (like 'hsd'/'hsd_cm' below) but far enough left that it never reaches the
            // totals table's left edge at X=136. Moved from X=8 to X=4, then to X=2 on request,
            // to sit as close to the page's left margin as possible.
            // X=2 turned out to be too far: rjc_full.jpg's pre-printed red frame runs from
            // X=5.84 to X=204.03, so "GST DETAILS", the Rate header and the rate rows were
            // printing on top of / outside that frame (measured at 2.33mm on Invoice
            // No. 65575). X=7.0 keeps the block inside the frame with ~1.2mm clearance, still
            // left of the party block (X=10.2), and the widest layout (CGST+SGST, 96mm) ends
            // at X<=103 — far clear of the totals table at X=136.
            'gst_box' => [7.0, 222.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [7.0, 238.5, 190.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        'ls' => [
            'name' => 'Live n Style',
            'state' => 'DELHI',
            'doc_initial' => 'LS',
            'background' => 'images/letterheads/ls_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 52, 7.5, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 88.0, 'bottom' => 256.0, 'row_h' => 6.2,
                'columns' => [
                    ['sno', 'S.No', 6.3, 19.6, 'center'],
                    ['item_code', 'Item Code', 19.6, 44.4, 'left'],
                    ['desc', 'Description', 44.4, 97.7, 'left'],
                    ['qty', 'Quantity', 97.7, 121.3, 'center'],
                    ['unit', 'Unit', 121.3, 131.4, 'center'],
                    ['rate', 'Rate', 131.4, 158.2, 'right'],
                    ['ext', '', 158.2, 182.2, 'right'],
                    ['amount', 'Amount', 182.2, 202.0, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [6.3, 44.5, 100, 33],
            'header_values' => [
                ['key' => 'CMNo', 'x' => 142.2, 'y' => 44.6],
                ['key' => 'CMDate', 'x' => 142.2, 'y' => 52.0],
                ['key' => 'SalManID', 'x' => 142.2, 'y' => 59.4],
                ['key' => 'SiteManName', 'x' => 142.2, 'y' => 66.7],
                ['key' => 'AuthBY', 'x' => 142.2, 'y' => 73.8],
            ],
            'totals' => [135, 226, 68],
            'gst_box' => [6.3, 226.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 246.0, 190.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // HOMESAAZ DECORATORS invoice, A4 (artwork: hsd_inv_full.jpg, from the Retail Invoice PDF page 2)
        'hsd' => [
            'name' => 'HomeSaaz Decorators',
            'doc_initial' => 'HSD',
            'background' => 'images/letterheads/hsd_inv_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 150, 4.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 69.0, 'bottom' => 230.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 1.5, 17.5, 'center'],
                    ['item_code', 'Item Code', 17.5, 39.3, 'left'],
                    ['hsn', 'HSN Code', 39.3, 67.3, 'center'],
                    ['desc', 'Description', 67.3, 98.4, 'left'],
                    ['gst', 'GST%', 98.4, 122.7, 'center'],
                    ['qty', 'Quantity', 122.7, 137.0, 'center'],
                    ['unit', 'Unit', 137.0, 151.0, 'center'],
                    // Reference-bill layout: "@ <rate>", then "= <qty x rate>", then the net
                    // in Amount. The Rate/Amount span is split three ways instead of two, so
                    // all three sit inside the artwork's printed Rate / Amount area.
                    ['rate', 'Rate', 151.0, 169.5, 'right'],
                    ['ext', '', 169.5, 186.5, 'right'],
                    ['amount', 'Amount', 186.5, 202.0, 'right'],
                ],
            ],
            // Reference-bill number layout: "@ rate / = qty x rate / net" in the item rows,
            // "Less Disc x %" carrying the discount and the net, plus "Your Saving" and the
            // quantity total near the totals.
            'rate_ext' => true,
            // Item Code values are not printed. The COLUMN stays, because the artwork has the
            // "Item Code" label pre-printed — only the values are left blank, like the reference.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            // Party block is tight: 16mm space above the items header band (~57mm), so use the smaller line spacing.
            'party_compact' => true,
            // No "To" label here: frees one line so name + 2 address lines + city + phone fit above the table header.
            'party_no_label' => true,
            // Sales man under No./Date on invoice, quotation, performa (PKT No. shows "-" where the document has no book slip).
            'invoice_pkt_sales' => true,
            'party' => [6.0, 40.0, 128.0, 16.0],
            'invoice' => [135.0, 41.0, 70.0, 14.0],
            'totals' => [128.0, 206.0, 74],
            'gst_box' => [8.0, 206.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 222.0, 190.0, 5.4],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // HOMESAAZ DECORATORS cash memo / retail invoice, A4 (artwork: hsd_cm_full.jpg, PDF page 1)
        'hsd_cm' => [
            'name' => 'HomeSaaz Decorators cash memo (A4)',
            'doc_initial' => 'HSD',
            'background' => 'images/letterheads/hsd_cm_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 32, 57.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 110.0, 'bottom' => 200.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 2.5, 17.5, 'center'],
                    ['hsn', 'HSN Code', 17.5, 47.7, 'center'],
                    ['desc', 'Description', 47.7, 87.8, 'left'],
                    ['gst', 'GST%', 87.8, 114.6, 'center'],
                    ['qty', 'Quantity', 114.6, 131.8, 'center'],
                    ['unit', 'Unit', 131.8, 143.5, 'center'],
                    ['rate', 'Rate', 143.5, 165.7, 'right'],
                    ['ext', '', 165.7, 185.6, 'right'],
                    ['amount', 'Amount', 185.6, 202.0, 'right'],
                ],
            ],
            'compact' => true,
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [6.0, 96.0, 120.0, 12.0],
            'invoice' => [140.0, 96.0, 69.0, 12.0],
            // Shows "PKT No." (book slip) and "Sales" (salesman) under No./Date.
            'invoice_pkt_sales' => true,
            'totals' => [128.0, 176.0, 72],
            'gst_box' => [8.0, 176.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 201.0, 190.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // HOME SAAZ ( FBD ) — real Faridabad artwork (Crown Interiorz Mall, Sector 35,
        // GSTIN 06AAPFH7252J1ZZ). Replaces the old 'fbd' artwork, which was actually the
        // Noida letterhead (see 'noida' key below) mistakenly used here. Positions measured
        // by pixel-detecting the olive items-header band and footer "Terms & Conditions" line
        // on the real supplied artwork, then verified by rendering real dompdf output over it.
        'fbd' => [
            'name' => 'Home Saaz NCR (Faridabad)',
            'state' => 'HARYANA',
            'doc_initial' => 'FBD',
            'background' => 'images/letterheads/fbd_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 150, 5.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 82.0, 'bottom' => 234.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 1.0, 10.0, 'center'],
                    ['item_code', 'Item Code', 10.0, 31.6, 'left'],
                    ['hsn', 'HSN Code', 31.6, 58.4, 'center'],
                    ['desc', 'Description', 58.4, 92.0, 'left'],
                    ['gst', 'GST%', 92.0, 110.5, 'center'],
                    ['qty', 'Quantity', 110.5, 132.9, 'center'],
                    ['unit', 'Unit', 132.9, 143.7, 'center'],
                    ['rate', 'Rate', 143.7, 165.9, 'right'],
                    ['ext', '', 165.9, 185.7, 'right'],
                    ['amount', 'Amount', 185.7, 202.0, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [8.0, 45.0, 112.0, 27.0],
            'invoice' => [128.0, 45.0, 71.0, 27.0],
            'invoice_pkt_sales' => true,
            'totals' => [128.0, 210.0, 71],
            'gst_box' => [8.0, 210.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 228.0, 190.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // HOMESAAZ NOIDA (GIP Mall, Sector 38A, GSTIN 09ACHFM3646B1ZB). This is the artwork
        // that used to live under the 'fbd' key by mistake — unchanged here, just renamed and
        // mapped to Noida's own LocationID (27) instead of Faridabad's (11).
        'noida' => [
            'name' => 'Home Saaz NOIDA',
            'state' => 'UTTAR PRADESH',
            'doc_initial' => 'NOIDA',
            'background' => 'images/letterheads/noida_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 150, 5.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 90.0, 'bottom' => 235.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 1.5, 17.5, 'center'],
                    ['item_code', 'Item Code', 17.5, 39.3, 'left'],
                    ['hsn', 'HSN Code', 39.3, 67.3, 'center'],
                    ['desc', 'Description', 67.3, 98.4, 'left'],
                    ['gst', 'GST%', 98.4, 122.7, 'center'],
                    ['qty', 'Quantity', 122.7, 141.2, 'center'],
                    ['unit', 'Unit', 141.2, 150.8, 'center'],
                    ['rate', 'Rate', 150.8, 170.3, 'right'],
                    ['ext', '', 170.3, 187.7, 'right'],
                    ['amount', 'Amount', 187.7, 202.0, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [8.0, 44.0, 115.0, 34.0],
            'invoice' => [130.0, 44.0, 76.0, 34.0],
            'invoice_pkt_sales' => true,
            'totals' => [132.0, 213.0, 70],
            'gst_box' => [8.0, 208.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 226.0, 190.0, 5.4],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // HomeSaaz Enterprises (shared letterhead for Kirti Nagar + Mansarovar Garden).
        // Background: footer branch strip (Lajpat Nagar/Faridabad/Rajouri Garden/Gurgaon)
        // edited to show Kirti Nagar / Mansarovar Garden once addresses are supplied.
        // Positions measured by pixel-detecting the red header/footer bands on the real
        // scanned artwork at 300dpi, then verified by rendering real dompdf output over it.
        'hse' => [
            'name' => 'HomeSaaz Enterprises (Kirti Nagar / Mansarovar Garden)',
            'state' => 'DELHI',
            // HOMESAAZ.dbo.CompanyRule: companyID=14, CompanyName='HOME SAAZ RAJOURI GARDEN',
            // GST='07AAPFH8184H1ZT' (same GSTIN as this template's artwork) -> DocInitial='HS-RGN'.
            'doc_initial' => 'HS-RGN',
            'background' => 'images/letterheads/hse_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 150, 5.0, 11],
            'page' => [210, 297],
            'items' => [
                'top' => 86.0, 'bottom' => 225.0, 'row_h' => 6.0,
                'columns' => [
                    ['sno', 'S.No', 2.0, 10.0, 'center'],
                    ['item_code', 'Item Code', 10.0, 32.0, 'left'],
                    ['hsn', 'HSN Code', 32.0, 58.0, 'center'],
                    ['desc', 'Description', 58.0, 100.0, 'left'],
                    ['gst', 'GST%', 100.0, 113.0, 'center'],
                    ['qty', 'Quantity', 113.0, 134.0, 'center'],
                    ['unit', 'Unit', 134.0, 145.0, 'center'],
                    ['rate', 'Rate', 145.0, 165.5, 'right'],
                    ['ext', '', 165.5, 183.9, 'right'],
                    ['amount', 'Amount', 183.9, 199.0, 'right'],
                ],
            ],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [8.0, 40.0, 112.0, 34.0],
            'invoice' => [128.0, 40.0, 78.0, 34.0],
            'invoice_pkt_sales' => true,
            'totals' => [128.0, 218.0, 71],
            'gst_box' => [8.0, 213.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 231.0, 190.0, 5.4],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],

        // 37 Avenue: landscape sheet (A5) carries the table
        'av' => [
            'name' => '37 Avenue',
            'doc_initial' => 'AV',
            'background' => 'images/letterheads/av_full.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 62, 4.0, 11],
            'page' => [297, 198],
            'items' => [
                // Moved from 64.0 to 70.0: a long real customer address (3-line party block
                // reaching ~64mm with zero margin) was landing its last line on top of item row 1.
                'top' => 70.0, 'bottom' => 160.0, 'row_h' => 5.8,
                'columns' => [
                    ['sno', 'S.No', 8.0, 20.0, 'center'],
                    ['hsn', 'HSN Code', 20.0, 50.0, 'center'],
                    ['desc', 'Description', 50.0, 135.0, 'left'],
                    ['gst', 'GST%', 135.0, 152.0, 'center'],
                    ['qty', 'Quantity', 152.0, 172.0, 'center'],
                    ['unit', 'Unit', 172.0, 181.0, 'center'],
                    ['rate', 'Rate', 181.0, 203.4, 'right'],
                    ['ext', '', 203.4, 223.5, 'right'],
                    ['amount', 'Amount', 223.5, 240.0, 'right'],
                ],
            ],
            'compact' => true,
            // Was [] (customer name/address never printed at all) — party box has plenty of
            // clear space (x 8-118, y 56-78), so show it. Note: a long real Address (e.g.
            // "AKSHAY KAPOOR G-71, SECTOR 6, NOIDA, GAUTAMBUDDHA NAGAR, UTTAR PRADESH,")
            // landed the City line right on top of item row 1 when items.top was still 64 —
            // 3 lines (name+address+city) at ~2.68mm/line from y=56 reach ~64mm with zero
            // margin. items.top moved to 70 below to give real clearance.
            'party_fields' => ['name', 'address', 'city'],
            // Reference-bill layout: "@ rate / = qty x rate / net", "Less Disc x %"
            // carrying the discount and the net, plus "Your Saving" and the quantity total.
            'rate_ext' => true,
            // Item Code values are not printed; the artwork's printed label stays.
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [8.0, 56.0, 110, 22],
            // No./Date/PKT/Sales box, added on request (previously removed for this sheet).
            // Placed top-right, well clear of the party box (x 8-118, y 56-78) and above the
            // item table (top=64) — nudge x/y if it prints over the artwork's own logo.
            'invoice' => [180.0, 10.0, 70, 25],
            'invoice_pkt_sales' => true,
            'totals' => [170, 150.0, 68],
            'gst_box' => [8.0, 150.0],
            // Bank strip: [x mm, y mm, width mm, font pt] — sits in the clear band
            // between the amount-in-words line and this artwork's printed footer.
            'bank_box' => [8.0, 184.5, 275.0, 5.6],
            // Payment QR from the Location row's QRCODE column: [x mm, y mm, size mm].
            // Drop this key to print the bank strip without a QR on this sheet.
        ],
    ],

    'slip_templates' => [

        'ljp' => [
            'name' => 'HomeSaaz LJP slip',
            'state' => 'DELHI',
            'doc_initial' => 'LJP',
            'background' => 'images/letterheads/ljp_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 27, 3.5, 8.5],
            'page' => [207.4, 137.1],
            'items' => [
                'top' => 28.9, 'bottom' => 82.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'S.No', 0.0, 10.2, 'center'],
                    ['hsn', 'HSN Code', 10.2, 43.2, 'left'],
                    ['desc', 'Description', 43.2, 82.1, 'left'],
                    ['gst', 'GST%', 82.1, 93.1, 'center'],
                    ['qty', 'Quantity', 93.1, 110.9, 'center'],
                    ['unit', 'Unit', 110.9, 131.2, 'center'],
                    ['rate', 'Rate', 131.2, 154.9, 'right'],
                    ['amount', 'Amount', 154.9, 175.3, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [24.0, 8.4, 72.0, 12.2],
            // Clear artwork here is only x 98-123.2 (logo starts) and y 8.4-19
            // ("A Unit of Anil Brothers..." line), so the box is sized to that.
            'invoice' => [98.0, 8.4, 24.8, 10.3],
            'totals' => [122, 86.0, 52],
            'gst_box' => [4.0, 74.0],
        ],

        'rjc' => [
            'name' => 'Rajco slip',
            'state' => 'DELHI',
            'doc_initial' => 'RJC',
            'background' => 'images/letterheads/rjc_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1967, 56, 3.0, 8.5],
            'page' => [209.9, 140.2],
            'items' => [
                'top' => 44.0, 'bottom' => 82.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'Sr.No', 0.0, 17.5, 'center'],
                    ['item_code', 'Item Code', 17.5, 35.2, 'left'],
                    ['desc', 'Description', 35.2, 87.3, 'left'],
                    ['qty', 'Qty', 87.3, 104.2, 'center'],
                    ['unit', 'Unit', 104.2, 118.3, 'center'],
                    ['rate', 'Rate', 118.3, 149.5, 'right'],
                    ['amount', 'Amount', 149.5, 177.3, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [6.7, 35.0, 100, 9.0],
            'party_fields' => ['name', 'address', 'city'],
            'totals' => [116, 86.0, 62],
            'gst_box' => [4.0, 86.0],
        ],

        'ls' => [
            'name' => 'Live n Style slip',
            'state' => 'DELHI',
            'doc_initial' => 'LS',
            'background' => 'images/letterheads/ls_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 100, 4.0, 8.5],
            'page' => [209.9, 140.2],
            'items' => [
                'top' => 47.5, 'bottom' => 96.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'S.No', 0.0, 13.0, 'center'],
                    ['hsn', 'HSN Code', 13.0, 35.7, 'left'],
                    ['desc', 'Description', 35.7, 87.3, 'left'],
                    ['gst', 'GST%', 87.3, 102.9, 'center'],
                    ['qty', 'Quantity', 102.9, 120.1, 'center'],
                    ['unit', 'Unit', 120.1, 135.7, 'center'],
                    ['rate', 'Rate', 135.7, 160.0, 'right'],
                    ['amount', 'Amount', 160.0, 180.5, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [6.7, 31.5, 100, 14.5],
            'invoice' => [111.0, 31.5, 60, 14.5],
            'totals' => [127, 100.0, 56],
            'gst_box' => [6.0, 100.0],
        ],

        'hsd' => [
            'name' => 'HomeSaaz Decorators slip',
            'doc_initial' => 'HSD',
            'background' => 'images/letterheads/hsd_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 33, 3.5, 8.5],
            'page' => [209.9, 140.2],
            'items' => [
                'top' => 42.0, 'bottom' => 82.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'S.No', 4.2, 15.2, 'center'],
                    ['hsn', 'HSN Code', 15.2, 49.1, 'left'],
                    ['desc', 'Description', 49.1, 84.6, 'left'],
                    ['gst', 'GST%', 84.6, 95.6, 'center'],
                    ['qty', 'Quantity', 95.6, 113.4, 'center'],
                    ['unit', 'Unit', 113.4, 133.7, 'center'],
                    ['rate', 'Rate', 133.7, 157.4, 'right'],
                    ['amount', 'Amount', 157.4, 176.1, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [6.7, 33.5, 101.6, 8.0],
            'party_fields' => ['name', 'city'],
            // CM No. and Date box (top-right of the slip). Adjust x/y in mm if the print is off.
            'invoice' => [118.5, 33.5, 52, 8.5],
            // Shows "PKT No." (book slip) and "Sales" (salesman) under No./Date.
            'invoice_pkt_sales' => true,
            'totals' => [118.5, 84.0, 52],
            'gst_box' => [4.0, 74.0],
        ],

        // HOME SAAZ ( FBD ) — real Faridabad slip (artwork: fbd_slip.jpg, same artwork family
        // as the new 'fbd' full-page one above). Column x-positions kept from the old
        // (Noida-labelled, now 'noida') slip below — pixel measurement on this new artwork's
        // faint photographed header row matched that grid closely (hsn/desc/gst/amount starts
        // all within ~1mm), so same underlying column grid, different header/footer artwork.
        // Items header band measured at 23.7-28.3mm; footer "Terms & Conditions" line at
        // ~121mm — same no-safe-gap situation as before, so party/invoice stay empty.
        'fbd' => [
            'name' => 'Home Saaz NCR slip (Faridabad)',
            'state' => 'HARYANA',
            'doc_initial' => 'FBD',
            'background' => 'images/letterheads/fbd_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 27, 3.5, 8.5],
            'page' => [210, 153.0],
            'items' => [
                'top' => 32.0, 'bottom' => 95.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'S.No', 4.2, 15.2, 'center'],
                    ['hsn', 'HSN Code', 15.2, 49.1, 'left'],
                    ['desc', 'Description', 49.1, 84.6, 'left'],
                    ['gst', 'GST%', 84.6, 95.6, 'center'],
                    ['qty', 'Quantity', 95.6, 113.4, 'center'],
                    ['unit', 'Unit', 113.4, 133.7, 'center'],
                    ['rate', 'Rate', 133.7, 157.4, 'right'],
                    ['amount', 'Amount', 157.4, 176.1, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [4.0, 20.0, 60.0, 4.0],
            'party_fields' => [],
            'invoice_pkt_sales' => false,
            'totals' => [118.5, 96.0, 52],
            'gst_box' => [4.0, 90.0],
        ],

        // HOMESAAZ NOIDA slip — the artwork that used to live under the 'fbd' slip key by
        // mistake (GIP Mall, Sector 38A, GSTIN 09ACHFM3646B1ZB). Unchanged positions, just
        // renamed and mapped to Noida's own LocationID (27).
        'noida' => [
            'name' => 'Home Saaz NOIDA slip',
            'state' => 'UTTAR PRADESH',
            'doc_initial' => 'NOIDA',
            'background' => 'images/letterheads/noida_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 27, 3.5, 8.5],
            'page' => [210, 140.2],
            'items' => [
                'top' => 29.0, 'bottom' => 78.0, 'row_h' => 5.5,
                'columns' => [
                    ['sno', 'S.No', 4.2, 15.2, 'center'],
                    ['hsn', 'HSN Code', 15.2, 49.1, 'left'],
                    ['desc', 'Description', 49.1, 84.6, 'left'],
                    ['gst', 'GST%', 84.6, 95.6, 'center'],
                    ['qty', 'Quantity', 95.6, 113.4, 'center'],
                    ['unit', 'Unit', 113.4, 133.7, 'center'],
                    ['rate', 'Rate', 133.7, 157.4, 'right'],
                    ['amount', 'Amount', 157.4, 176.1, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [4.0, 20.0, 60.0, 4.0],
            'party_fields' => [],
            'invoice_pkt_sales' => false,
            'totals' => [118.5, 80.0, 52],
            'gst_box' => [4.0, 68.0],
        ],

        'av' => [
            'name' => '37 Avenue slip',
            'doc_initial' => 'AV',
            'background' => 'images/letterheads/av_slip.jpg',
            // "Since <year>" mark: [year, x mm, y mm, font pt]
            'since' => [1988, 90, 11.5, 8.5],
            'page' => [210, 140.2],
            'items' => [
                // Moved from 42.0 to 47.0: with name+address+city now printed (3 lines, ~8mm in
                // this compact box starting at y=37.5), row 1 was landing on top of the 3rd party
                // line ("New Delhi DELHI 110024" under "FB1713 Receipt..."). 47.0 clears it.
                'top' => 47.0, 'bottom' => 100.0, 'row_h' => 5.6,
                'columns' => [
                    ['sno', 'S.No', 0.0, 12.5, 'center'],
                    ['hsn', 'HSN Code', 12.5, 40.0, 'left'],
                    ['desc', 'Description', 40.0, 73.0, 'left'],
                    ['gst', 'GST%', 73.0, 96.3, 'center'],
                    ['qty', 'Quantity', 96.3, 111.8, 'center'],
                    ['unit', 'Unit', 111.8, 129.3, 'center'],
                    ['rate', 'Rate', 129.3, 150.8, 'right'],
                    ['amount', 'Amount', 150.8, 172.0, 'right'],
                ],
            ],
            'compact' => true,
            // Item Code is not printed on any document (it used to be prefixed to the
            // description on the slips, which have no Item Code column).
            'show_item_code' => false,
            // PKT No. removed from the document details box.
            'show_pkt_no' => false,
            'party' => [3.0, 37.5, 110, 11],
            // Was ['name'] only (address/city never printed) — now shows all three; item table
            // 'top' moved down (see above) so this no longer overlaps row 1.
            'party_fields' => ['name', 'address', 'city'],
            // No./Date/PKT/Sales box. Was [122,5,65,28] (top-right), sitting directly on top
            // of the artwork's own printed "37 Avenue" logo (logo occupies roughly x:127-169,
            // y:4-25mm). The only clear gap on this sheet is x:74-127 (between the printed
            // address block, which ends ~x:74, and the logo) x y:9-29 (between the
            // "RETAIL INVOICE/CASH MEMO" badge, ends ~y:9, and the item header band, starts
            // ~y:29.8) — narrow (53mm) but text wraps (no overflow:hidden/nowrap on .abs), so
            // extra height is given room to wrap instead of spilling onto the logo.
            'invoice' => [80.0, 15.0, 45, 14],
            'invoice_pkt_sales' => true,
            'totals' => [110, 92.0, 60],
            'gst_box' => [8.0, 92.0],
        ],
    ],
];