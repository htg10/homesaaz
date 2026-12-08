<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Item Stock Report</title>

    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
        }

        h1 {
            text-align: center;
            color: #0052cc;
            margin-bottom: 24px;
        }

        .photo {
            text-align: center;
            margin-bottom: 24px;
        }

        .photo img {
            max-width: 260px;
            max-height: 260px;
            border: 1px solid #999;
            padding: 4px;
        }

        .no-photo {
            display: inline-block;
            width: 260px;
            height: 180px;
            line-height: 180px;
            border: 1px dashed #999;
            color: #999;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 1px solid #999;
            padding: 10px;
        }

        .label {
            width: 35%;
            font-weight: bold;
            background: #f2f2f2;
        }

        .value {
            width: 65%;
        }
    </style>
</head>

<body>

<h1>Item Stock Report</h1>

<div class="photo">
    @if(!empty($imageDataUrl))
        <img src="{{ $imageDataUrl }}">
    @else
        <div class="no-photo">No Image</div>
    @endif
</div>

<table>
    <tr>
        <td class="label">Item Name</td>
        <td class="value">{{ trim($stock->ItemName ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label">Design Name</td>
        <td class="value">{{ trim($stock->DesignName ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label">Color</td>
        <td class="value">{{ $stock->Color ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Unit Name</td>
        <td class="value">{{ trim($stock->unitname ?? $stock->Unit ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label">Company Design Code</td>
        <td class="value">{{ $stock->CompanyDesignCode ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">SR No</td>
        <td class="value">{{ $stock->SerialNo ?? '-' }}</td>
    </tr>
</table>

</body>
</html>