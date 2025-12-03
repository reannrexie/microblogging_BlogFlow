# Hashtag Auto-Suggestion Feature

## Overview
AI-powered hashtag suggestion system that analyzes post content and generates relevant hashtags using:
- **Basic NLP** (Natural Language Processing) - works out of the box
- **OpenAI GPT-3.5** (optional) - for more accurate suggestions

## Features
✅ Keyword extraction from post content
✅ Category-based hashtag suggestions
✅ Trending hashtags
✅ Filipino/Tagalog language support
✅ One-click hashtag insertion
✅ Duplicate prevention
✅ OpenAI integration ready (optional)

## How It Works

### Basic NLP Mode (Default - Free)
1. Extracts keywords using frequency analysis
2. Identifies categories (food, travel, tech, etc.)
3. Adds trending hashtags
4. Filters stop words and short words
5. Returns 8 relevant hashtags

### OpenAI Mode (Optional - More Accurate)
- Uses GPT-3.5-turbo for context-aware suggestions
- Automatically falls back to Basic NLP if API fails
- Requires API key configuration

## Setup

### Using Basic NLP (Already Enabled)
No setup needed! Just click "Suggest Hashtags" button when creating a post.

### Adding OpenAI Integration (Optional)

1. **Get OpenAI API Key**
   - Go to https://platform.openai.com/api-keys
   - Create an account or login
   - Create a new API key
   - Copy the key (starts with `sk-...`)

2. **Add API Key to Config**
   ```php
   // File: app/config/config.php
   // Find this line and add your key:
   $config['openai_api_key'] = 'sk-your-api-key-here';
   ```

3. **Save and Test**
   - Create a new post
   - Click "Suggest Hashtags"
   - OpenAI will be used automatically if key is valid
   - Falls back to Basic NLP if OpenAI fails

## Usage

1. **Write Your Post Content**
   - Start typing your post in the content textarea
   
2. **Get Suggestions**
   - Click the "✨ Suggest Hashtags" button
   - Wait for AI to analyze your content (1-3 seconds)
   
3. **Add Hashtags**
   - Click any suggested hashtag to add it to your post
   - Already added hashtags turn green
   - Duplicates are prevented automatically

4. **Publish**
   - Review your post with hashtags
   - Click "Publish" when ready

## API Endpoints

### POST `/posts/suggest-hashtags`
**Request:**
```javascript
{
  content: "Your post content here"
}
```

**Response:**
```json
{
  "success": true,
  "hashtags": [
    "#Food",
    "#Delicious",
    "#Foodie",
    "#Yummy",
    "#Recipe",
    "#Cooking",
    "#MustTry",
    "#Daily"
  ]
}
```

## Files Created/Modified

### New Files:
- `app/libraries/HashtagSuggestion.php` - Main library with NLP and OpenAI logic

### Modified Files:
- `app/config/config.php` - Added `openai_api_key` config
- `app/config/routes.php` - Added `/posts/suggest-hashtags` route
- `app/controllers/UserController.php` - Added `suggest_hashtags()` method
- `app/views/pages/CreatePost.php` - Added UI and JavaScript

## Customization

### Add More Categories
Edit `app/libraries/HashtagSuggestion.php`, find `getCategoryBasedTags()` method:
```php
$categories = [
    'your_category' => ['keyword1', 'keyword2', 'keyword3'],
    // Add more categories here
];
```

### Change Trending Tags
Edit `getTrendingTags()` method in `HashtagSuggestion.php`:
```php
$trending = [
    'YourTag',
    'AnotherTag',
    // Add your trending tags
];
```

### Adjust Number of Suggestions
In `CreatePost.php`, change the limit parameter:
```php
$suggestions = $this->HashtagSuggestion->suggest($content, 12); // Default is 8
```

## Cost Estimate (OpenAI)

**Using GPT-3.5-Turbo:**
- ~100 tokens per request
- $0.0015 per 1K tokens (input) + $0.002 per 1K tokens (output)
- Approximately **$0.0004 per suggestion request**
- 2,500 suggestions = ~$1.00

**Recommendation:** Start with Basic NLP (free), add OpenAI later if needed.

## Troubleshooting

**No suggestions appear:**
- Check if content has enough text (minimum 4-character words)
- Check browser console for errors
- Verify route is registered: `php console/cli.php routes`

**OpenAI not working:**
- Verify API key in `config.php`
- Check OpenAI account has credits
- System automatically falls back to Basic NLP

**Suggestions not relevant:**
- Basic NLP works best with descriptive content
- Add more keywords to your post
- Consider enabling OpenAI for better accuracy

## Future Enhancements

🔮 Possible improvements:
- Database-backed trending hashtags from actual posts
- User-specific hashtag history
- Hashtag analytics (popularity, reach)
- Multi-language support expansion
- Real-time suggestions as you type
- Hashtag performance tracking

## Support

For issues or questions:
1. Check this README first
2. Review code comments in `HashtagSuggestion.php`
3. Test with simple content first
4. Check browser console and PHP error logs
