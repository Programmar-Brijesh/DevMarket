<?php

namespace App\Services\User;

use App\Models\User;

class DashboardService
{
    /**
     * Calculate the user's profile completion percentage.
     */
    public function getProfileCompletion(User $user): array
    {
        $completedSteps = 0;
        $totalSteps = 4; // Baseline profile data points

        if (!empty($user->name)) {
            $completedSteps++;
        }
        
        if (!empty($user->email)) {
            $completedSteps++;
        }
        
        if (!empty($user->email_verified_at)) {
            $completedSteps++;
        }
        
        // Check for avatar (assuming an avatar_url or avatar column might exist/be added)
        if (!empty($user->avatar_url) || !empty($user->avatar)) {
            $completedSteps++;
        }

        $percentage = ($totalSteps > 0) ? round(($completedSteps / $totalSteps) * 100) : 0;

        return [
            'percentage' => $percentage,
            'completed'  => $completedSteps,
            'total'      => $totalSteps,
        ];
    }

    // TODO: Implement getRecentPurchases() when Order module is built
    // TODO: Implement getRecentDownloads() when Download module is built
    // TODO: Implement getWishlistItems() when Wishlist module is built
}