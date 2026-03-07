<div style="width:90mm;border:1px solid #016634;display:inline-block;overflow:hidden;margin:5mm auto;font-family:Arial,sans-serif">
    <div style="background:#016634;color:white;padding:4mm 5mm;text-align:center">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" style="height:12mm;vertical-align:middle;margin-right:3mm" alt="">
        @endif
        <span style="font-size:10pt;font-weight:bold;vertical-align:middle">{{ setting('system_name', 'Eliyita') }}</span>
        <div style="font-size:7pt;margin-top:1mm;opacity:.85">Patient Identification Card</div>
    </div>
    <div style="padding:4mm 5mm">
        <div style="text-align:center;margin-bottom:3mm">
            @if($patientPhotoBase64)
                <img src="{{ $patientPhotoBase64 }}" style="width:25mm;height:25mm;border-radius:50%;object-fit:cover;border:2px solid #016634" alt="">
            @else
                <div style="width:25mm;height:25mm;border-radius:50%;border:2px solid #016634;display:inline-flex;align-items:center;justify-content:center;background:#e8f5e9;font-size:20pt;color:#016634">?</div>
            @endif
        </div>
        <div style="font-size:11pt;font-weight:bold;color:#016634;text-align:center;margin:2mm 0">{{ $patient->fullname }}</div>
        <div style="text-align:center"><span style="font-size:9pt;background:#e8f5e9;color:#016634;padding:1.5mm 4mm;border-radius:3mm;font-weight:bold">{{ $patient->file_number }}</span></div>
        <table style="width:100%;font-size:7.5pt;border-collapse:collapse;margin-top:3mm">
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold;width:30%;border-bottom:.5px solid #e0e0e0">Gender</td><td style="padding:1.5mm 2mm;border-bottom:.5px solid #e0e0e0">{{ $patient->gender }}</td></tr>
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold;border-bottom:.5px solid #e0e0e0">DOB</td><td style="padding:1.5mm 2mm;border-bottom:.5px solid #e0e0e0">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'N/A' }}</td></tr>
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold;border-bottom:.5px solid #e0e0e0">Phone</td><td style="padding:1.5mm 2mm;border-bottom:.5px solid #e0e0e0">{{ $patient->phone ?? 'N/A' }}</td></tr>
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold;border-bottom:.5px solid #e0e0e0">NIN</td><td style="padding:1.5mm 2mm;border-bottom:.5px solid #e0e0e0">{{ $patient->nin ?? 'N/A' }}</td></tr>
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold;border-bottom:.5px solid #e0e0e0">Blood</td><td style="padding:1.5mm 2mm;border-bottom:.5px solid #e0e0e0">{{ $patient->blood_group ?? 'N/A' }}</td></tr>
            <tr><td style="padding:1.5mm 2mm;color:#666;font-weight:bold">Facility</td><td style="padding:1.5mm 2mm">{{ $patient->facility->name ?? 'N/A' }}</td></tr>
        </table>
        <div style="text-align:center;margin-top:3mm;padding-top:3mm;border-top:1px dashed #ccc">
            @if($qrCodeBase64)
                <img src="{{ $qrCodeBase64 }}" style="width:20mm;height:20mm" alt="QR">
            @endif
        </div>
    </div>
    <div style="background:#016634;color:white;padding:2mm 5mm;font-size:6pt;text-align:center">
        Registered: {{ $patient->created_at->format('d/m/Y') }} &bull; Valid for healthcare services
    </div>
</div>
