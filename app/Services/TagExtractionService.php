<?php

namespace App\Services;

class TagExtractionService
{
    /**
     * Extract tags from text content
     */
    public function extractTags($text)
    {
        // Normalize text for matching
        $normalizedText = strtolower(preg_replace('/[^\w\s]/', ' ', $text));
        $words = explode(' ', $normalizedText);
        $tags = [];
        
        // Define keyword to tag mappings
        $keywordTags = [
            // Fuel types
            'petrol' => ['Petrol'],
            'diesel' => ['Diesel'],
            'electric' => ['Electric'],
            'hybrid' => ['Hybrid'],
            
            // Transmission types
            'automatic' => ['Automatic'],
            'manual' => ['Manual'],
            'cvt' => ['CVT'],
            
            // Vehicle categories
            'sedan' => ['Sedan'],
            'suv' => ['SUV'],
            'truck' => ['Truck'],
            'van' => ['Van'],
            'hatchback' => ['Hatchback'],
            'coupe' => ['Coupe'],
            'convertible' => ['Convertible'],
            'wagon' => ['Wagon'],
            
            // Features
            'sunroof' => ['Sunroof'],
            'moonroof' => ['Moonroof'],
            'navigation' => ['Navigation'],
            'gps' => ['Navigation'],
            'leather' => ['Leather'],
            'heated seats' => ['Heated Seats'],
            'climate control' => ['Climate Control'],
            'backup camera' => ['Backup Camera'],
            'blind spot' => ['Blind Spot Monitoring'],
            'parking sensors' => ['Parking Sensors'],
            'keyless' => ['Keyless Entry'],
            'remote start' => ['Remote Start'],
            'cruise control' => ['Cruise Control'],
            'adaptive cruise' => ['Adaptive Cruise Control'],
            'lane departure' => ['Lane Departure Warning'],
            'automatic emergency' => ['Automatic Emergency Braking'],
            'apple carplay' => ['Apple CarPlay'],
            'android auto' => ['Android Auto'],
            'wireless charging' => ['Wireless Charging'],
            'premium sound' => ['Premium Sound'],
            'bose' => ['Premium Sound'],
            'harman kardon' => ['Premium Sound'],
            'jbl' => ['Premium Sound'],
            
            // Engine specifications
            'turbo' => ['Turbo'],
            'supercharged' => ['Supercharged'],
            'v6' => ['V6 Engine'],
            'v8' => ['V8 Engine'],
            '4 cylinder' => ['4 Cylinder Engine'],
            '6 cylinder' => ['6 Cylinder Engine'],
            
            // Performance
            'awd' => ['AWD'],
            '4wd' => ['4WD'],
            'all wheel drive' => ['AWD'],
            'four wheel drive' => ['4WD'],
            
            // Safety
            'airbag' => ['Airbags'],
            'abs' => ['ABS'],
            'traction control' => ['Traction Control'],
            'stability control' => ['Stability Control'],
            
            // Financing
            'financing' => ['Financing'],
            'loan' => ['Financing'],
            'interest rate' => ['Financing'],
            'down payment' => ['Financing'],
            
            // Safety
            'safety' => ['Safety'],
            'airbag' => ['Safety'],
            'backup camera' => ['Safety', 'Technology'],
            'lane departure' => ['Safety', 'Technology'],
            'blind spot' => ['Safety'],
            'collision' => ['Safety'],
            
            // Technology
            'technology' => ['Technology'],
            'infotainment' => ['Technology'],
            'navigation' => ['Technology'],
            'bluetooth' => ['Technology'],
            'apple carplay' => ['Technology'],
            'android auto' => ['Technology'],
            
            // Performance
            'performance' => ['Performance'],
            'horsepower' => ['Performance'],
            'torque' => ['Performance'],
            'acceleration' => ['Performance'],
            'handling' => ['Performance'],
            
            // Brands (common ones)
            'toyota' => ['Toyota'],
            'honda' => ['Honda'],
            'ford' => ['Ford'],
            'nissan' => ['Nissan'],
            'bmw' => ['BMW', 'Luxury'],
            'mercedes' => ['Mercedes', 'Luxury'],
            'lexus' => ['Lexus', 'Luxury'],
            'tesla' => ['Tesla', 'Electric'],
            
            // General automotive terms
            'vehicle' => ['Automotive'],
            'car' => ['Automotive'],
            'automotive' => ['Automotive'],
        ];
        
        // Check for multi-word phrases first
        foreach ($keywordTags as $phrase => $phraseTags) {
            if (strpos($normalizedText, $phrase) !== false) {
                $tags = array_merge($tags, $phraseTags);
            }
        }
        
        // Then check individual words
        foreach ($words as $word) {
            if (isset($keywordTags[$word])) {
                $tags = array_merge($tags, $keywordTags[$word]);
            }
        }
        
        // Remove duplicates and return
        return array_unique($tags);
    }

    /**
     * Extract tags from multiple text segments and return as an array
     */
    public function extractTagsFromSegments(string ...$segments): array
    {
        $combinedText = implode(' ', array_filter($segments));

        if (trim($combinedText) === '') {
            return [];
        }

        return $this->extractTags($combinedText);
    }

    /**
     * Extract tags from multiple text segments and return as a comma separated string
     */
    public function extractTagsAsString(string ...$segments): string
    {
        $tags = $this->extractTagsFromSegments(...$segments);

        return implode(', ', $tags);
    }
}