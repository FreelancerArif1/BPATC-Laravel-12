<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal & Budget Approved</title>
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

            <p> hope this message finds you well.</p>

            <p>We are pleased to inform you that your proposal topic {{ $data['participant']['topic_name'] }} has been reviewed, and the budget you submitted has been officially approved. Congratulations on this achievement!
            Our committee has thoroughly assessed your proposal, and we are confident in the potential impact of your project. Please find the approved budget details attached/included below for your reference:</p>

            <b>Total Approved Budget: {{ $data['participant']['budget'] }} TK</b><br>
            <p>Should you have any questions regarding the approval or require further clarification, please feel free to reach out to us.We look forward to seeing your project come to fruition and will continue to support you throughout the implementation process.</p>

            <p>Thank you for your commitment and contribution.</p>
            <p>Best regards,<br>The Evaluation Team</p>
        </div>
        <div class="footer">
            <p>This is an automated email, please do not reply directly to this message.</p>
            <p>{{ Helper::getSettings('application_phone') }} || {{ Helper::getSettings('application_email') }} || {{ Helper::getSettings('application_address') }}</p>
        </div>
    </div>
</body>
</html>
