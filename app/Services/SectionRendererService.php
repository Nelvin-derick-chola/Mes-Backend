<?php

namespace App\Services;

use App\Models\Section;

class SectionRendererService
{
    private array $componentMap = [
        'hero' => 'HeroSection',
        'carousel' => 'CarouselSection', 
        'grid' => 'GridSection',
        'cta' => 'CTASection',
        'stats' => 'StatsSection',
        'faq' => 'FAQSection',
        'testimonials' => 'TestimonialsSection',
    ];
    
    public function render(Section $section): array
    {
        $component = $this->componentMap[$section->type->key] ?? 'DefaultSection';
        
        return [
            'component' => $component,
            'props' => [
                'id' => $section->uuid,
                'name' => $section->name,
                'content' => $section->content,
                'settings' => $section->settings,
                'is_sticky' => $section->is_sticky,
                'background_color' => $section->background_color,
                'text_color' => $section->text_color,
            ]
        ];
    }
}