<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SharedData;
use Illuminate\Support\Facades\Storage;

class DeleteExpiredLabSave extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'labsave:delete-expired';

    /**
     * The console command description.
     */
    protected $description = 'Delete expired LabSave files and records';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $expired = SharedData::where('expires_at', '<', now())->get();

        foreach ($expired as $item) {
            if ($item->file_path) {
                Storage::disk('public')->delete($item->file_path);
            }
            $item->delete();
        }

        $this->info('Expired LabSave data deleted successfully.');

        return Command::SUCCESS;
    }
}
