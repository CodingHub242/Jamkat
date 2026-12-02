<?php

if (!function_exists('badge_class')) {
    /**
     * Get badge class for a status/type value
     */
    function badge_class(string $value): string
    {
        return match ($value) {
            // Order status
            'pending' => 'pending',
            'processing' => 'pending',
            'confirmed' => 'pending',
            'shipped' => 'pending',
            'delivered' => 'paid',
            'completed' => 'paid',
            'cancelled' => 'cancelled',
            'refunded' => 'cancelled',
            'failed' => 'cancelled',
            
            // Payment status
            'paid' => 'paid',
            'partial' => 'pending',
            'unpaid' => 'pending',
            'failed' => 'cancelled',
            'refunded' => 'cancelled',
            
            // Customer status
            'active' => 'paid',
            'inactive' => 'pending',
            'blocked' => 'cancelled',
            'suspended' => 'cancelled',
            
            // Service type
            'repair' => 'paid',
            'installation' => 'pending',
            'diagnosis' => 'pending',
            'training' => 'paid',
            'maintenance' => 'pending',
            
            // Product type
            'physical' => 'paid',
            'digital' => 'pending',
            'service' => 'pending',
            
            // Course level
            'beginner' => 'paid',
            'intermediate' => 'pending',
            'advanced' => 'cancelled',
            
            default => 'pending',
        };
    }
}