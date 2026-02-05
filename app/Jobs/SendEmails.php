<?php

namespace App\Jobs;

use Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $participant;
    protected $subject;
    protected $data;
    protected $participant_email;
    protected $email_for;

    /**
     * Create a new job instance.
     *
     * @param $participant
     * @param string $subject
     * @param array $data
     * @param string $participant_email
     * @param string $email_for
     */
    public function __construct($participant, string $subject, array $data, string $participant_email, string $email_for)
    {
        $this->participant = $participant;
        $this->subject = $subject;
        $this->data = $data;
        $this->participant_email = $participant_email;
        $this->email_for = $email_for;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // Check if the email is valid
            // if (!$this->participant_email) {
            //     Log::error('No participant email provided', [
            //         'participant' => $this->participant,
            //         'email_for' => $this->email_for,
            //     ]);
            //     return;
            // }

            // Send emails based on the type
            switch ($this->email_for) {
                case 'repporteur-report':
                case 'proposal-reject':
                case 'assign-evaluator':
                case 'budget-approve':
                case 'proposal-approve':
                case 'rector-approval':
                case 'work-order':
                case 'send-repartments':
                    $this->sendSingleEmail();
                    break;

                case 'repporteur-report-for-committee':
                    $this->sendCommitteeEmails();
                    break;

                case 'repporteur-report-to-team':
                    $this->sendResearchTeamEmails();
                    break;

                default:
                    Log::error('Invalid email template', [
                        'email_for' => $this->email_for,
                        'participant' => $this->participant,
                    ]);
                    break;
            }
        } catch (\Exception $e) {
            Log::error('Error sending email: ' . $e->getMessage(), [
                'email_for' => $this->email_for,
                'participant' => $this->participant,
                'email' => $this->participant_email,
            ]);
        }
    }

    /**
     * Send single emails based on participant and email type.
     */
    protected function sendSingleEmail()
    {
        $this->data['type'] = $this->participant->type ?? 'Application';
        Helper::sendEmail($this->participant_email, $this->subject, $this->data, $this->email_for);
    }

    /**
     * Send emails to the committee.
     */
    protected function sendCommitteeEmails()
    {
        $this->data['type'] = $this->participant->type ?? 'Application';
        if ($this->participant->notice->committee) {
            foreach ($this->participant->notice->committee as $member) {
                $this->data['committee'] = $member;
                Helper::sendEmail($member->email, $this->subject, $this->data, 'repporteur-report-for-committee');
            }
        } else {
            Log::warning('No committee members found', [
                'participant' => $this->participant,
                'notice' => $this->participant->notice,
            ]);
        }
    }

    protected function sendResearchTeamEmails()
    {
        $this->data['type'] = $this->participant->type ?? 'Application';
        if ($this->participant->research_team_info) {
            $teams = json_decode($this->participant->research_team_info, true);
            foreach ($teams as $team) {
                $this->data['participant_user']['name'] = $team['name'];
                if($team['email']){
                    Helper::sendEmail($team['email'], $this->subject, $this->data, 'repporteur-report');
                }
            }
        } else {
            Log::warning('No Team members found', [
                'participant' => $this->participant
            ]);
        }
    }
}
