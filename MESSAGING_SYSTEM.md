# Direct Messaging System

## Features Implemented

### 1. Database Structure
- **Table**: `messages`
  - `id` - Primary key
  - `sender_id` - Foreign key to users table
  - `receiver_id` - Foreign key to users table
  - `message` - Text content (max 5000 characters)
  - `read_at` - Timestamp when message was read (nullable)
  - `created_at` / `updated_at` - Timestamps
  - Indexes on sender/receiver pairs and read_at for performance

### 2. Routes
- `GET /messages` - View inbox/conversations list
- `GET /messages/{user}` - View conversation with specific user
- `POST /messages/{user}` - Send message to user
- `DELETE /messages/{message}` - Delete a message
- `GET /messages-unread-count` - Get unread message count (AJAX)

### 3. Views

#### Messages Index (`resources/views/messages/index.blade.php`)
- Shows list of all conversations
- Displays user profile pictures
- Shows last message timestamp
- Shows unread message count per conversation
- Empty state when no messages

#### Conversation View (`resources/views/messages/show.blade.php`)
- Full-height chat interface
- Messages displayed chronologically
- Different styling for sent (blue) vs received (gray) messages
- Shows read status for sent messages
- Auto-scrolls to latest message
- Real-time message input with textarea
- User profile header with back button and "View Profile" link

### 4. Navigation Integration
- "Messages" link added to main navigation
- Unread message counter badge (updates every 30 seconds)
- Red notification badge shows count

### 5. Profile Integration
- "Send Message" button added to user profiles
- Appears below Connect/Connected status
- Available to all authenticated users

### 6. Model Methods

#### Message Model
- `sender()` - Relationship to sender user
- `receiver()` - Relationship to receiver user
- `markAsRead()` - Mark message as read
- `isRead()` - Check if message is read

#### User Model
- `sentMessages()` - All messages sent by user
- `receivedMessages()` - All messages received by user
- `unreadMessagesCount()` - Count of unread messages

### 7. Controller Features

#### MessageController
- `index()` - Lists conversations with unread counts
- `show()` - Displays conversation and marks messages as read
- `store()` - Sends new message with validation
- `destroy()` - Deletes message (only sender/receiver)
- `unreadCount()` - Returns JSON with unread count

## User Flow

1. **Start Conversation**
   - Visit another user's profile
   - Click "Send Message" button
   - Opens conversation view

2. **Send Messages**
   - Type message in textarea (max 5000 chars)
   - Click send button or press Enter
   - Message appears immediately

3. **View Inbox**
   - Click "Messages" in navigation
   - See all conversations sorted by most recent
   - See unread message counts

4. **Read Messages**
   - Click on conversation
   - Messages automatically marked as read
   - Read status visible to sender

## Security Features
- ✅ Authentication required for all routes
- ✅ Users can only see their own messages
- ✅ Users can only delete messages they sent/received
- ✅ Input validation (required, max 5000 chars)
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS prevention (Blade escaping)

## Performance Optimizations
- ✅ Database indexes on sender_id, receiver_id, read_at
- ✅ Eager loading of related user profiles
- ✅ Efficient conversation grouping query
- ✅ AJAX polling every 30 seconds (not every second)

## UI/UX Features
- ✅ Responsive design (mobile-friendly)
- ✅ Auto-scroll to bottom on page load
- ✅ Profile pictures in messages
- ✅ Verified badge display
- ✅ Timestamp formatting (relative time)
- ✅ Empty states with helpful messages
- ✅ Loading states and error handling

## Database Migration

Run on production:
```php
php artisan migrate
```

Or via web (for shared hosting):
Visit: `https://yourdomain.com/migrate.php?password=your-password`

## Testing Checklist

- [ ] Send message to another user
- [ ] Receive message from another user
- [ ] View inbox with multiple conversations
- [ ] See unread message count in navigation
- [ ] Messages marked as read when viewed
- [ ] Delete own messages
- [ ] Cannot message yourself (error shown)
- [ ] Profile "Send Message" button works
- [ ] Auto-scroll to latest message
- [ ] Mobile responsive layout

## Future Enhancements (Optional)

- [ ] Real-time messaging with WebSockets/Pusher
- [ ] Message search functionality
- [ ] File attachments in messages
- [ ] Message reactions/emojis
- [ ] Typing indicators
- [ ] Message editing
- [ ] Conversation archiving
- [ ] Block/mute users
- [ ] Message notifications via email
- [ ] Group messaging

## Files Modified/Created

### New Files
- `database/migrations/2025_12_17_023618_create_messages_table.php`
- `app/Models/Message.php`
- `app/Http/Controllers/MessageController.php`
- `resources/views/messages/index.blade.php`
- `resources/views/messages/show.blade.php`

### Modified Files
- `routes/web.php` - Added message routes
- `app/Models/User.php` - Added message relationships
- `resources/views/layouts/navigation.blade.php` - Added Messages link with counter
- `resources/views/surgeon/profile/show.blade.php` - Added Send Message button

## Usage Examples

### Send a Message
```php
Message::create([
    'sender_id' => auth()->id(),
    'receiver_id' => $user->id,
    'message' => $request->message,
]);
```

### Get Unread Count
```php
$count = auth()->user()->unreadMessagesCount();
```

### Mark Messages as Read
```php
Message::where('receiver_id', auth()->id())
       ->where('sender_id', $user->id)
       ->whereNull('read_at')
       ->update(['read_at' => now()]);
```

## Support

For issues or questions:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify database migration ran successfully
3. Clear caches: `php artisan config:clear`
4. Check browser console for JavaScript errors
