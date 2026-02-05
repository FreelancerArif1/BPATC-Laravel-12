<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repporteur Report Upload</title>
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
            <p>Dear {{ $data['committee']['name'] }},</p>
            <p>{{ $data['message'] }}</p>
            <p class="p-0"><strong>Proposal Title:</strong> {{ $data['participant']['topic_name'] }}</p>
            <p class="p-0"><strong>Submission Date:</strong> {{ $data['participant']['created_at']->format('d M, Y') }}</p>
            <p class=""><strong>Proposed Budget:</strong> {{ $data['proposed_budget'] }} TK</p>

            <p>You can access the Repporteur report & {{ $data['type'] }} file by clicking the buttons below:</p>
            <div class="text-center">
                @if($data['type'] == 'Application')
                    <a target="_blank" href="{{ asset($data['participant']['revised_proposal']) }}" class="btn btn-info">Proposal</a>
                    <a target="_blank" href="{{ asset($data['participant']['cv_of_researcher']) }}" class="btn btn-primary">CV of Researcher</a>
                    <a target="_blank" href="{{ asset($data['participant']['rapporteur_report']) }}" class="btn btn-secondary">Repporteur report</a>
                @else
                    <a target="_blank" href="{{ asset($data['participant']['report_file']) }}" class="btn btn-info">Report</a>
                    <a target="_blank" href="{{ asset($data['participant']['final_report_file']) }}" class="btn btn-secondary">Repporteur report</a>
                @endif
            </div>
            @if($data['committee']['is_admin'] == 1)
                <p>Based on your observation, if you want to recommend or not, click the buttons below:</p>
                <div class="text-center">
                    <a target="_blank" href="{{ route('front.proposal.recommend', ['id' => $data['participant']['id'], 'committee' => $data['committee']['id'] ]) }}" class="btn btn-success">I Recommend This</a>
                    <a target="_blank" href="{{ route('front.proposal.notrecommend', ['id' => $data['participant']['id'], 'committee' => $data['committee']['id']]) }}" class="btn btn-danger">I Do Not Recommend This</a>
                </div>
            @endif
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
