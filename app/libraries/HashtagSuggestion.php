<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Hashtag Suggestion Library
 * Provides AI-powered hashtag suggestions using NLP and optional OpenAI
 */
class HashtagSuggestion {
    
    private $openai_api_key;
    private $openai_enabled = false;
    
    public function __construct() {
        // Load OpenAI API key from config if available
        $this->openai_api_key = config_item('openai_api_key');
        $this->openai_enabled = !empty($this->openai_api_key);
    }
    
    /**
     * Generate hashtag suggestions from content
     * @param string $content The post content
     * @param int $limit Maximum number of suggestions
     * @return array Array of suggested hashtags
     */
    public function suggest($content, $limit = 8) {
        if (empty($content)) {
            return [];
        }
        
        // Try OpenAI first if enabled
        if ($this->openai_enabled) {
            $suggestions = $this->getOpenAISuggestions($content, $limit);
            if (!empty($suggestions)) {
                return $suggestions;
            }
        }
        
        // Fallback to basic NLP
        return $this->getBasicNLPSuggestions($content, $limit);
    }
    
    /**
     * Basic NLP-based hashtag extraction
     * @param string $content The post content
     * @param int $limit Maximum number of suggestions
     * @return array Array of suggested hashtags
     */
    private function getBasicNLPSuggestions($content, $limit = 8) {
        $hashtags = [];
        
        // Remove existing hashtags from content
        $contentWithoutHashtags = preg_replace('/#\w+/', '', $content);
        
        // Extract keywords using basic NLP techniques
        $keywords = $this->extractKeywords($contentWithoutHashtags);
        
        // Get category-based suggestions
        $categoryTags = $this->getCategoryBasedTags($contentWithoutHashtags);
        
        // Get trending/popular tags (you can customize this)
        $trendingTags = $this->getTrendingTags();
        
        // Combine all suggestions
        $allSuggestions = array_merge($keywords, $categoryTags, $trendingTags);
        
        // Remove duplicates and limit
        $allSuggestions = array_unique($allSuggestions);
        $allSuggestions = array_slice($allSuggestions, 0, $limit);
        
        // Format as hashtags
        foreach ($allSuggestions as $tag) {
            $hashtags[] = '#' . $tag;
        }
        
        return $hashtags;
    }
    
    /**
     * Extract keywords from content using NLP techniques
     * @param string $content The content to analyze
     * @return array Array of keywords
     */
    private function extractKeywords($content) {
        $keywords = [];
        
        // Convert to lowercase
        $content = strtolower($content);
        
        // Remove special characters except spaces
        $content = preg_replace('/[^a-z0-9\s]/', ' ', $content);
        
        // Split into words
        $words = preg_split('/\s+/', $content, -1, PREG_SPLIT_NO_EMPTY);
        
        // Common stop words (words to ignore)
        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'by', 'from', 'as', 'is', 'was', 'are', 'were', 'been',
            'be', 'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would',
            'could', 'should', 'may', 'might', 'can', 'this', 'that', 'these',
            'those', 'i', 'you', 'he', 'she', 'it', 'we', 'they', 'what', 'which',
            'who', 'when', 'where', 'why', 'how', 'so', 'ng', 'sa', 'ang', 'mga',
            'na', 'ko', 'ka', 'mo', 'ako', 'ito', 'yan', 'yung', 'yun'
        ];
        
        // Filter words
        $filteredWords = [];
        foreach ($words as $word) {
            // Keep words that are 4+ characters and not stop words
            if (strlen($word) >= 4 && !in_array($word, $stopWords)) {
                $filteredWords[] = $word;
            }
        }
        
        // Count word frequency
        $wordFrequency = array_count_values($filteredWords);
        
        // Sort by frequency
        arsort($wordFrequency);
        
        // Get top keywords
        $keywords = array_slice(array_keys($wordFrequency), 0, 5);
        
        // Capitalize first letter for hashtags
        $keywords = array_map('ucfirst', $keywords);
        
