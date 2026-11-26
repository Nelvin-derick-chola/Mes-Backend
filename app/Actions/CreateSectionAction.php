<?php

namespace App\Actions;

use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CreateSectionAction
{
    /**
     * Execute the action to create a new section.
     *
     * @param array<string, mixed> $data
     * @return Section
     * @throws \Exception
     */
    public function execute(array $data): Section
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($data);

        // 🔥 Create the section
        $section = Section::create($data);

        // 🔥 Create default section items based on section type
        $this->createDefaultItems($section);

        return $section->fresh();
    }

    /**
     * Prepare the data before creating the section.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(array $data): array
    {
        // 🔥 Set default order if not provided
        if (!isset($data['order'])) {
            $data['order'] = Section::where('page_id', $data['page_id'])->max('order') + 1;
        }

        // 🔥 Ensure key is set (either from input or generated from name)
        if (empty($data['key']) && !empty($data['name'])) {
            $data['key'] = Str::slug($data['name']);
        }

        // 🔥 Ensure key is unique within the page
        if (!empty($data['key']) && !empty($data['page_id'])) {
            $data['key'] = $this->generateUniqueKey($data['key'], $data['page_id']);
        }

        // 🔥 Ensure settings is an array
        if (!isset($data['settings']) || !is_array($data['settings'])) {
            $data['settings'] = [];
        }

        // 🔥 Ensure content is an array
        if (!isset($data['content']) || !is_array($data['content'])) {
            $data['content'] = [];
        }

        // 🔥 Set default is_active if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['items'], $data['default_items']);

        return $data;
    }

    /**
     * Generate a unique key for the section within the page.
     *
     * @param string $key
     * @param int $pageId
     * @return string
     */
    protected function generateUniqueKey(string $key, int $pageId): string
    {
        $originalKey = $key;
        $counter = 1;

        while (Section::where('key', $key)
            ->where('page_id', $pageId)
            ->exists()
        ) {
            $key = $originalKey . '-' . $counter;
            $counter++;
        }

        return $key;
    }

    /**
     * Create default section items based on section type.
     *
     * @param Section $section
     * @return void
     */
    protected function createDefaultItems(Section $section): void
    {
        // 🔥 Get the section type key
        $typeKey = $section->sectionType?->key ?? $section->type ?? 'default';

        // 🔥 Define default items for each section type
        $defaultItems = $this->getDefaultItems($typeKey);

        if (empty($defaultItems)) {
            return;
        }

        foreach ($defaultItems as $index => $itemData) {
            SectionItem::create([
                'section_id' => $section->id,
                'key' => $itemData['key'],
                'value' => $itemData['value'],
                'type' => $itemData['type'],
                'order' => $index,
                'is_active' => true,
            ]);
        }

        Log::info('Default section items created', [
            'section_id' => $section->id,
            'section_type' => $typeKey,
            'items_count' => count($defaultItems),
        ]);
    }

    /**
     * Get default items for a section type.
     *
     * @param string $typeKey
     * @return array<int, array<string, mixed>>
     */
    protected function getDefaultItems(string $typeKey): array
    {
        $defaults = [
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
            'features' => [
                ['key' => 'title', 'value' => 'Our Features', 'type' => 'text'],
                ['key' => 'subtitle', 'value' => 'What we offer', 'type' => 'textarea'],
                ['key' => 'features', 'value' => json_encode([
                    ['icon' => 'rocket', 'title' => 'Fast Delivery', 'description' => 'Quick and reliable service'],
                    ['icon' => 'shield', 'title' => 'Secure', 'description' => 'Safe and secure transactions'],
                ]), 'type' => 'json'],
            ],
            'faq' => [
                ['key' => 'title', 'value' => 'Frequently Asked Questions', 'type' => 'text'],
                ['key' => 'faqs', 'value' => json_encode([
                    ['question' => 'What is your service?', 'answer' => 'We provide...'],
                    ['question' => 'How do I get started?', 'answer' => 'Contact us...'],
                ]), 'type' => 'json'],
            ],
            'contact' => [
                ['key' => 'title', 'value' => 'Contact Us', 'type' => 'text'],
                ['key' => 'subtitle', 'value' => 'Get in touch with us', 'type' => 'textarea'],
                ['key' => 'email', 'value' => 'info@example.com', 'type' => 'email'],
                ['key' => 'phone', 'value' => '+1 234 567 890', 'type' => 'text'],
                ['key' => 'address', 'value' => '123 Main St, City', 'type' => 'textarea'],
            ],
        ];

        return $defaults[$typeKey] ?? [];
    }
}