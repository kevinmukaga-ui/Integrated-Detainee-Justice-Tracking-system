<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Court Production Escort Manifest - Luzira Complex</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background: #ffffff;
            color: #000000;
            padding: 30px;
        }
        .manifest-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .official-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .official-header h1 {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .official-header h2 {
            font-size: 15px;
            font-weight: 700;
            margin-top: 4px;
        }
        .official-header p {
            font-size: 12px;
            color: #444;
            margin-top: 4px;
        }
        .manifest-meta {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 16px;
            background: #f8fafc;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
        }
        .manifest-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .manifest-table th, .manifest-table td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        .manifest-table th {
            background: #f1f5f9;
            font-weight: 700;
            text-transform: uppercase;
        }
        .signature-section {
            margin-top: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            font-size: 12px;
        }
        .sig-box {
            border-top: 1px solid #000;
            padding-top: 8px;
            text-align: center;
        }
        .no-print {
            margin-bottom: 20px;
            text-align: right;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="manifest-container">
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">
                Print Official Escort Manifest
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                Close
            </button>
        </div>

        <div class="official-header">
            <h1>UGANDA PRISONS SERVICE</h1>
            <h2>LUZIRA PRISON COMPLEX — COURT ESCORT & PRODUCTION MANIFEST</h2>
            <p>Inter-Agency Transmission Sheet: Prisons Custody to Judiciary Court Registries</p>
        </div>

        <div class="manifest-meta">
            <div>Production Date: <strong>{{ date('d F Y', strtotime($date)) }}</strong></div>
            <div>Facility Node: <strong>Luzira Complex (Upper, Murchison Bay, Women)</strong></div>
            <div>Jurisdiction: <strong>{{ $court ?? 'All Greater Kampala Courts' }}</strong></div>
            <div>Total Inmates: <strong>{{ $appearances->count() }}</strong></div>
        </div>

        <table class="manifest-table">
            <thead>
                <tr>
                    <th style="width: 30px;">#</th>
                    <th>Prison No.</th>
                    <th>Detainee Full Name</th>
                    <th>Station</th>
                    <th>Case Number</th>
                    <th>Destination Court & Room</th>
                    <th>Hearing Nature</th>
                    <th>Escort Officer</th>
                    <th>Court Handover Sig.</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appearances as $index => $app)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-family: monospace; font-weight: 700;">{{ $app->detainee->prison_number }}</td>
                        <td><strong>{{ $app->detainee->full_name }}</strong></td>
                        <td>{{ $app->detainee->station->code }}</td>
                        <td>{{ $app->courtCase->case_number }}</td>
                        <td>{{ $app->courtCase->court_name }} - {{ $app->courtroom ?? 'Room 1' }}</td>
                        <td>{{ $app->hearing_type }}</td>
                        <td>{{ $app->escort_officer_name ?? 'Senior Escort Guard' }}</td>
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 20px;">
                            No detainees scheduled for court production on this date.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature-section">
            <div class="sig-box">
                <strong>Officer in Charge of Escort</strong><br>
                Uganda Prisons Service<br>
                Date & Signature: __________________
            </div>
            <div class="sig-box">
                <strong>Superintendent of Prisons</strong><br>
                Luzira Facility Station<br>
                Date & Stamp: ______________________
            </div>
            <div class="sig-box">
                <strong>Court Registry Receiving Clerk</strong><br>
                Judiciary of Uganda<br>
                Date & Stamp: ______________________
            </div>
        </div>

        <div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666; border-top: 1px dashed #ccc; padding-top: 8px;">
            Generated by IDJTS Luzira - Integrated Detainee Justice Tracking System | Certified against PMIS & ECCMIS Records
        </div>
    </div>

</body>
</html>
