<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\UserFieldPermission;
use App\Services\ItemImageStore;
use App\Services\UserAccessService;

class ItemStockController extends Controller
{
    private function isAdmin(): bool
    {
        $user = auth()->user();
        return $user && (int) ($user->user_role ?? 0) === 1;
    }

    /**
     * Item Stock field access from the User form (config/user_access.php).
     * Old names are mapped: MRP -> mrp, Discount -> discount, Image -> image_upload.
     */
    private function canViewItemStockField(string $fieldName): bool
    {
        $map = [
            'mrp' => 'mrp',
            'discount' => 'discount',
            'image' => 'image_upload',
        ];
        $key = $map[strtolower($fieldName)] ?? strtolower($fieldName);

        return UserAccessService::canField('item-stock', $key);
    }

    /**
     * Remove the values this user may not see before they leave the server.
     */
    private function applyItemStockFieldPermissions(object $stock): object
    {
        $hide = [
            'supplier_name' => ['SupplierName'],
            'supplier_mobile' => ['SupplierMobileNo'],
            'contact_person' => ['ContactPerson'],
            'markup' => ['Markup', 'MU'],
            'markdown' => ['MD', 'Markdown'],
            'discount' => ['Discount'],
            'mrp' => ['MRP'],
        ];

        foreach ($hide as $key => $props) {
            if (!UserAccessService::canField('item-stock', $key)) {
                foreach ($props as $prop) {
                    unset($stock->{$prop});
                }
            }
        }

        return $stock;
    }

    /** Location codes (branch columns) this user may see. */
    private function allowedBranchFilter(array $codes): array
    {
        $allowed = UserAccessService::allowedLocationCodes();
        if ($allowed === null) {
            return $codes;
        }
        return array_values(array_filter($codes, fn ($c) => in_array(strtoupper(trim((string) $c)), $allowed, true)));
    }


    public function list()
    {
        return view('itemstock.list', [
            'itemAccess' => UserAccessService::fieldMap('item-stock'),
            'pdfLocations' => UserAccessService::userLocationOptions(),
        ]);
    }

