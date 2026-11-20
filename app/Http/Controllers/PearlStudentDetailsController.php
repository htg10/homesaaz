<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PearlStudentDetails;
use Illuminate\Support\Facades\DB;

// Same as StudentDetailsController, but queries the separate 'pearlstay' DB connection.
class PearlStudentDetailsController extends Controller
{
    public function list()
    {
        $title = "Student Details List";
        return view('pearlStudentDetails.list', compact('title'));
    }

    public function getDataTable(Request $request)
    {
        try {
            $whereClause = '';
            if ($request->filled('search.value')) {
                $search = str_replace("'", "''", trim($request->input('search.value')));
                $whereClause = "
                    WHERE FirstName LIKE '%{$search}%'
                    OR LastName LIKE '%{$search}%'
                    OR RoomNo LIKE '%{$search}%'
                    OR SMobileNo LIKE '%{$search}%'
                    OR FatherName LIKE '%{$search}%'
                ";
            }
            $total = DB::connection('pearlstay')->selectOne("
                SELECT COUNT(*) AS total
                FROM [studentdet]
                {$whereClause}")->total;

            $start = (int)($request->start ?? 0);
            $length = (int)($request->length ?? 10);
            $end = $start + $length;
            $data = DB::connection('pearlstay')->select("
                SELECT *
                FROM (
                    SELECT
                        ROW_NUMBER() OVER (ORDER BY StudentDetID DESC) AS RowNum,
                        StudentDetID,
                        LTRIM(RTRIM(ISNULL(FirstName,'') + ' ' + ISNULL(LastName,''))) AS StudentName,
                        Address AS address,
                        FatherName,
                        RoomNo,
                        BedNo,
                        RentAmt,
                        RentDate,
                        StudentImage,
                        SMobileNo,
                        StartingDate,
                        EndDate
                    FROM [studentdet]
                    {$whereClause}
                ) AS T
                WHERE RowNum > {$start}
                  AND RowNum <= {$end}
                ORDER BY RowNum
            ");

            $rows = [];
            foreach ($data as $key => $row) {
                $rows[] = [
                    'DT_RowIndex'      => $start + $key + 1,
                    'StudentdetID'     => $row->StudentDetID,
                    'StudentName'      => trim((string) $row->StudentName) !== '' ? $row->StudentName : '-',
                    'RoomNo'           => $row->RoomNo ?? '-',
                    'BedNo'            => $row->BedNo ?? '-',
                    'Location'         => '-',
                    'RentAmt'          => floatval($row->RentAmt ?? 0),
                    'RentDate'         => $row->RentDate,
                    'MobileNo'         => $row->SMobileNo ?? '-',
                    'FatherName'       => $row->FatherName ?? '-',
                    'address'          => $row->address ?? '-',
                    'StartingDate'     => $row->StartingDate,
                    'EndingDate'       => $row->EndDate,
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