<?php

namespace App\Actions;

use App\Models\Section;
use App\Models\SectionItem;

class CreateSectionAction
{
    public function execute(array $data): Section
    {
        // Set default order if not provided
        if (!isset($data['order'])) {
            $data['order'] = Section::where('page_id', $data['page_id'])->max('order') + 1;
        }
        
        $section = Section::create($data);
        
        // Create default section items based on section type
        $this->createDefaultItems($section);
        
        return $section;
    }
    
    private function createDefaultItems(Section $section): void
    {
        $defaultItems = [
            'hero' => [
                ['key' => 'title', 'value' => 'Hero Title', 'type' => 'text'],
                ['key' => 'subtitle', 'value' => 'Hero Subtitle', 'type' => 'textarea'],
                ['key' => 'button_text', 'value' => 'Learn More', 'type' => 'text'],
                ['key' => 'button_link', 'value' => '/contact', 'type' => 'url'],
                ['key' => 'background_image', 'value' => '', 'type' => 'image'],
            ],
            'cta' => [
                ['key' => 'title', 'value' => 'Call to Action', 'type' => 'text'],
                ['key' => 'subtitle', 'value' => 'This is a call to action', 'type' => 'textarea'],
                ['key' => 'button_text', 'value' => 'Get Started', 'type' => 'text'],
                ['key' => 'button_link', 'value' => '/contact', 'type' => 'url'],
            ],
            'stats' => [
                ['key' => 'title', 'value' => 'Our Statistics', 'type' => 'text'],
                ['key' => 'stats', 'value' => json_encode([
                    ['number' => '100+', 'label' => 'Projects Completed'],
                    ['number' => '50+', 'label' => 'Happy Clients'],
                ]), 'type' => 'json'],
            ],
        ];
        
        $items = $defaultItems[$section->type->key] ?? [];
        
        foreach ($items as $index => $item) {
            SectionItem::create([
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
                'section_id' => $section->id,
                'key' => $item['key'],
                'value' => $item['value'],
                'type' => $item['type'],
                'order' => $index,
            ]);
        }
    }
}