<?php

namespace App\Actions\Homeowners\Profiles;

use App\Enums\ProfileStatus;
use App\Exceptions\ProfileApprovalBlockedException;
use App\Models\Admin;
use App\Models\Household\HouseholdLinkRequest;
use App\Models\User;
use App\Notifications\ProfileVerifiedNotification;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use App\Utility\StorageHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Accept a submitted profile, which opens the portal's services to the account.
 *
 * The office is accepting the person, the unit and the household together: the
 * address is checked here, so the account is released only once somebody has
 * looked at it.
 *
 * The submitted ID was only the proof that the person is who they say. It is
 * removed from storage and from the resident the moment the profile is
 * accepted, so the system keeps no copy of it.
 */
class VerifyProfile
{
    /** @var ActivityLogService */
    private $activity;

    /** @var NotificationService */
    private $notifications;

    public function __construct(ActivityLogService $activity, NotificationService $notifications)
    {
        $this->activity = $activity;
        $this->notifications = $notifications;
    }

    // ===== Handle =====

    public function handle(User $account, Admin $by): User
    {
        $this->ensureTheHeadHasAnswered($account);
        $this->ensureTheHeadIsAnAdult($account);

        $idPath = DB::transaction(function () use ($account, $by) {
            $account->forceFill([
                'profile_status'               => ProfileStatus::VERIFIED,
                'profile_verified_at'          => now(),
                'profile_verified_by_admin_id' => $by->id,
                'profile_rejection_note'       => null,
            ])->save();

            return $this->discardId($account);
        });

        StorageHelper::deletePrivate($idPath);

        $this->activity->log(
            $by,
            'verified',
            'homeowner',
            "Verified the profile of {$account->name} ({$account->email})",
            ['user_id' => $account->id]
        );

        $this->tellTheResident($account);

        return $account;
    }

    // ===== Helpers =====

    /**
     * Forget the submitted ID, returning the file it no longer points at.
     */
    private function discardId(User $account): ?string
    {
        $resident = $account->resident;

        if ($resident === null || ! $resident->valid_id_path) {
            return null;
        }

        $path = $resident->valid_id_path;

        $resident->forceFill(['valid_id_path' => null])->save();

        return $path;
    }

    private function ensureTheHeadHasAnswered(User $account): void
    {
        $waiting = HouseholdLinkRequest::query()
            ->pending()
            ->where('resident_id', $account->resident_id)
            ->exists();

        if ($waiting) {
            throw new ProfileApprovalBlockedException('The household head has not answered this resident\'s request yet.');
        }
    }

    private function ensureTheHeadIsAnAdult(User $account): void
    {
        $head = $account->resident?->household?->head_resident;

        if ($head !== null && ! $head->canHeadHousehold()) {
            throw new ProfileApprovalBlockedException('A household head must be at least 18 years old. Ask the household to name an adult head before approving this profile.');
        }
    }

    private function tellTheResident(User $account): void
    {
        try {
            $this->notifications->toHomeowner($account, new ProfileVerifiedNotification($account));
        } catch (\Throwable $exception) {
            Log::error('Profile verification notification failed: ' . get_class($exception));
        }
    }
}