    public function getPermissions(Request $request)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'can_edit_mrp' => $this->canViewItemStockField('MRP'),
                    'can_edit_discount' => $this->canViewItemStockField('Discount'),
                    'can_upload_image' => $this->canViewItemStockField('Image'),
                    'can_download_pdf' => true,
                    'fields' => UserAccessService::fieldMap('item-stock')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function searchItem(Request $request)
    {
        try {
            $itemCode = $request->input('itemCode');

            if (!$itemCode) {
                return response()->json(['success' => false, 'message' => 'Item code is required'], 400);
            }

            try {
                $sql = "SELECT TOP 1
                    H.*,
                    ISNULL(U.Discount, 0) AS __ItemStockUpdateDiscount,
                    I.QualityName, I.SupplierName, I.SupplierMobileNo, I.ContactPerson,
                    I.ItemImage, I.IImage, I.SerialNo
                FROM HSStock H
                LEFT JOIN ItemDet I ON H.ItemDetID = I.SysItemDetID
                LEFT JOIN ItemStockUpdateDis U ON H.ItemCode = U.ItemCode
                WHERE H.ItemCode = ?";

                $stock = DB::selectOne($sql, [$itemCode]);

                if ($stock) {
                    // Keep the existing frontend contract.
                    $stock->Discount = $stock->__ItemStockUpdateDiscount ?? 0;
                    unset($stock->__ItemStockUpdateDiscount);
                }
            } catch (\Exception $e) {
                Log::error('HSStock Query Error: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'Error fetching stock data: ' . $e->getMessage()], 500);
            }

            if (!$stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            // Use stored MU as MARKUP so web value matches the required data.
            if ($this->canViewItemStockField('markup')) {
                $stock->Markup = isset($stock->MU)
                    ? (float) $stock->MU
                    : 0;
            }

            // Image is visible to everyone with the module; uploading needs 'image_upload'.
            $stock->ImageUrl = $this->resolveImageUrl($stock);

            $stock = $this->applyItemStockFieldPermissions($stock);

            // Return location code + configured color for branch-wise stock display.
            $locations = DB::table('Location')
                ->whereNotNull('Locationcode')
                ->where('Locationcode', '<>', '')
                ->select('Locationcode', 'Color')
                ->orderBy('Locationcode')
                ->get()
                ->map(function ($location) {
                    return [
                        'code' => $location->Locationcode,
                        'color' => $location->Color,
                    ];
                })
                ->values()
                ->toArray();

            // Branch-wise: only the locations this user is allowed to see.
            $allCodes = array_column($locations, 'code');
            $allowedCodes = $this->allowedBranchFilter($allCodes);
            foreach (array_diff($allCodes, $allowedCodes) as $hiddenCode) {
                unset($stock->{$hiddenCode});
            }
            $locations = array_values(array_filter($locations, fn ($l) => in_array($l['code'], $allowedCodes, true)));

            // Keep locationCodes for backward compatibility.
            $locationCodes = array_values(array_map(
                fn ($location) => $location['code'],
                $locations
            ));

            $locationColors = [];
            foreach ($locations as $location) {
                $code = strtoupper(trim((string) ($location['code'] ?? '')));
                if ($code !== '') {
                    $locationColors[$code] = $location['color'] ?? null;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $stock,
                'locationCodes' => $locationCodes,
                'locations' => $locations,
                'locationColors' => $locationColors,
            ]);
        } catch (\Exception $e) {
            Log::error('Search Item Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /** Base URL of the old image server. Items never re-uploaded here still live there. */
    private const OLD_IMAGE_SERVER = 'http://web.homesaaz.in:85/';

    private function resolveImageUrl($stock)
    {
        // Only a LOCAL file needs our own server in the loop at all (it has to read
        // the file off this disk) — so this is the only case still routed through
        // our proxy. Everything else below points the browser straight at the old
        // image server (web.homesaaz.in:85) so the VIEWER'S OWN browser fetches it
        // directly; our server (and its IIS permission/firewall quirks) never has to
        // reach that file itself.
        $localImage = $this->findLocalImage($stock->ItemCode);
        if ($localImage) {
            return $localImage;
        }

        // ItemDet.ItemImage / IImage are stored as bare filenames (e.g. "H2561.jpg").
        $dbImage = $this->normalizeImageFilename($stock->ItemImage ?? null)
            ?? $this->normalizeImageFilename($stock->IImage ?? null);
        if ($dbImage) {
            return self::OLD_IMAGE_SERVER . rawurlencode($dbImage);
        }

        $imageName = $this->getItemImageName($stock->ItemCode);
        if ($imageName) {
            return self::OLD_IMAGE_SERVER . rawurlencode($this->normalizeImageFilename($imageName) ?? $imageName);
        }

        // Last resort: ProcItemCodeDet doesn't have a row for every item, so when it
        // returns nothing we still guess "<ItemCode>.jpg" — e.g. KA8760.jpg is
        // reachable directly at http://web.homesaaz.in:85/KA8760.jpg.
        $itemCode = trim((string) ($stock->ItemCode ?? ''));
        if ($itemCode !== '') {
            return self::OLD_IMAGE_SERVER . rawurlencode($itemCode . '.jpg');
        }

        return null;
    }

    /**
     * Turns a raw DB value (a bare filename, or a full/partial URL some older row
     * might hold) into just the filename imageProxy() expects, e.g.
     * "http://old/site/H2561.JPG" or "H2561.jpg" -> "H2561.jpg". Returns null for
     * an empty/missing value.
     */
    private function normalizeImageFilename($value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH) ?: $value;
        $filename = basename(str_replace('\\', '/', $path));

        return $filename !== '' ? $filename : null;
    }

    private function findLocalImage($itemCode)
    {
        // public/items/<ItemCode>.<ext> (old photos: public/items/<ItemCode>/<file>)
        $path = ItemImageStore::find($itemCode);
        if (!$path) {
            return null;
        }
        // Served directly from public/items (no PHP proxy); ?v=<mtime> busts the
        // browser's image cache whenever the file is replaced.
        return ItemImageStore::publicUrl($path)
            ?? route('stock.imageProxy', ['filename' => basename($path)]) . '?v=' . filemtime($path);
    }

    private function getItemImageName($itemCode)
    {
        try {
            $result = DB::select("EXEC dbo.ProcItemCodeDet @ItemCode = ?", [$itemCode]);
            if (!empty($result)) {
                return $result[0]->ImageName ?? null;
            }
            return null;
        } catch (\Exception $e) {
            Log::error('Item Image fetch error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Item photo as a base64 data: URI, for embedding straight into the PDF.
     * DomPDF's remote-image fetch is disabled by default (config/dompdf.php's
     * enable_remote), and the old image server (web.homesaaz.in:85) can be
     * slow or unreachable, so the bytes are fetched/read here ourselves, with
     * a short timeout on the remote case - the PDF just shows no photo at
     * all if that fails, never a broken-image icon.
     */
    private function resolveImageDataUri($stock): ?string
    {
        $itemCode = trim((string) ($stock->ItemCode ?? ''));

        // Local upload (public/items/<code>.<ext>) - read straight off disk, no network.
        $localPath = $itemCode !== '' ? ItemImageStore::find($itemCode) : null;
        if ($localPath && is_file($localPath)) {
            $bytes = @file_get_contents($localPath);
            if ($bytes !== false) {
                $mime = @mime_content_type($localPath) ?: 'image/jpeg';
                return 'data:' . $mime . ';base64,' . base64_encode($bytes);
            }
        }

        // Otherwise fall back to the old image server, already resolved into
        // $stock->ImageUrl - fetch with a short timeout so a slow/unreachable
        // server never holds up PDF generation.
        $url = $stock->ImageUrl ?? null;
        if ($url && str_starts_with($url, 'http')) {
            try {
                $response = Http::timeout(5)->get($url);
                if ($response->successful()) {
                    $mime = $response->header('Content-Type') ?: 'image/jpeg';
                    if (str_starts_with($mime, 'image/')) {
                        return 'data:' . $mime . ';base64,' . base64_encode($response->body());
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Item Stock PDF image fetch failed: ' . $e->getMessage());
            }
        }

        return null;
    }

    public function uploadImage(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('Image')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to upload item images.'
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
            ]);

            $itemCode = $request->input('itemCode');
            $image = $request->file('image');

            if (!$image) {
                return response()->json(['success' => false, 'message' => 'Image file required'], 400);
            }

            if (!ItemImageStore::isSafeCode($itemCode)) {
                return response()->json(['success' => false, 'message' => 'Invalid item code'], 422);
            }

            // Saved as public/items/<ItemCode>.<ext> (no per-item folder).
            $filename = ItemImageStore::save($itemCode, $image);

            $path = 'items/' . $filename;
            // Direct file URL, no query: the page appends its own ?t=<now> cache-buster.
            $url = ItemImageStore::publicUrl(ItemImageStore::find($itemCode), false)
                ?? route('stock.imageProxy', ['filename' => $filename]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'filename' => $filename,
                'path' => $path,
                'url' => $url
            ]);
        } catch (\Exception $e) {
            Log::error('Upload Image Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error uploading image'], 500);
        }
    }

    public function updateMrp(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('MRP')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view or update MRP.'
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'mrp' => 'required|numeric|min:0'
            ]);

            $itemCode = $request->input('itemCode');
            $mrp = $request->input('mrp');

            $stock = DB::selectOne(
                "SELECT H.ItemDetID FROM HSStock H WHERE H.ItemCode = ?",
                [$itemCode]
            );

            if (!$stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            $itemDetID = $stock->ItemDetID;

            DB::table('HSStock')
                ->where('ItemCode', $itemCode)
                ->update(['MRP' => $mrp]);

            $existing = DB::table('ItemStockUpdateDis')
                ->where('ItemCode', $itemCode)
                ->first();

            if ($existing) {
                DB::table('ItemStockUpdateDis')
                    ->where('ItemCode', $itemCode)
                    ->update([
                        'MRP' => $mrp,
                        'ItemDetID' => $itemDetID
                    ]);
            } else {
                DB::table('ItemStockUpdateDis')->insert([
                    'ItemCode' => $itemCode,
                    'ItemDetID' => $itemDetID,
                    'MRP' => $mrp,
                    'Discount' => 0
                ]);
            }

            return response()->json(['success' => true, 'message' => 'MRP updated successfully in both tables']);
        } catch (\Exception $e) {
            Log::error('Update MRP Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating MRP: ' . $e->getMessage()], 500);
        }
    }

