<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Patient ID Card - {{ $patient->fullname }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px 0; background: white; }
        .container { width: 100%; text-align: center; }

        .id-card {
            width: 90mm;
            border: 1px solid #016634;
            display: inline-block;
            vertical-align: top;
            overflow: hidden;
            margin: 5mm;
        }

        .card-header-bar {
            background: #016634;
            color: white;
            padding: 4mm 5mm;
            text-align: center;
        }
        .card-header-bar img { height: 12mm; vertical-align: middle; margin-right: 3mm; }
        .card-header-bar .title { font-size: 10pt; font-weight: bold; display: inline-block; vertical-align: middle; }
        .card-header-bar .subtitle { font-size: 7pt; display: block; margin-top: 1mm; opacity: 0.85; }

        .card-body { padding: 4mm 5mm; }

        .photo-section { text-align: center; margin-bottom: 3mm; }
        .photo-section img {
            width: 25mm;
            height: 25mm;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #016634;
        }
        .photo-placeholder {
            width: 25mm;
            height: 25mm;
            border-radius: 50%;
            border: 2px solid #016634;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e8f5e9;
            font-size: 20pt;
            color: #016634;
        }

        .patient-name {
            font-size: 11pt;
            font-weight: bold;
            color: #016634;
            margin: 2mm 0;
            text-align: center;
        }
        .file-number {
            font-size: 9pt;
            background: #e8f5e9;
            color: #016634;
            padding: 1.5mm 4mm;
            border-radius: 3mm;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 3mm;
        }

        .info-table {
            width: 100%;
            font-size: 7.5pt;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 1.5mm 2mm;
            border-bottom: 0.5px solid #e0e0e0;
        }
        .info-table .label {
            color: #666;
            font-weight: bold;
            width: 30%;
            text-align: left;
        }
        .info-table .value {
            color: #111;
            text-align: left;
        }

        .qr-section {
            text-align: center;
            margin-top: 3mm;
            padding-top: 3mm;
            border-top: 1px dashed #ccc;
        }
        .qr-section img { width: 20mm; height: 20mm; }

        .card-footer-bar {
            background: #016634;
            color: white;
            padding: 2mm 5mm;
            font-size: 6pt;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Front Card -->
        <div class="id-card">
            <div class="card-header-bar">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo">
                @endif
                <span class="title">{{ setting('system_name', 'Eliyita') }}</span>
                <span class="subtitle">Patient Identification Card</span>
            </div>
            <div class="card-body">
                <div class="photo-section">
                    @if($patientPhotoBase64)
                        <img src="{{ $patientPhotoBase64 }}" alt="Photo">
                    @else
                        <div class="photo-placeholder">?</div>
                    @endif
                </div>
                <div class="patient-name">{{ $patient->fullname }}</div>
                <div style="text-align:center"><span class="file-number">{{ $patient->file_number }}</span></div>

                <table class="info-table">
                    <tr>
                        <td class="label">Gender</td>
                        <td class="value">{{ $patient->gender }}</td>
                    </tr>
                    <tr>
                        <td class="label">DOB</td>
                        <td class="value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Phone</td>
                        <td class="value">{{ $patient->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">NIN</td>
                        <td class="value">{{ $patient->nin ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Blood</td>
                        <td class="value">{{ $patient->blood_group ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Facility</td>
                        <td class="value">{{ $patient->facility->name ?? 'N/A' }}</td>
                    </tr>
                </table>

                <div class="qr-section">
                    @if($qrCodeBase64)
                        <img src="{{ $qrCodeBase64 }}" alt="QR Code">
                    @endif
                </div>
            </div>
            <div class="card-footer-bar">
                Registered: {{ $patient->created_at->format('d/m/Y') }} &bull; Valid for healthcare services
            </div>
        </div>
    </div>
</body>
</html>
