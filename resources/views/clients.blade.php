<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/ui.png') }}">
    <title>AI Inquiries Dashboard</title>
    
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #2d3748;
            min-height: 100vh;
            padding: 20px;
        }
        
        /* Container and card styling */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Header styling */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }
        
        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .header h1::before {
            content: '🤖';
            font-size: 32px;
        }
        
        .header .meta {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .stats-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 16px 20px;
            text-align: center;
            min-width: 150px;
        }
        
        .stats-number {
            font-size: 28px;
            font-weight: 700;
            display: block;
            line-height: 1;
        }
        
        .stats-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Table styling */
        .table-container {
            padding: 24px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        thead {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
        }
        
        thead th {
            padding: 16px 12px;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            border-bottom: 2px solid #e2e8f0;
            position: relative;
            white-space: nowrap;
        }
        
        thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #667eea;
            transition: width 0.3s ease;
        }
        
        thead th:hover::after {
            width: 100%;
        }
        
        tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f1f5f9;
        }
        
        tbody tr:hover {
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }
        
        tbody td {
            padding: 16px 12px;
            vertical-align: top;
            border-bottom: 1px solid #f7fafc;
        }
        
        /* Status and chip styling */
        .chip {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }
        
        .chip-yes {
            background: #e6fffa;
            color: #234e52;
            border: 1px solid #81e6d9;
        }
        
        .chip-no {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
        
        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .status-new {
            background: #ebf8ff;
            color: #2c5282;
        }
        
        .status-pending {
            background: #fef5e7;
            color: #744210;
        }
        
        .status-completed {
            background: #f0fff4;
            color: #22543d;
        }
        
        /* Text formatting */
        .small {
            font-size: 13px;
            color: #718096;
        }
        
        pre {
            margin: 0;
            font-family: inherit;
            white-space: pre-wrap;
            word-break: break-word;
            max-width: 300px;
        }
        
        a.mail, a.tel {
            color: #4299e1;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        a.mail:hover, a.tel:hover {
            color: #3182ce;
            text-decoration: underline;
        }
        
        /* No data state */
        .no-data {
            padding: 60px 20px;
            text-align: center;
            background: #f8fafc;
            border-radius: 12px;
            margin: 20px;
        }
        
        .no-data-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        
        .no-data h3 {
            font-size: 18px;
            color: #4a5568;
            margin-bottom: 8px;
        }
        
        .no-data p {
            color: #718096;
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .table-container {
                padding: 16px;
            }
            
            table {
                font-size: 13px;
            }
            
            thead th, tbody td {
                padding: 12px 8px;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-card {
                width: 100%;
                margin-top: 10px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            body {
                padding: 10px;
            }
        }
        
        /* Column-specific styling */
        .col-id {
            width: 60px;
            font-weight: 600;
            color: #4a5568;
        }
        
        .col-needs-help {
            width: 100px;
        }
        
        .col-service {
            width: 120px;
        }
        
        .col-contact {
            width: 150px;
        }
        
        .col-message {
            max-width: 300px;
        }
        
        .col-ip {
            width: 120px;
        }
        
        .col-user-agent {
            width: 200px;
        }
        
        .col-status {
            width: 100px;
        }
        
        .col-created {
            width: 130px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div>
                    <h1>AI Inquiries Dashboard</h1>
                    <p class="meta">Monitor and manage all AI service inquiries in one place</p>
                </div>
                <div class="stats-card">
                    <span class="stats-number">{{ $inquiries->count() }}</span>
                    <span class="stats-label">Total Inquiries</span>
                </div>
            </div>
        </div>

        @if($inquiries->isEmpty())
            <div class="no-data">
                <div class="no-data-icon">📭</div>
                <h3>No inquiries found</h3>
                <p>There are no AI service inquiries in the system at the moment. New inquiries will appear here as they come in.</p>
            </div>
        @else
            <div class="table-container">
                <table role="table" aria-label="AI Inquiries table">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-needs-help">Needs Help</th>
                            <th class="col-service">Service</th>
                            <th class="col-contact">Contact Method</th>
                            <th class="col-contact">Contact Value</th>
                            <th class="col-message">User Note</th>
                            <th class="col-message">User Message</th>
                            <th class="col-ip">IP Address</th>
                            <th class="col-user-agent">User Agent</th>
                            <th class="col-status">Status</th>
                            <th class="col-created">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inquiries as $inquiry)
                        <tr>
                            <td class="col-id">{{ $inquiry->id }}</td>
                            <td class="col-needs-help">
                                @if($inquiry->needs_help)
                                    <span class="chip chip-yes">Yes</span>
                                @else
                                    <span class="chip chip-no">No</span>
                                @endif
                            </td>
                            <td class="col-service">{{ $inquiry->service ?? '-' }}</td>
                            <td class="small col-contact">{{ $inquiry->contact_method ?? '-' }}</td>
                            <td class="col-contact">
                                @if($inquiry->contact_method === 'email')
                                    <a class="mail" href="mailto:{{ e($inquiry->contact_value) }}">{{ $inquiry->contact_value }}</a>
                                @elseif($inquiry->contact_method === 'phone')
                                    <a class="tel" href="tel:{{ e($inquiry->contact_value) }}">{{ $inquiry->contact_value }}</a>
                                @else
                                    {{ $inquiry->contact_value ?? '-' }}
                                @endif
                            </td>
                            <td class="col-message"><pre>{{ \Illuminate\Support\Str::limit($inquiry->user_note ?? '-', 100) }}</pre></td>
                            <td class="col-message"><pre>{{ \Illuminate\Support\Str::limit($inquiry->user_message ?? '-', 100) }}</pre></td>
                            <td class="col-ip">{{ $inquiry->ip_address ?? '-' }}</td>
                            <td title="{{ e($inquiry->user_agent ?? '') }}" class="small col-user-agent">{{ \Illuminate\Support\Str::limit($inquiry->user_agent ?? '-', 60) }}</td>
                            <td class="col-status">
                                <span class="status status-{{ strtolower($inquiry->status) }}">{{ $inquiry->status }}</span>
                            </td>
                            <td class="small col-created">{{ $inquiry->created_at ? $inquiry->created_at->format('M j, Y H:i') : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>