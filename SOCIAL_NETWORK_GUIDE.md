# Social Network Implementation Guide

## Overview
A professional LinkedIn-style social networking system has been implemented for cardiac surgeons to connect, share knowledge, and engage with each other.

## Features Implemented

### 1. **Activity Feed**
- **Location**: `/feed`
- **Features**:
  - Create posts (text, announcements, events, articles)
  - Visibility control (Public or Connections-only)
  - Event posts with date and location
  - Image attachments (up to 5MB per image)
  - Real-time feed of posts from connections and public posts from verified surgeons
  - Pagination (15 posts per page)

### 2. **Post Engagement**
- **Reactions**: Like, Insightful, Helpful, Interesting
- **Comments**: Threaded comments with replies
- **Edit/Delete**: Users can manage their own posts and comments
- **Notifications**: Real-time notifications for reactions and comments

### 3. **Professional Network**
- **Location**: `/network`
- **Features**:
  - Send/accept/decline connection requests
  - View my network (all accepted connections)
  - Pending requests (sent and received)
  - Remove connections
  - Connection suggestions based on verified surgeons

### 4. **Connection Suggestions**
- **Location**: `/network/suggestions`
- **Algorithm**: Suggests verified surgeons (can be enhanced with specialty matching)
- **Quick connect**: One-click connection requests

### 5. **Notifications System**
- **Location**: `/notifications`
- **Types**:
  - Connection requests
  - Connection accepted
  - Post reactions
  - Post comments
  - Mentions (structure ready)
- **Features**:
  - Unread badge on navigation bell icon
  - Mark as read (individual or all)
  - Real-time unread count

## Database Schema

### Tables Created
1. **posts**
   - id, user_id, content, post_type, visibility, attachments (JSON)
   - event_date, event_location (for event posts)
   - Soft deletes enabled
   - Indexes on user_id, created_at, visibility

2. **connections**
   - id, requester_id, recipient_id, status, accepted_at
   - Status: pending, accepted, declined, blocked
   - Unique constraint on requester/recipient pair
   - Indexes on both user IDs and status

3. **post_reactions**
   - id, user_id, post_id, reaction_type
   - Reaction types: like, insightful, helpful, interesting
   - Unique constraint (one reaction per user per post)

4. **post_comments**
   - id, user_id, post_id, parent_id, content
   - Supports threaded replies via parent_id
   - Soft deletes enabled

5. **notifications**
   - id, user_id, type, message, data (JSON), read_at
   - Indexes on user_id, read_at, created_at

## Permissions Added

### Social Network Permissions
- `create posts` - Create new posts
- `edit own posts` - Edit own posts
- `delete own posts` - Delete own posts
- `view posts` - View the feed
- `react to posts` - React to posts (like, etc.)
- `comment on posts` - Comment on posts
- `send connection requests` - Send connection requests
- `manage own connections` - Accept/decline/remove connections
- `view connections` - View network and suggestions

### Role Assignments
- **Admin**: Full access to all social features
- **Surgeon**: Full social network access (default role)
- **Auditor**: View-only access (view posts, view connections)

## Key Files Modified/Created

### Controllers
- `PostController.php` - CRUD operations, reactions, comments
- `ConnectionController.php` - Network management
- `FeedController.php` - Activity feed display
- `NotificationController.php` - Notification management

### Models
- `Post.php` - Post model with relationships
- `Connection.php` - Connection model with helper methods
- `PostReaction.php` - Reaction model
- `PostComment.php` - Comment model with threaded support
- `Notification.php` - Notification model
- `User.php` - Added social network relationships and helper methods

### Views
- `feed/index.blade.php` - Main activity feed
- `components/post-card.blade.php` - Reusable post component
- `network/index.blade.php` - My network page
- `network/suggestions.blade.php` - Connection suggestions
- `notifications/index.blade.php` - Notifications page
- `dashboard.blade.php` - Enhanced dashboard with quick stats

### Routes
All routes are under authenticated middleware in `web.php`:
- Feed: `/feed`, `/feed/{post}`
- Posts: `/posts`, `/posts/{post}`, `/posts/{post}/react`, `/posts/{post}/comment`
- Network: `/network`, `/network/suggestions`, `/network/send/{user}`, etc.
- Notifications: `/notifications`, `/notifications/{notification}/read`

### Navigation
- Added "Feed" and "Network" links to main navigation
- Added notification bell with unread count badge
- Permission-based menu item display

## User Experience Flow

### For a New Surgeon
1. **Register** → Auto-assigned "surgeon" role with social permissions
2. **Complete Profile** → Add specialty, bio, photo
3. **Request Verification** → Admin approves
4. **Find Connections** → Browse suggestions, send requests
5. **Create Posts** → Share knowledge, announcements, events
6. **Engage** → React and comment on posts from network
7. **Get Notifications** → Stay updated on network activity

### For Verified Surgeons
- **Public posts** visible to all verified surgeons
- **Connection-only posts** visible only to network
- **Build network** through connection requests
- **Professional engagement** through reactions and comments

## Advanced Features

