# Ranking & Counter System

## Overview
Implemented a comprehensive ranking system for healthcare professionals and clinics to improve search visibility and user engagement.

## Features Implemented

### 1. Profile View Counters
- **Profiles**: Tracks how many times a profile is viewed
- **Clinics**: Tracks clinic page visits
- Automatically increments when users view pages
- Only counts views from other users (not self-views)

### 2. Profile Completeness Score (0-100%)
Calculated based on:
- **Basic Fields (40 points)**: Display name, designation, about, profile picture, experience, certifications
- **Location (15 points)**: City, state, country
- **Contact Info (15 points)**: Phone numbers, email
- **Social Media (10 points)**: LinkedIn, Facebook, Instagram, YouTube (2.5 points each)
- **User Data (20 points)**: Specialties, professional role, clinic affiliations
- **Verification Bonus (+10 points)**: Extra points if profile is verified

### 3. Clinic Ranking Score
Calculated based on:
- **View Count (20%)**: Popularity metric
- **Staff Size (20%)**: Number of associated professionals
- **Services Diversity (15%)**: Number of services offered
- **Photo Gallery (10%)**: Number of gallery photos
- **Profile Completeness (15%)**: Name, about, address, phone, location, photos
- **Subscription Tier (20%)**:
  - Enterprise: 20 points
  - Premium: 15 points
  - Professional: 10 points
  - Basic: 5 points

### 4. Directory Sorting
**Healthcare Professionals Directory:**
- Sorted by profile_score (highest first)
- Then by verification status
- Then by view_count
- Then alphabetically by name

**Clinics Directory:**
- Sorted by ranking_score (highest first)
- Then by view_count
- Then alphabetically by name

## Database Changes

### Profiles Table
- `view_count` (BIGINT): Number of profile views
- `profile_score` (DECIMAL 5,2): Completeness score 0-100
- Indexed for performance

### Clinics Table
- `view_count` (BIGINT): Number of page views
- `ranking_score` (DECIMAL 8,2): Overall ranking score
- Indexed for performance

## Key Methods

### Profile Model
```php
$profile->incrementViews()           // Increment view count and update score
$profile->updateProfileScore()       // Calculate completeness score
$profile->rankingScore              // Get dynamic ranking (accessor)
```

### Clinic Model
```php
$clinic->incrementViews()            // Increment view count and update ranking
$clinic->updateRankingScore()        // Calculate ranking score
```

## Artisan Commands

### Calculate Ranking Scores
```bash
php artisan ranking:calculate
```
- Recalculates all profile scores and clinic rankings
- Should be run after bulk data imports
- Automatically scheduled to run weekly

## Scheduled Tasks
- **Weekly**: Ranking scores recalculated for all profiles and clinics
- Located in `routes/console.php`

## Display

### Healthcare Professionals Directory
Shows for each profile:
- Profile completeness percentage
- View count
- Verification badge

### Clinics Directory
Shows for each clinic:
- Ranking score (star icon)
- View count
- Staff count
- Services count

## Auto-Updates

Scores are automatically recalculated when:
- **Profile updates**: Profile score updated on save
- **Clinic changes**: Ranking updated when clinic is modified
- **View tracking**: Both scores update when views increment
- **Weekly schedule**: All scores recalculated

## Future Enhancements (Not Implemented Yet)

1. **User Reviews & Ratings**: Star ratings and review counts for clinics
2. **Endorsements**: Peer endorsements for skills
3. **Response Rate**: Track message response times
4. **Engagement Score**: Likes, comments, shares on posts
5. **Contact/Inquiry Counter**: Track contact form submissions
6. **Photo Engagement**: Track gallery photo views/clicks
7. **Booking Counter**: Track appointment bookings
8. **Featured Listings**: Manual featured placement by admins

## Performance Considerations

- All ranking fields are indexed for fast sorting
- Scores cached in database (not calculated on every query)
- View increments use SQL increment (no race conditions)
- Batch calculation command for bulk updates
- Weekly scheduled recalculation to keep scores fresh

## Usage Examples

```php
// Get top-ranked professionals
$topProfessionals = User::query()
    ->join('profiles', 'users.id', '=', 'profiles.user_id')
    ->orderByDesc('profiles.profile_score')
    ->orderByDesc('profiles.view_count')
    ->take(10)
    ->get();

// Get top-ranked clinics
$topClinics = Clinic::query()
    ->orderByDesc('ranking_score')
    ->orderByDesc('view_count')
    ->take(10)
    ->get();

// Track a view
$profile->incrementViews();
$clinic->incrementViews();

// Manually update scores
$profile->updateProfileScore();
$clinic->updateRankingScore();
```

## Migration
Run the migration:
```bash
php artisan migrate
```

Then calculate initial scores:
```bash
php artisan ranking:calculate
```
