<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities Report - {{ $year }}</title>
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
            border-bottom: 2px solid #ec4899;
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
            color: #ec4899;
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
            border-left: 4px solid #ec4899;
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
            color: #ec4899;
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
            background: #ec4899;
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
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-warning {
            background: #fed7aa;
            color: #92400e;
        }
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ec4899, #f472b6);
            border-radius: 4px;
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
            color: rgba(236, 72, 153, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">AMKA MAMA VISION</div>
    
    <div class="header">
        <div class="logo">AMV</div>
        <div class="title">Activities & Events Report</div>
        <div class="subtitle">Amka Mama Vision - Women Empowerment Organization</div>
        <div class="subtitle">Period: {{ $period == 'monthly' ? 'Monthly' : 'Quarterly' }} - {{ $year }}</div>
        <div class="subtitle">Generated: {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card">
            <div class="card-title">Total Activities</div>
            <div class="card-value">{{ number_format($summary['total_activities']) }}</div>
            <div class="card-trend">{{ $year }} Activities</div>
        </div>
        <div class="card">
            <div class="card-title">Upcoming Events</div>
            <div class="card-value">{{ number_format($summary['upcoming_activities']) }}</div>
            <div class="card-trend">Scheduled</div>
        </div>
        <div class="card">
            <div class="card-title">Past Events</div>
            <div class="card-value">{{ number_format($summary['past_activities']) }}</div>
            <div class="card-trend">Completed</div>
        </div>
        <div class="card">
            <div class="card-title">Avg. Attendance</div>
            <div class="card-value">{{ number_format($summary['average_participation'], 1) }}</div>
            <div class="card-trend">Per event</div>
        </div>
    </div>
    
    <!-- Activity Distribution -->
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Activities by Type</div>
            @php
                $activityTypes = \App\Models\Activity::select('activity_type', DB::raw('count(*) as total'))
                    ->whereYear('date', $year)
                    ->groupBy('activity_type')
                    ->orderBy('total', 'desc')
                    ->get();
                $maxTypeCount = $activityTypes->max('total') ?: 1;
            @endphp
            <table style="width: 100%; margin-top: 10px;">
                @foreach($activityTypes as $type)
                <tr>
                    <td style="padding: 8px 0;">
                        <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px;
                            @if($type->activity_type == 'meeting') background: #3b82f6;
                            @elseif($type->activity_type == 'training') background: #10b981;
                            @elseif($type->activity_type == 'event') background: #8b5cf6;
                            @elseif($type->activity_type == 'workshop') background: #f59e0b;
                            @else background: #6b7280;
                            @endif">
                        </span>
                        {{ ucfirst($type->activity_type) }}
                    </td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($type->total) }}</td>
                    <td style="text-align: right; color: #666; width: 80px;">{{ round(($type->total / $summary['total_activities']) * 100, 1) }}%</td>
                </tr>
                <tr>
                    <td colspan="3" style="padding: 0 0 8px 0;">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ ($type->total / $maxTypeCount) * 100 }}%;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        
        <div class="stat-box">
            <div class="stat-label">Participation Overview</div>
            @php
                $totalParticipations = 0;
                $activities = \App\Models\Activity::whereYear('date', $year)->get();
                foreach ($activities as $activity) {
                    $participants = json_decode($activity->participants ?? '[]', true);
                    $totalParticipations += count($participants);
                }
                $avgPerEvent = $activities->count() > 0 ? round($totalParticipations / $activities->count(), 1) : 0;
                $uniqueParticipants = \App\Models\Member::whereHas('activities', function($q) use ($year) {
                    $q->whereYear('date', $year);
                })->count();
            @endphp
            <div style="display: flex; justify-content: space-around; margin-top: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #ec4899;">{{ number_format($totalParticipations) }}</div>
                    <div style="font-size: 10px; color: #666; margin-top: 5px;">Total Attendances</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #ec4899;">{{ number_format($uniqueParticipants) }}</div>
                    <div style="font-size: 10px; color: #666; margin-top: 5px;">Unique Members</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #ec4899;">{{ $avgPerEvent }}</div>
                    <div style="font-size: 10px; color: #666; margin-top: 5px;">Avg per Event</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Activity Trend -->
    <div class="section-title">Activity Trend - {{ $year }}</div>
    
    <table class="table">
        <thead>
            <tr>
                <th>{{ $period == 'monthly' ? 'Month' : 'Quarter' }}</th>
                <th>Number of Activities</th>
                <th>Total Attendances</th>
                <th>Average Attendance</th>
                <th>Trend</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['labels'] as $index => $label)
            @php
                if ($period == 'monthly') {
                    $monthNum = $index + 1;
                    $activitiesCount = \App\Models\Activity::whereYear('date', $year)
                        ->whereMonth('date', $monthNum)
                        ->count();
                    $attendances = 0;
                    $monthActivities = \App\Models\Activity::whereYear('date', $year)
                        ->whereMonth('date', $monthNum)
                        ->get();
                    foreach ($monthActivities as $activity) {
                        $participants = json_decode($activity->participants ?? '[]', true);
                        $attendances += count($participants);
                    }
                    $avgAttendance = $activitiesCount > 0 ? round($attendances / $activitiesCount, 1) : 0;
                } else {
                    $quarterNum = $index + 1;
                    $startMonth = ($quarterNum - 1) * 3 + 1;
                    $endMonth = $startMonth + 2;
                    $activitiesCount = \App\Models\Activity::whereYear('date', $year)
                        ->whereMonth('date', '>=', $startMonth)
                        ->whereMonth('date', '<=', $endMonth)
                        ->count();
                    $attendances = 0;
                    $quarterActivities = \App\Models\Activity::whereYear('date', $year)
                        ->whereMonth('date', '>=', $startMonth)
                        ->whereMonth('date', '<=', $endMonth)
                        ->get();
                    foreach ($quarterActivities as $activity) {
                        $participants = json_decode($activity->participants ?? '[]', true);
                        $attendances += count($participants);
                    }
                    $avgAttendance = $activitiesCount > 0 ? round($attendances / $activitiesCount, 1) : 0;
                }
            @endphp
            <tr>
                <td><strong>{{ $label }}</strong></td>
                <td>{{ number_format($activitiesCount) }}</td>
                <td>{{ number_format($attendances) }}</td>
                <td>{{ $avgAttendance }}</td>
                <td style="width: 150px;">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $data['values'][$index] > 0 ? ($activitiesCount / max($data['values'])) * 100 : 0 }}%;"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background: #f1f5f9;">
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>{{ number_format($data['total']) }}</strong></td>
                <td><strong>{{ number_format($totalParticipations) }}</strong></td>
                <td><strong>{{ $summary['average_participation'] }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <!-- Most Attended Events -->
    <div class="section-title">Most Attended Events</div>
    
    @php
        $topEvents = \App\Models\Activity::whereYear('date', $year)
            ->orderByRaw('JSON_LENGTH(participants) DESC')
            ->take(10)
            ->get();
    @endphp
    
    <table class="table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Event Title</th>
                <th>Type</th>
                <th>Date</th>
                <th>Venue</th>
                <th style="text-align: center;">Attendees</th>
                <th>Attendance Rate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topEvents as $index => $event)
            @php
                $participantCount = count(json_decode($event->participants ?? '[]', true));
                $capacity = $event->max_participants ?: 100;
                $attendanceRate = round(($participantCount / $capacity) * 100, 1);
            @endphp
            <tr>
                <td><strong>{{ $index + 1 }}</strong></td>
                <td>{{ $event->title }}</td>
                <td>{{ ucfirst($event->activity_type) }}</td>
                <td>{{ $event->date->format('d/m/Y') }}</td>
                <td>{{ $event->venue }}</td>
                <td style="text-align: center; font-weight: bold;">{{ number_format($participantCount) }}</td>
                <td>
                    <span class="badge {{ $attendanceRate >= 80 ? 'badge-success' : ($attendanceRate >= 50 ? 'badge-warning' : 'badge-info') }}">
                        {{ $attendanceRate }}%
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Top Participating Members -->
    <div class="section-title">Top Participating Members</div>
    
    @php
        $members = \App\Models\Member::where('status', 'active')->get();
        $participationData = [];
        foreach ($members as $member) {
            $activities = \App\Models\Activity::whereYear('date', $year)
                ->where(function($q) use ($member) {
                    $q->whereJsonContains('participants', (string) $member->id)
                      ->orWhereJsonContains('participants', $member->id);
                })->count();
            if ($activities > 0) {
                $participationData[] = [
                    'member' => $member,
                    'count' => $activities,
                    'rate' => $data['total'] > 0 ? round(($activities / $data['total']) * 100, 1) : 0
                ];
            }
        }
        usort($participationData, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });
        $topParticipants = array_slice($participationData, 0, 15);
    @endphp
    
    <table class="table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Member Name</th>
                <th>Membership No</th>
                <th>Phone</th>
                <th style="text-align: center;">Events Attended</th>
                <th>Participation Rate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topParticipants as $index => $data)
            <tr>
                <td><strong>{{ $index + 1 }}</strong></td>
                <td>{{ $data['member']->first_name ?? '' }} {{ $data['member']->last_name ?? '' }}</td>
                <td>{{ $data['member']->membership_number ?? 'N/A' }}</td>
                <td>{{ $data['member']->phone_number ?? 'N/A' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ number_format($data['count']) }}</td>
                <td>
                    <div style="display: flex; align-items: center;">
                        <span style="width: 60px; font-weight: bold;">{{ $data['rate'] }}%</span>
                        <div style="width: 80px; margin-left: 10px;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $data['rate'] }}%;"></div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Upcoming Events -->
    <div class="section-title">Upcoming Events</div>
    
    @php
        $upcomingEvents = \App\Models\Activity::where('date', '>=', now())
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(10)
            ->get();
    @endphp
    
    @if($upcomingEvents->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Event Title</th>
                <th>Type</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
                <th style="text-align: center;">Registered</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($upcomingEvents as $event)
            @php
                $participantCount = count(json_decode($event->participants ?? '[]', true));
                $daysUntil = now()->diffInDays($event->date, false);
            @endphp
            <tr>
                <td><strong>{{ $event->title }}</strong></td>
                <td>{{ ucfirst($event->activity_type) }}</td>
                <td>{{ $event->date->format('d/m/Y') }}</td>
                <td>{{ $event->start_time->format('h:i A') }}</td>
                <td>{{ $event->venue }}</td>
                <td style="text-align: center;">{{ number_format($participantCount) }} / {{ $event->max_participants ?? '∞' }}</td>
                <td>
                    @if($daysUntil <= 7)
                        <span class="badge badge-warning">Coming Soon</span>
                    @else
                        <span class="badge badge-info">Scheduled</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center; padding: 20px; background: #f8fafc; border-radius: 8px;">No upcoming events scheduled.</p>
    @endif
    
    <!-- Activity Insights -->
    <div class="section-title">Activity Insights</div>
    
    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
        <div style="width: 48%; background: #f8fafc; border-radius: 8px; padding: 15px;">
            <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 15px; color: #ec4899;">Attendance Patterns</h4>
            @php
                $weekdayCounts = [];
                $activities = \App\Models\Activity::whereYear('date', $year)->get();
                foreach ($activities as $activity) {
                    $weekday = $activity->date->format('l');
                    if (!isset($weekdayCounts[$weekday])) {
                        $weekdayCounts[$weekday] = 0;
                    }
                    $weekdayCounts[$weekday]++;
                }
                arsort($weekdayCounts);
                $topWeekday = key($weekdayCounts);
            @endphp
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 5px 0;">Most Popular Day</td>
                    <td style="text-align: right; font-weight: bold;">{{ $topWeekday }}</td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Peak Month</td>
                    <td style="text-align: right; font-weight: bold;">
                        @php
                            $monthlyCounts = [];
                            foreach ($activities as $activity) {
                                $month = $activity->date->format('F');
                                if (!isset($monthlyCounts[$month])) {
                                    $monthlyCounts[$month] = 0;
                                }
                                $monthlyCounts[$month]++;
                            }
                            arsort($monthlyCounts);
                            echo key($monthlyCounts);
                        @endphp
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Most Active Quarter</td>
                    <td style="text-align: right; font-weight: bold;">
                        @php
                            $quarterCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
                            foreach ($activities as $activity) {
                                $month = $activity->date->month;
                                $quarter = ceil($month / 3);
                                $quarterCounts[$quarter]++;
                            }
                            arsort($quarterCounts);
                            echo 'Q' . key($quarterCounts);
                        @endphp
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Average Event Duration</td>
                    <td style="text-align: right; font-weight: bold;">
                        @php
                            $totalDuration = 0;
                            foreach ($activities as $activity) {
                                $start = \Carbon\Carbon::parse($activity->start_time);
                                $end = \Carbon\Carbon::parse($activity->end_time);
                                $totalDuration += $start->diffInHours($end);
                            }
                            $avgDuration = $activities->count() > 0 ? round($totalDuration / $activities->count(), 1) : 0;
                            echo $avgDuration . ' hours';
                        @endphp
                    </td>
                </tr>
            </table>
        </div>
        
        <div style="width: 48%; background: #f8fafc; border-radius: 8px; padding: 15px;">
            <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 15px; color: #ec4899;">Engagement Metrics</h4>
            @php
                $totalMembers = \App\Models\Member::where('status', 'active')->count();
                $membersParticipated = count($participationData);
                $engagementRate = $totalMembers > 0 ? round(($membersParticipated / $totalMembers) * 100, 1) : 0;
            @endphp
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 5px 0;">Member Engagement Rate</td>
                    <td style="text-align: right;">
                        <span style="font-weight: bold; color: #ec4899;">{{ $engagementRate }}%</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Active Participants</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($membersParticipated) }}</td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Non-participants</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($totalMembers - $membersParticipated) }}</td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Events per Participant</td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ $membersParticipated > 0 ? round($totalParticipations / $membersParticipated, 1) : 0 }}
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 15px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span style="font-size: 10px;">Overall Engagement</span>
                    <span style="font-size: 10px; font-weight: bold;">{{ $engagementRate }}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $engagementRate }}%;"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 30px;">
        <p style="font-size: 10px; color: #666;">
            <strong>Report Generated By:</strong> {{ auth()->user()->name ?? 'Admin' }} | 
            <strong>Date:</strong> {{ now()->format('d F Y') }} | 
            <strong>Time:</strong> {{ now()->format('h:i A') }}
        </p>
    </div>
    
    <div class="footer">
        <p>Amka Mama Vision - Empowering Women Through Unity</p>
        <p>This activities report tracks event participation and member engagement.</p>
        <p>For inquiries, contact: events@amkamama.org | Tel: 07XX-XXX-XXX</p>
    </div>
</body>
</html>
@endsection