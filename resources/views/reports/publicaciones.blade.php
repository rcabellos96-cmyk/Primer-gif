<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Production Report - Studio Film</title>
    <style>
        @page {
            margin: 0cm;
        }
        body {
            font-family: 'Helvetica-Bold', 'Helvetica', 'Arial', sans-serif;
            background-color: #080808;
            color: #FFFFFF;
            margin: 0;
            padding: 0;
        }
        
        /* Slate Header Styling */
        .slate-header {
            background-color: #111;
            padding: 0;
            border-bottom: 5px solid #CC0000;
        }
        
        /* The "Clapper" Stripes */
        .clapper-stripes {
            height: 40px;
            background: #1a1a1a;
            background-image: linear-gradient(
                45deg, 
                #000 25%, 
                transparent 25%, 
                transparent 50%, 
                #000 50%, 
                #000 75%, 
                transparent 75%, 
                transparent
            );
            background-size: 80px 80px;
        }

        .slate-info {
            padding: 30px 50px;
            display: table;
            width: 100%;
        }

        .logo-box {
            display: table-cell;
            vertical-align: middle;
            width: 50%;
        }

        .logo-text {
            font-size: 35px;
            text-transform: uppercase;
            letter-spacing: -1px;
            color: #fff;
        }

        .logo-text span {
            color: #CC0000;
        }

        .meta-box {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 50%;
        }

        .meta-title {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #CC0000;
            margin-bottom: 5px;
        }

        .meta-value {
            font-size: 18px;
            text-transform: uppercase;
        }

        /* Content Area */
        .content {
            padding: 40px 50px;
        }

        .section-header {
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: table;
            width: 100%;
        }

        .section-title {
            display: table-cell;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #888;
        }

        /* Stylized Data Grid */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            color: #CC0000;
            padding: 10px 0;
            border-bottom: 1px solid #CC0000;
        }

        .data-table td {
            padding: 20px 0;
            border-bottom: 1px solid #1a1a1a;
            vertical-align: top;
        }

        .pub-title {
            font-size: 16px;
            color: #fff;
            margin-bottom: 5px;
        }

        .pub-meta {
            font-size: 10px;
            color: #555;
            text-transform: uppercase;
        }

        .type-tag {
            display: inline-block;
            padding: 5px 12px;
            background: #CC0000;
            color: #fff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 2px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }

        /* Footer / Slate Bottom */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #111;
            padding: 20px 50px;
            border-top: 2px solid #333;
        }

        .footer-table {
            width: 100%;
            display: table;
        }

        .footer-cell {
            display: table-cell;
            width: 33.33%;
            font-size: 8px;
            text-transform: uppercase;
            color: #444;
        }
    </style>
</head>
<body>
    <div class="slate-header">
        <div class="clapper-stripes"></div>
        <div class="slate-info">
            <div class="logo-box">
                <div class="logo-text">STUDIO <span>FILM</span></div>
            </div>
            <div class="meta-box">
                <div class="meta-title">Production Report</div>
                <div class="meta-value">Content Manifest</div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="section-header">
            <div class="section-title">Sequence: All Files</div>
            <div style="display: table-cell; text-align: right; color: #555; font-size: 10px;">
                DATE: {{ now()->format('Y-m-d') }} | LOG: #{{ date('His') }}
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th width="50%">Description / File Info</th>
                    <th width="15%">Format</th>
                    <th width="20%">Creation Date</th>
                    <th width="15%">Admin Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($publicaciones as $pub)
                <tr>
                    <td>
                        <div class="pub-title">{{ $pub->titulo }}</div>
                        <div class="pub-meta">ID: SF-{{ str_pad($pub->id, 6, '0', STR_PAD_LEFT) }} | REF: {{ Str::limit($pub->slug, 20) }}</div>
                    </td>
                    <td>
                        <div class="type-tag">{{ $pub->tipo }}</div>
                    </td>
                    <td style="font-size: 11px; color: #888;">
                        {{ ($pub->publicado_en ?? $pub->created_at)->format('d.M.Y') }}
                    </td>
                    <td style="font-size: 10px;">
                        <span style="color: {{ $pub->estado ? '#2ecc71' : '#e74c3c' }}">
                            {{ $pub->estado ? '● APPROVED' : '● PENDING' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 50px; color: #333; font-style: italic;">
                        NO MEDIA DETECTED IN CURRENT REEL
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <div class="footer-table">
            <div class="footer-cell">
                PRODUCER: {{ auth()->user()->name }}
            </div>
            <div class="footer-cell" style="text-align: center;">
                STUDIO FILM DIGITAL ASSETS
            </div>
            <div class="footer-cell" style="text-align: right;">
                ROLL: {{ now()->format('Y/m') }} | PAGE: 01
            </div>
        </div>
    </div>
</body>
</html>