### Post Types
1. **Text** - Regular posts
2. **Announcement** - Important updates (highlighted with blue badge)
3. **Event** - Events with date/location (highlighted with green badge)
4. **Article** - Knowledge sharing (highlighted with purple badge)

### Smart Feed Algorithm
The feed shows:
1. All public posts from verified surgeons
2. Connection-only posts from your network
3. Your own posts (all visibility levels)
4. Sorted by latest first
5. Eager loading for performance (user, profile, reactions, comments)

### Notification System
- Auto-created when:
  - Someone sends you a connection request
  - Someone accepts your connection request
  - Someone reacts to your post
  - Someone comments on your post
- Includes contextual data (post_id, user_id, etc.)
- Click notification to navigate to relevant page

## Security & Privacy

### Authorization
- All actions require appropriate permissions
- Post ownership verified before edit/delete
- Connection actions limited to involved parties
- Visibility rules enforced (public vs connections)

### Data Protection
- Soft deletes on posts and comments
- Cascade deletes on user removal
- File cleanup on post deletion
- JSON validation for attachments

### Privacy Controls
- **Public visibility**: All verified surgeons can see
- **Connections visibility**: Only network can see
- Profile verification required for broad visibility
- Block functionality ready (connection status)

## API Endpoints

### AJAX Endpoints
- `GET /notifications/unread-count` - Returns unread notification count (JSON)
- `POST /notifications/{notification}/read` - Mark notification as read (JSON)
- `POST /posts/{post}/react` - Toggle reaction (JSON response)

## Future Enhancements

### Recommended Additions
1. **Direct Messaging** - Private conversations between connections
2. **Hashtags** - Content categorization and discovery
3. **Mentions** - @mention other surgeons (notification structure ready)
4. **Post Sharing** - Reshare posts with optional comment
5. **Rich Media** - Video uploads, document sharing
6. **Search** - Search posts by keyword, hashtag, or surgeon
7. **Groups/Communities** - Specialty-based groups
8. **Analytics** - Post views, engagement metrics
9. **Saved Posts** - Bookmark posts for later
10. **Report/Flag** - Content moderation system

### Performance Optimizations
1. **Caching** - Cache connection lists, feed queries
2. **Real-time** - WebSocket integration for live notifications
3. **Image CDN** - Serve images from CDN
4. **Lazy Loading** - Infinite scroll for feed
5. **Database Indexing** - Additional indexes for common queries

## Testing the System

### Quick Test Steps
1. **Login** as a surgeon user
2. **Navigate to Feed** - Should see empty feed or sample posts
3. **Create a Post** - Try different post types
4. **Go to Network** - View connection suggestions
5. **Send Connection Request** - Connect with another surgeon
6. **Accept Request** (from other account)
7. **Create Connection-only Post** - Verify visibility
8. **React and Comment** - Test engagement features
9. **Check Notifications** - Bell icon should show unread count
10. **Mark as Read** - Notifications should clear

### Test Users
After seeding:
- Admin: From env variables (ADMIN_EMAIL, ADMIN_PASSWORD)
- Sample Surgeon: john.doe@example.com / password (local/dev only)

## Troubleshooting

### Common Issues

**Issue**: Notifications not showing
- **Solution**: Run `php artisan db:seed --class=PermissionSeeder` to ensure permissions exist

**Issue**: Can't see posts in feed
- **Solution**: Ensure user is verified or create public posts from verified accounts

**Issue**: Connection not showing in network
- **Solution**: Check connection status is 'accepted' in database

**Issue**: Images not uploading
- **Solution**: Ensure storage is linked (`php artisan storage:link`) and permissions are correct

**Issue**: Unread count not updating
- **Solution**: Check JavaScript console for errors, ensure CSRF token is present

## Database Commands

```bash
# Fresh migration with all tables
php artisan migrate:fresh

# Seed permissions
php artisan db:seed --class=PermissionSeeder

# Seed sample data (local/dev only)
php artisan db:seed --class=UsersAndProfilesSeeder

# Create admin user interactively
php artisan admin:create
```

## Deployment Notes

### Production Checklist
- [ ] Run migrations: `php artisan migrate`
- [ ] Seed permissions: `php artisan db:seed --class=PermissionSeeder`
- [ ] Create admin: `php artisan admin:create`
- [ ] Link storage: `php artisan storage:link`
- [ ] Set correct file permissions on storage/
- [ ] Configure mail settings in .env
- [ ] Set APP_ENV=production
- [ ] Enable cache: `php artisan config:cache`, `php artisan route:cache`

### Environment Variables
```env
# Mail settings (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@cardiodb.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Support & Maintenance

### Monitoring
- Watch notification table growth
- Monitor post_reactions and post_comments size
- Track connection growth patterns
- Review storage usage for attachments

### Cleanup Scripts
Consider adding scheduled tasks for:
- Deleting old soft-deleted posts (after X days)
- Archiving old notifications (after X days)
- Compressing old post attachments
- Generating engagement reports

---

**System Status**: ✅ Fully Implemented and Ready for Testing

**Last Updated**: December 8, 2025
