<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Models\UserFieldPermission;
use App\Services\ItemImageStore;
use App\Services\UserAccessService;

class ItemStockController extends Controller
{
    /**
     * Admin gets every ItemStockUpdateDis field automatically.
     * Normal users only get fields saved in user_field_permissions.
     */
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
     * ⚡ DYNAMIC: Get column mapping from Location table
     */
    private function getLocationColumnMapping()
    {
        return Cache::rememberForever('location_column_mapping', function () {
            $locations = DB::table('Location')
                ->whereNotNull('Locationcode')
                ->where('Locationcode', '<>', '')
                ->orderBy('Locationcode')
                ->select('LocationID', 'Locationcode', 'LocationName', 'Color')
                ->get();

            $hsStockColumns = Schema::getColumnListing('HSStock');
            $columnMap = [];

            foreach ($locations as $location) {
                $code = strtoupper($location->Locationcode);

                foreach ($hsStockColumns as $column) {
                    if (strtoupper($column) === $code) {
                        $columnMap[] = [
                            'locationId' => $location->LocationID,
                            'locationCode' => $location->Locationcode,
                            'locationName' => $location->LocationName,
                            'color' => $location->Color,
                            'hsStockColumn' => $column,
                            'isLinked' => true,
                        ];
                        break;
                    }
                }
            }

            return $columnMap;
        });
    }

