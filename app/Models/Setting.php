<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public function getValueAttribute($value)
    {
        if (in_array($this->key, [
            'quick_links',
            'policy_think_tank',
            'project_category',
            'strategic_partners',
            'international_agencies',
            'resources_links',
            'social_links',
            'homepage_banners',
            'president_message',
            'intro_offers',
            'terms_conditions',
            'intro_highlights',
            'services',
        ])) {
            return json_decode($value, true) ?? [];
        }

        return $value;
    }

    /**
     * Automatically encode arrays back to JSON when saving.
     */
    public function setValueAttribute($value)
    {
        if (in_array($this->key, [
            'quick_links',
            'homepage_banners',
            'intro_offers',
            'intro_highlights',
            'services',
        ])) {
            $this->attributes['value'] = json_encode($value);
        } else {
            $this->attributes['value'] = $value;
        }
    }
}