        return $keywords;
    }
    
    /**
     * Get category-based hashtag suggestions
     * @param string $content The content to analyze
     * @return array Array of category tags
     */
    private function getCategoryBasedTags($content) {
        $tags = [];
        $content = strtolower($content);
        
        // Define category patterns
        $categories = [
            'food' => ['food', 'eat', 'delicious', 'yummy', 'recipe', 'cook', 'meal', 'lunch', 'dinner', 'breakfast', 'kain', 'pagkain', 'luto', 'sarap'],
            'travel' => ['travel', 'trip', 'vacation', 'visit', 'explore', 'adventure', 'journey', 'beach', 'mountain', 'biyahe', 'bakasyon', 'lakbay'],
            'lifestyle' => ['life', 'living', 'daily', 'routine', 'lifestyle', 'buhay', 'araw'],
            'fitness' => ['fitness', 'workout', 'exercise', 'gym', 'health', 'training', 'ehersisyo', 'kalusugan'],
            'technology' => ['tech', 'technology', 'gadget', 'computer', 'phone', 'software', 'app', 'digital'],
            'fashion' => ['fashion', 'style', 'outfit', 'clothes', 'wear', 'dress', 'damit', 'pananamit'],
            'nature' => ['nature', 'outdoor', 'plant', 'flower', 'garden', 'green', 'tree', 'kalikasan', 'halaman'],
            'photography' => ['photo', 'picture', 'photography', 'camera', 'shot', 'capture', 'litrato', 'kuha'],
            'music' => ['music', 'song', 'band', 'concert', 'sound', 'kanta', 'tugtog'],
            'art' => ['art', 'artist', 'draw', 'paint', 'creative', 'design', 'sining'],
            'business' => ['business', 'entrepreneur', 'startup', 'company', 'work', 'negosyo', 'trabaho'],
            'education' => ['learn', 'study', 'school', 'education', 'student', 'pag-aaral', 'eskwela'],
            'family' => ['family', 'parents', 'kids', 'children', 'home', 'pamilya', 'bahay'],
            'love' => ['love', 'relationship', 'couple', 'heart', 'pag-ibig', 'mahal']
        ];
        
        // Check content for category keywords
        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($content, $keyword) !== false) {
                    $tags[] = ucfirst($category);
                    break; // Only add category once
                }
            }
        }
        
        return $tags;
    }
    
    /**
     * Get trending/popular hashtags
     * @return array Array of trending tags
     */
    private function getTrendingTags() {
        // You can customize this or fetch from database
        // For now, return some general popular tags
        $trending = [
            'Daily',
            'Trending',
            'Viral',
            'MustSee',
            'PhotoOfTheDay',
            'InstaGood',
            'FollowMe',
            'PinoyPride'
        ];
        
        // Return 2-3 random trending tags
        shuffle($trending);
        return array_slice($trending, 0, 2);
    }
    
    /**
     * Get OpenAI-powered hashtag suggestions
     * @param string $content The post content
     * @param int $limit Maximum number of suggestions
     * @return array Array of suggested hashtags
     */
    private function getOpenAISuggestions($content, $limit = 8) {
        try {
            $url = 'https://api.openai.com/v1/chat/completions';
            
            $data = [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a social media expert specializing in hashtag suggestions. Generate relevant, trending, and engaging hashtags based on post content. Return only hashtags without # symbol, separated by commas.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Generate $limit relevant hashtags for this social media post: " . substr($content, 0, 500)
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 100
            ];
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->openai_api_key
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (isset($result['choices'][0]['message']['content'])) {
                    $hashtagText = $result['choices'][0]['message']['content'];
                    
                    // Parse hashtags from response
                    $hashtags = array_map('trim', explode(',', $hashtagText));
                    $hashtags = array_filter($hashtags);
                    
                    // Format with # and limit
                    $formattedTags = [];
                    foreach ($hashtags as $tag) {
                        $tag = preg_replace('/[^a-zA-Z0-9]/', '', $tag);
                        if (!empty($tag)) {
                            $formattedTags[] = '#' . ucfirst($tag);
                        }
                    }
                    
                    return array_slice($formattedTags, 0, $limit);
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail - fallback to basic NLP
            error_log('OpenAI Hashtag Error: ' . $e->getMessage());
        }
        
        return [];
    }
}
