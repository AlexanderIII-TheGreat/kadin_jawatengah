<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration by sending a test email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing email configuration...');
        $this->info('Sending to: ' . $email);
        
        try {
            \Mail::raw('This is a test email from Kadin Jateng Admin Panel.', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Test Email - Kadin Jateng');
            });
            
            $this->info('✓ Email sent successfully!');
            $this->info('Please check your inbox: ' . $email);
            
            // Show mail config
            $this->newLine();
            $this->info('Mail Configuration:');
            $this->line('MAIL_MAILER: ' . config('mail.default'));
            $this->line('MAIL_HOST: ' . config('mail.mailers.smtp.host'));
            $this->line('MAIL_PORT: ' . config('mail.mailers.smtp.port'));
            $this->line('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));
            $this->line('MAIL_FROM: ' . config('mail.from.address'));
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('✗ Failed to send email!');
            $this->error('Error: ' . $e->getMessage());
            $this->newLine();
            $this->line('Stack trace:');
            $this->line($e->getTraceAsString());
            
            return Command::FAILURE;
        }
    }
}