    public function updateDiscount(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('Discount')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view or update Discount.'
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'discount' => 'required|numeric|min:0'
            ]);

            $itemCode = $request->input('itemCode');
            $discount = $request->input('discount');

            $stock = DB::selectOne(
                "SELECT H.ItemDetID FROM HSStock H WHERE H.ItemCode = ?",
                [$itemCode]
            );

            if (!$stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            $itemDetID = $stock->ItemDetID;

            $existing = DB::table('ItemStockUpdateDis')
                ->where('ItemCode', $itemCode)
                ->first();

            if ($existing) {
                DB::table('ItemStockUpdateDis')
                    ->where('ItemCode', $itemCode)
                    ->update([
                        'Discount' => $discount,
                        'ItemDetID' => $itemDetID
                    ]);
            } else {
                DB::table('ItemStockUpdateDis')->insert([
                    'ItemCode' => $itemCode,
                    'ItemDetID' => $itemDetID,
                    'MRP' => 0,
                    'Discount' => $discount
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Discount updated successfully']);
        } catch (\Exception $e) {
            Log::error('Update Discount Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating discount: ' . $e->getMessage()], 500);
        }
    }

    public function downloadPdf(Request $request)
    {
        try {
            $itemCode = $request->input('itemCode');

            if (!$itemCode) {
                return redirect()->back()->with('error', 'Item code required');
            }

            try {
                $sql = "SELECT TOP 1
                    H.*,
                    ISNULL(U.Discount, 0) AS __ItemStockUpdateDiscount,
                    I.QualityName, I.SupplierName, I.SupplierMobileNo, I.ContactPerson,
                    I.ItemImage, I.IImage, I.SerialNo
                FROM HSStock H
                LEFT JOIN ItemDet I ON H.ItemDetID = I.SysItemDetID
                LEFT JOIN ItemStockUpdateDis U ON H.ItemCode = U.ItemCode
                WHERE H.ItemCode = ?";

                $stock = DB::selectOne($sql, [$itemCode]);

                if ($stock) {
                    // Keep the existing frontend contract.
                    $stock->Discount = $stock->__ItemStockUpdateDiscount ?? 0;
                    unset($stock->__ItemStockUpdateDiscount);
                }
            } catch (\Exception $e) {
                Log::error('Fetch Item Error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Error fetching item details');
            }

            if (!$stock) {
                return redirect()->back()->with('error', 'Item not found');
            }

            // Use stored MU as MARKUP in PDF as well.
            if ($this->canViewItemStockField('markup')) {
                $stock->Markup = isset($stock->MU)
                    ? (float) $stock->MU
                    : 0;
            }

            // Image is visible to everyone with the module; uploading needs 'image_upload'.
            $stock->ImageUrl = $this->resolveImageUrl($stock);

            $stock = $this->applyItemStockFieldPermissions($stock);

            // Only what the report actually shows: Image, Item Name, Design Name,
            // Color, Unit Name, Company Design Code (= ItemCode). No stock/pricing/
            // branch-wise/supplier data - that's the web view's job, not this PDF's.
            $imageDataUrl = $this->resolveImageDataUri($stock);

            // Location picked in the PDF-download dropdown (if any) decides the
            // file name; falls back to the user's own single/first location.
            $locationId = $request->input('locationId');
            $fileLabel = $locationId
                ? UserAccessService::locationLabelForId($locationId)
                : UserAccessService::reportLocationLabel();

            try {
                $pdf = PDF::loadView('itemstock.pdf', [
                    'stock' => $stock,
                    'imageDataUrl' => $imageDataUrl,
                ]);
                return $pdf->download($fileLabel . '.pdf');
            } catch (\Exception $pdfException) {
                Log::warning('PDF generation failed, returning view instead: ' . $pdfException->getMessage());
                return view('itemstock.pdf', ['stock' => $stock, 'imageDataUrl' => $imageDataUrl]);
            }
        } catch (\Exception $e) {
            Log::error('Download PDF Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error generating PDF: ' . $e->getMessage());
        }
    }
}