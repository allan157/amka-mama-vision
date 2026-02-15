<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ID Card - {{ $member->membership_number }}</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .id-card {
            width: 85.6mm; /* Credit card width */
            height: 53.98mm; /* Credit card height */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            color: white;
            padding: 15px;
            box-sizing: border-box;
        }
        
        .id-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.05);
            transform: rotate(45deg);
        }
        
        .id-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .logo {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
        
        .logo span {
            color: #667eea;
            font-weight: bold;
            font-size: 20px;
        }
        
        .org-name {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.2;
        }
        
        .org-slogan {
            font-size: 8px;
            opacity: 0.9;
        }
        
        .member-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 2px solid white;
            object-fit: cover;
            float: right;
            margin-left: 10px;
        }
        
        .member-details {
            position: relative;
            z-index: 1;
            margin-top: 10px;
        }
        
        .member-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .membership-number {
            background: rgba(255,255,255,0.2);
            padding: 5px 10px;
            border-radius: 20px;
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 5px;
            font-size: 10px;
        }
        
        .detail-label {
            width: 70px;
            opacity: 0.9;
        }
        
        .detail-value {
            font-weight: 600;
        }
        
        .qr-code {
            position: absolute;
            bottom: 15px;
            right: 15px;
            width: 50px;
            height: 50px;
            background: white;
            padding: 5px;
            border-radius: 5px;
        }
        
        .validity {
            position: absolute;
            bottom: 15px;
            left: 15px;
            font-size: 8px;
            opacity: 0.8;
        }
        
        .signature {
            position: absolute;
            bottom: 15px;
            left: 15px;
            font-size: 10px;
            font-style: italic;
            color: rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>
    <div class="id-card">
        <div class="id-header">
            <div class="logo">
                <span>AMV</span>
            </div>
            <div class="org-name">
                {{ setting('organization_name', 'Amka Mama Vision') }}
                <div class="org-slogan">{{ setting('organization_slogan', 'Empowering Women') }}</div>
            </div>
        </div>
        
        @if($member->photo_path)
            <img src="{{ public_path('storage/' . $member->photo_path) }}" class="member-photo" alt="Member Photo">
        @else
            <div class="member-photo" style="background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
            </div>
        @endif
        
        <div class="member-details">
            <div class="member-name">{{ $member->first_name }} {{ $member->last_name }}</div>
            <div class="membership-number">{{ $member->membership_number }}</div>
            
            <div class="detail-row">
                <span class="detail-label">Member ID:</span>
                <span class="detail-value">{{ str_pad($member->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Phone:</span>
                <span class="detail-value">{{ $member->phone_number }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">County:</span>
                <span class="detail-value">{{ $member->county }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Type:</span>
                <span class="detail-value">{{ ucfirst($member->membership_type) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Joined:</span>
                <span class="detail-value">{{ $member->created_at->format('d/m/Y') }}</span>
            </div>
        </div>
        
        <div class="signature">
            @if(setting('organization_director_signature'))
                <img src="{{ public_path('storage/' . setting('organization_director_signature')) }}" height="20" alt="Signature">
            @else
                _________________
            @endif
            <div>Executive Director</div>
        </div>
        
        <div class="validity">
            Valid until: {{ now()->addYears(1)->format('d/m/Y') }}
        </div>
        
        <!-- QR Code placeholder - requires composer require simplesoftwareio/simple-qrcode -->
        <div class="qr-code">
            <div style="background: white; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 8px; text-align: center;">
                Scan to Verify
            </div>
        </div>
    </div>
</body>
</html>