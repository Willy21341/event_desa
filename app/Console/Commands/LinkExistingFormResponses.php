<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\FormResponse;
use Illuminate\Console\Command;

class LinkExistingFormResponses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'form-responses:link-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Link existing form responses to users based on email address';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to link existing form responses to users...');

        $users = User::all();
        $totalLinked = 0;

        foreach ($users as $user) {
            $this->info("Processing user: {$user->name} ({$user->email})");

            // Find form responses that match this user's email but don't have user_id set
            $formResponses = FormResponse::where('user_id', null)
                ->where(function ($query) use ($user) {
                    $query->whereRaw("JSON_EXTRACT(response_data, '$.email') = ?", [$user->email])
                        ->orWhereRaw("JSON_EXTRACT(response_data, '$.email_standard') = ?", [$user->email])
                        ->orWhereRaw("JSON_EXTRACT(response_data, '$.participant_email') = ?", [$user->email])
                        ->orWhereRaw("JSON_EXTRACT(response_data, '$.alamat_email') = ?", [$user->email])
                        ->orWhereRaw("JSON_EXTRACT(response_data, '$.user_email') = ?", [$user->email]);
                })
                ->get();

            if ($formResponses->count() > 0) {
                $updated = FormResponse::where('user_id', null)
                    ->where(function ($query) use ($user) {
                        $query->whereRaw("JSON_EXTRACT(response_data, '$.email') = ?", [$user->email])
                            ->orWhereRaw("JSON_EXTRACT(response_data, '$.email_standard') = ?", [$user->email])
                            ->orWhereRaw("JSON_EXTRACT(response_data, '$.participant_email') = ?", [$user->email])
                            ->orWhereRaw("JSON_EXTRACT(response_data, '$.alamat_email') = ?", [$user->email])
                            ->orWhereRaw("JSON_EXTRACT(response_data, '$.user_email') = ?", [$user->email]);
                    })
                    ->update(['user_id' => $user->id]);

                $this->info("  → Linked {$updated} form responses");
                $totalLinked += $updated;
            } else {
                $this->info("  → No unlinked form responses found");
            }
        }

        $this->info("✅ Completed! Total form responses linked: {$totalLinked}");

        return 0;
    }
}
