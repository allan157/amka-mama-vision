<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demographics Report - {{ date('Y') }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #8b5cf6;
            padding-bottom: 20px;
        }
        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0ea5e9, #ec4899);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #8b5cf6;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 12px;
            color: #666;
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            border-left: 4px solid #8b5cf6;
        }
        .card-title {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .card-value {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .card-trend {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #8b5cf6;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .table th {
            background: #8b5cf6;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 10px;
        }
        .table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        .stat-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
            border-radius: 4px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 9px;
        }
        .watermark {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 40px;
            color: rgba(139, 92, 246, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">AMKA MAMA VISION</div>
    
    <div class="header">
        <div class="logo">AMV</div>
        <div class="title">Demographics Report</div>
        <div class="subtitle">Amka Mama Vision - Women Empowerment Organization</div>
        <div class="subtitle">Member Composition & Diversity Analysis</div>
        <div class="subtitle">Generated: {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card">
            <div class="card-title">Total Members</div>
            <div class="card-value">{{ number_format($summary['total_members']) }}</div>
            <div class="card-trend">{{ number_format($summary['active_members']) }} Active</div>
        </div>
        <div class="card">
            <div class="card-title">Counties</div>
            <div class="card-value">{{ number_format($data['county_distribution']->count()) }}</div>
            <div class="card-trend">Represented</div>
        </div>
        <div class="card">
            <div class="card-title">Average Age</div>
            <div class="card-value">{{ $summary['avg_age'] }}</div>
            <div class="card-trend">Years</div>
        </div>
        <div class="card">
            <div class="card-title">Membership Types</div>
            <div class="card-value">{{ $data['membership_type']->count() }}</div>
            <div class="card-trend">Categories</div>
        </div>
    </div>
    
    <!-- Geographic Distribution -->
    <div class="section-title">Geographic Distribution</div>
    
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Top 5 Counties</div>
            <table style="width: 100%; margin-top: 10px;">
                @foreach($data['county_distribution']->take(5) as $index => $county)
                <tr>
                    <td style="padding: 5px 0;">
                        <span style="display: inline-block; width: 20px; height: 20px; background: #8b5cf6; color: white; border-radius: 50%; text-align: center; line-height: 20px; font-size: 10px; margin-right: 8px;">
                            {{ $index + 1 }}
                        </span>
                        {{ $county->county ?: 'Not Specified' }}
                    </td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($county->total) }}</td>
                    <td style="text-align: right; color: #666; width: 60px;">
                        {{ round(($county->total / $summary['total_members']) * 100, 1) }}%
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="padding: 0 0 8px 0;">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ ($county->total / $data['county_distribution']->first()->total) * 100 }}%;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        <div class="stat-box">
            <div class="stat-label">County Coverage</div>
            <div style="text-align: center; margin-top: 20px;">
                <span style="font-size: 36px; font-weight: bold; color: #8b5cf6;">{{ number_format($data['county_distribution']->count()) }}</span>
                <span style="font-size: 14px; color: #666;"> / 47</span>
                <div style="margin-top: 10px; font-size: 12px; color: #666;">
                    {{ round(($data['county_distribution']->count() / 47) * 100, 1) }}% of Kenyan Counties
                </div>
                <div style="margin-top: 20px; text-align: left;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span>Most Members:</span>
                        <span style="font-weight: bold;">{{ $data['county_distribution']->first()->county ?: 'Not Specified' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Least Members:</span>
                        <span style="font-weight: bold;">{{ $data['county_distribution']->last()->county ?: 'Not Specified' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Age Distribution -->
    <div class="section-title">Age Distribution</div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Age Group</th>
                <th>Number of Members</th>
                <th>Percentage</th>
                <th>Distribution</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['age_distribution'] as $age)
            <tr>
                <td><strong>{{ $age['range'] }}</strong></td>
                <td>{{ number_format($age['count']) }}</td>
                <td>{{ $age['percentage'] }}%</td>
                <td style="width: 200px;">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $age['percentage'] }}%;"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background: #f1f5f9;">
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>{{ number_format($summary['total_members']) }}</strong></td>
                <td><strong>100%</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <!-- Marital Status & Family -->
    <div class="section-title">Marital Status & Family</div>
    
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Marital Status</div>
            <table style="width: 100%; margin-top: 10px;">
                @foreach($data['marital_status'] as $status)
                <tr>
                    <td style="padding: 5px 0;">
                        <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px;
                            @if($status->marital_status == 'married') background: #10b981;
                            @elseif($status->marital_status == 'single') background: #3b82f6;
                            @elseif($status->marital_status == 'divorced') background: #f59e0b;
                            @elseif($status->marital_status == 'widowed') background: #8b5cf6;
                            @else background: #6b7280;
                            @endif">
                        </span>
                        {{ ucfirst($status->marital_status) }}
                    </td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($status->total) }}</td>
                    <td style="text-align: right; color: #666;">{{ round(($status->total / $summary['total_members']) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </table>
        </div>
        <div class="stat-box">
            <div class="stat-label">Family Statistics</div>
            @php
                $totalChildren = \App\Models\Member::sum('number_of_children');
                $avgChildren = $summary['total_members'] > 0 ? round($totalChildren / $summary['total_members'], 1) : 0;
                $membersWithChildren = \App\Models\Member::where('number_of_children', '>', 0)->count();
            @endphp
            <div style="display: flex; justify-content: space-around; margin-top: 15px;">
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: bold; color: #8b5cf6;">{{ number_format($totalChildren) }}</div>
                    <div style="font-size: 10px; color: #666;">Total Children</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: bold; color: #8b5cf6;">{{ $avgChildren }}</div>
                    <div style="font-size: 10px; color: #666;">Avg per Member</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: bold; color: #8b5cf6;">{{ round(($membersWithChildren / $summary['total_members']) * 100, 1) }}%</div>
                    <div style="font-size: 10px; color: #666;">Have Children</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Education & Occupation -->
    <div class="section-title">Education & Occupation</div>
    
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Education Level</div>
            <table style="width: 100%; margin-top: 10px;">
                @foreach($data['education_level']->take(6) as $education)
                <tr>
                    <td style="padding: 5px 0;">{{ ucfirst(str_replace('_', ' ', $education->education_level)) }}</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($education->total) }}</td>
                    <td style="text-align: right; color: #666; width: 60px;">
                        {{ round(($education->total / $summary['total_members']) * 100, 1) }}%
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        <div class="stat-box">
            <div class="stat-label">Top Occupations</div>
            <table style="width: 100%; margin-top: 10px;">
                @foreach($data['occupation']->take(6) as $occupation)
                <tr>
                    <td style="padding: 5px 0;">{{ $occupation->occupation ?: 'Not Specified' }}</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($occupation->total) }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
    
    <!-- Membership Type & Disability -->
    <div class="section-title">Membership & Special Needs</div>
    
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Membership Type</div>
            <div style="display: flex; justify-content: space-around; margin-top: 20px;">
                @foreach($data['membership_type'] as $type)
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: bold; color: #8b5cf6;">{{ number_format($type->total) }}</div>
                    <div style="font-size: 10px; color: #666;">{{ ucfirst($type->membership_type) }}</div>
                    <div style="font-size: 9px; color: #999; margin-top: 5px;">
                        {{ round(($type->total / $summary['total_members']) * 100, 1) }}%
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Disability Status</div>
            <table style="width: 100%; margin-top: 10px;">
                @foreach($data['disability_status'] as $disability)
                <tr>
                    <td style="padding: 5px 0;">
                        <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px;
                            @if($disability->disability_status == 'none') background: #10b981;
                            @elseif($disability->disability_status == 'physical') background: #f59e0b;
                            @elseif($disability->disability_status == 'visual') background: #3b82f6;
                            @elseif($disability->disability_status == 'hearing') background: #8b5cf6;
                            @else background: #6b7280;
                            @endif">
                        </span>
                        {{ ucfirst($disability->disability_status) }}
                    </td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($disability->total) }}</td>
                    <td style="text-align: right; color: #666;">{{ round(($disability->total / $summary['total_members']) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
    
    <!-- Skills & Talents -->
    <div class="section-title">Community Skills & Talents</div>
    
    @php
        $allSkills = [];
        $members = \App\Models\Member::whereNotNull('special_skills')->get();
        foreach ($members as $member) {
            $skills = explode(',', $member->special_skills);
            foreach ($skills as $skill) {
                $skill = trim($skill);
                if (!empty($skill)) {
                    if (!isset($allSkills[$skill])) {
                        $allSkills[$skill] = 0;
                    }
                    $allSkills[$skill]++;
                }
            }
        }
        arsort($allSkills);
        $topSkills = array_slice($allSkills, 0, 10);
    @endphp
    
    <table class="table">
        <thead>
            <tr>
                <th>Skill / Talent</th>
                <th>Number of Members</th>
                <th>Percentage</th>
                <th>Distribution</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topSkills as $skill => $count)
            <tr>
                <td><strong>{{ $skill }}</strong></td>
                <td>{{ number_format($count) }}</td>
                <td>{{ round(($count / $summary['total_members']) * 100, 1) }}%</td>
                <td style="width: 200px;">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ ($count / max($topSkills)) * 100 }}%;"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Demographics Summary Table -->
    <div class="section-title">Demographics Summary</div>
    
    <table style="width: 100%; margin-bottom: 30px; border-collapse: collapse;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding-right: 15px;">
                <table style="width: 100%; border: 1px solid #e2e8f0; border-collapse: collapse;">
                    <tr style="background: #f8fafc;">
                        <th colspan="2" style="padding: 10px; text-align: left; border-bottom: 2px solid #8b5cf6;">Age Groups</th>
                    </tr>
                    @foreach($data['age_distribution'] as $age)
                    <tr>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0;">{{ $age['range'] }}</td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; text-align: right;">{{ $age['percentage'] }}%</td>
                    </tr>
                    @endforeach
                </table>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <table style="width: 100%; border: 1px solid #e2e8f0; border-collapse: collapse;">
                    <tr style="background: #f8fafc;">
                        <th colspan="2" style="padding: 10px; text-align: left; border-bottom: 2px solid #8b5cf6;">Marital Status</th>
                    </tr>
                    @foreach($data['marital_status'] as $status)
                    <tr>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0;">{{ ucfirst($status->marital_status) }}</td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; text-align: right;">{{ number_format($status->total) }}</td>
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 15px; padding-right: 15px;">
                <table style="width: 100%; border: 1px solid #e2e8f0; border-collapse: collapse;">
                    <tr style="background: #f8fafc;">
                        <th colspan="2" style="padding: 10px; text-align: left; border-bottom: 2px solid #8b5cf6;">Education Level</th>
                    </tr>
                    @foreach($data['education_level']->take(5) as $education)
                    <tr>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0;">{{ ucfirst(str_replace('_', ' ', $education->education_level)) }}</td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; text-align: right;">{{ number_format($education->total) }}</td>
                    </tr>
                    @endforeach
                </table>
            </td>
            <td style="padding-top: 15px;">
                <table style="width: 100%; border: 1px solid #e2e8f0; border-collapse: collapse;">
                    <tr style="background: #f8fafc;">
                        <th colspan="2" style="padding: 10px; text-align: left; border-bottom: 2px solid #8b5cf6;">Top Counties</th>
                    </tr>
                    @foreach($data['county_distribution']->take(5) as $county)
                    <tr>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0;">{{ $county->county ?: 'Not Specified' }}</td>
                        <td style="padding: 8px 10px; border-bottom: 1px solid #e2e8f0; text-align: right;">{{ number_format($county->total) }}</td>
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
    
    <div style="margin-top: 30px;">
        <p style="font-size: 10px; color: #666;">
            <strong>Report Generated By:</strong> {{ auth()->user()->name ?? 'Admin' }} | 
            <strong>Date:</strong> {{ now()->format('d F Y') }} | 
            <strong>Time:</strong> {{ now()->format('h:i A') }}
        </p>
    </div>
    
    <div class="footer">
        <p>Amka Mama Vision - Empowering Women Through Unity</p>
        <p>This demographics report provides insights into member composition for strategic planning.</p>
        <p>For inquiries, contact: research@amkamama.org | Tel: 07XX-XXX-XXX</p>
    </div>
</body>
</html>
@endsection