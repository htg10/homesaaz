<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PearlBedOccupancy;
use Illuminate\Support\Facades\DB;

// Same as BedOccupancyController, but queries the separate 'pearlstay' DB connection.
class PearlBedOccupancyController extends Controller
{
    public function list()
    {
        $title = "Bed Occupancy";
        return view('pearlBedOccupancy.list', compact('title'));
    }

    public function getDataTable(Request $request)
    {
        try {
            $whereClause = '';
            if ($request->filled('search.value')) {
                $search = str_replace("'", "''", trim($request->input('search.value')));
                $whereClause = "WHERE [LocationName] LIKE '%{$search}%'";
            }
            $totalResult = DB::connection('pearlstay')->selectOne("
                SELECT COUNT(*) AS total
                FROM [BedOccupancy]
                {$whereClause}
            ");
            $total = $totalResult->total ?? 0;

            $start = (int)($request->start ?? 0);
            $length = (int)($request->length ?? 10);
            $data = DB::connection('pearlstay')->select("
                SELECT *
                FROM (
                    SELECT
                        ROW_NUMBER() OVER (ORDER BY [BedOccupancyID] DESC) AS RowNum,
                        [BedOccupancyID],
                        [LocationName],
                        [Letout],
                        [TOTALBED],
                        [Vaccant]
                    FROM [BedOccupancy]
                    {$whereClause}
                ) AS T
                WHERE RowNum > {$start}
                  AND RowNum <= {$start} + {$length}
                ORDER BY RowNum
            ");

            $rows = [];
            foreach ($data as $key => $row) {
                $rows[] = [
                    'DT_RowIndex'      => $start + $key + 1,
                    'BedOccID'         => $row->BedOccupancyID,
                    'LocationName'     => $row->LocationName ?? '-',
                    'Letout'           => intval($row->Letout ?? 0),
                    'Vacant'           => intval($row->Vaccant ?? 0),
                    'TOTALBED'         => intval($row->TOTALBED ?? 0),
                ];
            }

            return response()->json([
                'draw' => intval($request->draw ?? 1),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $rows,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'draw' => intval($request->draw ?? 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}