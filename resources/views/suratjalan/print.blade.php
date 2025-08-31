<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Jalan - {{ $suratJalan->nama_event }}</title>
    <style>
        @media print {
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 20px;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 18px;
            font-weight: normal;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-row {
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin: 60px 0 5px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1000;
        }
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1000;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <a href="{{ route('suratjalan.index') }}" class="back-button no-print">Kembali</a>
    <button onclick="window.print()" class="print-button no-print">Cetak</button>

    <div class="container">
        <div class="header">
            <h1>SURAT JALAN</h1>
            <h2>No: SJ-{{ str_pad($suratJalan->id, 4, '0', STR_PAD_LEFT) }}</h2>
        </div>

        <div class="info-section">
            <h3>INFORMASI EVENT</h3>
            <table>
                <tr>
                    <th width="30%">Nama Event</th>
                    <td>{{ $suratJalan->nama_event }}</td>
                </tr>
                <tr>
                    <th>Tanggal Event</th>
                    <td>{{ $suratJalan->tanggal_event->format('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Lokasi</th>
                    <td>{{ $suratJalan->lokasi_event }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $suratJalan->deskripsi_event ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="info-section">
            <h3>INFORMASI CREW</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Crew</th>
                    </tr>
                </thead>
                <tbody>
                    @if(is_array($suratJalan->crew_berangkat))
                        @foreach($suratJalan->crew_berangkat as $index => $crew)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $crew }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td>1</td>
                            <td>{{ $suratJalan->crew_berangkat }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="info-section">
            <h3>DAFTAR BARANG YANG DIBAWA</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suratJalan->barangs as $index => $barang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->pivot->jumlah }}</td>
                        <td>{{ $barang->pivot->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total</th>
                        <th>{{ $suratJalan->total_barang }} item</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="signature-section">
            <div class="signature-row">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <p>Yang Menyerahkan</p>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <p>Yang Menerima</p>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
