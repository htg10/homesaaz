<?php

namespace App\Http\Controllers;

use App\Services\LiveDocumentPrintService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DocumentDownloadController extends Controller
{
    public function list()
    {
        $locations = LiveDocumentPrintService::locations();
        $docTypes = LiveDocumentPrintService::docTypes();

        return view('documentDownload.list', compact('locations', 'docTypes'));
    }

    public function getListData(Request $request)
    {
        // Large date ranges (e.g. Book Receipt) can run longer than PHP's 30s default.
        @set_time_limit(120);

        $locationID = (int) $request->input('locationID');
        $docType = trim((string) $request->input('docType', ''));
        $fromDate = trim((string) $request->input('fromDate', ''));
        $toDate = trim((string) $request->input('toDate', ''));
        $search = trim((string) $request->input('search', $request->input('search.value', '')));
        $docNo = trim((string) $request->input('docNo', ''));
        $start = max((int) $request->input('start', 0), 0);
        $length = min(max((int) $request->input('length', 10), 1), 100);

        if (!$locationID) {
            return response()->json(['success' => false, 'message' => 'Please select a Location.'], 422);
        }

        if ($docType === '' || !array_key_exists($docType, LiveDocumentPrintService::docTypes())) {
            return response()->json(['success' => false, 'message' => 'Please select a valid Document Type.'], 422);
        }

        if ($fromDate === '' || $toDate === '') {
            return response()->json(['success' => false, 'message' => 'Please select a From Date and To Date.'], 422);
        }

        try {
            $service = new LiveDocumentPrintService();
            $result = $service->list($docType, $locationID, $fromDate, $toDate, $search, $docNo, $start, $length);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'database' => $result['database'],
                'start' => $start,
                'length' => $length,
                'recordsTotal' => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('DocumentDownload getListData SQL error', [
                'locationID' => $locationID, 'docType' => $docType, 'error' => $e->getMessage(),
            ]);
            $message = config('app.debug')
                ? 'SQL Error: '.mb_substr($e->getMessage(), 0, 400)
                : 'Unable to load documents for this location. Please try again.';
            return response()->json(['success' => false, 'message' => $message], 500);
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('DocumentDownload getListData error', [
                'locationID' => $locationID, 'docType' => $docType, 'error' => $e->getMessage(),
            ]);
            $message = config('app.debug')
                ? 'Error: '.$e->getMessage()
                : 'Unable to load documents. Please try again.';
            return response()->json(['success' => false, 'message' => $message], 500);
        }
    }

    public function liveDetail(Request $request)
    {
        $locationID = (int) $request->input('locationID');
        $docType = trim((string) $request->input('docType', ''));
        $key = trim((string) $request->input('key', ''));

        if (!$locationID || $docType === '' || $key === '') {
            return response()->json([
                'success' => false,
                'message' => 'locationID, docType and key are all required.',
            ], 422);
        }

        if (!array_key_exists($docType, LiveDocumentPrintService::docTypes())) {
            return response()->json(['success' => false, 'message' => 'Unknown document type.'], 422);
        }

        try {
            $service = new LiveDocumentPrintService();
            $rows = $service->detail($docType, $locationID, $key);

            return response()->json([
                'success' => true,
                'docType' => $docType,
                'key' => $key,
                'rowCount' => count($rows),
                'data' => $rows,
            ]);
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('DocumentDownload liveDetail error', [
                'locationID' => $locationID, 'docType' => $docType, 'key' => $key, 'error' => $e->getMessage(),
            ]);
            $message = config('app.debug')
                ? 'Error: '.$e->getMessage()
                : 'Unable to load document detail. Please try again.';
            return response()->json(['success' => false, 'message' => $message], 500);
        }
    }

    public function downloadPdf(Request $request)
    {
        @set_time_limit(180);
        $startedAt = microtime(true);

        $locationID = (int) $request->input('locationID');
        $docType = trim((string) $request->input('docType', ''));
        $key = trim((string) $request->input('key', ''));

        if (!$locationID || $docType === '' || $key === '') {
            abort(422, 'locationID, docType and key are all required.');
        }

        $docTypes = LiveDocumentPrintService::docTypes();
        if (!array_key_exists($docType, $docTypes)) {
            abort(422, 'Unknown document type.');
        }

        try {
            $service = new LiveDocumentPrintService();
            $rows = $service->detail($docType, $locationID, $key);
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            abort(422, $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('DocumentDownload downloadPdf error', [
                'locationID' => $locationID, 'docType' => $docType, 'key' => $key, 'error' => $e->getMessage(),
            ]);
            abort(500, 'Unable to generate PDF. Please try again.');
        }

        if (empty($rows)) {
            abort(404, 'Document not found.');
        }

        $rowsArr = array_map(fn ($r) => (array) $r, $rows);
        // $key is now the row's true primary key (CaMoID/RecID — see
        // LiveDocumentPrintService class docblock), not the human-facing
        // document number, so the download filename prefers the document's
        // own CMNo/RecNo when the detail row has one.
        $displayDocNo = $rowsArr[0]['CMNo'] ?? $rowsArr[0]['RecNo'] ?? $key;
        $safeKey = preg_replace('/[^A-Za-z0-9_-]+/', '_', (string) $displayDocNo) ?: 'document';
        $fileName = $docTypes[$docType].'_'.$safeKey.'.pdf';
        $fullPageTypes = ['invoice', 'quotation', 'debitNote', 'performa'];
        $slipTypes = ['cashMemo', 'creditCardInvoice', 'bookReceipt', 'receipt', 'creditNote'];

        if (in_array($docType, $fullPageTypes, true) || in_array($docType, $slipTypes, true)) {
            $lh = config('invoice_letterheads');
            // Some doc types print on the A4 sheet for some locations (config: full_page_map).
            $cmFullKey = $lh['full_page_map'][$locationID][$docType] ?? null;
            $isSlip = in_array($docType, $slipTypes, true) && $cmFullKey === null;
            $header = $rowsArr[0];

            // Pick the location's printed artwork (background + data positions).
            if ($isSlip) {
                $tplKey = $lh['slip_map'][$locationID] ?? $lh['slip_default'];
                $tpl = $lh['slip_templates'][$tplKey] ?? $lh['slip_templates'][$lh['slip_default']];
            } else {
                $tplKey = $cmFullKey ?? ($lh['location_map'][$locationID] ?? $lh['default']);
                $tpl = $lh['templates'][$tplKey] ?? $lh['templates'][$lh['default']];
            }

            // Background embedded as base64 so dompdf needs no file access.
            $bgPath = public_path('assets/'.$tpl['background']);
            $bg = file_exists($bgPath)
                ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($bgPath))
                : null;

            Log::info('DocumentDownload letterhead PDF', [
                'locationID' => $locationID, 'docType' => $docType, 'key' => $key,
                'template' => $tplKey, 'slip' => $isSlip, 'background_found' => $bg !== null,
                'seconds' => round(microtime(true) - $startedAt, 2),
            ]);

            // Bank details of this location, printed at the foot of Invoice / Quotation /
            // Performa / Receipt PDFs. Read straight off the Location master row, and only
            // for the columns that exist — the screen and the PDF both keep working against
            // a database where database/sql/add_bank_details_to_location.sql hasn't been run.
            $bank = $this->locationBankDetails($locationID);

            // mm -> points for dompdf custom paper size
            $widthPt = $tpl['page'][0] * 72 / 25.4;
            $heightPt = $tpl['page'][1] * 72 / 25.4;

            $pdf = Pdf::loadView('documentDownload.invoice-letterhead', [
                'docTypeLabel' => strtoupper($docTypes[$docType]),
                'showItemCode' => true,
                'docKey' => $key,
                'header' => $header,
                'items' => $rowsArr,
                'tpl' => $tpl,
                'bank' => $bank,
                'bg' => $bg,
            ])->setPaper([0, 0, $widthPt, $heightPt]);

            return $pdf->download($fileName);
        }

        $columns = array_keys($rowsArr[0]);
        $prettify = function (string $key) {
            $label = preg_replace('/([a-z0-9])([A-Z])/', '$1 $2', $key);
            $label = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1 $2', $label);
            return trim($label);
        };

        $pdf = Pdf::loadView('documentDownload.pdf', [
            'docTypeLabel' => $docTypes[$docType],
            'docKey' => $key,
            'columns' => $columns,
            'rows' => $rowsArr,
            'prettify' => $prettify,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($fileName);
    }

    /**
     * Bank details for a location, for the foot of its PDFs.
     *
     * Returns an empty array when the Location table has no bank columns yet, or when
     * this location has none filled in, so the view simply prints nothing.
     */
    private function locationBankDetails(int $locationID): array
    {
        $fields = ['BankName', 'BankAccNo', 'BankIFSC', 'BankBranch', 'BankHolder'];

        try {
            $available = array_values(array_intersect($fields, Schema::getColumnListing('Location')));
            if ($available === []) {
                return [];
            }

            $row = DB::table('Location')
                ->where('LocationID', $locationID)
                ->first($available);

            if (! $row) {
                return [];
            }

            $bank = [];
            foreach ($available as $field) {
                $value = trim((string) ($row->{$field} ?? ''));
                if ($value !== '') {
                    $bank[$field] = $value;
                }
            }

            return $bank;
        } catch (\Throwable $e) {
            Log::warning('Location bank details unavailable', [
                'locationID' => $locationID, 'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}