    /**
     * ⚡ OPTIMIZED: Search item with DYNAMIC location fields
     */
    /**
     * ⚡ OPTIMIZED: Search item - Simple location format
     */
    public function searchItem(Request $request)
    {
        try {
            $itemCode = $request->input('itemCode');

            if (! $itemCode) {
                return response()->json(['success' => false, 'message' => 'Item code required'], 400);
            }

            // Same data source/priority as WEB controller.
            // Avoid SELECT * with joins because duplicate columns can overwrite
            // HSStock values with NULL/0 values from joined tables.
            $sql = "SELECT TOP 1
                H.*,
                ISNULL(U.Discount, 0) AS __ItemStockUpdateDiscount,
                I.QualityName,
                I.SupplierName,
                I.SupplierMobileNo,
                I.ContactPerson,
                I.ItemImage,
                I.IImage
            FROM HSStock H
            LEFT JOIN ItemDet I ON H.ItemDetID = I.SysItemDetID
            LEFT JOIN ItemStockUpdateDis U ON H.ItemCode = U.ItemCode
            WHERE H.ItemCode = ?";

            $stock = DB::selectOne($sql, [$itemCode]);

            if ($stock) {
                $stock->Discount = $stock->__ItemStockUpdateDiscount ?? 0;
                unset($stock->__ItemStockUpdateDiscount);
            }

            if (! $stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            // ✅ Get location mapping
            $locationMapping = $this->getLocationColumnMapping();

            // ✅ Build dynamic branch stock data from Location table.
            // Existing branchWiseStock (CODE => QTY) is kept for backward compatibility.
            // New branchWiseStockDetails also includes location name + color.
            $locationQuantities = [];
            $branchWiseStockDetails = [];
            $locationColors = [];

            // Branch-wise: only the locations this user is allowed to see.
            $allowedCodes = UserAccessService::allowedLocationCodes();

            foreach ($locationMapping as $mapping) {
                if ($allowedCodes !== null
                    && !in_array(strtoupper(trim((string) $mapping['locationCode'])), $allowedCodes, true)) {
                    continue;
                }
                $columnName = $mapping['hsStockColumn'];
                $locationCode = $mapping['locationCode'];

                $quantity = 0;
                if (isset($stock->$columnName)) {
                    $quantity = floatval($stock->$columnName);
                }

                $locationQuantities[$locationCode] = $quantity;
                $locationColors[$locationCode] = $mapping['color'] ?? null;

                $branchWiseStockDetails[] = [
                    'locationId' => $mapping['locationId'] ?? null,
                    'locationCode' => $locationCode,
                    'locationName' => $mapping['locationName'] ?? null,
                    'color' => $mapping['color'] ?? null,
                    'quantity' => $quantity,
                    'hsStockColumn' => $columnName,
                    'isLinked' => (bool) ($mapping['isLinked'] ?? true),
                ];
            }

            $canViewMrp = $this->canViewItemStockField('MRP');
            $canViewDiscount = $this->canViewItemStockField('Discount');
            $canViewImage = true; // viewing is allowed; upload needs 'image_upload'
            $access = UserAccessService::fieldMap('item-stock');

            $acost = floatval($stock->ACost ?? 0);

            // ✅ Base response data. Restricted ItemStockUpdateDis fields
            // are added only when the logged-in user has permission.
            $responseData = [
                'ItemDetID' => $stock->ItemDetID ?? null,
                'ItemCode' => $stock->ItemCode ?? null,
                'CompanyName' => $stock->CompanyName ?? null,
                'ItemName' => $stock->ItemName ?? null,
                'ProductName' => $stock->ProductName ?? null,
                'DesignName' => $stock->DesignName ?? null,
                'Color' => $stock->Color ?? null,
                'StkQty' => floatval($stock->StkQty ?? 0),
                'WHQTY' => floatval($stock->WHQTY ?? 0),
                'Rate' => floatval($stock->Rate ?? 0),
                'ACost' => $acost,
                'Unit' => trim($stock->Unit ?? ''),
                'Size' => $stock->Size ?? null,
                'SectionName' => $stock->SectionName ?? null,
                'GST' => floatval($stock->GST ?? 0),
                'HSNCODE' => trim($stock->HSNCODE ?? ''),
                'MU' => floatval($stock->MU ?? 0),
                'MD' => floatval($stock->MD ?? 0),
                'DPEX' => floatval($stock->DPEX ?? 0),
                'QualityName' => $stock->QualityName ?? null,
                'SupplierName' => $stock->SupplierName ?? null,
                'SupplierMobileNo' => $stock->SupplierMobileNo ?? null,
                'ContactPerson' => $stock->ContactPerson ?? null,

                // ✅ BRANCH-WISE STOCK
                'branchWiseStock' => $locationQuantities,
                'branchWiseStockDetails' => $branchWiseStockDetails,
                'locationColors' => $locationColors,
            ];

            if ($canViewMrp) {
                $responseData['MRP'] = floatval($stock->MRP ?? 0);
            }

            if (!empty($access['markup'])) {
                $responseData['Markup'] = isset($stock->MU)
                    ? round((float) $stock->MU, 2)
                    : 0;
            }

            // Remove fields this user may not see
            $hide = [
                'supplier_name' => ['SupplierName'],
                'supplier_mobile' => ['SupplierMobileNo'],
                'contact_person' => ['ContactPerson'],
                'markup' => ['MU', 'Markup'],
                'markdown' => ['MD'],
                'dp_exclusive' => ['DPEX'],
            ];
            foreach ($hide as $key => $props) {
                if (empty($access[$key])) {
                    foreach ($props as $prop) {
                        unset($responseData[$prop]);
                    }
                }
            }

            if ($canViewDiscount) {
                $responseData['Discount'] = floatval($stock->Discount ?? 0);
            }

            if ($canViewImage) {
                $resolvedImageUrl = $this->resolveImageUrl($stock);
                $responseData['Image'] = $resolvedImageUrl;
                $responseData['ImageUrl'] = $resolvedImageUrl;
            }

            return response()->json([
                'success' => true,
                'data' => $responseData,
                // App uses this to show/hide fields and the Save MRP / Save Discount buttons
                'permissions' => [
                    'fields' => $access,
                    'can_edit_mrp' => !empty($access['mrp']),
                    'can_edit_discount' => !empty($access['discount']),
                    'can_upload_image' => !empty($access['image_upload']),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Search Item Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error: '.$e->getMessage(),
            ], 500);
        }
    }

    /** Base URL of the old image server. Items never re-uploaded here still live there. */
    private const OLD_IMAGE_SERVER = 'http://web.homesaaz.in:85/';

    private function normalizeImageFilename($value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function resolveImageUrl($stock)
    {
        if (empty($stock->ItemCode)) {
            return null;
        }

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

    private function findLocalImage($itemCode)
    {
        // public/items/<ItemCode>.<ext> (old photos: public/items/<ItemCode>/<file>)
        $path = ItemImageStore::find($itemCode);

        if (!$path) {
            return null;
        }

        // ?v=<mtime> busts the browser's 24h image cache whenever the file is replaced.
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
     * enable_remote), so the bytes are fetched/read here ourselves, with a
     * short timeout on the remote case - the PDF just shows no photo at all
     * if that fails, never a broken-image icon. (Mirrors the web
     * ItemStockController's resolveImageDataUri().)
     */
    private function resolveImageDataUri($stock): ?string
    {
        $itemCode = trim((string) ($stock->ItemCode ?? ''));

        $localPath = $itemCode !== '' ? ItemImageStore::find($itemCode) : null;
        if ($localPath && is_file($localPath)) {
            $bytes = @file_get_contents($localPath);
            if ($bytes !== false) {
                $mime = @mime_content_type($localPath) ?: 'image/jpeg';
                return 'data:' . $mime . ';base64,' . base64_encode($bytes);
            }
        }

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

    /**
     * ✅ Get all location codes with mapping
     */
    public function getLocationMapping()
    {
        try {
            $mapping = $this->getLocationColumnMapping();

            return response()->json([
                'success' => true,
                'data' => $mapping,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ⚡ OPTIMIZED: Permissions
     */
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
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * ⚡ OPTIMIZED: Upload image
     */
    public function uploadImage(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('Image')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to upload item images.',
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            $itemCode = $request->input('itemCode');
            $image = $request->file('image');

            if (! ItemImageStore::isSafeCode($itemCode)) {
                return response()->json(['success' => false, 'message' => 'Invalid item code'], 422);
            }

            // Saved as public/items/<ItemCode>.<ext> (no per-item folder).
            $filename = ItemImageStore::save($itemCode, $image);

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded',
                'filename' => $filename,
                // Direct file URL (public/items/<file>); ?v=<mtime> busts the image cache.
                'url' => ItemImageStore::publicUrl(ItemImageStore::find($itemCode))
                    ?? route('stock.imageProxy', ['filename' => $filename]) . '?v=' . time(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error uploading image'], 500);
        }
    }

    /**
     * ⚡ OPTIMIZED: Update MRP
     */
    public function updateMrp(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('MRP')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view or update MRP.',
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'mrp' => 'required|numeric|min:0',
            ]);

            $itemCode = $request->input('itemCode');
            $mrp = $request->input('mrp');

            $stock = DB::selectOne(
                'SELECT ItemDetID FROM HSStock WHERE ItemCode = ?',
                [$itemCode]
            );

            if (! $stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            DB::table('HSStock')
                ->where('ItemCode', $itemCode)
                ->update(['MRP' => $mrp]);

            $existing = DB::table('ItemStockUpdateDis')
                ->where('ItemCode', $itemCode)
                ->first();

            if ($existing) {
                DB::table('ItemStockUpdateDis')
                    ->where('ItemCode', $itemCode)
                    ->update(['MRP' => $mrp, 'ItemDetID' => $stock->ItemDetID]);
            } else {
                DB::table('ItemStockUpdateDis')->insert([
                    'ItemCode' => $itemCode,
                    'ItemDetID' => $stock->ItemDetID,
                    'MRP' => $mrp,
                    'Discount' => 0,
                ]);
            }

            Cache::forget('location_column_mapping');

            return response()->json(['success' => true, 'message' => 'MRP updated']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ⚡ OPTIMIZED: Update Discount
     */
    public function updateDiscount(Request $request)
    {
        try {
            if (!$this->canViewItemStockField('Discount')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view or update Discount.',
                ], 403);
            }

            $request->validate([
                'itemCode' => 'required|string',
                'discount' => 'required|numeric|min:0',
            ]);

            $itemCode = $request->input('itemCode');
            $discount = $request->input('discount');

            $stock = DB::selectOne(
                'SELECT ItemDetID FROM HSStock WHERE ItemCode = ?',
                [$itemCode]
            );

            if (! $stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            $existing = DB::table('ItemStockUpdateDis')
                ->where('ItemCode', $itemCode)
                ->first();

            if ($existing) {
                DB::table('ItemStockUpdateDis')
                    ->where('ItemCode', $itemCode)
                    ->update(['Discount' => $discount, 'ItemDetID' => $stock->ItemDetID]);
            } else {
                DB::table('ItemStockUpdateDis')->insert([
                    'ItemCode' => $itemCode,
                    'ItemDetID' => $stock->ItemDetID,
                    'MRP' => 0,
                    'Discount' => $discount,
                ]);
            }

            Cache::forget('location_column_mapping');

            return response()->json(['success' => true, 'message' => 'Discount updated']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ⚡ OPTIMIZED: Download PDF
     */
    public function downloadPdf(Request $request)
    {
        try {
            $itemCode = $request->input('itemCode');
            if (! $itemCode) {
                return response()->json(['success' => false, 'message' => 'Item code required'], 400);
            }

            $sql = "SELECT TOP 1
                        H.*,
                        ISNULL(U.Discount, 0) AS __ItemStockUpdateDiscount,
                        I.QualityName,
                        I.SupplierName,
                        I.SupplierMobileNo,
                        I.ContactPerson,
                        I.ItemImage,
                        I.IImage,
                        I.SerialNo
                    FROM HSStock H
                    LEFT JOIN ItemDet I ON H.ItemDetID = I.SysItemDetID
                    LEFT JOIN ItemStockUpdateDis U ON H.ItemCode = U.ItemCode
                    WHERE H.ItemCode = ?";

            $stock = DB::selectOne($sql, [$itemCode]);

            if ($stock) {
                $stock->Discount = $stock->__ItemStockUpdateDiscount ?? 0;
                unset($stock->__ItemStockUpdateDiscount);

                if ($this->canViewItemStockField('Image')) {
                    $stock->ImageUrl = $this->resolveImageUrl($stock);
                }

                if ($this->canViewItemStockField('MRP')) {
                    $stock->Markup = isset($stock->MU)
                        ? (float) $stock->MU
                        : 0;
                }
            }

            if (! $stock) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }

            // PDF must follow the same ItemStockUpdateDis permissions.
            if (!$this->canViewItemStockField('MRP')) {
                unset($stock->MRP);
            }

            if (!$this->canViewItemStockField('Discount')) {
                unset($stock->Discount);
            }

            if (!$this->canViewItemStockField('Image')) {
                unset($stock->Image);
                unset($stock->ItemImage);
                unset($stock->IImage);
            }

            // Photo embedded as base64 (DomPDF can't fetch remote images by default).
            $imageDataUrl = $this->resolveImageDataUri($stock);

            // Location picked by the app (if any) decides the file name; falls
            // back to the user's own single/first location otherwise. Mirrors
            // the web ItemStockController - no "ItemStock_<code>" names anymore.
            $locationId = $request->input('locationId');
            $fileLabel = $locationId
                ? UserAccessService::locationLabelForId($locationId)
                : UserAccessService::reportLocationLabel();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('itemstock.pdf', [
                'stock' => $stock,
                'imageDataUrl' => $imageDataUrl,
            ]);

            return $pdf->download($fileLabel . '.pdf');
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
        }
    }

    public function list()
    {
        return view('itemstock.list');
    }
}