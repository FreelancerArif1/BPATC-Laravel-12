<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Researcher Proposal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding: 10px;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
        }
        .content p {
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}" 
                 alt="HMS" style="height: 100px;" class="img-fluid">
            <p class="p-0 m-0">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</p>
            <p class="p-0 m-0">সাভার, ঢাকা - ১৩৪৩</p>
            <p class="p-0 m-0"><a href="http://www.bpatc.gov.bd">www.bpatc.gov.bd</a></p>
        </div>
        <div class="content">
            <p>Dear {{ $data['participant_user']['name'] }},</p>
            <p>{{ $data['message'] }}</p>
            <p><strong>Proposal Title:</strong> {{ $data['participant']['topic_name'] }}</p>
            <p><strong>Submission Date:</strong> {{ $data['participant']['created_at'] }}</p>
            <p><strong>Budget:</strong> {{ $data['participant']['budget'] }} TK</p>
            @if($data['teams'])
                <p><b>Teams:</b></p>
                <div>
                    <table>
                        <thead>
                            <tr>
                                <th>Sn.</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Phone</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['teams'] as $team)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $team['name'] ?? '' }}</td>
                                    <td>{{ $team['designation'] ?? '' }}</td>
                                    <td>{{ $team['phone'] ?? '' }}</td>
                                    <td>{{ $team['email'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <p>You can access all file by clicking the buttons below:</p>
            <div class="text-center">
                @if($data['type'] == 'Application')
                    <a target="_blank" href="{{ asset($data['participant']['proposal_file']) }}" class="btn btn-info">Proposal</a>
                    <a target="_blank" href="{{ asset($data['participant']['revised_proposal']) }}" class="btn btn-warning">Revised Proposal</a>
                    <a target="_blank" href="{{ asset($data['participant']['cv_of_researcher']) }}" class="btn btn-primary">CV of Researcher</a>
                    <a target="_blank" href="{{ asset($data['participant']['research_team']) }}" class="btn btn-success">Research Team</a>
                    <a target="_blank" href="{{ asset($data['participant']['rapporteur_report']) }}" class="btn btn-secondary">Repporteur report</a>
                @endif
            </div>
            <p>Thank you for your valuable time and contribution.</p>
            <p>Best regards,<br>The Evaluation Team</p>
        </div>
        <div class="footer">
            <p>This is an automated email, please do not reply directly to this message.</p>
            <p>{{ Helper::getSettings('application_phone') }} || {{ Helper::getSettings('application_email') }} || {{ Helper::getSettings('application_address') }}</p>
        </div>
    </div>
</body>
</html>
